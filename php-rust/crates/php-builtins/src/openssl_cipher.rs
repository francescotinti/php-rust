//! Symmetric `openssl_*` cipher builtins: `openssl_cipher_iv_length`,
//! `openssl_cipher_key_length`, `openssl_encrypt`, `openssl_decrypt`.
//!
//! phpr does not link OpenSSL. The AES family (128/192/256 in ECB, CBC, CFB,
//! CFB1, CFB8, OFB, CTR and GCM modes) is built here from the pure-Rust `aes`
//! block cipher and `ghash`, reproducing OpenSSL 3's bytes and PHP 8.5's
//! warnings, IV/key padding and tag rules (any GCM IV length, tags of 1..=16
//! bytes). Every other OpenSSL cipher (CCM, OCB, SIV, XTS, key wrap, ChaCha20,
//! DES, Camellia, ...) answers "Unknown cipher algorithm" — a declared gap in
//! PHPR_DIVERGENCES_FROM_PHP.md, and `openssl_get_cipher_methods` stays absent
//! rather than list a partial set.

use std::rc::Rc;

use aes::cipher::generic_array::GenericArray;
use aes::cipher::{BlockDecrypt, BlockEncrypt, KeyInit};
use ghash::universal_hash::UniversalHash;
use ghash::GHash;
use php_runtime::Ctx;
use php_types::{convert, Diag, PhpArray, PhpError, PhpStr, Zval};

const RAW_DATA: i64 = 1;
const ZERO_PADDING: i64 = 2;
const DONT_ZERO_PAD_KEY: i64 = 4;

#[derive(Clone, Copy, PartialEq)]
enum Mode {
    Ecb,
    Cbc,
    Cfb,
    Cfb1,
    Cfb8,
    Ofb,
    Ctr,
    Gcm,
}

#[derive(Clone, Copy)]
struct Spec {
    key_len: usize,
    mode: Mode,
}

impl Spec {
    fn iv_len(self) -> usize {
        match self.mode {
            Mode::Ecb => 0,
            Mode::Gcm => 12,
            _ => 16,
        }
    }
}

/// OpenSSL's (case-insensitive) cipher names for the supported AES family,
/// including the `aes128`/`aes192`/`aes256` aliases of CBC.
fn lookup(name: &[u8]) -> Option<Spec> {
    let n = name.to_ascii_lowercase();
    let (bits, mode) = match n.as_slice() {
        b"aes128" => (&b"128"[..], &b"cbc"[..]),
        b"aes192" => (&b"192"[..], &b"cbc"[..]),
        b"aes256" => (&b"256"[..], &b"cbc"[..]),
        _ => {
            let rest = n.strip_prefix(b"aes-")?;
            let dash = rest.iter().position(|&b| b == b'-')?;
            (&rest[..dash], &rest[dash + 1..])
        }
    };
    let key_len = match bits {
        b"128" => 16,
        b"192" => 24,
        b"256" => 32,
        _ => return None,
    };
    let mode = match mode {
        b"ecb" => Mode::Ecb,
        b"cbc" => Mode::Cbc,
        b"cfb" => Mode::Cfb,
        b"cfb1" => Mode::Cfb1,
        b"cfb8" => Mode::Cfb8,
        b"ofb" => Mode::Ofb,
        b"ctr" => Mode::Ctr,
        b"gcm" => Mode::Gcm,
        _ => return None,
    };
    Some(Spec { key_len, mode })
}

enum Aes {
    A128(aes::Aes128),
    A192(aes::Aes192),
    A256(aes::Aes256),
}

impl Aes {
    fn new(key: &[u8]) -> Aes {
        match key.len() {
            16 => Aes::A128(aes::Aes128::new(GenericArray::from_slice(key))),
            24 => Aes::A192(aes::Aes192::new(GenericArray::from_slice(key))),
            _ => Aes::A256(aes::Aes256::new(GenericArray::from_slice(key))),
        }
    }
    fn enc(&self, b: &mut [u8; 16]) {
        let g = GenericArray::from_mut_slice(b);
        match self {
            Aes::A128(c) => c.encrypt_block(g),
            Aes::A192(c) => c.encrypt_block(g),
            Aes::A256(c) => c.encrypt_block(g),
        }
    }
    fn dec(&self, b: &mut [u8; 16]) {
        let g = GenericArray::from_mut_slice(b);
        match self {
            Aes::A128(c) => c.decrypt_block(g),
            Aes::A192(c) => c.decrypt_block(g),
            Aes::A256(c) => c.decrypt_block(g),
        }
    }
    fn keystream(&self, block: &[u8; 16]) -> [u8; 16] {
        let mut b = *block;
        self.enc(&mut b);
        b
    }
}

fn block(s: &[u8]) -> [u8; 16] {
    let mut b = [0u8; 16];
    b.copy_from_slice(&s[..16]);
    b
}

