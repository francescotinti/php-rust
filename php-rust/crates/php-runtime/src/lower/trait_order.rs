//! S-195 lot 94 — the order of a class's trait methods. Zend adds a trait's methods one by one, each preceded by its
//! aliases (in the order of the `use` clauses); `get_class_methods()` and Reflection show it.

use super::*;
use crate::hir::MethodDecl;
use mago_syntax::ast::TraitUse;
use rustc_hash::FxHashMap as HashMap;

/// Method name (lowercase) → its trait (empty = not named by the alias), the trait's method, the alias number
/// (`usize::MAX` = the method itself).
pub(in crate::lower) type Order = HashMap<Vec<u8>, (Vec<u8>, Vec<u8>, usize)>;

impl<'f> Lowerer<'f> {
    pub(in crate::lower) fn sort_trait_methods(&self, uses: &[&TraitUse], order: &Order, methods: &mut [MethodDecl]) {
        if order.values().all(|(_, _, alias)| *alias == usize::MAX) {
            return;
        }
        let mut place: HashMap<(Vec<u8>, Vec<u8>), usize> = HashMap::default();
        let mut any: HashMap<Vec<u8>, usize> = HashMap::default();
        for tn in uses.iter().flat_map(|u| u.trait_names.iter()) {
            let tkey = self.resolve_class(tn).to_ascii_lowercase();
            let Some(lt) = self.traits.get(&tkey) else { continue };
            for m in &lt.methods {
                let (at, m_lc) = (place.len(), m.decl.name.to_ascii_lowercase());
                any.entry(m_lc.clone()).or_insert(at);
                place.entry((tkey.clone(), m_lc)).or_insert(at);
            }
        }
        methods.sort_by_key(|m| match order.get(&m.decl.name.to_ascii_lowercase()) {
            Some((t, n, alias)) => (place.get(&(t.clone(), n.clone())).or_else(|| any.get(n)).copied().unwrap_or(usize::MAX), *alias),
            None => (0, 0),
        });
    }
}
