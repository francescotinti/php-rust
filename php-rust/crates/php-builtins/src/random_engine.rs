//! `Random\Engine\*` state machines and the unsigned arithmetic `Random\Randomizer` needs (S-195 p.79).
//!
//! The classes live in the prelude (`lower/prelude_random.php`); an engine keeps its state as an opaque byte string
//! in a private property, and these `__rng_*` primitives are pure functions over it — so `clone` and comparison
//! are the object's own. Faithful to ext/random (engine_*.c, random.c, gammasection.c): a seeded sequence matches
//! PHP byte for byte.

use std::rc::Rc;

use php_runtime::Ctx;
use php_types::{Key, PhpArray, PhpError, PhpStr, Zval};

const N: usize = 624;
const M: usize = 397;

/// MT19937 (`engine_mt19937.c`); `php` selects the legacy MT_RAND_PHP twist.
pub(crate) struct Mt {
    pub state: [u32; N],
    pub count: usize,
    pub php: bool,
}

impl Mt {
    pub(crate) fn seeded(seed: u32, php: bool) -> Mt {
        let mut state = [0u32; N];
        state[0] = seed;
        for i in 1..N {
            let prev = state[i - 1];
            state[i] = 1812433253u32.wrapping_mul(prev ^ (prev >> 30)).wrapping_add(i as u32);
        }
        let mut m = Mt { state, count: N, php };
        m.reload();
        m
    }

    fn reload(&mut self) {
        for i in 0..N {
            let (u, v) = (self.state[i], self.state[(i + 1) % N]);
            let lo = if self.php { u } else { v };
            let mix = (u & 0x8000_0000) | (v & 0x7fff_ffff);
            self.state[i] = self.state[(i + M) % N] ^ (mix >> 1) ^ (if lo & 1 != 0 { 0x9908_b0df } else { 0 });
        }
        self.count = 0;
    }

    pub(crate) fn next(&mut self) -> u32 {
        if self.count >= N {
            self.reload();
        }
        let mut y = self.state[self.count];
        self.count += 1;
        y ^= y >> 11;
        y ^= (y << 7) & 0x9d2c_5680;
        y ^= (y << 15) & 0xefc6_0000;
        y ^ (y >> 18)
    }

    fn to_bytes(&self) -> Vec<u8> {
        let mut b = Vec::with_capacity(N * 4 + 3);
        for w in &self.state {
            b.extend_from_slice(&w.to_le_bytes());
        }
        b.extend_from_slice(&(self.count as u16).to_le_bytes());
        b.push(self.php as u8);
        b
    }

    fn from_bytes(b: &[u8]) -> Option<Mt> {
        if b.len() != N * 4 + 3 {
            return None;
        }
        let mut state = [0u32; N];
        for (i, w) in state.iter_mut().enumerate() {
            *w = u32::from_le_bytes(b[i * 4..i * 4 + 4].try_into().ok()?);
        }
        Some(Mt { state, count: u16::from_le_bytes([b[N * 4], b[N * 4 + 1]]) as usize, php: b[N * 4 + 2] != 0 })
    }
}

const PCG_MULT: u128 = ((2549297995355413924u128) << 64) | 4865540595714422341u128;
const PCG_INC: u128 = ((6364136223846793005u128) << 64) | 1442695040888963407u128;

fn pcg_step(s: u128) -> u128 {
    s.wrapping_mul(PCG_MULT).wrapping_add(PCG_INC)
}

fn pcg_seed(seed: u128) -> u128 {
    pcg_step(pcg_step(0).wrapping_add(seed))
}

fn pcg_out(s: u128) -> u64 {
    (((s >> 64) as u64) ^ (s as u64)).rotate_right((s >> 122) as u32)
}

fn pcg_advance(s: u128, mut advance: u64) -> u128 {
    let (mut cur_mult, mut cur_plus, mut acc_mult, mut acc_plus) = (PCG_MULT, PCG_INC, 1u128, 0u128);
    while advance > 0 {
        if advance & 1 != 0 {
            acc_mult = acc_mult.wrapping_mul(cur_mult);
            acc_plus = acc_plus.wrapping_mul(cur_mult).wrapping_add(cur_plus);
        }
        cur_plus = cur_mult.wrapping_add(1).wrapping_mul(cur_plus);
        cur_mult = cur_mult.wrapping_mul(cur_mult);
        advance /= 2;
    }
    acc_mult.wrapping_mul(s).wrapping_add(acc_plus)
}

fn splitmix64(seed: &mut u64) -> u64 {
    *seed = seed.wrapping_add(0x9e37_79b9_7f4a_7c15);
    let mut r = *seed;
    r = (r ^ (r >> 30)).wrapping_mul(0xbf58_476d_1ce4_e5b9);
    r = (r ^ (r >> 27)).wrapping_mul(0x94d0_49bb_1331_11eb);
    r ^ (r >> 31)
}

