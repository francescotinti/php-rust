//! S-195 p.83 — `print`, `yield` and `yield from` bind tighter than `and` / `xor` / `or` (Zend grammar: T_PRINT,
//! T_YIELD and T_YIELD_FROM sit above the three logical words), but the parser hands `print 'x' and 0` over as
//! `print ('x' and 0)` — which printed nothing and lost the `x`. The lowering (and the `assert()` printer)
//! re-associate: the low binary found as the unparenthesized operand of a trailing `print` / `yield` is CUT — the
//! construct keeps only its left side, and the binary is rebuilt around the whole expression.

use mago_syntax::ast::{Binary, BinaryOperator, Construct, Expression, UnaryPrefix, UnaryPrefixOperator, Yield};
use std::cell::RefCell;

/// S-195 lot 16 — a cast, unary `-`, `+` and `~` bind tighter than `instanceof` (Zend grammar), but the parser hands
/// `(int)$a instanceof B` over as `(int)($a instanceof B)`: the instanceof to rebuild AROUND the unary, if any.
pub(super) fn over_instanceof<'a>(u: &'a UnaryPrefix<'a>) -> Option<&'a Binary<'a>> {
    use UnaryPrefixOperator as P;
    if matches!(u.operator, P::Not(_) | P::ErrorControl(_) | P::PreIncrement(_) | P::PreDecrement(_)) { return None; }
    match u.operand { Expression::Binary(b) if matches!(b.operator, BinaryOperator::Instanceof(_)) => Some(b), _ => None }
}

thread_local! {
    /// The low binaries being cut, innermost last (addresses of `Binary` nodes of the arena).
    static CUTS: RefCell<Vec<usize>> = const { RefCell::new(Vec::new()) };
}

/// Precedence among the three logical words; everything else binds tighter.
fn prec(op: &BinaryOperator) -> u8 {
    match op {
        BinaryOperator::LowOr(_) => 1,
        BinaryOperator::LowXor(_) => 2,
        BinaryOperator::LowAnd(_) => 3,
        _ => 10,
    }
}

/// The operand of a `print` / `yield` as the grammar sees it: a binary being cut hands over only its left side.
pub(super) fn eff<'a>(mut v: &'a Expression<'a>) -> &'a Expression<'a> {
    while let Expression::Binary(b) = v {
        if !CUTS.with(|c| c.borrow().contains(&(b as *const Binary as usize))) {
            break;
        }
        v = b.lhs;
    }
    v
}

/// The low binary to cut out of `e`: the operand of a `print` / `yield` at the right end of `e`.
pub(super) fn tail_low<'a>(e: &'a Expression<'a>) -> Option<&'a Binary<'a>> {
    let v = match e {
        Expression::Construct(Construct::Print(p)) => p.value,
        Expression::Yield(Yield::Value(y)) => y.value?,
        Expression::Yield(Yield::Pair(y)) => y.value,
        Expression::Yield(Yield::From(y)) => y.iterator,
        Expression::UnaryPrefix(u) => return tail_low(u.operand),
        Expression::Assignment(a) => return tail_low(a.rhs),
        Expression::Conditional(c) => return tail_low(c.r#else),
        // (an outer `or` keeps an inner `and` on its right: only a cut that binds no tighter climbs over)
        Expression::Binary(b) if !matches!(b.operator, BinaryOperator::Instanceof(_)) => {
            let cut = tail_low(b.rhs)?;
            return (prec(&b.operator) >= prec(&cut.operator)).then_some(cut);
        }
        _ => return None,
    };
    match eff(v) {
        Expression::Binary(b) if prec(&b.operator) < 10 => Some(b),
        other => tail_low(other),
    }
}

/// Runs `f` with `b` cut.
pub(super) fn with_cut<T>(b: &Binary, f: impl FnOnce() -> T) -> T {
    CUTS.with(|c| c.borrow_mut().push(b as *const Binary as usize));
    let out = f();
    CUTS.with(|c| c.borrow_mut().pop());
    out
}
