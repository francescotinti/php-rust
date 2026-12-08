//! timelib's weekday arithmetic for relative strings: `<nth|last> <weekday> of`
//! (TIMELIB_SPECIAL_DAY_OF_WEEK_IN_MONTH) and `±N weekday(s)`
//! (TIMELIB_SPECIAL_WEEKDAY, `do_adjust_special_weekday`).

/// Day of week of an epoch (0 = Sunday; 1970-01-01 was a Thursday).
fn dow(t: i64) -> i64 {
    (t.div_euclid(86_400) + 4).rem_euclid(7)
}

/// timelib's reltextnumber ordinals (`first`..`twelfth`), `last` as -1.
pub(crate) fn ordinal(t: &str) -> Option<i64> {
    const ORD: [&str; 12] =
        ["first", "second", "third", "fourth", "fifth", "sixth", "seventh", "eighth", "ninth", "tenth", "eleventh", "twelfth"];
    if t == "last" {
        return Some(-1);
    }
    ORD.iter().position(|o| *o == t).map(|p| p as i64 + 1)
}

/// Day of month for `<n> <weekday> of`, from midnight of day 1 (of the next
/// month for `last`, n = -1): snap forward to the weekday, then (n-1) weeks on
/// or one week back.
pub(crate) fn nth_weekday_day(day1: i64, n: i64, weekday: i64) -> i64 {
    1 + (weekday - dow(day1)).rem_euclid(7) + if n < 0 { -7 } else { (n - 1) * 7 }
}

/// `t` moved by `count` weekdays: whole weeks first, then the remainder
/// skipping the weekend (a weekend start/stop snaps like timelib).
pub(crate) fn add_weekdays(t: i64, count: i64) -> i64 {
    let dow = dow(t);
    let rem = count % 5;
    let mut dd = (count / 5) * 7 + rem;
    dd += match (count > 0, rem == 0) {
        (true, true) => -[2, 0, 0, 0, 0, 0, 1][dow as usize],
        (true, false) if dow == 6 => 1,
        (true, false) if dow + rem > 5 => 2,
        (false, true) => [1, 0, 0, 0, 0, 0, 2][dow as usize],
        (false, false) if dow == 0 => -1,
        (false, false) if dow + rem < 1 => -2,
        _ => 0,
    };
    t + dd * 86_400
}