fn xo_next(s: &mut [u64; 4]) -> u64 {
    let r = s[1].wrapping_mul(5).rotate_left(7).wrapping_mul(9);
    let t = s[1] << 17;
    s[2] ^= s[0];
    s[3] ^= s[1];
    s[1] ^= s[2];
    s[0] ^= s[3];
    s[2] ^= t;
    s[3] = s[3].rotate_left(45);
    r
}

fn xo_jump(s: &mut [u64; 4], jmp: &[u64; 4]) {
    let mut acc = [0u64; 4];
    for j in jmp {
        for b in 0..64 {
            if j & (1u64 << b) != 0 {
                for k in 0..4 {
                    acc[k] ^= s[k];
                }
            }
            xo_next(s);
        }
    }
    *s = acc;
}

fn words(b: &[u8]) -> Vec<u64> {
    b.chunks_exact(8).map(|c| u64::from_le_bytes(c.try_into().unwrap())).collect()
}

fn unwords(w: &[u64]) -> Vec<u8> {
    w.iter().flat_map(|w| w.to_le_bytes()).collect()
}

fn os_random(n: usize) -> Vec<u8> {
    let mut b = vec![0u8; n];
    let _ = getrandom::getrandom(&mut b);
    b
}

fn long(args: &[Zval], i: usize) -> i64 {
    match args.get(i) {
        Some(Zval::Long(n)) => *n,
        Some(Zval::Bool(b)) => *b as i64,
        Some(Zval::Double(d)) => *d as i64,
        _ => 0,
    }
}

fn bytes(args: &[Zval], i: usize) -> &[u8] {
    match args.get(i) {
        Some(Zval::Str(s)) => s.as_bytes(),
        _ => &[],
    }
}

fn zstr(b: Vec<u8>) -> Zval {
    Zval::Str(PhpStr::new(b))
}

fn list(items: Vec<Zval>) -> Zval {
    let mut out = PhpArray::new();
    for (i, v) in items.into_iter().enumerate() {
        out.insert(Key::Int(i as i64), v);
    }
    Zval::Array(Rc::new(out))
}

/// `__rng_seed(int $kind, int|string|null $seed, int $mode = 0): string` — a fresh state (0 Mt19937, 1 PCG, 2 Xoshiro).
/// The caller has validated the seed's shape.
pub fn rng_seed(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let seed = args.get(1).unwrap_or(&Zval::Null);
    Ok(zstr(match long(args, 0) {
        0 => {
            let php = long(args, 2) == 1;
            if php {
                ctx.diags.push(php_types::Diag::Deprecated("The MT_RAND_PHP variant of Mt19937 is deprecated".to_string()));
            }
            let s = match seed {
                Zval::Null => u32::from_le_bytes(os_random(4).try_into().unwrap()),
                _ => long(args, 1) as u32,
            };
            Mt::seeded(s, php).to_bytes()
        }
        1 => {
            let s = match seed {
                Zval::Str(b) => {
                    let w = words(b.as_bytes());
                    ((w[0] as u128) << 64) | w[1] as u128
                }
                Zval::Null => u128::from_le_bytes(os_random(16).try_into().unwrap()),
                _ => long(args, 1) as u64 as u128,
            };
            pcg_seed(s).to_le_bytes().to_vec()
        }
        _ => match seed {
            Zval::Str(b) => b.as_bytes().to_vec(),
            Zval::Null => loop {
                let b = os_random(32);
                if b.iter().any(|x| *x != 0) {
                    break b;
                }
            },
            _ => {
                let mut s = long(args, 1) as u64;
                unwords(&[splitmix64(&mut s), splitmix64(&mut s), splitmix64(&mut s), splitmix64(&mut s)])
            }
        },
    }))
}

/// `__rng_next(int $kind, string $state): array` — `[new state, generated bytes]`.
pub fn rng_next(args: &[Zval], _ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let st = bytes(args, 1);
    let bad = || PhpError::Error("Random engine state is corrupt".to_string());
    Ok(match long(args, 0) {
        0 => {
            let mut m = Mt::from_bytes(st).ok_or_else(bad)?;
            let v = m.next();
            list(vec![zstr(m.to_bytes()), zstr(v.to_le_bytes().to_vec())])
        }
        1 => {
            let s = pcg_step(u128::from_le_bytes(st.try_into().map_err(|_| bad())?));
            list(vec![zstr(s.to_le_bytes().to_vec()), zstr(pcg_out(s).to_le_bytes().to_vec())])
        }
        _ => {
            let mut s: [u64; 4] = words(st).try_into().map_err(|_| bad())?;
            let v = xo_next(&mut s);
            list(vec![zstr(unwords(&s)), zstr(v.to_le_bytes().to_vec())])
        }
    })
}

