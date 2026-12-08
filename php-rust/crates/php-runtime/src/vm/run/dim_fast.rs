//! `Op::FetchDim` (body moved out of `run.rs`, line cap) and its fused slot
//! forms `FetchDimSS` / `FetchDimSC` — `LoadVar(base); LoadVar(key) |
//! PushConst(cidx); FetchDim` in one op.

use super::*;

impl<'m> Vm<'m> {
    /// `Op::FetchDim`: `[base, key] -> [v]`.
    pub(super) fn fetch_dim_stack(&mut self, top: usize) -> Result<(), PhpError> {
        #[cfg(feature = "census-time")]
        let _ct = super::census_time::scope(super::census_time::Class::Arr);
        let key = self.frames[top].stack.pop().expect("FetchDim key");
        let base = self.frames[top].stack.pop().expect("FetchDim base");
        // WP-33 T1b guard: Array base + Long/Str key (census:
        // 98.8% of FetchDim in the WP suites) resolved with ONE
        // canonical-key lookup, skipping the ArrayAccess probe
        // and the diag-ful funnel. Key canonicalization matches
        // coerce_key ("5" → Int(5) via Key::from_zstr); float
        // keys (deprecation), Bool/Null/Ref keys and Ref/Str/
        // object bases all fail the guard → generic. A MISS
        // (key absent) also falls through so the "Undefined
        // array key" warning keeps its single source of truth.
        if let Zval::Array(a) = &base {
            let k = match &key {
                Zval::Long(i) => Some(Key::Int(*i)),
                Zval::Str(s) => Some(Key::from_zstr(s)),
                _ => None,
            };
            if let Some(v) = k.as_ref().and_then(|k| a.get(k)) {
                let v = v.deref_clone();
                // The pending-diag flush MUST stay on the hit
                // path (trap #1): a warning staged by the
                // preceding op surfaces AT this read, and a
                // throwing error handler unwinds from HERE.
                if self.diags_rendered < self.diags.len() {
                    let line = self.cur_line(top);
                    self.flush_diags(line)?;
                    let top = self.frames.len() - 1;
                    self.frames[top].stack.push(v);
                    return Ok(());
                }
                self.frames[top].stack.push(v);
                return Ok(());
            }
        }
        // `$o[$k]` on an ArrayAccess object dispatches `offsetGet` (step 51).
        if let Some(recv) = self.as_arrayaccess(&base) {
            self.enter_object_method(recv, b"offsetGet", vec![key], RetMode::Stack)?;
            return Ok(());
        }
        let v = read_dim_warn(&base, &key, &mut self.diags)?;
        // Deliver the undefined-key warning AT the faulting read:
        // Zend raises it synchronously, and a throwing user error
        // handler (PHPUnit's expectWarning) must unwind from THIS
        // statement — a deferred flush surfaced it at a later op,
        // outside the test's expectation scope (WP-18, Tests_Locale).
        if self.diags_rendered < self.diags.len() {
            let line = self.cur_line(top);
            self.flush_diags(line)?;
            let top = self.frames.len() - 1;
            self.frames[top].stack.push(v);
            return Ok(());
        }
        self.frames[top].stack.push(v);
        Ok(())
    }

    /// `[] -> [v]`, key from a slot (`Ok`) or a const (`Err`). Fast path: a
    /// plain `Array` base slot and a `Long`/`Str` key that HITS — neither
    /// folded load has anything to say (no Undef, no Ref), so the read is
    /// FetchDim's own hit path, pending-diag flush included, without the
    /// base clone. Anything else replays the three ops exactly: both loads
    /// (`reg_load_slot`, LoadVar warning parity; the const), then FetchDim.
    #[inline(always)]
    pub(super) fn fetch_dim_slot(
        &mut self,
        top: usize,
        func: &crate::bytecode::Func,
        base: u16,
        key: Result<u16, u16>,
    ) -> Result<(), PhpError> {
        let hit = {
            let fr = &self.frames[top];
            match fr.slots.get(base as usize) {
                Some(Zval::Array(a)) => {
                    let k = match key {
                        Ok(s) => match fr.slots.get(s as usize) {
                            Some(Zval::Long(i)) => Some(Key::Int(*i)),
                            Some(Zval::Str(s)) => Some(Key::from_zstr(s)),
                            _ => None,
                        },
                        Err(c) => match &func.consts[c as usize] {
                            crate::bytecode::Const::Int(i) => Some(Key::Int(*i)),
                            crate::bytecode::Const::Str(_) => match func.consts[c as usize].to_zval() {
                                Zval::Str(s) => Some(Key::from_zstr(&s)),
                                _ => None,
                            },
                            _ => None,
                        },
                    };
                    k.as_ref().and_then(|k| a.get(k)).map(|v| v.deref_clone())
                }
                _ => None,
            }
        };
        if let Some(v) = hit {
            if self.diags_rendered < self.diags.len() {
                let line = self.cur_line(top);
                self.flush_diags(line)?;
                let top = self.frames.len() - 1;
                self.frames[top].stack.push(v);
                return Ok(());
            }
            self.frames[top].stack.push(v);
            return Ok(());
        }
        let b = self.reg_load_slot(top, func, base);
        let k = match key {
            Ok(s) => self.reg_load_slot(top, func, s),
            Err(c) => func.consts[c as usize].to_zval(),
        };
        let st = &mut self.frames[top].stack;
        st.push(b);
        st.push(k);
        self.fetch_dim_stack(top)
    }
}
