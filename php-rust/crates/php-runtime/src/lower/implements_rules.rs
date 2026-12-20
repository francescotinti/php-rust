//! S-195 lot 22 — what a class may extend and implement (zend_do_link_class, zend_interfaces.c, zend_enum.c): an
//! interface that is not one, an interface named twice, Throwable outside the exception classes, Iterator together
//! with IteratorAggregate, the enum interfaces, and what an enum may not declare. Correct-or-absent: only what the
//! lowered declarations show is judged.

use super::*;

/// The magic methods an enum may not have, as Zend spells them.
const ENUM_FORBIDDEN: [&str; 14] = ["__construct", "__destruct", "__clone", "__sleep", "__wakeup", "__set_state", "__get", "__set", "__unset", "__isset", "__toString", "__debugInfo", "__serialize", "__unserialize"];

impl<'f> Lowerer<'f> {
    /// `inherited`: everything the parent chain extends or implements, lowercased.
    #[allow(clippy::too_many_arguments)]
    pub(super) fn link_heads(&self, me: &str, kind: &str, backed: bool, parent: Option<ClassId>, interfaces: &[ClassId], inherited: &HashSet<String>, own: &[MethodDecl], uses: &[&TraitUse]) -> Result<(), String> {
        let low = |c: ClassId| self.classes.get(c).map(|d| String::from_utf8_lossy(&d.name).to_lowercase());
        if let Some(p) = parent.and_then(|p| self.classes.get(p)).filter(|p| p.is_interface && kind == "Class") {
            return Err(format!("Class {me} cannot extend interface {}", shown(&p.name)));
        }
        for (ix, &i) in interfaces.iter().enumerate() {
            let Some(ic) = self.classes.get(i) else { continue };
            if !ic.is_interface {
                return Err(format!("{me} cannot implement {} - it is not an interface", shown(&ic.name)));
            }
            if interfaces[..ix].contains(&i) {
                return Err(format!("{kind} {me} cannot implement previously implemented interface {}", shown(&ic.name)));
            }
        }
        // What the interfaces named here bring that the parent chain did not.
        let mut brought: HashSet<String> = HashSet::new();
        for &i in interfaces {
            let Some(n) = low(i) else { continue };
            if !inherited.contains(&n) {
                self.sig_ancestors(i, &mut brought);
                brought.insert(n);
            }
        }
        if kind == "Class" {
            for e in ["BackedEnum", "UnitEnum"] {
                if brought.contains(&e.to_lowercase()) {
                    return Err(format!("Non-enum class {me} cannot implement interface {e}"));
                }
            }
        }
        if kind == "Enum" && !backed && brought.contains("backedenum") {
            return Err(format!("Non-backed enum {me} cannot implement interface BackedEnum"));
        }
        if brought.contains("throwable") && !inherited.contains("throwable") {
            if kind == "Enum" {
                return Err(format!("Enum {me} cannot implement interface Throwable"));
            }
            if kind == "Class" {
                return Err(format!("Class {me} cannot implement interface Throwable, extend Exception or Error instead"));
            }
        }
        if kind != "Interface" && (brought.contains("iterator") || brought.contains("iteratoraggregate")) && ["iterator", "iteratoraggregate"].iter().all(|n| brought.contains(*n) || inherited.contains(*n)) {
            return Err(format!("Class {me} cannot implement both Iterator and IteratorAggregate at the same time"));
        }
        if kind == "Enum" {
            for m in own {
                if let Some(f) = ENUM_FORBIDDEN.iter().find(|f| f.as_bytes().eq_ignore_ascii_case(&m.decl.name)) {
                    return Err(format!("Enum {me} cannot include magic method {f}"));
                }
            }
            // (cases(), from() and tryFrom() are the engine's; a trait may bring its own.)
            let from_trait = |n: &[u8]| uses.iter().flat_map(|u| u.trait_names.iter()).any(|tn| self.traits.get(&self.resolve_class(tn).to_ascii_lowercase()).is_some_and(|lt| lt.methods.iter().any(|m| m.decl.name.eq_ignore_ascii_case(n))));
            for m in own {
                let n = m.decl.name.to_ascii_lowercase();
                if (n == b"cases" || (backed && (n == b"from" || n == b"tryfrom"))) && !from_trait(&n) {
                    return Err(format!("Cannot redeclare {me}::{}()", String::from_utf8_lossy(&n)));
                }
            }
        }
        Ok(())
    }

    /// zend_compile_enum_case: a case has a value exactly when the enum is backed.
    pub(in crate::lower) fn enum_case_rule(&self, en: &[u8], case: &[u8], valued: bool, backed: bool, line: Line) -> Result<(), LowerError> {
        if valued == backed {
            return Ok(());
        }
        let (en, case) = (shown(en), String::from_utf8_lossy(case));
        Err(LowerError::Fatal { message: if backed { format!("Case {case} of backed enum {en} must have a value") } else { format!("Case {case} of non-backed enum {en} must not have a value") }, line })
    }
}
