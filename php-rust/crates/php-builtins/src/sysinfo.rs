//! Small process/system lookups: `strcoll` (C locale), `lcg_value`,
//! `get_resource_id`, the netdb file lookups (`getprotobyname`,
//! `getservbyname`, … read from /etc/protocols and /etc/services like glibc's
//! `files` backend), `stream_get_transports` and the hidden `__script_info`
//! behind the prelude's `getmyuid`/`getmygid`/`getmyinode`/`getlastmod`/
//! `get_current_user`.

use php_runtime::Ctx;
use php_types::{Diag, PhpArray, PhpError, PhpStr, Zval};

fn str_param(args: &[Zval], i: usize, f: &str, p: &str, n: usize, ctx: &mut Ctx) -> Result<Vec<u8>, PhpError> {
    match args.get(i) {
        Some(v @ (Zval::Array(_) | Zval::Object(_) | Zval::Resource(_))) => Err(PhpError::TypeError(format!(
            "{f}(): Argument #{} (${p}) must be of type string, {} given",
            i + 1,
            v.type_name_for_error()
        ))),
        Some(v) => Ok(ctx.to_zstr(v).as_bytes().to_vec()),
        None => Err(PhpError::ArgumentCountError(format!("{f}() expects exactly {n} arguments, {} given", args.len()))),
    }
}

fn int_param(args: &[Zval], i: usize, f: &str, p: &str, n: usize) -> Result<i64, PhpError> {
    match args.get(i) {
        Some(Zval::Long(v)) => Ok(*v),
        Some(Zval::Double(d)) if d.fract() == 0.0 && d.is_finite() => Ok(*d as i64),
        Some(Zval::Bool(b)) => Ok(*b as i64),
        Some(Zval::Str(s)) if std::str::from_utf8(s.as_bytes()).ok().and_then(|t| t.trim().parse::<i64>().ok()).is_some() => {
            Ok(std::str::from_utf8(s.as_bytes()).unwrap().trim().parse().unwrap())
        }
        Some(v) => Err(PhpError::TypeError(format!(
            "{f}(): Argument #{} (${p}) must be of type int, {} given",
            i + 1,
            v.type_name_for_error()
        ))),
        None => Err(PhpError::ArgumentCountError(format!("{f}() expects exactly {n} arguments, {} given", args.len()))),
    }
}

/// `strcoll()` under the C locale: glibc's `strcmp` — the difference of the
/// first differing bytes (a NUL terminates the comparison, as in C).
pub fn strcoll(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let a = str_param(args, 0, "strcoll", "string1", 2, ctx)?;
    let b = str_param(args, 1, "strcoll", "string2", 2, ctx)?;
    let (a, b) = (a.split(|&c| c == 0).next().unwrap_or(&[]), b.split(|&c| c == 0).next().unwrap_or(&[]));
    for i in 0.. {
        let (x, y) = (*a.get(i).unwrap_or(&0) as i64, *b.get(i).unwrap_or(&0) as i64);
        if x != y || x == 0 {
            return Ok(Zval::Long(x - y));
        }
    }
    unreachable!()
}

/// `lcg_value()`: a float in (0, 1); deprecated since 8.4.
pub fn lcg_value(_args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    ctx.diags.push(Diag::Deprecated(
        "Function lcg_value() is deprecated since 8.4, use \\Random\\Randomizer::getFloat() instead".to_string(),
    ));
    let mut b = [0u8; 8];
    let _ = getrandom::getrandom(&mut b);
    let bits = u64::from_le_bytes(b) >> 11; // 53 random bits
    Ok(Zval::Double((bits.max(1)) as f64 / (1u64 << 53) as f64))
}

/// `get_resource_id($resource)`: the resource's handle number (also for a
/// closed one).
pub fn get_resource_id(args: &[Zval], _ctx: &mut Ctx) -> Result<Zval, PhpError> {
    match args.first() {
        Some(Zval::Resource(r)) => Ok(Zval::Long(r.borrow().id as i64)),
        Some(v) => Err(PhpError::TypeError(format!(
            "get_resource_id(): Argument #1 ($resource) must be of type resource, {} given",
            v.type_name_for_error()
        ))),
        None => Err(PhpError::ArgumentCountError("get_resource_id() expects exactly 1 argument, 0 given".into())),
    }
}

/// The entries of a netdb file: (official name, field 2, aliases).
fn netdb(path: &str) -> Vec<(Vec<u8>, Vec<u8>, Vec<Vec<u8>>)> {
    let data = std::fs::read(path).unwrap_or_default();
    data.split(|&c| c == b'\n')
        .filter_map(|line| {
            let line = line.split(|&c| c == b'#').next().unwrap_or(&[]);
            let mut it = line.split(|c| c.is_ascii_whitespace()).filter(|w| !w.is_empty());
            let name = it.next()?.to_vec();
            let second = it.next()?.to_vec();
            Some((name, second, it.map(|w| w.to_vec()).collect()))
        })
        .collect()
}

