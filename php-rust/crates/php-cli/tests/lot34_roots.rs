//! S-195, lot 34: typed class constants hold their type; "thrown in Unknown"; self::class / parent::class refusals at run time
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn u1() {
    check(r##"class a extends Exception { function __construct() { $this->file = ""; } } throw new a;"##, r##"Fatal error: Uncaught a in :1
Stack trace:
#0 {main}
  thrown in Unknown on line 1"##, 255);
}

#[test]
fn u2() {
    check(r##"class a extends Exception { function __construct() { $this->line = 0; $this->file = ""; } } try { throw new a; } catch (Exception $e) { var_dump($e->getFile(), $e->getLine()); echo $e, "\n"; } throw new a;"##, r##"string(0) ""
int(0)
a in :0
Stack trace:
#0 {main}

Fatal error: Uncaught a in :0
Stack trace:
#0 {main}
  thrown in Unknown on line 0"##, 255);
}

#[test]
fn p1() {
    check(r##"trait T { function f() { var_dump(parent::class); } function g() { return parent::g(); } function h() { return new parent; } function i() { return parent::X; } function j() { return parent::$s; } function k() { return $this instanceof parent; } function l() { return [parent::class]; } } class C { use T; } $c = new C; foreach (["f","g","h","i","j","k","l"] as $m) { try { var_dump($c->$m()); } catch (Error $e) { echo $m, ": ", $e->getMessage(), "\n"; } }"##, r##"f: Cannot use "parent" when current class scope has no parent
g: Cannot access "parent" when current class scope has no parent
h: Cannot access "parent" when current class scope has no parent
i: Cannot access "parent" when current class scope has no parent
j: Cannot access "parent" when current class scope has no parent
k: Cannot access "parent" when current class scope has no parent
l: Cannot use "parent" when current class scope has no parent"##, 0);
}

#[test]
fn p3() {
    check(r##"class K { function f() { return (function() { return [self::class, static::class]; })(); } } var_dump((new K)->f()); $f = function() { return self::class; }; try { $f(); } catch (Error $e) { echo $e->getMessage(), "\n"; } $g = static function() { return static::class; }; try { $g(); } catch (Error $e) { echo $e->getMessage(), "\n"; } $h = function() { return self::X; }; try { $h(); } catch (Error $e) { echo $e->getMessage(), "\n"; } $i = function() { return new parent; }; try { $i(); } catch (Error $e) { echo $e->getMessage(), "\n"; }"##, r##"array(2) {
  [0]=>
  string(1) "K"
  [1]=>
  string(1) "K"
}
Cannot use "self" in the global scope
Cannot use "static" in the global scope
Cannot access "self" when no class scope is active
Cannot access "parent" when no class scope is active"##, 0);
}

#[test]
fn c1() {
    check(r##"define("C", "c"); define("O", new stdClass); define("I", 5); class S { function __toString() { echo "side\n"; return "S"; } } define("SO", new S); class A { public const int K1 = C; public const string K2 = O; public const stdClass&Stringable K3 = O; public const stdClass&Stringable K4 = A::K3; public const string K5 = SO; public const float K6 = I; public const ?int K7 = C; public const int|string K8 = C; public const int K9 = I; public const array|false K10 = I; public const self K11 = O; const mixed K12 = O; const static K13 = O; const object K14 = O; const iterable K15 = C; const float K16 = I + 1; const bool K17 = I; const string K18 = self::K9; } foreach (range(1, 18) as $i) { for ($j = 0; $j < 2; $j++) { try { var_dump(constant("A::K$i")); } catch (TypeError $e) { echo "K$i: ", $e->getMessage(), "\n"; } } }"##, r##"K1: Cannot assign string to class constant A::K1 of type int
K1: Cannot assign string to class constant A::K1 of type int
K2: Cannot assign stdClass to class constant A::K2 of type string
K2: Cannot assign stdClass to class constant A::K2 of type string
K3: Cannot assign stdClass to class constant A::K3 of type stdClass&Stringable
K3: Cannot assign stdClass to class constant A::K3 of type stdClass&Stringable
K4: Cannot assign stdClass to class constant A::K3 of type stdClass&Stringable
K4: Cannot assign stdClass to class constant A::K3 of type stdClass&Stringable
K5: Cannot assign S to class constant A::K5 of type string
K5: Cannot assign S to class constant A::K5 of type string
float(5)
float(5)
K7: Cannot assign string to class constant A::K7 of type ?int
K7: Cannot assign string to class constant A::K7 of type ?int
string(1) "c"
string(1) "c"
int(5)
int(5)
K10: Cannot assign int to class constant A::K10 of type array|false
K10: Cannot assign int to class constant A::K10 of type array|false
K11: Cannot assign stdClass to class constant A::K11 of type A
K11: Cannot assign stdClass to class constant A::K11 of type A
object(stdClass)#1 (0) {
}
object(stdClass)#1 (0) {
}
K13: Cannot assign stdClass to class constant A::K13 of type static
K13: Cannot assign stdClass to class constant A::K13 of type static
object(stdClass)#1 (0) {
}
object(stdClass)#1 (0) {
}
K15: Cannot assign string to class constant A::K15 of type Traversable|array
K15: Cannot assign string to class constant A::K15 of type Traversable|array
float(6)
float(6)
K17: Cannot assign int to class constant A::K17 of type bool
K17: Cannot assign int to class constant A::K17 of type bool
K18: Cannot assign int to class constant A::K18 of type string
K18: Cannot assign int to class constant A::K18 of type string"##, 0);
}