/// The non-AEAD modes. `None` is OpenSSL's silent failure (bad padding, a
/// partial block with padding disabled) that PHP reports as `false`.
fn crypt(aes: &Aes, mode: Mode, iv: &[u8], data: &[u8], enc: bool, pad: bool) -> Option<Vec<u8>> {
    let mut out = Vec::with_capacity(data.len() + 16);
    match mode {
        Mode::Ecb | Mode::Cbc => {
            let mut buf = data.to_vec();
            if enc && pad {
                let n = 16 - buf.len() % 16;
                buf.extend(std::iter::repeat(n as u8).take(n));
            }
            if buf.len() % 16 != 0 || (!enc && pad && buf.is_empty()) {
                return None;
            }
            let mut chain = if iv.len() >= 16 { block(iv) } else { [0u8; 16] };
            for chunk in buf.chunks(16) {
                let mut b = block(chunk);
                if enc {
                    if mode == Mode::Cbc {
                        b.iter_mut().zip(chain).for_each(|(x, c)| *x ^= c);
                    }
                    aes.enc(&mut b);
                    chain = b;
                } else {
                    aes.dec(&mut b);
                    if mode == Mode::Cbc {
                        b.iter_mut().zip(chain).for_each(|(x, c)| *x ^= c);
                    }
                    chain = block(chunk);
                }
                out.extend_from_slice(&b);
            }
            if !enc && pad {
                let n = *out.last()? as usize;
                if n == 0 || n > 16 || out[out.len() - n..].iter().any(|&b| b as usize != n) {
                    return None;
                }
                out.truncate(out.len() - n);
            }
        }
        Mode::Ctr | Mode::Ofb => {
            let mut s = block(iv);
            for chunk in data.chunks(16) {
                let ks = aes.keystream(&s);
                out.extend(chunk.iter().zip(ks).map(|(d, k)| d ^ k));
                if mode == Mode::Ofb {
                    s = ks;
                } else {
                    // OpenSSL's CTR increments the whole 128-bit counter.
                    s = (u128::from_be_bytes(s).wrapping_add(1)).to_be_bytes();
                }
            }
        }
        Mode::Cfb => {
            let mut s = block(iv);
            for chunk in data.chunks(16) {
                let ks = aes.keystream(&s);
                let o: Vec<u8> = chunk.iter().zip(ks).map(|(d, k)| d ^ k).collect();
                if chunk.len() == 16 {
                    s = block(if enc { &o } else { chunk });
                }
                out.extend(o);
            }
        }
        Mode::Cfb8 => {
            let mut s = block(iv);
            for &d in data {
                let o = d ^ aes.keystream(&s)[0];
                s.copy_within(1.., 0);
                s[15] = if enc { o } else { d };
                out.push(o);
            }
        }
        Mode::Cfb1 => {
            let mut s = u128::from_be_bytes(block(iv));
            for &d in data {
                let mut o = 0u8;
                for bit in (0..8).rev() {
                    let ks = aes.keystream(&s.to_be_bytes())[0] >> 7;
                    let ib = (d >> bit) & 1;
                    let ob = ib ^ ks;
                    o |= ob << bit;
                    s = (s << 1) | u128::from(if enc { ob } else { ib });
                }
                out.push(o);
            }
        }
        Mode::Gcm => unreachable!("GCM goes through gcm()"),
    }
    Some(out)
}

/// AES-GCM (NIST SP 800-38D) over any IV length: returns the output and the
/// full 16-byte tag (callers truncate to the requested length).
fn gcm(aes: &Aes, iv: &[u8], aad: &[u8], data: &[u8], enc: bool) -> (Vec<u8>, [u8; 16]) {
    let h = aes.keystream(&[0u8; 16]);
    let lens = |a: usize, b: usize| {
        let mut l = [0u8; 16];
        l[..8].copy_from_slice(&((a as u64) * 8).to_be_bytes());
        l[8..].copy_from_slice(&((b as u64) * 8).to_be_bytes());
        GenericArray::clone_from_slice(&l)
    };
    let j0: [u8; 16] = if iv.len() == 12 {
        let mut j = [0u8; 16];
        j[..12].copy_from_slice(iv);
        j[15] = 1;
        j
    } else {
        let mut g = GHash::new(GenericArray::from_slice(&h));
        g.update_padded(iv);
        g.update(&[lens(0, iv.len())]);
        g.finalize().into()
    };
    let mut ctr = j0;
    let mut out = Vec::with_capacity(data.len());
    for chunk in data.chunks(16) {
        let c = u32::from_be_bytes([ctr[12], ctr[13], ctr[14], ctr[15]]).wrapping_add(1);
        ctr[12..].copy_from_slice(&c.to_be_bytes());
        let ks = aes.keystream(&ctr);
        out.extend(chunk.iter().zip(ks).map(|(d, k)| d ^ k));
    }
    let ct = if enc { &out[..] } else { data };
    let mut g = GHash::new(GenericArray::from_slice(&h));
    g.update_padded(aad);
    g.update_padded(ct);
    g.update(&[lens(aad.len(), ct.len())]);
    let s: [u8; 16] = g.finalize().into();
    let mut tag = aes.keystream(&j0);
    tag.iter_mut().zip(s).for_each(|(t, x)| *t ^= x);
    (out, tag)
}

