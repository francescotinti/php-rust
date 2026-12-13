//! The signature of a magic method (S-195, cure 99): zend_check_magic_method_implementation.
//!
//! Zend judges it once the method is compiled, parameters and body included, and dates the error at the
//! function keyword. Order of the checks as in zend_API.c: arguments, static, return type allowed at all,
//! parameter types, return type. The public-visibility warning is not a Fatal and is not raised here.

use super::type_checks::{shape, ARRAY, FALSE, NEVER, NULL, OBJECT, STATIC, STRING, TRUE, VOID};
use super::*;

struct Rule {
    name: &'static [u8],
    args: Option<usize>,
    /// Some(true): must be static; Some(false): cannot be.
    is_static: Option<bool>,
    no_return: bool,
    params: &'static [(usize, u32, &'static str)],
    ret: Option<(u32, &'static str)>,
}

const fn rule(name: &'static [u8], args: Option<usize>, is_static: Option<bool>, params: &'static [(usize, u32, &'static str)], ret: Option<(u32, &'static str)>) -> Rule {
    Rule { name, args, is_static, no_return: false, params, ret }
}

const NAME: &[(usize, u32, &str)] = &[(0, STRING, "string")];
const CALL: &[(usize, u32, &str)] = &[(0, STRING, "string"), (1, ARRAY, "array")];
const DATA: &[(usize, u32, &str)] = &[(0, ARRAY, "array")];
const RET_VOID: Option<(u32, &str)> = Some((VOID, "void"));
const RET_ARRAY: Option<(u32, &str)> = Some((ARRAY, "array"));

const RULES: [Rule; 17] = [
    Rule { name: b"__construct", args: None, is_static: Some(false), no_return: true, params: &[], ret: None },
    Rule { name: b"__destruct", args: Some(0), is_static: Some(false), no_return: true, params: &[], ret: None },
    rule(b"__clone", Some(0), Some(false), &[], RET_VOID),
    rule(b"__get", Some(1), Some(false), NAME, None),
    rule(b"__set", Some(2), Some(false), NAME, RET_VOID),
    rule(b"__unset", Some(1), Some(false), NAME, RET_VOID),
    rule(b"__isset", Some(1), Some(false), NAME, Some((FALSE | TRUE, "bool"))),
    rule(b"__call", Some(2), Some(false), CALL, None),
    rule(b"__callstatic", Some(2), Some(true), CALL, None),
    rule(b"__tostring", Some(0), Some(false), &[], Some((STRING, "string"))),
    rule(b"__debuginfo", Some(0), Some(false), &[], Some((ARRAY | NULL, "?array"))),
    rule(b"__serialize", Some(0), Some(false), &[], RET_ARRAY),
    rule(b"__unserialize", Some(1), Some(false), DATA, RET_VOID),
    rule(b"__set_state", Some(1), Some(true), DATA, Some((OBJECT, "object"))),
    rule(b"__invoke", None, Some(false), &[], None),
    rule(b"__sleep", Some(0), Some(false), &[], RET_ARRAY),
    rule(b"__wakeup", Some(0), Some(false), &[], RET_VOID),
];

impl<'ast, 'arena> Checker<'ast, 'arena> {
    pub(super) fn magic(&mut self, m: &Method<'arena>) {
        let Some((kind, class)) = self.s.class else { return };
        let name = m.name.value;
        let Some(rule) = RULES.iter().find(|r| name.eq_ignore_ascii_case(r.name)) else { return };
        let method = format!("{}::{}()", self.class_name(kind, class), lossy(name));
        let params: Vec<&FunctionLikeParameter<'arena>> = m.parameter_list.parameters.iter().filter(|p| p.ellipsis.is_none()).collect();
        let is_static = m.modifiers.iter().any(|x| matches!(x, Modifier::Static(_)));
        let ret = m.return_type_hint.as_ref().map(|r| &r.hint);
        let error = 'found: {
            if let Some(n) = rule.args {
                if params.len() != n {
                    break 'found Some(match n {
                        0 => format!("Method {method} cannot take arguments"),
                        1 => format!("Method {method} must take exactly 1 argument"),
                        n => format!("Method {method} must take exactly {n} arguments"),
                    });
                }
                if params.iter().any(|p| p.ampersand.is_some()) {
                    break 'found Some(format!("Method {method} cannot take arguments by reference"));
                }
            }
            match rule.is_static {
                Some(false) if is_static => break 'found Some(format!("Method {method} cannot be static")),
                Some(true) if !is_static => break 'found Some(format!("Method {method} must be static")),
                _ => {}
            }
            if rule.no_return && ret.is_some() {
                break 'found Some(format!("Method {method} cannot declare a return type"));
            }
            for (i, bit, what) in rule.params {
                let Some(p) = params.get(*i) else { continue };
                let Some(h) = &p.hint else { continue };
                if shape(h).0 & bit == 0 {
                    let var = lossy(p.variable.name);
                    break 'found Some(format!("{method}: Parameter #{} ({var}) must be of type {what} when declared", i + 1));
                }
            }
            if let (Some((want, what)), Some(h)) = (rule.ret, ret) {
                let (mask, class) = shape(h);
                if mask & NEVER == 0 {
                    let extra = mask & !want;
                    let class = class || extra & STATIC != 0;
                    if extra & !STATIC != 0 || (class && want != OBJECT) {
                        break 'found Some(format!("{method}: Return type must be {what} when declared"));
                    }
                }
            }
            None
        };
        if let Some(message) = error {
            self.fail(message, m.function.span.start.offset);
        }
    }
}