/// `__rng_jump(int $kind, string $state, int $arg): string` — PCG `jump($advance)`; Xoshiro `jump()` (0) / `jumpLong()` (1).
pub fn rng_jump(args: &[Zval], _ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let st = bytes(args, 1);
    let bad = || PhpError::Error("Random engine state is corrupt".to_string());
    Ok(zstr(match long(args, 0) {
        1 => pcg_advance(u128::from_le_bytes(st.try_into().map_err(|_| bad())?), long(args, 2) as u64).to_le_bytes().to_vec(),
        _ => {
            let mut s: [u64; 4] = words(st).try_into().map_err(|_| bad())?;
            if long(args, 2) == 0 {
                xo_jump(&mut s, &[0x180ec6d33cfd0aba, 0xd5a61266f0c9392c, 0xa9582618e03fc9aa, 0x39abdc4529b1661c]);
            } else {
                xo_jump(&mut s, &[0x76e15d3efefdcbbf, 0xc5004e441c522fb3, 0x77710069854ee241, 0x39109bb02acbe635]);
            }
            unwords(&s)
        }
    }))
}

fn hex(b: &[u8]) -> Zval {
    zstr(b.iter().flat_map(|x| [b"0123456789abcdef"[(x >> 4) as usize], b"0123456789abcdef"[(x & 15) as usize]]).collect())
}

fn unhex(v: Option<&Zval>, n: usize) -> Option<Vec<u8>> {
    let Some(Zval::Str(s)) = v else { return None };
    let s = s.as_bytes();
    if s.len() != n * 2 {
        return None;
    }
    let d = |c: u8| (c as char).to_digit(16).map(|d| d as u8);
    s.chunks_exact(2).map(|p| Some((d(p[0])? << 4) | d(p[1])?)).collect()
}

/// `__rng_export(int $kind, string $state): array` — the `__serialize` / `__debugInfo` form of a state.
pub fn rng_export(args: &[Zval], _ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let st = bytes(args, 1);
    Ok(match long(args, 0) {
        0 => {
            let mut v: Vec<Zval> = st[..N * 4].chunks_exact(4).map(hex).collect();
            v.push(Zval::Long(u16::from_le_bytes([st[N * 4], st[N * 4 + 1]]) as i64));
            v.push(Zval::Long(st[N * 4 + 2] as i64));
            list(v)
        }
        1 => list(vec![hex(&st[8..16]), hex(&st[..8])]),
        _ => list(st.chunks_exact(8).map(hex).collect()),
    })
}

/// `__rng_import(int $kind, array $data): string|false` — the inverse, `false` on anything malformed.
pub fn rng_import(args: &[Zval], _ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let Some(Zval::Array(a)) = args.get(1) else { return Ok(Zval::Bool(false)) };
    let at = |i: usize| a.get(&Key::Int(i as i64));
    let done = |b: Option<Vec<u8>>| Ok(b.map(zstr).unwrap_or(Zval::Bool(false)));
    match long(args, 0) {
        0 => done((|| {
            if a.len() != N + 2 {
                return None;
            }
            let mut b = Vec::with_capacity(N * 4 + 3);
            for i in 0..N {
                b.extend(unhex(at(i), 4)?);
            }
            let (Some(Zval::Long(count)), Some(Zval::Long(mode))) = (at(N), at(N + 1)) else { return None };
            if !(0..=N as i64).contains(count) || !(0..=1).contains(mode) {
                return None;
            }
            b.extend_from_slice(&(*count as u16).to_le_bytes());
            b.push(*mode as u8);
            Some(b)
        })()),
        1 => done((|| {
            if a.len() != 2 {
                return None;
            }
            let (hi, mut lo) = (unhex(at(0), 8)?, unhex(at(1), 8)?);
            lo.extend(hi);
            Some(lo)
        })()),
        _ => done((|| {
            if a.len() != 4 {
                return None;
            }
            let mut b = Vec::with_capacity(32);
            for i in 0..4 {
                b.extend(unhex(at(i), 8)?);
            }
            b.iter().any(|x| *x != 0).then_some(b)
        })()),
    }
}

/// `php_random_range32` / `range64` minus the draw: `result` reduced into `[0, umax]`, `None` when it must be redrawn.
pub(crate) fn reduce(wide: bool, umax: u64, result: u64) -> Option<u64> {
    let (full, result) = if wide { (u64::MAX, result) } else { (u32::MAX as u64, result & 0xffff_ffff) };
    if umax == full {
        return Some(result);
    }
    let n = umax + 1;
    if n & (n - 1) == 0 {
        return Some(result & (n - 1));
    }
    let limit = full - (full % n) - 1;
    (result <= limit).then(|| result % n)
}

