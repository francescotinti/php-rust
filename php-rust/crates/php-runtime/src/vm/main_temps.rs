//! S-195 — the compiler temporaries of the main script (the subject of a `switch` or a `match`…) live in the bottom
//! frame above its named variables, which is where the table of the globals grows: a global created later (an
//! include, `$GLOBALS['x'] = …`, `$argc`) took the index of a temporary and the frame was cut to the table's length
//! (three nested `switch`es in the main script: index out of bounds, on every pin).

/// Reserve the positions of `main`'s temporaries in the table of the globals, under empty names (the walk of
/// `$GLOBALS` skips those; an include does not bridge them, see [`reserved`]).
pub(super) fn pad_seed(seed: &mut Vec<Box<[u8]>>, main: &crate::bytecode::Func) {
    let n = (main.n_slots + main.max_temps) as usize;
    while seed.len() < n {
        seed.push(Box::default());
    }
}

/// Position `i` of the table is a temporary of `main`, not a variable.
pub(super) fn reserved(seed: &[Box<[u8]>], i: usize) -> bool {
    seed.get(i).is_some_and(|n| n.is_empty())
}