fn named(e: &(Vec<u8>, Vec<u8>, Vec<Vec<u8>>), n: &[u8]) -> bool {
    e.0 == n || e.2.iter().any(|a| a == n)
}

pub fn getprotobyname(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let n = str_param(args, 0, "getprotobyname", "protocol", 1, ctx)?;
    Ok(netdb("/etc/protocols")
        .iter()
        .find(|e| named(e, &n))
        .and_then(|e| std::str::from_utf8(&e.1).ok()?.parse::<i64>().ok())
        .map_or(Zval::Bool(false), Zval::Long))
}

pub fn getprotobynumber(args: &[Zval], _ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let n = int_param(args, 0, "getprotobynumber", "protocol", 1)?.to_string().into_bytes();
    Ok(netdb("/etc/protocols")
        .into_iter()
        .find(|e| e.1 == n)
        .map_or(Zval::Bool(false), |e| Zval::Str(PhpStr::new(e.0))))
}

/// `/etc/services` "port/proto" field split.
fn port_proto(f: &[u8]) -> Option<(i64, &[u8])> {
    let slash = f.iter().position(|&c| c == b'/')?;
    Some((std::str::from_utf8(&f[..slash]).ok()?.parse().ok()?, &f[slash + 1..]))
}

pub fn getservbyname(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let n = str_param(args, 0, "getservbyname", "service", 2, ctx)?;
    let p = str_param(args, 1, "getservbyname", "protocol", 2, ctx)?;
    Ok(netdb("/etc/services")
        .iter()
        .filter(|e| named(e, &n))
        .find_map(|e| port_proto(&e.1).filter(|(_, pr)| *pr == p.as_slice()).map(|(port, _)| port))
        .map_or(Zval::Bool(false), Zval::Long))
}

pub fn getservbyport(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let port = int_param(args, 0, "getservbyport", "port", 2)?;
    let p = str_param(args, 1, "getservbyport", "protocol", 2, ctx)?;
    Ok(netdb("/etc/services")
        .into_iter()
        .find(|e| port_proto(&e.1).is_some_and(|(n, pr)| n == port && pr == p.as_slice()))
        .map_or(Zval::Bool(false), |e| Zval::Str(PhpStr::new(e.0))))
}

/// `stream_get_transports()`: the socket transports PHP registers with
/// OpenSSL built in.
pub fn stream_get_transports(_args: &[Zval], _ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let mut a = PhpArray::new();
    for t in ["tcp", "udp", "unix", "udg", "ssl", "tls", "tlsv1.0", "tlsv1.1", "tlsv1.2", "tlsv1.3"] {
        let _ = a.append(Zval::Str(PhpStr::from_str(t)));
    }
    Ok(Zval::Array(std::rc::Rc::new(a)))
}

/// The process's real uid/gid from /proc/self/status (no FFI needed).
fn proc_ids() -> (i64, i64) {
    let s = std::fs::read_to_string("/proc/self/status").unwrap_or_default();
    let field = |k: &str| {
        s.lines()
            .find_map(|l| l.strip_prefix(k))
            .and_then(|r| r.split_whitespace().next()?.parse().ok())
            .unwrap_or(0)
    };
    (field("Uid:"), field("Gid:"))
}

/// The login name of `uid` from /etc/passwd.
fn user_name(uid: i64) -> Vec<u8> {
    let data = std::fs::read("/etc/passwd").unwrap_or_default();
    data.split(|&c| c == b'\n')
        .find_map(|l| {
            let mut f = l.split(|&c| c == b':');
            let name = f.next()?;
            (std::str::from_utf8(f.nth(1)?).ok()?.parse::<i64>().ok()? == uid).then(|| name.to_vec())
        })
        .unwrap_or_default()
}

/// Hidden `__script_info($path)`: `[uid, gid, inode|false, mtime|false, owner]`
/// of the main script, Zend's `php_statpage` (no script → the process ids,
/// no inode/mtime, an empty owner).
pub fn script_info(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    use std::os::unix::fs::MetadataExt;
    let path = args.first().map(|v| ctx.to_zstr(v).as_bytes().to_vec()).unwrap_or_default();
    let meta = (!path.is_empty())
        .then(|| std::fs::metadata(<std::ffi::OsStr as std::os::unix::ffi::OsStrExt>::from_bytes(&path)).ok())
        .flatten();
    let mut a = PhpArray::new();
    let vals = match meta {
        Some(m) => [
            Zval::Long(m.uid() as i64),
            Zval::Long(m.gid() as i64),
            Zval::Long(m.ino() as i64),
            Zval::Long(m.mtime()),
            Zval::Str(PhpStr::new(user_name(m.uid() as i64))),
        ],
        None => {
            let (u, g) = proc_ids();
            [Zval::Long(u), Zval::Long(g), Zval::Bool(false), Zval::Bool(false), Zval::Str(PhpStr::new(Vec::new()))]
        }
    };
    for v in vals {
        let _ = a.append(v);
    }
    Ok(Zval::Array(std::rc::Rc::new(a)))
}
