//! S-195 p.70 — `foreach ($a as &$v)` walks the LIVE array: an element appended while the loop runs is visited, one
//! removed is skipped (it used to be created again, as null). The keys are still a snapshot, checked against the
//! array at every step and extended when the walk reaches their end. Declared residue: an array REPLACED while the
//! loop runs (Zend starts over on the new one).

use super::*;

fn live_has(cell: &Zval, k: &Key) -> bool {
    match cell {
        Zval::Array(a) => a.contains_key(k),
        Zval::Ref(rc) => live_has(&rc.borrow(), k),
        _ => true,
    }
}

/// The keys the array gained after the last one still there among those already walked; false when none.
#[cold]
#[inline(never)]
fn more(cell: &Zval, keys: &mut Vec<Key>, pos: usize) -> bool {
    let live = ref_array_keys(cell);
    let Some(at) = keys[..pos].iter().rev().find_map(|k| live.iter().position(|l| l == k)) else { return false };
    let tail: Vec<Key> = live[at + 1..].iter().filter(|k| !keys.contains(k)).cloned().collect();
    let any = !tail.is_empty();
    keys.extend(tail);
    any
}

impl<'m> Vm<'m> {
    /// The next element of the by-reference `foreach` on top of the iterator stack of frame `top`.
    pub(super) fn byref_step(&mut self, top: usize) -> Option<(crate::hir::Slot, Key)> {
        let f = &mut self.frames[top];
        let IterState::ByRef { source, keys, pos } = f.iters.last_mut().expect("IterNextRef without iterator") else {
            unreachable!("IterNextRef on a by-value iterator");
        };
        let src = *source;
        loop {
            if *pos >= keys.len() && !more(&f.slots[src as usize], keys, *pos) {
                return None;
            }
            let k = keys[*pos].clone();
            *pos += 1;
            if live_has(&f.slots[src as usize], &k) {
                return Some((src, k));
            }
        }
    }
}
