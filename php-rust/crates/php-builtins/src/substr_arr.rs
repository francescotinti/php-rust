//! `substr_replace()`'s array forms (ext/standard/string.c `PHP_FUNCTION(substr_replace)`):
//! an array `$string` is spliced element by element, with array `$replace` /
//! `$offset` / `$length` consumed in parallel (exhausted → `""` / `0` / the
//! element's length); a string `$string` takes the first `$replace` element and
//! rejects array offsets/lengths with a TypeError.

use std::rc::Rc;

use php_runtime::Ctx;
use php_types::{convert, PhpArray, PhpError, PhpStr, Zval};

/// Splice `repl` over `s[offset .. offset+len]` with Zend's clamping
/// (negative offset/length count from the end; `None` = to the end).
fn splice(s: &[u8], repl: &[u8], offset: i64, len: Option<i64>) -> Vec<u8> {
    let n = s.len() as i64;
    let start = if offset < 0 { (n + offset).max(0) } else { offset.min(n) };
    let end = match len {
        None => n,
        Some(l) if l < 0 => (n + l).max(start),
        Some(l) => (start + l).min(n),
    };
    let (start, end) = (start as usize, end.max(start) as usize);
    let mut out = Vec::with_capacity(s.len() + repl.len());
    out.extend_from_slice(&s[..start]);
    out.extend_from_slice(repl);
    out.extend_from_slice(&s[end..]);
    out
}

fn bytes(v: &Zval, ctx: &mut Ctx) -> Vec<u8> {
    convert::to_zstr_cast(&v.deref_clone(), ctx.diags).as_bytes().to_vec()
}

/// `Some(result)` when an argument is an array (the forms the scalar path in
/// `string::substr_replace` doesn't cover), `None` otherwise.
pub(crate) fn dispatch(args: &[Zval], ctx: &mut Ctx) -> Result<Option<Zval>, PhpError> {
    let arr = |i: usize| match args.get(i).map(|v| v.deref_clone()) {
        Some(Zval::Array(a)) => Some(a),
        _ => None,
    };
    let (subject, repl, offs, lens) = (arr(0), arr(1), arr(2), arr(3));
    if subject.is_none() && repl.is_none() && offs.is_none() && lens.is_none() {
        return Ok(None);
    }
    let Some(subject) = subject else {
        for (i, name, a) in [(3, "offset", &offs), (4, "length", &lens)] {
            if a.is_some() {
                return Err(PhpError::TypeError(format!(
                    "substr_replace(): Argument #{i} (${name}) cannot be an array when working on a single string"
                )));
            }
        }
        let s = bytes(&args[0], ctx);
        let r = match repl.as_ref().and_then(|r| r.iter().next().map(|(_, v)| v.clone())) {
            Some(v) => bytes(&v, ctx),
            None => Vec::new(),
        };
        let off = args.get(2).map_or(0, |v| convert::to_long_cast(v, ctx.diags));
        let len = match args.get(3) {
            None | Some(Zval::Null) => None,
            Some(v) => Some(convert::to_long_cast(v, ctx.diags)),
        };
        return Ok(Some(Zval::Str(PhpStr::new(splice(&s, &r, off, len)))));
    };
    let scalar_repl = match repl {
        Some(_) => Vec::new(),
        None => args.get(1).map_or(Vec::new(), |v| bytes(v, ctx)),
    };
    let scalar_off = args.get(2).filter(|_| offs.is_none()).map_or(0, |v| convert::to_long_cast(v, ctx.diags));
    let scalar_len = match args.get(3) {
        Some(v) if lens.is_none() && !matches!(v, Zval::Null) => Some(convert::to_long_cast(v, ctx.diags)),
        _ => None,
    };
    let (mut ri, mut oi, mut li) = (
        repl.as_ref().map(|a| a.iter()),
        offs.as_ref().map(|a| a.iter()),
        lens.as_ref().map(|a| a.iter()),
    );
    let mut out = PhpArray::new();
    for (k, v) in subject.iter() {
        let s = bytes(v, ctx);
        let off = match oi.as_mut() {
            Some(it) => it.next().map_or(0, |(_, v)| convert::to_long_cast(&v.deref_clone(), ctx.diags)),
            None => scalar_off,
        };
        let len = match li.as_mut() {
            Some(it) => Some(it.next().map_or(s.len() as i64, |(_, v)| convert::to_long_cast(&v.deref_clone(), ctx.diags))),
            None => scalar_len,
        };
        let r = match ri.as_mut() {
            Some(it) => match it.next() {
                Some((_, v)) => bytes(v, ctx),
                None => Vec::new(),
            },
            None => scalar_repl.clone(),
        };
        out.insert(k.clone(), Zval::Str(PhpStr::new(splice(&s, &r, off, len))));
    }
    Ok(Some(Zval::Array(Rc::new(out))))
}
