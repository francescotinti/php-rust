//! `JSON_THROW_ON_ERROR` bookkeeping for json_encode/json_decode (ext/json):
//! with the flag, the global error state is left untouched (`json_last_error()`
//! keeps the previous call's code) and the JsonException carries the error
//! code as its `getCode()`.

use php_types::{PhpError, Zval};

use super::Vm;

const JSON_THROW_ON_ERROR: i64 = 4_194_304;

impl<'p> Vm<'p> {
    /// Run `f` (a json host function whose `$flags` sit at `flags_at`); under
    /// `JSON_THROW_ON_ERROR` restore `json_last_error` afterwards and stamp the
    /// code `f` recorded onto a JsonException it threw (an inner call already
    /// stamped a nested one: a non-zero code is kept).
    pub(super) fn json_guarded(
        &mut self,
        args: Vec<Zval>,
        flags_at: usize,
        f: fn(&mut Vm<'p>, Vec<Zval>) -> Result<Zval, PhpError>,
    ) -> Result<Zval, PhpError> {
        let throw = matches!(args.get(flags_at).map(|v| v.deref_clone()), Some(Zval::Long(fl)) if fl & JSON_THROW_ON_ERROR != 0);
        if !throw {
            return f(self, args);
        }
        let saved = self.json_last_error;
        // The JsonException's trace starts at the json call (native_frame.rs),
        // like Zend's internal-function frame.
        let top = self.frames.len() - 1;
        let name: &[u8] = if flags_at == 1 { b"json_encode" } else { b"json_decode" };
        let func = &*self.frames[top].func as *const _ as usize;
        self.native_frame = Some((top + 1, self.frames[top].ip, func, name.into(), args.iter().map(Zval::deref_clone).collect()));
        let r = f(self, args);
        self.native_frame = None;
        if let Err(PhpError::Thrown(Zval::Object(o))) = &r {
            let cid = o.borrow().class_id as usize;
            if self.class_index.get(&b"jsonexception"[..]).copied() == Some(cid) {
                let key = self.host_prop_key(cid, b"code");
                let mut b = o.borrow_mut();
                if matches!(b.props.get(key.as_slice()), None | Some(Zval::Long(0))) {
                    b.props.set(&key, Zval::Long(self.json_last_error));
                }
            }
        }
        self.json_last_error = saved;
        r
    }
}