fn warn(ctx: &mut Ctx, f: &str, msg: &str) {
    ctx.diags.push(Diag::Warning(format!("{f}(): {msg}")));
}

fn str_arg(ctx: &mut Ctx, args: &[Zval], i: usize) -> Vec<u8> {
    args.get(i).map(|v| ctx.to_zstr(v).as_bytes().to_vec()).unwrap_or_default()
}

fn long_arg(ctx: &mut Ctx, args: &[Zval], i: usize, default: i64) -> i64 {
    match args.get(i) {
        Some(v) => convert::to_long_cast(&v.deref_clone(), ctx.diags),
        None => default,
    }
}

fn cipher_arg(ctx: &mut Ctx, args: &[Zval], f: &str) -> Result<Option<Spec>, PhpError> {
    let name = str_arg(ctx, args, 1);
    match lookup(&name) {
        Some(s) => Ok(Some(s)),
        None => {
            warn(ctx, f, "Unknown cipher algorithm");
            Ok(None)
        }
    }
}

/// `php_openssl_cipher_init`'s key step: zero-pad a short passphrase (or fail
/// under OPENSSL_DONT_ZERO_PAD_KEY), use the leading bytes of a long one.
fn key_for(ctx: &mut Ctx, f: &str, spec: Spec, pass: &[u8], options: i64) -> Option<Vec<u8>> {
    let mut key = pass[..pass.len().min(spec.key_len)].to_vec();
    if key.len() < spec.key_len {
        if options & DONT_ZERO_PAD_KEY != 0 {
            warn(ctx, f, "Key length cannot be set for the cipher algorithm");
            return None;
        }
        key.resize(spec.key_len, 0);
    }
    Some(key)
}

/// `php_openssl_validate_iv`.
fn iv_for(ctx: &mut Ctx, f: &str, spec: Spec, iv: &[u8]) -> Option<Vec<u8>> {
    let want = spec.iv_len();
    if iv.len() == want {
        return Some(iv.to_vec());
    }
    if spec.mode == Mode::Gcm {
        if iv.is_empty() {
            warn(ctx, f, "Setting of IV length for AEAD mode failed");
            return None;
        }
        return Some(iv.to_vec());
    }
    let mut out = vec![0u8; want];
    if iv.is_empty() {
        return Some(out);
    }
    if iv.len() < want {
        warn(
            ctx,
            f,
            &format!(
                "IV passed is only {} bytes long, cipher expects an IV of precisely {want} bytes, padding with \\0",
                iv.len()
            ),
        );
        out[..iv.len()].copy_from_slice(iv);
    } else {
        warn(
            ctx,
            f,
            &format!(
                "IV passed is {} bytes long which is longer than the {want} expected by selected cipher, truncating",
                iv.len()
            ),
        );
        out.copy_from_slice(&iv[..want]);
    }
    Some(out)
}

fn spec_of(args: &[Zval], ctx: &mut Ctx, f: &str) -> Result<Option<Spec>, PhpError> {
    let name = str_arg(ctx, args, 0);
    if name.is_empty() {
        return Err(PhpError::ValueError(format!("{f}(): Argument #1 ($cipher_algo) must not be empty")));
    }
    Ok(lookup(&name).or_else(|| {
        warn(ctx, f, "Unknown cipher algorithm");
        None
    }))
}

/// `openssl_cipher_iv_length(string $cipher_algo): int|false`.
pub fn openssl_cipher_iv_length(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    Ok(match spec_of(args, ctx, "openssl_cipher_iv_length")? {
        Some(s) => Zval::Long(s.iv_len() as i64),
        None => Zval::Bool(false),
    })
}

/// `openssl_cipher_key_length(string $cipher_algo): int|false`.
pub fn openssl_cipher_key_length(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    Ok(match spec_of(args, ctx, "openssl_cipher_key_length")? {
        Some(s) => Zval::Long(s.key_len as i64),
        None => Zval::Bool(false),
    })
}