/// `__rng_reduce(int $bytes, int $umax, int $result): ?int` (4 or 8 bytes drawn; ints are bit patterns).
pub fn rng_reduce(args: &[Zval], _ctx: &mut Ctx) -> Result<Zval, PhpError> {
    Ok(match reduce(long(args, 0) == 8, long(args, 1) as u64, long(args, 2) as u64) {
        Some(v) => Zval::Long(v as i64),
        None => Zval::Null,
    })
}

/// `__rng_wrap(int $a, int $b, int $op): int` — wrapping `$a + $b` (0) / `$a - $b` (1): PHP's own would go float.
pub fn rng_wrap(args: &[Zval], _ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let (a, b) = (long(args, 0), long(args, 1));
    Ok(Zval::Long(if long(args, 2) == 0 { a.wrapping_add(b) } else { a.wrapping_sub(b) }))
}

/// `RAND_RANGE_BADSCALING` (MT_RAND_PHP): `r` is a 31-bit draw.
pub(crate) fn badscale(min: i64, max: i64, r: u64) -> i64 {
    let offset = ((max as f64 - min as f64 + 1.0) * (r as f64 / 2147483648.0)) as u64;
    offset.wrapping_add(min as u64) as i64
}

/// `__rng_badscale(int $min, int $max, int $r): int`.
pub fn rng_badscale(args: &[Zval], _ctx: &mut Ctx) -> Result<Zval, PhpError> {
    Ok(Zval::Long(badscale(long(args, 0), long(args, 1), long(args, 2) as u64)))
}

fn dbl(args: &[Zval], i: usize) -> f64 {
    match args.get(i) {
        Some(Zval::Double(d)) => *d,
        Some(Zval::Long(n)) => *n as f64,
        _ => 0.0,
    }
}

fn next_after(x: f64, up: bool) -> f64 {
    if x == 0.0 {
        return if up { f64::from_bits(1) } else { -f64::from_bits(1) };
    }
    let b = x.to_bits();
    f64::from_bits(if (x > 0.0) == up { b + 1 } else { b - 1 })
}

fn gamma_max(x: f64, y: f64) -> f64 {
    if x.abs() > y.abs() { next_after(x, true) - x } else { y - next_after(y, false) }
}

fn ceilint(a: f64, b: f64, g: f64) -> u64 {
    let s = b / g - a / g;
    let e = if a.abs() <= b.abs() { -a / g - (s - b / g) } else { b / g - (s + a / g) };
    let si = s.ceil();
    if s != si { si as u64 } else { (si as u64).wrapping_add((e > 0.0) as u64) }
}

/// `__rng_gamma_max(float $min, float $max, int $boundary): ?int` — the γ-section draw bound for `getFloat`
/// (boundary 0 ClosedOpen, 1 ClosedClosed, 2 OpenClosed, 3 OpenOpen); `null` where gammasection.c returns NAN.
pub fn rng_gamma_max(args: &[Zval], _ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let (min, max) = (dbl(args, 0), dbl(args, 1));
    let hi = ceilint(min, max, gamma_max(min, max));
    let umax = match long(args, 2) {
        1 => Some(hi),
        3 => (hi >= 2).then(|| hi - 2),
        _ => (hi >= 1).then(|| hi - 1),
    };
    Ok(umax.map(|u| Zval::Long(u as i64)).unwrap_or(Zval::Null))
}

/// `__rng_gamma(float $min, float $max, int $boundary, int $draw): float` — the float for a draw in `[0, bound]`.
pub fn rng_gamma(args: &[Zval], _ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let (min, max, r) = (dbl(args, 0), dbl(args, 1), long(args, 3) as u64);
    let g = gamma_max(min, max);
    let hi = ceilint(min, max, g);
    let from_max = |k: u64| 4.0 * (max * 0.25 - (k >> 2) as f64 * g) - (k & 3) as f64 * g;
    let from_min = |k: u64| 4.0 * (min * 0.25 + (k >> 2) as f64 * g) + (k & 3) as f64 * g;
    let low = min.abs() <= max.abs();
    Ok(Zval::Double(match long(args, 2) {
        0 => {
            let k = r.wrapping_add(1);
            if !low { from_min(k - 1) } else if k == hi { min } else { from_max(k) }
        }
        1 => match (low, r == hi) {
            (true, true) => min,
            (true, false) => from_max(r),
            (false, true) => max,
            (false, false) => from_min(r),
        },
        2 => {
            if low { from_max(r) } else if r == hi.wrapping_sub(1) { max } else { from_min(r + 1) }
        }
        _ => {
            let k = r.wrapping_add(1);
            if low { from_max(k) } else { from_min(k) }
        }
    }))
}
