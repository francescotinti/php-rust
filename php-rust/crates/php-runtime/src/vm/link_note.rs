//! (lot 98) The hidden __link_note: what linking a class deprecated (lower/tentative_return.rs).

use super::*;

thread_local! {
    /// The file of the method being reported, when it is not the running unit's (a trait's, a parent's), and whether
    /// an error handler was running then: what the handler itself raises is not there.
    static SITE: RefCell<Option<(Vec<u8>, bool)>> = const { RefCell::new(None) };
}

impl Vm<'_> {
    /// __link_note(once, message, file, line, …): once names an anonymous class, linked by its first new only.
    pub(in crate::vm) fn ho_link_note(&mut self, args: Vec<Zval>) -> Result<Zval, PhpError> {
        let text = |z: &Zval| match z {
            Zval::Str(s) => s.as_bytes().to_vec(),
            _ => Vec::new(),
        };
        let once = args.first().map(text).unwrap_or_default();
        if let Some(&cid) = self.class_index.get(&once.to_ascii_lowercase()[..]) {
            // (enum_ok holds the classes whose first-use check has run: an anonymous class is never an enum)
            if !self.enum_ok.insert(cid) {
                return Ok(Zval::Null);
            }
        }
        self.flush_now(self.frames.len() - 1)?;
        for n in args[1..].chunks_exact(3) {
            let (message, file) = (String::from_utf8_lossy(&text(&n[0])).into_owned(), text(&n[1]));
            let line = match n[2] { Zval::Long(l) => l as Line, _ => 0 };
            self.link_raise(&message, file, line)?;
        }
        Ok(Zval::Null)
    }

    fn link_raise(&mut self, message: &str, file: Vec<u8>, line: Line) -> Result<(), PhpError> {
        let outer = SITE.with(|s| s.replace((!file.is_empty()).then_some((file, self.in_error_handler))));
        let r = self.raise_diagnostic(8192, message, line);
        SITE.with(|s| s.replace(outer));
        r.map(drop)
    }

    /// The Fatal of a declaration that executes, after what linking the class had deprecated before it.
    #[cold]
    #[inline(never)]
    pub(in crate::vm) fn deferred_fatal(&mut self, file: &[u8], msg: String, line: Line) -> PhpError {
        let (notes, at) = crate::lower::take_doomed();
        if !notes.is_empty() {
            if let Err(e) = self.flush_now(self.frames.len() - 1) {
                return e;
            }
        }
        // (Zend records them while it links: what a Fatal lets out does not pass by the user's handler.)
        let handlers = std::mem::take(&mut self.error_handlers);
        let raised = notes.into_iter().try_for_each(|(m, f, l)| self.link_raise(&m, f.into_vec(), l));
        self.error_handlers = handlers;
        if let Err(e) = raised {
            return e;
        }
        self.fatal_line = line;
        PhpError::FatalAt { msg, file: if at.is_empty() { file.into() } else { at }, line, trace: String::from_utf8_lossy(&self.capture_trace().1).into_owned() }
    }

    /// The file [Self::ho_link_note] reports, for diagnostic_site.
    #[cold]
    pub(in crate::vm) fn link_site(&self) -> Option<Vec<u8>> {
        SITE.with(|s| s.borrow().as_ref().filter(|s| s.1 == self.in_error_handler).map(|s| s.0.clone()))
    }
}
