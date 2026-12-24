//! S-195 lot 38 — `ignore_repeated_errors` / `ignore_repeated_source` (main.c, php_error_cb): a diagnostic whose
//! message equals the last recorded one is not displayed nor logged when it comes from the same file and line, or
//! from anywhere when `ignore_repeated_source` is on. The user handler has already had it; `error_get_last` keeps it.

use super::*;

thread_local! {
    /// File and line of the last diagnostic judged while the directive was on.
    static LAST_SITE: std::cell::RefCell<Option<(Vec<u8>, String)>> = const { std::cell::RefCell::new(None) };
}

impl<'m> Vm<'m> {
    /// `prev` is the record `message` has just replaced in `last_error`.
    #[inline(never)]
    pub(in crate::vm) fn repeated_error(&mut self, prev: Option<(i64, Vec<u8>, Line)>, message: &str, line: Line) -> bool {
        if !self.ini.get_bool(b"ignore_repeated_errors") {
            LAST_SITE.with(|s| s.borrow_mut().take());
            return false;
        }
        let (file, rline) = self.diagnostic_site(line);
        let here = Some((file[..].to_vec(), format!("{rline}")));
        let before = LAST_SITE.with(|s| s.replace(here.clone()));
        // (the first judgment after the directive came on has only the line of the last record to go by)
        prev.is_some_and(|(_, m, l)| m == message.as_bytes() && (before == here || (before.is_none() && l == line) || self.ini.get_bool(b"ignore_repeated_source")))
    }
}