/// The encryption itself; `tag_given` is whether the caller passed `&$tag`.
/// Returns `(result, tag)` where `tag` is what `&$tag` receives.
fn encrypt(args: &[Zval], ctx: &mut Ctx, tag_given: bool) -> Result<(Zval, Zval), PhpError> {
    const F: &str = "openssl_encrypt";
    let fail = Ok((Zval::Bool(false), Zval::Null));
    let data = str_arg(ctx, args, 0);
    let Some(spec) = cipher_arg(ctx, args, F)? else { return fail };
    let pass = str_arg(ctx, args, 2);
    let options = long_arg(ctx, args, 3, 0);
    let iv = str_arg(ctx, args, 4);
    let aad = str_arg(ctx, args, 6);
    let tag_len = long_arg(ctx, args, 7, 16);
    if iv.is_empty() && spec.iv_len() > 0 && spec.mode != Mode::Gcm {
        warn(ctx, F, "Using an empty Initialization Vector (iv) is potentially insecure and not recommended");
    }
    let Some(key) = key_for(ctx, F, spec, &pass, options) else { return fail };
    let Some(iv) = iv_for(ctx, F, spec, &iv) else { return fail };
    let aes = Aes::new(&key);
    let (out, tag) = if spec.mode == Mode::Gcm {
        let (out, full) = gcm(&aes, &iv, &aad, &data, true);
        if !tag_given {
            warn(ctx, F, "A tag should be provided when using AEAD mode");
            return fail;
        }
        if !(1..=16).contains(&tag_len) {
            warn(ctx, F, "Retrieving verification tag failed");
            return fail;
        }
        (out, Zval::Str(PhpStr::new(full[..tag_len as usize].to_vec())))
    } else {
        match crypt(&aes, spec.mode, &iv, &data, true, options & ZERO_PADDING == 0) {
            Some(out) => (out, Zval::Null),
            None => return fail,
        }
    };
    let out = if options & RAW_DATA != 0 {
        Zval::Str(PhpStr::new(out))
    } else {
        crate::encoding::base64_encode(&[Zval::Str(PhpStr::new(out))], ctx)?
    };
    Ok((out, tag))
}

/// `openssl_encrypt(...)` called without `&$tag` (the registry path).
pub fn openssl_encrypt(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    Ok(encrypt(&args[..args.len().min(5)], ctx, false)?.0)
}

/// `openssl_encrypt(...)` with `&$tag`: `[result, tag]` for the VM's out-param
/// arm (`ho_openssl_encrypt_out`).
pub fn openssl_encrypt_tag(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let (r, tag) = encrypt(args, ctx, true)?;
    let mut a = PhpArray::new();
    a.insert(php_types::Key::Int(0), r);
    a.insert(php_types::Key::Int(1), tag);
    Ok(Zval::Array(Rc::new(a)))
}

/// `openssl_decrypt(string $data, string $cipher_algo, string $passphrase,
/// int $options = 0, string $iv = "", ?string $tag = null, string $aad = "")`.
pub fn openssl_decrypt(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    const F: &str = "openssl_decrypt";
    let fail = Ok(Zval::Bool(false));
    let raw = str_arg(ctx, args, 0);
    let Some(spec) = cipher_arg(ctx, args, F)? else { return fail };
    let pass = str_arg(ctx, args, 2);
    let options = long_arg(ctx, args, 3, 0);
    let iv = str_arg(ctx, args, 4);
    let tag = match args.get(5).map(|v| v.deref_clone()) {
        None | Some(Zval::Null) => Vec::new(),
        Some(v) => ctx.to_zstr(&v).as_bytes().to_vec(),
    };
    let aad = str_arg(ctx, args, 6);
    let data = if options & RAW_DATA != 0 {
        raw
    } else {
        match crate::encoding::base64_decode(&[Zval::Str(PhpStr::new(raw))], ctx)? {
            Zval::Str(s) => s.as_bytes().to_vec(),
            _ => {
                warn(ctx, F, "Failed to base64 decode the input");
                return fail;
            }
        }
    };
    if !tag.is_empty() {
        if spec.mode != Mode::Gcm {
            warn(ctx, F, "The tag cannot be used because the cipher algorithm does not support AEAD");
        } else if tag.len() > 16 {
            warn(ctx, F, "Setting tag for AEAD cipher decryption failed");
            return fail;
        }
    }
    let Some(key) = key_for(ctx, F, spec, &pass, options) else { return fail };
    let Some(iv) = iv_for(ctx, F, spec, &iv) else { return fail };
    let aes = Aes::new(&key);
    if spec.mode == Mode::Gcm {
        let (out, full) = gcm(&aes, &iv, &aad, &data, false);
        if tag.is_empty() || full[..tag.len()] != tag[..] {
            return fail;
        }
        return Ok(Zval::Str(PhpStr::new(out)));
    }
    Ok(match crypt(&aes, spec.mode, &iv, &data, false, options & ZERO_PADDING == 0) {
        Some(out) => Zval::Str(PhpStr::new(out)),
        None => Zval::Bool(false),
    })
}
