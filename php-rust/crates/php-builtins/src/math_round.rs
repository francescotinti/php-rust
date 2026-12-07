//! round($num, $precision = 0, int|RoundingMode $mode = RoundingMode::HalfAwayFromZero):
//! a port of PHP 8.4+ ext/standard/math.c `_php_math_round` / `php_round_helper`
//! (the "edge case" comparison, so `round(0.285, 2)` is 0.29).
use php_runtime::Ctx;
use php_types::numstr::Num;
use php_types::{convert, PhpError, Zval};

const HALF_UP: i64 = 1;
const HALF_DOWN: i64 = 2;
const HALF_EVEN: i64 = 3;
const HALF_ODD: i64 = 4;
const CEILING: i64 = 5;
const FLOOR: i64 = 6;
const TOWARD_ZERO: i64 = 7;
const AWAY_FROM_ZERO: i64 = 8;

/// php_intpow10: exact powers of ten up to 1e22, `pow` beyond.
fn intpow10(p: i32) -> f64 {
    if (0..=22).contains(&p) {
        format!("1e{p}").parse().unwrap_or(f64::INFINITY)
    } else {
        10f64.powi(p)
    }
}

fn helper(integral: f64, value: f64, exponent: f64, places: i32, mode: i64) -> f64 {
    let scale = |x: f64| if places > 0 { (x / exponent).abs() } else { (x * exponent).abs() };
    let basic = || scale(integral + 0.5f64.copysign(integral));
    let zero = || scale(integral);
    let away = integral + 1f64.copysign(integral);
    let abs = value.abs();
    match mode {
        HALF_UP => if abs >= basic() { away } else { integral },
        HALF_DOWN => if abs > basic() { away } else { integral },
        CEILING => if value > 0.0 && abs > zero() { integral + 1.0 } else { integral },
        FLOOR => if value < 0.0 && abs > zero() { integral - 1.0 } else { integral },
        TOWARD_ZERO => integral,
        AWAY_FROM_ZERO => if abs > zero() { away } else { integral },
        HALF_EVEN | HALF_ODD => {
            let edge = basic();
            let even = integral % 2.0 == 0.0;
            if abs > edge || (abs == edge && even != (mode == HALF_EVEN)) { away } else { integral }
        }
        _ => integral,
    }
}

/// `_php_math_round`.
pub(crate) fn php_round(value: f64, places: i64, mode: i64) -> f64 {
    if !value.is_finite() || value == 0.0 {
        return value;
    }
    let places = places.clamp(i32::MIN as i64 + 1, i32::MAX as i64) as i32;
    let exponent = intpow10(places.abs());
    let scaled = if places > 0 { value * exponent } else { value / exponent };
    let tmp = if value >= 0.0 { scaled.floor() } else { scaled.ceil() };
    if (if places > 0 { tmp / exponent } else { tmp * exponent }) == value {
        return value;
    }
    let tmp = helper(tmp, value, exponent, places, mode);
    if places.abs() < 23 {
        return if places > 0 { tmp / exponent } else { tmp * exponent };
    }
    // snprintf("%15fe%d") + zend_strtod for huge precisions.
    match format!("{tmp:15.6}e{}", -places).trim().parse::<f64>() {
        Ok(r) if r.is_finite() => r,
        _ => value,
    }
}

pub fn round(args: &[Zval], ctx: &mut Ctx) -> Result<Zval, PhpError> {
    let v = args.first().ok_or_else(|| {
        PhpError::ArgumentCountError("round() expects at least 1 argument, 0 given".into())
    })?;
    let places = match args.get(1).map(|p| p.deref_clone()) {
        None | Some(Zval::Null) => 0,
        Some(Zval::Long(n)) => n,
        Some(Zval::Double(d)) => d as i64,
        Some(Zval::Bool(b)) => b as i64,
        Some(Zval::Str(s)) => convert::to_long_cast(&Zval::Str(s), ctx.diags),
        Some(o) => {
            return Err(PhpError::TypeError(format!(
                "round(): Argument #2 ($precision) must be of type int, {} given",
                o.type_name_for_error()
            )))
        }
    };
    let bad_mode = || {
        PhpError::ValueError("round(): Argument #3 ($mode) must be a valid rounding mode (RoundingMode::*)".into())
    };
    let mode = match args.get(2).map(|m| m.deref_clone()) {
        None => HALF_UP,
        Some(Zval::Long(m)) if (HALF_UP..=AWAY_FROM_ZERO).contains(&m) => m,
        Some(Zval::Object(o)) => match o.borrow().props.get(b"name".as_slice()) {
            Some(Zval::Str(s)) => match s.as_bytes() {
                b"HalfAwayFromZero" => HALF_UP,
                b"HalfTowardsZero" => HALF_DOWN,
                b"HalfEven" => HALF_EVEN,
                b"HalfOdd" => HALF_ODD,
                b"TowardsZero" => TOWARD_ZERO,
                b"AwayFromZero" => AWAY_FROM_ZERO,
                b"NegativeInfinity" => FLOOR,
                b"PositiveInfinity" => CEILING,
                _ => return Err(bad_mode()),
            },
            _ => return Err(bad_mode()),
        },
        Some(_) => return Err(bad_mode()),
    };
    let x = match super::math::as_number(&v.deref_clone()) {
        Some(Num::Long(n)) if places >= 0 => return Ok(Zval::Double(n as f64)),
        Some(Num::Long(n)) => n as f64,
        Some(Num::Double(d)) => d,
        None => {
            return Err(PhpError::TypeError(format!(
                "round(): Argument #1 ($num) must be of type int|float, {} given",
                v.type_name_for_error()
            )))
        }
    };
    Ok(Zval::Double(php_round(x, places, mode)))
}
