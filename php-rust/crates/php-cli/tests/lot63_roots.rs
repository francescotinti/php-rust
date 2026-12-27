//! S-195, lot 63: a by-reference return inside try/finally runs the finally; typed defaults taken from constants are checked.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn by_reference_return_runs_the_finally() {
    check(r##"function &t1(&$b) { $a =& $b; try { return $a; } finally { $a = 2; } } $x = 1; $y =& t1($x); var_dump($y); $x = 3; var_dump($y); function &t3() { try { return $a; } finally { $a = 2; } } var_dump(t3()); function t4() { $a = 1; try { return $a; } finally { $a = 2; } } var_dump(t4()); function &t5() { static $s = 1; try { return $s; } finally { $s++; } } var_dump(t5(), t5()); class K { public $p = 1; static $sp = 1; function &m() { try { return $this->p; } finally { $this->p = 9; } } static function &sm() { try { return self::$sp; } finally { self::$sp = 4; echo "fin\n"; } } } $k = new K; var_dump($k->m()); $r =& $k->m(); $r = 5; var_dump($k->p, K::sm()); function &t6() { $a = [1]; try { return $a[0]; } finally { $a[0] = 7; } } var_dump(t6()); function &t7() { $a = 1; try { try { return $a; } finally { $a = 2; } } finally { $a = 3; } } var_dump(t7()); function &t9() { $a = 1; try { return $a; } finally { throw new Exception("x"); } } try { t9(); } catch (Exception $e) { echo $e->getMessage(), "\n"; } function &t10() { $a = 1; foreach ([1, 2] as $v) { try { return $a; } finally { echo "f10\n"; } } } var_dump(t10()); function &t14() { $a = 1; return $a; } var_dump(t14());"##, r##"int(2)
int(3)
int(2)
int(1)
int(2)
int(3)
int(9)
fin
int(5)
int(4)
int(7)
int(3)
x
f10
int(1)
int(1)"##, 0);
}

#[test]
fn typed_by_reference_return_is_judged_after_the_finally() {
    check(r##"function &t(): int { $x = 0; try { return $x; } finally { $x = 'test'; } } function &u(): int { $x = 0; try { return $x; } finally { $x = '7'; } } function &w(): ?string { $x = 'a'; try { try { return $x; } finally { $x = null; } } finally { $x = []; } } function &ok(): int { $x = 0; try { return $x; } finally { $x = 5; } } foreach (['t', 'u', 'w', 'ok'] as $f) { try { $r = &$f(); var_dump($r); } catch (Error $e) { echo $e->getMessage(), "\n"; } }"##, r##"t(): Return value must be of type int, string returned
int(7)
w(): Return value must be of type ?string, array returned
int(5)"##, 0);
}

#[test]
fn typed_default_from_a_constant_is_checked() {
    check(r##"define("FOO", 5); define("BAR", "abc"); define("NUL", null); define("ARR", [1]); define("FL", 1.5); class A { public int $foo = FOO; public float $f = FOO; public ?int $n = NUL; public array $a = ARR; public int|string $u = BAR; public mixed $m = BAR; public $untyped = BAR; public string $s = BAR . "x"; public iterable $it = ARR; const C = 3; public int $c = self::C; } class B { public string $foo = FOO; } class Cc { public int $x = BAR; } class Dd { public array $x = FOO; } class Ee { public int $x = FL; } class Hh { public int $x = NUL; } class Ii extends B {} var_dump(new A); foreach (['B', 'Cc', 'Dd', 'Ee', 'Hh', 'Ii'] as $c) { for ($i = 0; $i < 2; $i++) { try { var_dump(new $c); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } }"##, r##"object(A)#1 (10) {
  ["foo"]=>
  int(5)
  ["f"]=>
  float(5)
  ["n"]=>
  NULL
  ["a"]=>
  array(1) {
    [0]=>
    int(1)
  }
  ["u"]=>
  string(3) "abc"
  ["m"]=>
  string(3) "abc"
  ["untyped"]=>
  string(3) "abc"
  ["s"]=>
  string(4) "abcx"
  ["it"]=>
  array(1) {
    [0]=>
    int(1)
  }
  ["c"]=>
  int(3)
}
TypeError: Cannot assign int to property B::$foo of type string
TypeError: Cannot assign int to property B::$foo of type string
TypeError: Cannot assign string to property Cc::$x of type int
TypeError: Cannot assign string to property Cc::$x of type int
TypeError: Cannot assign int to property Dd::$x of type array
TypeError: Cannot assign int to property Dd::$x of type array
TypeError: Cannot assign float to property Ee::$x of type int
TypeError: Cannot assign float to property Ee::$x of type int
TypeError: Cannot assign null to property Hh::$x of type int
TypeError: Cannot assign null to property Hh::$x of type int
TypeError: Cannot assign int to property B::$foo of type string
TypeError: Cannot assign int to property B::$foo of type string"##, 0);
}
