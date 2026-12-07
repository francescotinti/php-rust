//! The internal-function frame of a Zend trace (`#0 f.php(3): max(Array)`).
//!
//! A builtin runs without a VM frame, so an engine error it raises (a
//! `ValueError` from `max([])`, a `TypeError` from its ZPP) used to get a
//! trace starting at its caller. The call site records the builtin's name and
//! arguments when it fails; the throwable synthesized for that error at the
//! same frame and op renders them as the innermost frame, like Zend's
//! internal-function `zend_execute_data`.

use super::*;

/// The failed builtin call: frame depth, op index and function (address) of
/// its call site, name, args.
pub(super) type NativeFrame = (usize, usize, usize, Box<[u8]>, Vec<Zval>);

impl Vm<'_> {
    /// Pass `r` through; an engine error (not a user throw, exit or fatal)
    /// first records the builtin's frame for the trace.
    pub(super) fn native_err(&mut self, top: usize, name: &[u8], args: &[Zval], r: Result<Zval, PhpError>) -> Result<Zval, PhpError> {
        if let Err(e) = &r {
            if !matches!(e, PhpError::Thrown(_) | PhpError::Exit(_) | PhpError::FatalAt { .. }) {
                let display = name.rsplit(|&b| b == b'\\').next().unwrap_or(name);
                let func = &*self.frames[top].func as *const _ as usize;
                self.native_frame = Some((top + 1, self.frames[top].ip, func, display.into(), args.iter().map(Zval::deref_clone).collect()));
            }
        }
        r
    }

    /// A frame's backtrace args; an include/require unit frame (no params)
    /// carries the included file, like Zend's ZEND_INCLUDE_OR_EVAL frame.
    pub(super) fn unit_frame_args(&self, k: usize) -> Vec<Zval> {
        let f = &self.frames[k];
        match f.unit_call() {
            Some(_) if f.func.name.is_empty() => vec![Zval::Str(PhpStr::new(f.func.file.to_vec()))],
            _ => self.current_frame_args(k),
        }
    }

    /// The recorded builtin frame, if it belongs to the op now faulting.
    pub(super) fn native_frame_here(&self) -> Option<&NativeFrame> {
        let n = self.frames.len();
        self.native_frame.as_ref().filter(|nf| {
            n > 0 && nf.0 == n && nf.1 == self.frames[n - 1].ip && nf.2 == &*self.frames[n - 1].func as *const _ as usize
        })
    }

    /// Render the recorded frame as trace entry `#0` (string + array form).
    pub(super) fn push_native_frame(&self, s: &mut Vec<u8>, arr: &mut PhpArray) -> bool {
        let Some((n, _, _, name, args)) = self.native_frame_here() else { return false };
        let file = self.frame_file(n - 1).to_vec();
        let line = self.cur_line(n - 1) as i64;
        let joined = args.iter().map(format_bt_arg).collect::<Vec<_>>().join(", ");
        s.extend_from_slice(&file);
        s.extend_from_slice(format!("({line}): ").as_bytes());
        s.extend_from_slice(name);
        s.extend_from_slice(format!("({joined})\n").as_bytes());
        let mut fr = PhpArray::new();
        fr.insert(Key::from_bytes(b"file"), Zval::Str(PhpStr::new(file)));
        fr.insert(Key::from_bytes(b"line"), Zval::Long(line));
        fr.insert(Key::from_bytes(b"function"), Zval::Str(PhpStr::new(name.to_vec())));
        let mut a = PhpArray::new();
        for v in args {
            let _ = a.append(v.clone());
        }
        fr.insert(Key::from_bytes(b"args"), Zval::Array(Rc::new(a)));
        let _ = arr.append(Zval::Array(Rc::new(fr)));
        true
    }
}
