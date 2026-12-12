//! `round()` with its rounding modes: a port of `_php_math_round` / `php_round_helper` (ext/standard/math.c),
//! pre-rounding correction included, so the result is PHP's bit for bit.
//! Generato con assistenza AI (Claude Fable 5.2).
use php_types::Zval;

const HALF_UP: i64 = 1;
const HALF_DOWN: i64 = 2;
const HALF_EVEN: i64 = 3;
const HALF_ODD: i64 = 4;
const CEILING: i64 = 5;
const FLOOR: i64 = 6;
const TOWARD_ZERO: i64 = 7;
const AWAY_FROM_ZERO: i64 = 8;

/// The `$mode` argument: a `PHP_ROUND_*` integer or a `RoundingMode` case. `Ok(None)` = not a valid mode,
/// `Err(type)` = not even an `int|RoundingMode`.
pub(crate) fn mode_from_arg(v: Option<&Zval>) -> Result<Option<i64>, String> {
    let n = match v {
        None => HALF_UP,
        Some(Zval::Long(n)) => *n,
        Some(Zval::Bool(b)) => *b as i64,
        Some(Zval::Null) => 0,
        Some(Zval::Double(d)) => *d as i64,
        Some(other) => return enum_mode(v).map(Some).ok_or_else(|| other.type_name_for_error()),
    };
    Ok((HALF_UP..=AWAY_FROM_ZERO).contains(&n).then_some(n))
}

fn enum_mode(v: Option<&Zval>) -> Option<i64> {
    match v {
        Some(Zval::Object(o)) => match o.borrow().props.get(b"name".as_slice()) {
            Some(Zval::Str(s)) => Some(match s.as_bytes() {
                b"HalfAwayFromZero" => HALF_UP,
                b"HalfTowardsZero" => HALF_DOWN,
                b"HalfEven" => HALF_EVEN,
                b"HalfOdd" => HALF_ODD,
                b"TowardsZero" => TOWARD_ZERO,
                b"AwayFromZero" => AWAY_FROM_ZERO,
                b"NegativeInfinity" => FLOOR,
                b"PositiveInfinity" => CEILING,
                _ => return None,
            }),
            _ => None,
        },
        _ => None,
    }
}

fn helper(integral: f64, value: f64, exponent: f64, places: i32, mode: i64) -> f64 {
    let value_abs = value.abs();
    let scale = |x: f64| if places > 0 { (x / exponent).abs() } else { (x * exponent).abs() };
    let basic = scale(integral + 0.5f64.copysign(integral));
    let zero = scale(integral);
    let away = integral + 1.0f64.copysign(integral);
    let even = integral % 2.0 == 0.0;
    let up = match mode {
        HALF_UP => value_abs >= basic,
        HALF_DOWN => value_abs > basic,
        CEILING => return if value > 0.0 && value_abs > zero { integral + 1.0 } else { integral },
        FLOOR => return if value < 0.0 && value_abs > zero { integral - 1.0 } else { integral },
        TOWARD_ZERO => false,
        AWAY_FROM_ZERO => value_abs > zero,
        HALF_EVEN => value_abs > basic || (value_abs == basic && !even),
        _ => value_abs > basic || (value_abs == basic && even),
    };
    if up { away } else { integral }
}

/// `_php_math_round(value, places, mode)`.
pub(crate) fn php_round(value: f64, places: i32, mode: i64) -> f64 {
    if !value.is_finite() || value == 0.0 {
        return value;
    }
    let places = places.max(i32::MIN + 1);
    let exponent = 10f64.powi(places.abs());
    let to = |x: f64| if places > 0 { x * exponent } else { x / exponent };
    let back = |x: f64| if places > 0 { x / exponent } else { x * exponent };
    let (mut tmp, tmp2) = if value >= 0.0 {
        let t = to(value).floor();
        (t, t + 1.0)
    } else {
        let t = to(value).ceil();
        (t, t - 1.0)
    };
    if back(tmp2) == value {
        tmp = tmp2;
    }
    // Beyond our precision: rounding is pointless.
    if tmp.abs() >= 1e16 {
        return value;
    }
    let tmp = helper(tmp, value, exponent, places, mode);
    if places.abs() < 23 {
        return back(tmp);
    }
    // Simple division would give wrong results here: go through the decimal string, as PHP does.
    // (`zend_strtod` gives a positive zero for "-0.000000e25".)
    match format!("{tmp:.6}e{}", -(places as i64)).parse::<f64>() {
        Ok(r) if r.is_finite() => r + 0.0,
        _ => value,
    }
}
