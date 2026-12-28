//! S-195 lot 31 — `__halt_compiler();`: the unit ends there (what follows is data), and `__COMPILER_HALT_OFFSET__`
//! is, in that file only, the offset of the byte after the statement.

/// `__COMPILER_HALT_OFFSET__` folded, in a unit that halts.
pub(in crate::lower) fn fold(name: &[u8], src: &[u8]) -> Option<crate::hir::ExprKind> {
    // (`\\NAME` folds too; `namespace\\NAME` and `A\\NAME` are ordinary constants.)
    (name.strip_prefix(b"\\").unwrap_or(name) == b"__COMPILER_HALT_OFFSET__").then(|| offset(src)).flatten().map(|o| crate::hir::ExprKind::Int(o as i64))
}

/// The offset right after `__halt_compiler();` in `src`, if the unit has one.
pub(in crate::lower) fn offset(src: &[u8]) -> Option<u32> {
    const WORD: &[u8] = b"__halt_compiler";
    let at = src.windows(WORD.len()).position(|w| w.eq_ignore_ascii_case(WORD))?;
    let mut i = at + WORD.len();
    for want in [b'(', b')'] {
        while src.get(i).is_some_and(|b| b.is_ascii_whitespace()) {
            i += 1;
        }
        if src.get(i) != Some(&want) {
            return None;
        }
        i += 1;
    }
    while src.get(i).is_some_and(|b| b.is_ascii_whitespace()) {
        i += 1;
    }
    // (lot 70) the offset counts the `#!` line taken off the source, and `?>` swallows the newline after it.
    let skipped = crate::HALT_SKIPPED.load(std::sync::atomic::Ordering::Relaxed);
    if src.get(i) == Some(&b';') {
        Some((i + 1 + skipped) as u32)
    } else if src.get(i..i + 2) == Some(b"?>") {
        let nl = if src.get(i + 2..i + 4) == Some(b"\r\n") { 2 } else { usize::from(src.get(i + 2) == Some(&b'\n')) };
        Some((i + 2 + nl + skipped) as u32)
    } else {
        None
    }
}
