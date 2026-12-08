//! An exception thrown while a `finally` body runs with a parked (pending)
//! exception: Zend keeps the parked one when the new exception is handled by
//! a try nested INSIDE that finally body, and otherwise chains it as the new
//! exception's `previous` (zend_dispatch_try_catch_finally_helper).

use crate::bytecode::{Func, Op};

/// The `[entry, EndFinally)` range of the innermost finally body of `func`
/// that contains `ip`. Exceptional path only (a scan over the region table
/// and the body's ops).
pub(super) fn finally_body_at(func: &Func, ip: usize) -> Option<(usize, usize)> {
    let entries: Vec<usize> = func.exc_table.iter().filter(|r| r.is_finally).map(|r| r.target as usize).collect();
    let mut best: Option<(usize, usize)> = None;
    for &e in &entries {
        if e > ip {
            continue;
        }
        let mut depth = 0usize;
        let mut end = None;
        for (p, op) in func.ops.iter().enumerate().skip(e) {
            if p != e && entries.contains(&p) {
                depth += 1;
            }
            if let Op::EndFinally { .. } = op {
                if depth == 0 {
                    end = Some(p);
                    break;
                }
                depth -= 1;
            }
        }
        if let Some(end) = end {
            if ip < end && best.is_none_or(|(b, _)| e > b) {
                best = Some((e, end));
            }
        }
    }
    best
}
