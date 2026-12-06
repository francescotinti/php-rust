//! The `array` form of `mb_convert_encoding()` (`array|string $string`), kept
//! apart from `mbstring.rs` (line cap). PHP walks the array recursively:
//! string values and string keys are transcoded, every other value is kept.
//! Symfony Console's `splitStringByWidth` returns `mb_convert_encoding($lines, …)`.

use php_runtime::Ctx;
use php_types::{Key, PhpArray, PhpError, Zval};
use std::rc::Rc;

type Convert = fn(&[Zval], &mut Ctx) -> Result<Zval, PhpError>;

pub(crate) fn convert_array(
    arr: &PhpArray,
    args: &[Zval],
    ctx: &mut Ctx,
    convert: Convert,
) -> Result<Zval, PhpError> {
    // Same arguments as the outer call, with `$string` replaced by `v`.
    let mut conv = |v: Zval, ctx: &mut Ctx| {
        let mut a = args.to_vec();
        a[0] = v;
        convert(&a, ctx)
    };
    let mut out = PhpArray::new();
    for (k, v) in arr.iter() {
        let key = match k {
            Key::Str(ref ks) => match conv(Zval::Str(ks.clone()), ctx)? {
                Zval::Str(c) => Key::Str(c),
                _ => k.clone(),
            },
            _ => k.clone(),
        };
        let v = v.deref_clone();
        let val = if matches!(v, Zval::Str(_) | Zval::Array(_)) { conv(v, ctx)? } else { v };
        out.insert(key, val);
    }
    Ok(Zval::Array(Rc::new(out)))
}
