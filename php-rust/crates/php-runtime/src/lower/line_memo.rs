//! One-entry memo for byte offset → line lookups. `File::line_number` binary
//! searches the line-start table; the lowerer asks for every expression and
//! statement (~1% of a Laravel `artisan list`), almost always on the same
//! line as the previous question since it walks the AST in source order.
use mago_database::file::File;

/// The last line answered: `[start, end)` byte range, 0-based line index.
#[derive(Default)]
pub(super) struct LineMemo(std::cell::Cell<(u32, u32, u32)>);

impl LineMemo {
    /// Exactly `file.line_number(offset)`.
    #[inline]
    pub(super) fn line(&self, file: &File, offset: u32) -> u32 {
        let (start, end, line) = self.0.get();
        if start <= offset && offset < end {
            return line;
        }
        // Source-order walk: the next line is the usual miss.
        let next = file.lines.get(line as usize + 2).copied().unwrap_or(u32::MAX);
        if end <= offset && offset < next && file.lines.get(line as usize + 1) == Some(&end) {
            self.0.set((end, next, line + 1));
            return line + 1;
        }
        let line = file.line_number(offset);
        let start = file.lines.get(line as usize).copied().unwrap_or(0);
        let end = file.lines.get(line as usize + 1).copied().unwrap_or(u32::MAX);
        self.0.set((start, end, line));
        line
    }
}
