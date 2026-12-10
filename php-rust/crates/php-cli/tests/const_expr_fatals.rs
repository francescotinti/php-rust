//! S-195 p.91 — constant expressions Zend refuses while compiling (class and global constants, property and
//! parameter defaults, enum case values, attribute arguments), the valid forms in every context, and the line
//! Zend reports (the declaration's, not the operand's). Expected output = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
}

#[test]
fn p91_const_expr_0() {
    check(r##"class A { const C = $x; } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_1() {
    check(r##"class A { const C = f(); } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_2() {
    check(r##"class A { const C = A::b(); } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_3() {
    check(r##"class A { const C = $a->b; } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_4() {
    check(r##"class A { const C = $a->b(); } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_5() {
    check(r##"class A { const C = A::$b; } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_6() {
    check(r##"class A { const C = new A; } echo "Done\n";"##, r##"Fatal error: New expressions are not supported in this context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_7() {
    check(r##"class A { const C = fn() => 1; } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_8() {
    check(r##"class A { const C = function () {}; } echo "Done\n";"##, r##"Fatal error: Closures in constant expressions must be static in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_9() {
    check(r##"class A { const C = static function () use ($x) {}; } echo "Done\n";"##, r##"Fatal error: Cannot use(...) variables in constant expression in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_10() {
    check(r##"class A { const C = static function () { return 1; }; } echo (A::C)(); echo "Done\n";"##, r##"1Done"##);
}

#[test]
fn p91_const_expr_11() {
    check(r##"class A { const C = isset($a); } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_12() {
    check(r##"class A { const C = empty($a); } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_13() {
    check(r##"class A { const C = print 1; } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_14() {
    check(r##"class A { const C = 1 instanceof A; } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_15() {
    check(r##"class A { const C = "a$b"; } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_16() {
    check(r##"class A { const C = "a{$b}c"; } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_17() {
    check(r##"class A { const C = `ls`; } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_18() {
    check(r##"class A { const C = match(1) { 1 => 2 }; } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_19() {
    check(r##"class A { const C = throw new E; } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_20() {
    check(r##"class A { const C = clone $a; } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_21() {
    check(r##"class A { const C = @B; } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_22() {
    check(r##"class A { const C = ++$a; } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_23() {
    check(r##"class A { const C = $a++; } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_24() {
    check(r##"class A { const C = ($a = 1); } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_25() {
    check(r##"class A { const C = 1 |> strlen(...); } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_26() {
    check(r##"class A { const C = include "x"; } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_27() {
    check(r##"class A { const C = eval("1"); } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_28() {
    check(r##"class A { const C = exit; } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_29() {
    check(r##"class A { const C = (object) []; } echo "Done\n";"##, r##"Fatal error: Object casts are not supported in this context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_30() {
    check(r##"class A { const C = [1, $x]; } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_31() {
    check(r##"class A { const C = [$k => 1]; } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_32() {
    check(r##"class A { const C = [...$x]; } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_33() {
    check(r##"class A { const C = B[$i]; } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_34() {
    check(r##"class A { const C = -$x; } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_35() {
    check(r##"class A { const C = !$x; } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_36() {
    check(r##"class A { const C = (int) $x; } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_37() {
    check(r##"class A { const C = 1 + f(); } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_38() {
    check(r##"class A { const C = $x ?? 1; } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_39() {
    check(r##"class A { const C = 1 ? 2 : $x; } echo A::C; echo "Done\n";"##, r##"2Done"##);
}

#[test]
fn p91_const_expr_40() {
    check(r##"class A { const C = 0 ? $x : 3; } echo A::C; echo "Done\n";"##, r##"3Done"##);
}

#[test]
fn p91_const_expr_41() {
    check(r##"class A { const C = 1 || $x; } echo A::C ? "t" : "f"; echo "Done\n";"##, r##"tDone"##);
}

#[test]
fn p91_const_expr_42() {
    check(r##"class A { const C = 0 && $x; } echo A::C ? "t" : "f"; echo "Done\n";"##, r##"fDone"##);
}

#[test]
fn p91_const_expr_43() {
    check(r##"class A { const C = 1 ?? $x; } echo A::C; echo "Done\n";"##, r##"1Done"##);
}

#[test]
fn p91_const_expr_44() {
    check(r##"class A { const C = null ?? $x; } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_45() {
    check(r##"class A { const C = 0 || $x; } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_46() {
    check(r##"class A { const C = 1 && $x; } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_47() {
    check(r##"class A { const C = 0 ?: $x; } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_48() {
    check(r##"class A { const C = 1 ?: $x; } echo A::C; echo "Done\n";"##, r##"1Done"##);
}

#[test]
fn p91_const_expr_49() {
    check(r##"class A { const C = PHP_INT_SIZE ? 1 : $x; } echo A::C; echo "Done\n";"##, r##"1Done"##);
}

#[test]
fn p91_const_expr_50() {
    check(r##"class A { const C = true ? 1 : $x; } echo A::C; echo "Done\n";"##, r##"1Done"##);
}

#[test]
fn p91_const_expr_51() {
    check(r##"class A { const C = (1 + 1) ? 1 : $x; } echo A::C; echo "Done\n";"##, r##"1Done"##);
}

#[test]
fn p91_const_expr_52() {
    check(r##"class A { const C = "" ?: f(); } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_53() {
    check(r##"class A { const C = $a::X; } echo "Done\n";"##, r##"Fatal error: Dynamic class names are not allowed in compile-time class constant references in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_54() {
    check(r##"class A { const C = $a::class; } echo "Done\n";"##, r##"Fatal error: (expression)::class cannot be used in constant expressions in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_55() {
    check(r##"class A { const C = [1]::class; } echo "Done\n";"##, r##"Fatal error: (expression)::class cannot be used in constant expressions in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_56() {
    check(r##"class A { const C = A::{$x}; } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_57() {
    check(r##"class A { const C = B->$p; } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_58() {
    check(r##"class A { const C = B->{$p}; } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_59() {
    check(r##"class A { const C = B->p; } echo "ok"; echo "Done\n";"##, r##"okDone"##);
}

#[test]
fn p91_const_expr_60() {
    check(r##"class A { const C = B?->p; } echo "ok"; echo "Done\n";"##, r##"okDone"##);
}

#[test]
fn p91_const_expr_61() {
    check(r##"class A { const C = strlen(...); } echo "ok"; echo "Done\n";"##, r##"okDone"##);
}

#[test]
fn p91_const_expr_62() {
    check(r##"class A { const C = A::m(...); } echo "ok"; echo "Done\n";"##, r##"okDone"##);
}

#[test]
fn p91_const_expr_63() {
    check(r##"class A { const C = $f(...); } echo "Done\n";"##, r##"Fatal error: Cannot use dynamic function name in constant expression in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_64() {
    check(r##"class A { const C = $o->m(...); } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_65() {
    check(r##"class A { const C = $c::m(...); } echo "Done\n";"##, r##"Fatal error: Cannot use dynamic class name in constant expression in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_66() {
    check(r##"class A { const C = A::$m(...); } echo "Done\n";"##, r##"Fatal error: Cannot use dynamic method name in constant expression in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_67() {
    check(r##"class A { const C = yield; } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_68() {
    check(r##"class A { function f($a = yield) {} } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_69() {
    check(r##"class A { const C = new class {}; } echo "Done\n";"##, r##"Fatal error: New expressions are not supported in this context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_70() {
    check(r##"class A { const C = static fn() => 1; } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_71() {
    check(r##"class A { const C = list($a) = [1]; } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_72() {
    check(r##"class A { const C = B[]; } echo "Done\n";"##, r##"Fatal error: Cannot use [] for reading in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_73() {
    check(r##"class A { const C = static::X; } echo "Done\n";"##, r##"Fatal error: "static::" is not allowed in compile-time constants in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_74() {
    check(r##"class A { const C = [1,,2]; } echo "Done\n";"##, r##"Fatal error: Cannot use empty array elements in arrays in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_75() {
    check(r##"class A { public $p = $x; } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_76() {
    check(r##"class A { public $p = f(); } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_77() {
    check(r##"class A { public $p = new B; } echo "Done\n";"##, r##"Fatal error: New expressions are not supported in this context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_78() {
    check(r##"class A { static $p = new B; } echo "Done\n";"##, r##"Fatal error: New expressions are not supported in this context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_79() {
    check(r##"class A { public $p = (object) []; } echo "Done\n";"##, r##"Fatal error: Object casts are not supported in this context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_80() {
    check(r##"class A { public $p = "a$b"; } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_81() {
    check(r##"class A { public $p = static function () { return 2; }; } echo ((new A)->p)(); echo "Done\n";"##, r##"2Done"##);
}

#[test]
fn p91_const_expr_82() {
    check(r##"class A { public $a = 1, $b = $x; } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_83() {
    check(r##"class A { function __construct(public $p = new stdClass, public $q = f()) {} } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_84() {
    check(r##"class A { function __construct(public $p = new stdClass) {} } echo get_class((new A)->p); echo "Done\n";"##, r##"stdClassDone"##);
}

#[test]
fn p91_const_expr_85() {
    check(r##"function f($a = $x) {} echo "ok"; echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_86() {
    check(r##"function f($a = g()) {} echo "ok"; echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_87() {
    check(r##"function f($a = new stdClass) { return $a; } echo get_class(f()); echo "Done\n";"##, r##"stdClassDone"##);
}

#[test]
fn p91_const_expr_88() {
    check(r##"function f($a = new class {}) {} echo "Done\n";"##, r##"Fatal error: Cannot use anonymous class in constant expression in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_89() {
    check(r##"function f($a = new $x) {} echo "Done\n";"##, r##"Fatal error: Cannot use dynamic class name in constant expression in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_90() {
    check(r##"function f($a = new static) {} echo "Done\n";"##, r##"Fatal error: "static" is not allowed in compile-time constants in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_91() {
    check(r##"function f($a = new stdClass(...$x)) {} echo "Done\n";"##, r##"Fatal error: Argument unpacking in constant expressions is not supported in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_92() {
    check(r##"function f($a = new stdClass(...[1])) {} echo "Done\n";"##, r##"Fatal error: Argument unpacking in constant expressions is not supported in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_93() {
    check(r##"function f($a = new ArrayObject(array: [1], 2)) {} echo "Done\n";"##, r##"Fatal error: Cannot use positional argument after named argument in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_94() {
    check(r##"function f($a = new ArrayObject(array: [$x])) {} echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_95() {
    check(r##"function f($a = new ArrayObject([1], flags: 2)) { return count($a); } echo f(); echo "Done\n";"##, r##"1Done"##);
}

#[test]
fn p91_const_expr_96() {
    check(r##"function f($a = (object) ["x" => 1]) { return $a->x; } echo f(); echo "Done\n";"##, r##"1Done"##);
}

#[test]
fn p91_const_expr_97() {
    check(r##"function f($a = "x$y") {} echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_98() {
    check(r##"function f($a = fn() => 1) {} echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_99() {
    check(r##"function f($a = static fn() => 1) {} echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_100() {
    check(r##"function f($a = function () {}) {} echo "Done\n";"##, r##"Fatal error: Closures in constant expressions must be static in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_101() {
    check(r##"function f($a = static function () { return 5; }) { return $a(); } echo f(); echo "Done\n";"##, r##"5Done"##);
}

#[test]
fn p91_const_expr_102() {
    check(r##"function f($a = strlen(...)) { return $a("abc"); } echo f(); echo "Done\n";"##, r##"3Done"##);
}

#[test]
fn p91_const_expr_103() {
    check(r##"$f = function ($a = $x) {}; echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_104() {
    check(r##"$f = fn($a = g()) => 1; echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_105() {
    check(r##"class A { function m($a = $this) {} } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_106() {
    check(r##"class A { function m($a = $this->x) {} } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_107() {
    check(r##"class A { function m($a = self::X, $b = static::X) {} } echo "Done\n";"##, r##"Fatal error: "static::" is not allowed in compile-time constants in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_108() {
    check(r##"abstract class A { abstract function m($a = f()); } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_109() {
    check(r##"interface I { function m($a = $x); } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_110() {
    check(r##"const C = $x; echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_111() {
    check(r##"const C = f(); echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_112() {
    check(r##"const C = new stdClass; echo get_class(C); echo "Done\n";"##, r##"stdClassDone"##);
}

#[test]
fn p91_const_expr_113() {
    check(r##"const C = (object) []; echo get_class(C); echo "Done\n";"##, r##"stdClassDone"##);
}

#[test]
fn p91_const_expr_114() {
    check(r##"const C = "a$b"; echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_115() {
    check(r##"const C = 1, D = g(); echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_116() {
    check(r##"const C = fn() => 1; echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_117() {
    check(r##"const C = static function () { return 7; }; echo (C)(); echo "Done\n";"##, r##"7Done"##);
}

#[test]
fn p91_const_expr_118() {
    check(r##"namespace N; const C = \f(); echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_119() {
    check(r##"const C = isset($a); echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_120() {
    check(r##"const C = A::b(); echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_121() {
    check(r##"const C = [1, 2][$i]; echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_122() {
    check(r##"const C = __LINE__ ? 1 : $x; echo C; echo "Done\n";"##, r##"1Done"##);
}

#[test]
fn p91_const_expr_123() {
    check(r##"enum E: int { case A = f(); } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_124() {
    check(r##"enum E: int { case A = $x; } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_125() {
    check(r##"enum E: string { case A = "a$b"; } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_126() {
    check(r##"enum E: int { case A = 1 + 1; case B = self::A->value + 5; const X = new stdClass; } echo "Done\n";"##, r##"Fatal error: New expressions are not supported in this context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_127() {
    check(r##"enum E: int { const X = g(); case A = 1; } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_128() {
    check(r##"enum E { case A; const X = new E; } echo "Done\n";"##, r##"Fatal error: New expressions are not supported in this context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_129() {
    check(r##"#[A($x)] function f() {} echo "ok"; echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_130() {
    check(r##"#[A(f())] function f() {} echo "ok"; echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_131() {
    check(r##"#[A(new B)] function f() {} echo "ok"; echo "Done\n";"##, r##"okDone"##);
}

#[test]
fn p91_const_expr_132() {
    check(r##"#[A(new B($x))] class K {} echo "ok"; echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_133() {
    check(r##"#[A(...[1])] function f() {} echo "ok"; echo "Done\n";"##, r##"Fatal error: Cannot use unpacking in attribute argument list in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_134() {
    check(r##"#[A(a: 1, 2)] function f() {} echo "ok"; echo "Done\n";"##, r##"Fatal error: Cannot use positional argument after named argument in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_135() {
    check(r##"#[A(fn() => 1)] function f() {} echo "ok"; echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_136() {
    check(r##"#[A(static function () { return 1; })] function f() {} echo "ok"; echo "Done\n";"##, r##"okDone"##);
}

#[test]
fn p91_const_expr_137() {
    check(r##"#[A("a$b")] class K {} echo "ok"; echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_138() {
    check(r##"class K { #[A($x)] const C = 1; #[A(g())] public $p; #[A(isset($y))] function m(#[A($z)] $a) {} } echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_139() {
    check(r##"$f = #[A($x)] fn() => 1; echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_140() {
    check(r##"$o = new #[A(f())] class {}; echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_141() {
    check(r##"function f() { static $a = $x; } echo "ok"; echo "Done\n";"##, r##"okDone"##);
}

#[test]
fn p91_const_expr_142() {
    check(r##"function f() { static $a = g(); static $b = new stdClass; } echo "ok"; echo "Done\n";"##, r##"okDone"##);
}

#[test]
fn p91_const_expr_143() {
    check(r##"const A1 = 1; class V { const C = A1 + 2 * 3 - (4 / 2) % 5 ** 2; const D = self::C . "x" . PHP_EOL; const E = [1, "a" => 2, self::C => 3, ...[4, 5]]; const F = self::E["a"] ?? 9; const G = !A1 ? 1 : (A1 > 0 ? "p" : "n"); const H = A1 ?: 7; const I = ~A1 | 4 & 2 ^ 1 << 2 >> 1; const J = -A1 + +A1; const K = (int) "5" + (float) "1.5" . (string) 3 . (bool) 1; const L = (array) 1; const M = A1 <=> 2; const N = A1 == 1 && A1 != 2 || A1 === 1 xor A1 !== 3; const O = A1 < 2 and A1 <= 2 or A1 > 0; const P = __CLASS__ . __LINE__ . __FILE__ === "" ; const Q = self::class . V::class . \V::class; const R = array(1, 2, array(3)); const S = "plain \n \x41 {x}"; const T = 'single $x'; const U = null ?? 5; const W = PHP_INT_MAX; const X = \PHP_VERSION_ID >= 80000; const Y = namespace\A1; const Z = "abc"[1]; } var_dump(V::C, V::E, V::F, V::G, V::H, V::I, V::J, V::K, V::L, V::M, V::N, V::O, V::Q, V::R, V::S, V::T, V::U, V::X, V::Y, V::Z); echo "Done\n";"##, r##"int(5)
array(5) {
  [0]=>
  int(1)
  ["a"]=>
  int(2)
  [5]=>
  int(3)
  [6]=>
  int(4)
  [7]=>
  int(5)
}
int(2)
string(1) "p"
int(1)
int(-2)
int(0)
string(5) "6.531"
array(1) {
  [0]=>
  int(1)
}
int(-1)
bool(false)
bool(true)
string(3) "VVV"
array(3) {
  [0]=>
  int(1)
  [1]=>
  int(2)
  [2]=>
  array(1) {
    [0]=>
    int(3)
  }
}
string(13) "plain 
 A {x}"
string(9) "single $x"
int(5)
bool(true)
int(1)
string(1) "b"
Done"##);
}

#[test]
fn p91_const_expr_144() {
    check(r##"class V2 { const H = <<<EOT
  plain heredoc
  EOT; const N = <<<'EOT'
  now $doc
  EOT; public $p = <<<EOT
  x
  EOT; } var_dump(V2::H, V2::N, (new V2)->p); echo "Done\n";"##, r##"string(13) "plain heredoc"
string(8) "now $doc"
string(1) "x"
Done"##);
}

#[test]
fn p91_const_expr_145() {
    check(r##"enum Su: string { case H = "h"; case S = "s"; const D = self::H; const V = self::H->value . "x"; const N = self::S?->name; const ARR = [self::H->value => 1]; } class V3 { const C = Su::H; const D = Su::H->value; public $p = Su::S; public array $q = [Su::H, Su::D]; function f($a = Su::H, $b = Su::V, $c = Su::H->name) { return $b . $c; } } var_dump(Su::V, Su::N, Su::ARR, V3::D, (new V3)->f()); echo "Done\n";"##, r##"string(2) "hx"
string(1) "S"
array(1) {
  ["h"]=>
  int(1)
}
string(1) "h"
string(3) "hxH"
Done"##);
}

#[test]
fn p91_const_expr_146() {
    check(r##"class V4 { public $a = 1, $b = [1, 2], $c = self::X, $d = PHP_INT_SIZE * 2; static $s = ["k" => self::X]; const X = 10; public ?V4 $n = null; public int|string $u = "s"; protected static array $t = []; var $v = -1.5; public readonly int $r; } var_dump((new V4)->c, V4::$s); echo "Done\n";"##, r##"int(10)
array(1) {
  ["k"]=>
  int(10)
}
Done"##);
}

#[test]
fn p91_const_expr_147() {
    check(r##"function v5($a = 1, $b = [], $c = null, $d = PHP_INT_MAX, $e = M_PI * 2, $f = "x" . "y", $g = [1, 2][0], $h = new ArrayObject([1, 2], 0), $i = new ArrayObject(array: [3]), $j = new stdClass(), $k = strlen(...), $l = static function ($z = new stdClass) { return 1; }, $m = (object) ["a" => 1], $n = E_ALL & ~E_NOTICE, $o = self::class === 1 ? 2 : 3) {}  echo "ok"; echo "Done\n";"##, r##"Fatal error: Cannot use "self" when no class scope is active in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_148() {
    check(r##"class V6 { function m($a = self::A, $b = parent::class . "x", $c = new self, $d = new parent(1), $e = static::class . "") {} const A = 1; } echo "ok"; echo "Done\n";"##, r##"Fatal error: Cannot use "parent" when current class scope has no parent in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_149() {
    check(r##"class V7 { function __construct(public readonly array $a = [], protected ?Closure $c = null, private $d = new ArrayObject(), public $e = V7::class) {} } echo count((new V7)->a); echo "Done\n";"##, r##"0Done"##);
}

#[test]
fn p91_const_expr_150() {
    check(r##"const G1 = 1, G2 = G1 + 1, G3 = [G1, G2], G4 = new ArrayObject([1]), G5 = strtoupper(...), G6 = static function () { return G2; }, G7 = (object) ["a" => G1], G8 = G3[1], G9 = G4 ?? 1; echo G2, count(G4), (G5)("a"), (G6)(), G7->a, G8; echo "Done\n";"##, r##"21A212Done"##);
}

#[test]
fn p91_const_expr_151() {
    check(r##"namespace Nv; const C1 = \strlen(...); const C2 = namespace\C1; const C3 = \PHP_OS_FAMILY . __NAMESPACE__; class K { const A = \Nv\K::class . K::B; const B = __CLASS__ . __FUNCTION__ . __METHOD__ . __DIR__ === 1; } echo (C1)("abcd"), C3 !== "", K::A; echo "Done\n";"##, r##"41Nv\KDone"##);
}

#[test]
fn p91_const_expr_152() {
    check(r##"#[Attr(1, "a", [1, 2], Foo::BAR, new Baz(1, x: 2), self::class, name: PHP_EOL, cb: static function () { return 1; }, f: strlen(...))] class V8 { #[A1(self::X)] const X = 1; #[A2(V8::X + 1)] public $p = 2; #[A3] function m(#[A4(new stdClass)] $a = 1) {} } #[A5(E_ALL)] function v8() {} #[A6] enum V8e { #[A7(1)] case A; } echo "ok"; echo "Done\n";"##, r##"okDone"##);
}

#[test]
fn p91_const_expr_153() {
    check(r##"class V9 { const A = B9::X; const C = [B9::class => B9::X, "k" => self::A]; const D = B9::{"X"}; const E = B9::{self::N}; const N = "X"; } class B9 { const X = 5; } var_dump(V9::C, V9::D, V9::E); echo "Done\n";"##, r##"array(2) {
  ["B9"]=>
  int(5)
  ["k"]=>
  int(5)
}
int(5)
int(5)
Done"##);
}

#[test]
fn p91_const_expr_154() {
    check(r##"class Va { const F = Va::m(...); const G = self::m(...); const H = parent::class ?? 1; static function m() { return 3; } public $cb = [self::class, "m"]; } class Vb extends Va { const I = parent::m(...); const J = parent::F; } echo (Va::F)(), (Va::G)(), (Vb::I)(); echo "Done\n";"##, r##"Fatal error: Cannot use "parent" when current class scope has no parent in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_155() {
    check(r##"trait Vt { public $tp = self::class; public static $ts = [1, 2]; const TC = __TRAIT__ . self::class; function f($a = self::TC, $b = static::class . "", $c = __CLASS__) { return $a; } } class Vu { use Vt; } echo (new Vu)->f(); echo "Done\n";"##, r##"Fatal error: static::class cannot be used for compile-time class name resolution in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_156() {
    check(r##"function v10() { static $a = f10(); static $b = new stdClass, $c = $GLOBALS, $d = 1 + 1; return 1; } function f10() { return 2; } echo v10(); echo "Done\n";"##, r##"1Done"##);
}

#[test]
fn p91_const_expr_157() {
    check(r##"class Vk { const A = 1 ? 2 : 3; const B = 0 ?: 4; const C = null ?? 5; const D = (1) + (2); const E = ((1 + 2)) * 3; const F = 1 ? Vk::A : $nope; const G = 0 && $nope; const H = 1 || nope(); const I = "x" ?? nope(); const J = false ? nope() : 6; const K = true ?: $nope; } var_dump(Vk::F, Vk::G, Vk::H, Vk::I, Vk::J, Vk::K); echo "Done\n";"##, r##"int(2)
bool(false)
bool(true)
string(1) "x"
int(6)
bool(true)
Done"##);
}

#[test]
fn p91_const_expr_158() {
    check(r##"declare(strict_types=1); declare(ticks=1); class Vl { const int A = 1; final public const string B = "b"; public function __construct(public int $x = self::A, public string $y = self::B . "c") {} } echo (new Vl)->y; echo "Done\n";"##, r##"bcDone"##);
}

#[test]
fn p91_const_expr_159() {
    check(r##"class Vn { public $h { get => 1; } public $i = 5 { set => $value * 2; } public function __construct(public $j = new stdClass { get => $this->j; }) {} } echo (new Vn)->h; echo "Done\n";"##, r##"1Done"##);
}

#[test]
fn p91_const_expr_160() {
    check(r##"class Vo { const A = PHP_VERSION_ID > 1 ? "new" : $old; const B = PHP_INT_SIZE === 8 && true; const C = M_PI > 3 ? 1 : nope(); const D = E_ALL ?: $x; const E = PHP_OS ?? $y; } echo Vo::A, Vo::C; echo "Done\n";"##, r##"new1Done"##);
}

#[test]
fn p91_const_expr_161() {
    check(r##"class Vp { const A = ["a" => ["b" => ["c" => 1]]]["a"]["b"]["c"]; const B = [1, 2, 3][2]; const C = "str"[0] . "ing"[-1]; const D = [...self::E, ...[3]]; const E = [1, 2]; const F = ["x" => 1, ...["y" => 2]]; } var_dump(Vp::A, Vp::B, Vp::C, Vp::D, Vp::F); echo "Done\n";"##, r##"int(1)
int(3)
string(2) "sg"
array(3) {
  [0]=>
  int(1)
  [1]=>
  int(2)
  [2]=>
  int(3)
}
array(2) {
  ["x"]=>
  int(1)
  ["y"]=>
  int(2)
}
Done"##);
}

#[test]
fn p91_const_expr_162() {
    check(r##"class Vq { public function f(int $a = PHP_INT_MIN, float $b = -0.0, ?string $c = null, array $d = [PHP_INT_MAX => 1], bool $e = !true, $f = +1, $g = -PHP_INT_MAX - 1, $h = 0x10 | 0b11, $i = 1_000, $j = 1e3, $k = "a" . 1 . 1.5 . true) { return $k; } } echo (new Vq)->f(); echo "Done\n";"##, r##"a11.51Done"##);
}

#[test]
fn p91_const_expr_163() {
    check(r##"function v11($a = new SplObjectStorage, $b = new \ArrayIterator([1]), $c = new namespace\Foo11(1, 2, key: [new stdClass])) {} class Foo11 {} echo "ok"; echo "Done\n";"##, r##"okDone"##);
}

#[test]
fn p91_const_expr_164() {
    check(r##"class Vr { const A = __LINE__ + 1; const B = __FUNCTION__ . __METHOD__ . __NAMESPACE__; const C = \E_ALL; const D = TRUE; const E = Null; const F = INF; const G = NAN; const H = PHP_FLOAT_EPSILON * 2.0; } var_dump(Vr::D, Vr::E); echo "Done\n";"##, r##"bool(true)
NULL
Done"##);
}

#[test]
fn p91_const_expr_165() {
    check(r##"abstract class Vs { public function __construct(protected array $opts = ["a" => self::DEF, "b" => [self::DEF, null]], private readonly \Closure|null $fn = null) {} const DEF = "d"; } echo "ok"; echo "Done\n";"##, r##"okDone"##);
}

#[test]
fn p91_const_expr_166() {
    check(r##"class Vv { const CB = static function (int $x = 2, $y = [1]): int { $z = $x + 1; return $z * count($y); }; const CB2 = static function () { return static fn($q) => $q + 1; }; } echo (Vv::CB)(), (Vv::CB2)()(1); echo "Done\n";"##, r##"32Done"##);
}

#[test]
fn p91_const_expr_167() {
    check(r##"class Vw { const A = 'a' . "b" . <<<X
 c
 X; const B = [self::A => self::A]; const C = self::B[self::A][0]; } var_dump(Vw::C); echo "Done\n";"##, r##"string(1) "a"
Done"##);
}

#[test]
fn p91_const_expr_168() {
    check(r##"if (true) { class Vx { const A = 1; public $p = [self::A]; } function vx($a = Vx::A) { return $a; } } echo vx(); echo "Done\n";"##, r##"1Done"##);
}

#[test]
fn p91_const_expr_169() {
    check(r##"class Vy { const A = self::B ?? 1; const B = null; const C = self::A ?: self::B; const D = self::B?->x; const E = self::A ? self::A : self::B; const F = self::A && self::B; } var_dump(Vy::A, Vy::C, Vy::F); echo "Done\n";"##, r##"int(1)
int(1)
bool(false)
Done"##);
}

#[test]
fn p91_const_expr_170() {
    check(r##"class M1 {
  const A = 1;
  const B =
    [1,
     $x];
} echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 3
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_171() {
    check(r##"function m2(
  $a,
  $b = [
    1,
    f()
  ]
) {} echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 3
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_172() {
    check(r##"class M3 {
  public $a = 1,
    $b =
      $x;
} echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 2
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_173() {
    check(r##"const M4 =
  1 +
  g(); echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_174() {
    check(r##"enum M5: int {
  case A =
    1 +
    $x;
} echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 2
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_175() {
    check(r##"#[A(
 1,
 $x
)]
function m6() {} echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 5
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_176() {
    check(r##"class M7 {
  function f(
    $a = 1,
    $b = new
      class {}
  ) {}
} echo "Done\n";"##, r##"Fatal error: Cannot use anonymous class in constant expression in Command line code on line 4
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_177() {
    check(r##"class M8 {
  const A = [
    "k" =>
      new
      stdClass,
  ];
} echo "Done\n";"##, r##"Fatal error: New expressions are not supported in this context in Command line code on line 2
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_178() {
    check(r##"class M9 {
  const A
    =
    function () {
      return 1;
    };
} echo "Done\n";"##, r##"Fatal error: Closures in constant expressions must be static in Command line code on line 2
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_179() {
    check(r##"class Ma {
  const A = [
    1,
    (object)
      [],
  ];
} echo "Done\n";"##, r##"Fatal error: Object casts are not supported in this context in Command line code on line 2
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_180() {
    check(r##"function mb($a
  = 
  [1,
  $c::X]
) {} echo "Done\n";"##, r##"Fatal error: Dynamic class names are not allowed in compile-time class constant references in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_181() {
    check(r##"class Mc {
 #[X]
 public
  $a
  =
  f();
} echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 4
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_182() {
    check(r##"class Md {
  const A = 1,
    B = 2,
    C = [
      $z
    ];
} echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 2
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_183() {
    check(r##"#[A(
 $x
)]
class Me {} echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 4
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_184() {
    check(r##"class Mf {
 #[A(
  g()
 )]
 public function
  h() {}
} echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 5
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_185() {
    check(r##"class Mg {
  function f(
   #[A($x)]
   $p
  ) {}
} echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 4
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_186() {
    check(r##"function mh() {
  return #[A(
   $x)] function () {};
} echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 3
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_187() {
    check(r##"class Mi {
 public
  const
   A = 1, B
   = $x;
} echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 4
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_188() {
    check(r##"class Mk {
 #[A(
  $x)]
 const
  C = 1;
 #[B(f())]
 public
  $p;
} echo "Done\n";"##, r##"Fatal error: Constant expression contains invalid operations in Command line code on line 5
Stack trace:
#0 {main}"##);
}

#[test]
fn p91_const_expr_189() {
    check(r##"class R2 { const C = ("R2")::X; const X = 1; } echo R2::C; echo "Done\n";"##, r##"1Done"##);
}

#[test]
fn p91_const_expr_190() {
    check(r##"function fq($a = new ("ArrayObject")) { return get_class($a); } echo fq(); echo "Done\n";"##, r##"ArrayObjectDone"##);
}

#[test]
fn p91_const_expr_191() {
    check(r##"class R3 { const N = "R3"; const C = (self::N)::X; const X = 2; } echo "Done\n";"##, r##"Done"##);
}

#[test]
fn p91_const_expr_192() {
    check(r##"class R4 { const C = ("R4")::m(...); static function m() { return 4; } } echo (R4::C)(); echo "Done\n";"##, r##"4Done"##);
}

#[test]
fn p91_const_expr_193() {
    check(r##"class R5 { const C = ("R5")::class; } echo "Done\n";"##, r##"Done"##);
}

#[test]
fn p91_const_expr_194() {
    check(r##"class R6 { const C = (R6::class)::X; const X = 6; } echo R6::C; echo "Done\n";"##, r##"6Done"##);
}
