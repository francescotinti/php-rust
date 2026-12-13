//! S-195, S-195 cure 103: the declared type of a static property governs every write
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn static_typed_0() {
    check(r##"class C { public static int $s = 1; } try { C::$s = "abc"; } catch (TypeError $e) { echo $e->getMessage(); } var_dump(C::$s);"##, r##"Cannot assign string to property C::$s of type intint(1)"##, 0);
}

#[test]
fn static_typed_1() {
    check(r##"class C { public static float $s = 1.5; } C::$s = 5; var_dump(C::$s);"##, r##"float(5)"##, 0);
}

#[test]
fn static_typed_2() {
    check(r##"class C { public static int $s = 1; } C::$s = "42"; var_dump(C::$s);"##, r##"int(42)"##, 0);
}

#[test]
fn static_typed_3() {
    check(r##"declare(strict_types=1); class C { public static int $s = 1; } try { C::$s = "42"; } catch (TypeError $e) { echo $e->getMessage(); }"##, r##"Cannot assign string to property C::$s of type int"##, 0);
}

#[test]
fn static_typed_4() {
    check(r##"class C { public static ?string $s = null; } C::$s = 12; var_dump(C::$s); C::$s = null; var_dump(C::$s);"##, r##"string(2) "12"
NULL"##, 0);
}

#[test]
fn static_typed_5() {
    check(r##"class C { public static array $s = []; } try { C::$s = 1; } catch (TypeError $e) { echo $e->getMessage(); }"##, r##"Cannot assign int to property C::$s of type array"##, 0);
}

#[test]
fn static_typed_6() {
    check(r##"class C { public static int $s = 1; } C::$s += 1.5; var_dump(C::$s);"##, r##"Deprecated: Implicit conversion from float 2.5 to int loses precision in Command line code on line 1
int(2)"##, 0);
}

#[test]
fn static_typed_7() {
    check(r##"class C { public static int $s = 1; } try { C::$s .= "x"; } catch (TypeError $e) { echo $e->getMessage(); } var_dump(C::$s);"##, r##"Cannot assign string to property C::$s of type intint(1)"##, 0);
}

#[test]
fn static_typed_8() {
    check(r##"class C { public static self $s; public static ?C $t = null; } C::$s = new C; try { C::$t = new stdClass; } catch (TypeError $e) { echo $e->getMessage(); }"##, r##"Cannot assign stdClass to property C::$t of type ?C"##, 0);
}

#[test]
fn static_typed_9() {
    check(r##"class P { public static int $s = 1; } class C extends P {} try { C::$s = []; } catch (TypeError $e) { echo $e->getMessage(); } var_dump(P::$s);"##, r##"Cannot assign array to property P::$s of type intint(1)"##, 0);
}

#[test]
fn static_typed_10() {
    check(r##"class C { public static int|string $s = 1; public static bool $b = false; } C::$s = 1.5; C::$b = "x"; var_dump(C::$s, C::$b);"##, r##"Deprecated: Implicit conversion from float 1.5 to int loses precision in Command line code on line 1
int(1)
bool(true)"##, 0);
}

#[test]
fn static_typed_11() {
    check(r##"class C { static int $s = 0; static function inc() { return ++static::$s; } } var_dump(C::inc(), C::inc()); try { C::$s = null; } catch (TypeError $e) { echo $e->getMessage(); }"##, r##"int(1)
int(2)
Cannot assign null to property C::$s of type int"##, 0);
}

#[test]
fn static_typed_12() {
    check(r##"class C { public static iterable $s = []; public static mixed $m; } C::$s = new ArrayIterator([]); C::$m = 1; try { C::$s = 1; } catch (TypeError $e) { echo $e->getMessage(); }"##, r##"Cannot assign int to property C::$s of type Traversable|array"##, 0);
}

#[test]
fn static_typed_13() {
    check(r##"trait T { public static int $s = 1; } class C { use T; } C::$s = "7"; var_dump(C::$s); try { C::$s = "x"; } catch (TypeError $e) { echo $e->getMessage(); }"##, r##"int(7)
Cannot assign string to property C::$s of type int"##, 0);
}

#[test]
fn static_typed_14() {
    check(r##"class C { static float $s = 0; static function f() { self::$s = 3; static::$s += 1; return self::$s; } } var_dump(C::f());"##, r##"float(4)"##, 0);
}

#[test]
fn static_typed_15() {
    check(r##"$c = "C"; class C { public static int $s = 1; } $c::$s = "9"; var_dump(C::$s); try { $c::$s = []; } catch (TypeError $e) { echo $e->getMessage(); }"##, r##"int(9)
Cannot assign array to property C::$s of type int"##, 0);
}

#[test]
fn static_typed_16() {
    check(r##"$c = "C"; $n = "s"; class C { public static int $s = 1; } $c::$$n = "9"; var_dump(C::$s); try { C::$$n = null; } catch (TypeError $e) { echo $e->getMessage(); }"##, r##"int(9)
Cannot assign null to property C::$s of type int"##, 0);
}

#[test]
fn static_typed_17() {
    check(r##"$c = "C"; class C { public static int $s = 1; } $c::$s .= "2"; var_dump(C::$s); $c::$s++; var_dump($c::$s); try { $c::$s .= "x"; } catch (TypeError $e) { echo $e->getMessage(); }"##, r##"int(12)
int(13)
Cannot assign string to property C::$s of type int"##, 0);
}

#[test]
fn static_typed_18() {
    check(r##"declare(strict_types=1); class C { public static float|string $s = "a"; public static float $f = 1.0; } C::$s = 5; C::$f = 5; var_dump(C::$s, C::$f);"##, r##"float(5)
float(5)"##, 0);
}

#[test]
fn static_typed_19() {
    check(r##"declare(strict_types=1); class C { public static ?float $f = null; } C::$f = 2; var_dump(C::$f); try { C::$f = "2"; } catch (TypeError $e) { echo $e->getMessage(); }"##, r##"float(2)
Cannot assign string to property C::$f of type ?float"##, 0);
}

#[test]
fn static_typed_20() {
    check(r##"class C { public static $u = 1; public static array $a = []; } C::$u = "x"; C::$a[] = 1; C::$a["k"] = 2; var_dump(C::$u, C::$a);"##, r##"string(1) "x"
array(2) {
  [0]=>
  int(1)
  ["k"]=>
  int(2)
}"##, 0);
}

#[test]
fn static_typed_21() {
    check(r##"class S { function __toString() { return "str"; } } class C { public static string $s = ""; } C::$s = new S; var_dump(C::$s);"##, r##"string(3) "str""##, 0);
}

#[test]
fn static_typed_22() {
    check(r##"interface I {} class A implements I {} class C { public static I $i; public static A|int $u = 0; } C::$i = new A; C::$u = "5"; var_dump(C::$u); try { C::$i = new C; } catch (TypeError $e) { echo $e->getMessage(); }"##, r##"int(5)
Cannot assign C to property C::$i of type I"##, 0);
}

#[test]
fn static_typed_23() {
    check(r##"class C { public static bool $b = false; public static int $i = 0; } C::$b = 1; C::$i = true; C::$i -= 0.0; var_dump(C::$b, C::$i); echo --C::$i, C::$i--, C::$i;"##, r##"bool(true)
int(1)
00-1"##, 0);
}

#[test]
fn static_typed_24() {
    check(r##"class C { public static int $s = 1; } function f() { return C::$s = "12"; } var_dump(f()); var_dump(C::$s += "3");"##, r##"int(12)
int(15)"##, 0);
}

#[test]
fn static_typed_25() {
    check(r##"abstract class A { public static ?self $inst = null; static function get() { return static::$inst ??= new static; } } class B extends A {} var_dump(B::get() === B::get(), get_class(A::$inst));"##, r##"bool(true)
string(1) "B""##, 0);
}
