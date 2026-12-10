//! S-195 p.89 — write contexts Zend refuses at compile time (a call result, a nullsafe chain, a temporary,
//! list() patterns, isset() on an expression, [] for reading) with the valid look-alikes, and the uncaught throw
//! of a shutdown function. Expected output = PHP 8.5.7 on the same script.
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
fn p89_write_context_0() {
    check(r##"$a = []; echo $a[]; echo "Done\n";"##, r##"
Fatal error: Cannot use [] for reading in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_1() {
    check(r##"$a = []; $b = $a[]; echo "Done\n";"##, r##"
Fatal error: Cannot use [] for reading in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_2() {
    check(r##"$a = []; echo $a[][1]; echo "Done\n";"##, r##"
Fatal error: Cannot use [] for reading in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_3() {
    check(r##"$a = []; $a[] ??= 1; var_dump($a); echo "Done\n";"##, r##"
Fatal error: Cannot use [] for reading in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_4() {
    check(r##"$a = []; isset($a[]); echo "Done\n";"##, r##"
Fatal error: Cannot use [] for reading in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_5() {
    check(r##"$a = []; unset($a[]); echo "Done\n";"##, r##"
Fatal error: Cannot use [] for unsetting in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_6() {
    check(r##"$a = []; echo empty($a[]); echo "Done\n";"##, r##"
Fatal error: Cannot use [] for reading in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_7() {
    check(r##"$a = []; foreach ($a[] as $v) {} echo "Done\n";"##, r##"
Fatal error: Cannot use [] for reading in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_8() {
    check(r##"$a = []; $x = [$a[]]; echo "Done\n";"##, r##"
Fatal error: Cannot use [] for reading in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_9() {
    check(r##"$a=[]; [$a[], $a[]] = [1,2]; var_dump($a); echo "Done\n";"##, r##"array(2) {
  [0]=>
  int(1)
  [1]=>
  int(2)
}
Done"##);
}

#[test]
fn p89_write_context_10() {
    check(r##"$a = []; return $a[]; echo "Done\n";"##, r##"
Fatal error: Cannot use [] for reading in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_11() {
    check(r##"function f() { $a = []; yield $a[]; } echo "Done\n";"##, r##"
Fatal error: Cannot use [] for reading in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_12() {
    check(r##"$a = []; $b = &$a[]; $b = 1; var_dump($a); echo "Done\n";"##, r##"array(1) {
  [0]=>
  &int(1)
}
Done"##);
}

#[test]
fn p89_write_context_13() {
    check(r##"function g(&$r) { $r = 5; } $a = []; g($a[]); var_dump($a); echo "Done\n";"##, r##"array(1) {
  [0]=>
  int(5)
}
Done"##);
}

#[test]
fn p89_write_context_14() {
    check(r##"$a = []; echo "x{$a[]}"; echo "Done\n";"##, r##"
Fatal error: Cannot use [] for reading in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_15() {
    check(r##"$a = []; $a[][] = 1; var_dump($a); echo "Done\n";"##, r##"array(1) {
  [0]=>
  array(1) {
    [0]=>
    int(1)
  }
}
Done"##);
}

#[test]
fn p89_write_context_16() {
    check(r##"$a = []; echo $a[] ?? 1; echo "Done\n";"##, r##"
Fatal error: Cannot use [] for reading in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_17() {
    check(r##"$o = new stdClass; echo $o->p[]; echo "Done\n";"##, r##"
Fatal error: Cannot use [] for reading in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_18() {
    check(r##"class K { static $s = []; } echo K::$s[]; echo "Done\n";"##, r##"
Fatal error: Cannot use [] for reading in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_19() {
    check(r##"$a = []; $x = $a[] + 1; echo "Done\n";"##, r##"
Fatal error: Cannot use [] for reading in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_20() {
    check(r##"$a = []; $f = fn() => $a[]; echo "Done\n";"##, r##"
Fatal error: Cannot use [] for reading in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_21() {
    check(r##"$a = []; list($a[]) = [1]; var_dump($a); echo "Done\n";"##, r##"array(1) {
  [0]=>
  int(1)
}
Done"##);
}

#[test]
fn p89_write_context_22() {
    check(r##"$a=[]; $x = (int) $a[]; echo "Done\n";"##, r##"
Fatal error: Cannot use [] for reading in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_23() {
    check(r##"$a = []; if ($a[]) {} echo "Done\n";"##, r##"
Fatal error: Cannot use [] for reading in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_24() {
    check(r##"$a = []; $a[] = $a[]; echo "Done\n";"##, r##"
Fatal error: Cannot use [] for reading in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_25() {
    check(r##"strlen("x") = 1; echo "Done\n";"##, r##"
Fatal error: Can't use function return value in write context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_26() {
    check(r##"strlen("x")[0] = 1; echo "Done\n";"##, r##"
Fatal error: Cannot use result of built-in function in write context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_27() {
    check(r##"f() = 1; echo "Done\n";"##, r##"
Fatal error: Can't use function return value in write context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_28() {
    check(r##"function f() { return []; } f()[0] = 1; echo "ok"; echo "Done\n";"##, r##"okDone"##);
}

#[test]
fn p89_write_context_29() {
    check(r##"function f() { return []; } f()[] = 1; echo "ok"; echo "Done\n";"##, r##"okDone"##);
}

#[test]
fn p89_write_context_30() {
    check(r##"function f() {} f()->p = 1; echo "Done\n";"##, r##"
Fatal error: Uncaught Error: Attempt to assign property "p" on null in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##);
}

#[test]
fn p89_write_context_31() {
    check(r##"function f() {} unset(f()[0]); echo "Done\n";"##, r##"Done"##);
}

#[test]
fn p89_write_context_32() {
    check(r##"function f() {} $x = &f(); echo "Done\n";"##, r##"Notice: Only variables should be assigned by reference in Command line code on line 1
Done"##);
}

#[test]
fn p89_write_context_33() {
    check(r##"function f() {} f()++; echo "Done\n";"##, r##"
Fatal error: Can't use function return value in write context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_34() {
    check(r##"function f() {} f() .= 1; echo "Done\n";"##, r##"
Fatal error: Can't use function return value in write context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_35() {
    check(r##"function f() {} f() ??= 1; echo "Done\n";"##, r##"
Fatal error: Can't use function return value in write context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_36() {
    check(r##"function f() {} [f()] = [1]; echo "Done\n";"##, r##"
Fatal error: Can't use function return value in write context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_37() {
    check(r##"function f() {} foreach ([1] as f()) {} echo "Done\n";"##, r##"
Fatal error: Can't use function return value in write context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_38() {
    check(r##"class C { function m() {} } $o = new C; $o->m() = 1; echo "Done\n";"##, r##"
Fatal error: Can't use method return value in write context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_39() {
    check(r##"class C { static function m() {} } C::m() = 1; echo "Done\n";"##, r##"
Fatal error: Can't use method return value in write context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_40() {
    check(r##"class C { static function m() {} } C::m()[0] = 1; echo "ok"; echo "Done\n";"##, r##"okDone"##);
}

#[test]
fn p89_write_context_41() {
    check(r##"class C { function m() {} } $o = new C; $o->m()++; echo "Done\n";"##, r##"
Fatal error: Can't use method return value in write context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_42() {
    check(r##"class C { function m() {} } $o = new C; unset($o->m()); echo "Done\n";"##, r##"
Fatal error: Can't use method return value in write context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_43() {
    check(r##"class C { function m() {} } $o = new C; $x = &$o->m(); echo "ok"; echo "Done\n";"##, r##"Notice: Only variables should be assigned by reference in Command line code on line 1
okDone"##);
}

#[test]
fn p89_write_context_44() {
    check(r##"isset(strlen("x")); echo "Done\n";"##, r##"
Fatal error: Cannot use isset() on the result of an expression (you can use "null !== expression" instead) in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_45() {
    check(r##"isset(1 + 1); echo "Done\n";"##, r##"
Fatal error: Cannot use isset() on the result of an expression (you can use "null !== expression" instead) in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_46() {
    check(r##"empty(f()); echo "Done\n";"##, r##"
Fatal error: Uncaught Error: Call to undefined function f() in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##);
}

#[test]
fn p89_write_context_47() {
    check(r##"[1] = [2]; echo "Done\n";"##, r##"
Fatal error: Assignments can only happen to writable values in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_48() {
    check(r##"[$a + 1] = [2]; echo "Done\n";"##, r##"
Fatal error: Assignments can only happen to writable values in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_49() {
    check(r##"[] = [1]; echo "Done\n";"##, r##"
Fatal error: Cannot use empty list in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_50() {
    check(r##"list() = [1]; echo "Done\n";"##, r##"
Fatal error: Cannot use empty list in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_51() {
    check(r##"[$a, [$b, ]] = [1, [2]]; echo $a, $b; echo "Done\n";"##, r##"12Done"##);
}

#[test]
fn p89_write_context_52() {
    check(r##"[, , ] = [1]; echo "Done\n";"##, r##"
Fatal error: Cannot use empty list in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_53() {
    check(r##"$x = [1, , 2]; echo "Done\n";"##, r##"
Fatal error: Cannot use empty array elements in arrays in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_54() {
    check(r##"$x = [, 1]; echo "Done\n";"##, r##"
Fatal error: Cannot use empty array elements in arrays in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_55() {
    check(r##"$x = array(1, , 2); echo "Done\n";"##, r##"
Fatal error: Cannot use empty array elements in arrays in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_56() {
    check(r##"[$a, ...$b] = [1, 2]; echo "Done\n";"##, r##"
Fatal error: Spread operator is not supported in assignments in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_57() {
    check(r##"[...$b] = [1]; echo "Done\n";"##, r##"
Fatal error: Spread operator is not supported in assignments in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_58() {
    check(r##"["k" => $a, $b] = [1]; echo "Done\n";"##, r##"
Fatal error: Cannot mix keyed and unkeyed array entries in assignments in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_59() {
    check(r##"[$a, "k" => $b] = [1]; echo "Done\n";"##, r##"
Fatal error: Cannot mix keyed and unkeyed array entries in assignments in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_60() {
    check(r##"list(list()) = [1]; echo "Done\n";"##, r##"
Fatal error: Cannot use empty list in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_61() {
    check(r##"(new stdClass)->p = 1; echo "ok"; echo "Done\n";"##, r##"
Fatal error: Cannot use temporary expression in write context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_62() {
    check(r##"new stdClass()->p = 1; echo "ok"; echo "Done\n";"##, r##"
Fatal error: Cannot use temporary expression in write context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_63() {
    check(r##"$a?->b = 1; echo "Done\n";"##, r##"
Fatal error: Can't use nullsafe operator in write context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_64() {
    check(r##"$a?->b["x"] = 1; echo "Done\n";"##, r##"
Fatal error: Can't use nullsafe operator in write context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_65() {
    check(r##"$a?->b++; echo "Done\n";"##, r##"
Fatal error: Can't use nullsafe operator in write context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_66() {
    check(r##"unset($a?->b); echo "Done\n";"##, r##"
Fatal error: Can't use nullsafe operator in write context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_67() {
    check(r##"$x = &$a?->b; echo "Done\n";"##, r##"
Fatal error: Cannot take reference of a nullsafe chain in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_68() {
    check(r##"foreach ([1] as $a?->b) {} echo "Done\n";"##, r##"
Fatal error: Can't use nullsafe operator in write context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_69() {
    check(r##"[$a?->b] = [1]; echo "Done\n";"##, r##"
Fatal error: Assignments can only happen to writable values in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_70() {
    check(r##"$a?->b(); echo "Done\n";"##, r##"Warning: Undefined variable $a in Command line code on line 1
Done"##);
}

#[test]
fn p89_write_context_71() {
    check(r##"$this->p = 1; echo "Done\n";"##, r##"
Fatal error: Uncaught Error: Using $this when not in object context in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##);
}

#[test]
fn p89_write_context_72() {
    check(r##"$a = 5; $a::class; echo "Done\n";"##, r##"
Fatal error: Uncaught TypeError: Cannot use "::class" on int in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##);
}

#[test]
fn p89_write_context_73() {
    check(r##"echo static::class; echo "Done\n";"##, r##"
Fatal error: Uncaught Error: Cannot use "static" in the global scope in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##);
}

#[test]
fn p89_write_context_74() {
    check(r##"[list($a)] = [[1]]; echo "Done\n";"##, r##"
Fatal error: Cannot mix [] and list() in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_75() {
    check(r##"list([$a]) = [[1]]; echo "Done\n";"##, r##"
Fatal error: Cannot mix [] and list() in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_76() {
    check(r##"[array($a)] = [[1]]; echo "Done\n";"##, r##"
Fatal error: Cannot assign to array(), use [] instead in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_77() {
    check(r##"["k" => $a, , ] = []; echo "Done\n";"##, r##"
Fatal error: Cannot use empty array entries in keyed array assignment in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_78() {
    check(r##"$a = ["x" => [1]]; ["x" => [$b]] = $a; [$c, [$d, $e]] = [1, [2, 3]]; [, $f] = [1, 2]; list(, , $g) = [1, 2, 3]; echo $b, $c, $d, $e, $f, $g; echo "Done\n";"##, r##"112323Done"##);
}

#[test]
fn p89_write_context_79() {
    check(r##"class Q { public $p = []; static $s = []; function f() { $this->p[] = 1; self::$s["k"][] = 2; static::$s[] = 3; $this->g()->p = 5; $x = &$this->p[0]; [$this->p[1], self::$s[9]] = [7, 8]; foreach ([1] as $this->p[2]) {} foreach ([[1, 2]] as [$a, $this->p[3]]) {} unset($this->p[0], self::$s["k"]); $this->p[2]++; --self::$s[9]; return count($this->p); } function g() { return $this; } } echo (new Q)->f(); echo "Done\n";"##, r##"
Fatal error: Uncaught Error: Cannot use a scalar value as an array in Command line code:1
Stack trace:
#0 Command line code(1): Q->f()
#1 {main}
  thrown in Command line code on line 1"##);
}

#[test]
fn p89_write_context_80() {
    check(r##"function r() { static $a = []; return $a; } $x = &r(); echo "ok"; echo "Done\n";"##, r##"Notice: Only variables should be assigned by reference in Command line code on line 1
okDone"##);
}

#[test]
fn p89_write_context_81() {
    check(r##"$o = new stdClass; $o->a = new stdClass; $o->a->b["c"] = 1; $o?->a; isset($o?->a->b); echo $o?->a?->b["c"]; echo "Done\n";"##, r##"1Done"##);
}

#[test]
fn p89_write_context_82() {
    check(r##"$s = "abc"; $s[0] = "x"; $s[1] .= "y"; echo "Done\n";"##, r##"
Fatal error: Uncaught Error: Cannot use assign-op operators with string offsets in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##);
}

#[test]
fn p89_write_context_83() {
    check(r##"namespace N; strlen("foo")[0] = 1; echo "Done\n";"##, r##"
Fatal error: Uncaught Error: Cannot use a scalar value as an array in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##);
}

#[test]
fn p89_write_context_84() {
    check(r##"\strlen("foo")[0] = 1; echo "Done\n";"##, r##"
Fatal error: Cannot use result of built-in function in write context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_85() {
    check(r##"$ref =& strlen("foo"); echo "Done\n";"##, r##"
Fatal error: Cannot use result of built-in function in write context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_86() {
    check(r##"strlen("foo")[0] ??= 123; echo "Done\n";"##, r##"
Fatal error: Cannot use result of built-in function in write context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_87() {
    check(r##"count([1])[0] = 1; echo "Done\n";"##, r##"
Fatal error: Cannot use result of built-in function in write context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_88() {
    check(r##"$x = [1, 2, , 4]; echo "Done\n";"##, r##"
Fatal error: Cannot use empty array elements in arrays in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_89() {
    check(r##"$x = [
1,
2,
,
4]; echo "Done\n";"##, r##"
Fatal error: Cannot use empty array elements in arrays in Command line code on line 3
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_90() {
    check(r##"$x = array(,); echo "Done\n";"##, r##"
Fatal error: Cannot use empty array elements in arrays in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_91() {
    check(r##"foreach ([[1]] as [, $a]) { echo $a ?? "n"; } echo "Done\n";"##, r##"Warning: Undefined array key 1 in Command line code on line 1
nDone"##);
}

#[test]
fn p89_write_context_92() {
    check(r##"foreach ([[1]] as []) {} echo "Done\n";"##, r##"
Fatal error: Cannot use empty list in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_93() {
    check(r##"foreach ([[1]] as [$a, ...$b]) {} echo "Done\n";"##, r##"
Fatal error: Spread operator is not supported in assignments in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_94() {
    check(r##"(function () { yield; })()->current()->p = 1; echo "Done\n";"##, r##"
Fatal error: Uncaught Error: Attempt to assign property "p" on null in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##);
}

#[test]
fn p89_write_context_95() {
    check(r##"$a = [new stdClass]; $a[0]->p = 1; ($a[0])->q = 2; ($a)[0]->r = 3; echo count((array) $a[0]); echo "Done\n";"##, r##"3Done"##);
}

#[test]
fn p89_write_context_96() {
    check(r##"A::$b = 1; echo "Done\n";"##, r##"
Fatal error: Uncaught Error: Class "A" not found in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##);
}

#[test]
fn p89_write_context_97() {
    check(r##"A::B[0] = 1; echo "Done\n";"##, r##"
Fatal error: Cannot use temporary expression in write context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_98() {
    check(r##"FOO[0] = 1; echo "Done\n";"##, r##"
Fatal error: Cannot use temporary expression in write context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_99() {
    check(r##""str"[0] = 1; echo "Done\n";"##, r##"
Fatal error: Cannot use temporary expression in write context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_100() {
    check(r##"[1, 2][0] = 3; echo "Done\n";"##, r##"
Fatal error: Cannot use temporary expression in write context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_101() {
    check(r##"($a ?: $b)->p = 1; echo "Done\n";"##, r##"
Fatal error: Cannot use temporary expression in write context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_102() {
    check(r##"(clone $a)->p = 1; echo "Done\n";"##, r##"
Fatal error: Cannot use result of built-in function in write context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_103() {
    check(r##"$a?->m()->p = 1; echo "Done\n";"##, r##"
Fatal error: Can't use nullsafe operator in write context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_104() {
    check(r##"$a->m()?->p = 1; echo "Done\n";"##, r##"
Fatal error: Can't use nullsafe operator in write context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_105() {
    check(r##"$a?->b->m()->p = 1; echo "Done\n";"##, r##"
Fatal error: Can't use nullsafe operator in write context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_106() {
    check(r##"(new stdClass)->m()->p = 1; echo "Done\n";"##, r##"
Fatal error: Uncaught Error: Call to undefined method stdClass::m() in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##);
}

#[test]
fn p89_write_context_107() {
    check(r##"new stdClass()->a->b = 1; echo "Done\n";"##, r##"
Fatal error: Cannot use temporary expression in write context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_108() {
    check(r##"unset((new stdClass)->p); echo "Done\n";"##, r##"
Fatal error: Cannot use temporary expression in write context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_109() {
    check(r##"$x = &(new stdClass)->p; echo "Done\n";"##, r##"
Fatal error: Cannot use temporary expression in write context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_110() {
    check(r##"(new stdClass)->p++; echo "Done\n";"##, r##"
Fatal error: Cannot use temporary expression in write context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_111() {
    check(r##"(new stdClass)->p .= "a"; echo "Done\n";"##, r##"
Fatal error: Cannot use temporary expression in write context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_112() {
    check(r##"(new stdClass)->p[] = 1; echo "Done\n";"##, r##"
Fatal error: Cannot use temporary expression in write context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_113() {
    check(r##"class D { function __destruct() { echo "d\n"; } } register_shutdown_function(function () { try { throw new Exception("q"); } catch (Exception $e) { echo $e->getTraceAsString(), "\n"; } }); $d = new D; echo "a\n"; echo "Done\n";"##, r##"a
Done
#0 [internal function]: {closure:Command line code:1}()
#1 {main}
d"##);
}

#[test]
fn p89_write_context_114() {
    check(r##"function h() { throw new Exception("h"); } register_shutdown_function("h"); register_shutdown_function(function () { echo "second\n"; }); echo "Done\n";"##, r##"Done

Fatal error: Uncaught Exception: h in Command line code:1
Stack trace:
#0 [internal function]: h()
#1 {main}
  thrown in Command line code on line 1"##);
}

#[test]
fn p89_write_context_115() {
    check(r##"register_shutdown_function(function () { echo "in\n"; nofn(); echo "after\n"; }); register_shutdown_function(function () { echo "second\n"; }); eval("function f(): void { return 1; }"); echo "Done\n";"##, r##"
Fatal error: A void function must not return a value in Command line code(1) : eval()'d code on line 1
Stack trace:
#0 {main}
in

Fatal error: Uncaught Error: Call to undefined function nofn() in Command line code:1
Stack trace:
#0 [internal function]: {closure:Command line code:1}()
#1 {main}
  thrown in Command line code on line 1"##);
}

#[test]
fn p89_write_context_116() {
    check(r##"set_exception_handler(function ($e) { echo "handled ", $e->getMessage(), "\n"; }); register_shutdown_function(function () { throw new Exception("s1"); }); register_shutdown_function(function () { echo "second\n"; }); echo "Done\n";"##, r##"Done
handled s1
second"##);
}

#[test]
fn p89_write_context_117() {
    check(r##"$x = fn(): never => throw new Exception("Here"); try { $x(); } catch (Exception $e) { echo $e->getMessage(), "\n"; } $y = fn(): never => 42; echo "ok\n"; echo "Done\n";"##, r##"Here
ok
Done"##);
}

#[test]
fn p89_write_context_118() {
    check(r##"list(y|>y)=y; echo "Done\n";"##, r##"Fatal error: Can't use function return value in write context in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_119() {
    check(r##"foreach ([] as list($k) => $v) {} echo "Done\n";"##, r##"Fatal error: Cannot use list as key element in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_120() {
    check(r##"foreach ([] as &$k => $v) {} echo "Done\n";"##, r##"Fatal error: Key element cannot be a reference in Command line code on line 1
Stack trace:
#0 {main}"##);
}

#[test]
fn p89_write_context_121() {
    check(r##"$b = new stdClass; $a = clone clone $b; var_dump($a == $b); echo "Done\n";"##, r##"bool(true)
Done"##);
}

#[test]
fn p89_write_context_122() {
    check(r##"foreach ([[1, 2]] as $k => [$p, $q]) { echo $k, $p, $q; } echo "Done\n";"##, r##"012Done"##);
}
