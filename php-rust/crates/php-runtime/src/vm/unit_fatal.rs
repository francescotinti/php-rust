//! A compile-time Fatal of a unit loaded at run time (eval, include): Zend's
//! E_COMPILE_ERROR bail-out, located in the unit being compiled (S-195, form 88).

use super::*;

impl Vm<'_> {
    /// 'message' with a leading \x01 is an error Zend's parser throws: no trace.
    #[cold]
    #[inline(never)]
    pub(super) fn unit_lower_fatal(&mut self, file: &[u8], message: String, line: Line) -> PhpError {
        // What Zend's parser and compiler THROW (\x02 a ParseError, \x01 a CompileError) the caller may catch.
        let class: Option<&[u8]> = match message.chars().next() {
            Some('\u{2}') => Some(b"parseerror"),
            Some('\u{1}') => Some(b"compileerror"),
            _ => None,
        };
        if let Some(cid) = class.and_then(|c| self.class_index.get(c).copied()) {
            return match self.synthesize_throwable_at(cid, &message[1..], Some((file.to_vec(), line))) {
                Ok(obj) => PhpError::Thrown(obj),
                Err(e) => e,
            };
        }
        let trace = String::from_utf8_lossy(&self.capture_trace().1).into_owned();
        self.fatal_line = line;
        PhpError::FatalAt { msg: message.trim_start_matches(['\u{1}', '\u{2}']).to_string(), file: file.into(), line, trace }
    }

    /// The same for eval(): the unit is named after the calling line.
    #[cold]
    #[inline(never)]
    pub(super) fn eval_lower_fatal(&mut self, message: String, line: Line) -> PhpError {
        let top = self.frames.len() - 1;
        let file = format!("{}({}) : eval()'d code", String::from_utf8_lossy(&self.frames[top].module.file), self.cur_line(top));
        self.unit_lower_fatal(file.as_bytes(), message, line)
    }
}
