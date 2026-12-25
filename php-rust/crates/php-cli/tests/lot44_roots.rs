//! S-195, lot 44: an inherited property default reads self:: / parent:: / self::class in the class that declared it, not in the instantiated one.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn inherited_default_self_const() {
    check(r##"class Foo { const TABLE = "foo"; public $table = self::TABLE; } class Bar extends Foo { const TABLE = "bar"; } var_dump((new Bar)->table, (new Foo)->table); class Foo2 { const T = "foo"; public $t = self::T; protected $u = [self::T, 1]; } class Bar extends Foo2 { const T = "bar"; public $t = self::T; } class Baz extends Bar { const T = "baz"; } var_dump(new Baz, (new Bar)->t);"##, r##"string(3) "foo"
string(3) "foo"

Fatal error: Cannot redeclare class Bar (previously declared in Command line code:1) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn inherited_default_private_const() {
    check(r##"class Foo { private const X = "px"; const Y = "y"; private $a = self::X; public $b = self::X . self::Y; function a() { return $this->a; } } class Bar extends Foo { const Y = "y2"; private $a = "child"; } $b = new Bar; var_dump($b->a(), $b->b, $b);"##, r##"string(2) "px"
string(3) "pxy"
object(Bar)#1 (3) {
  ["a":"Foo":private]=>
  string(2) "px"
  ["b"]=>
  string(3) "pxy"
  ["a":"Bar":private]=>
  string(5) "child"
}"##, 0);
}

#[test]
fn inherited_default_trait() {
    check(r##"trait T { public $p = self::C; public $q = [self::class]; } class Foo { use T; const C = "foo"; } class Bar extends Foo { const C = "bar"; } class Qux { use T; const C = "qux"; } var_dump((new Bar)->p, (new Bar)->q, (new Qux)->p, (new Qux)->q);"##, r##"string(3) "foo"
array(1) {
  [0]=>
  string(3) "Foo"
}
string(3) "qux"
array(1) {
  [0]=>
  string(3) "Qux"
}"##, 0);
}

#[test]
fn inherited_default_self_class() {
    check(r##"class Foo { public $n = self::class; public $m = [self::class => 1]; public $s = __CLASS__; } class Bar extends Foo {} var_dump(new Bar);"##, r##"object(Bar)#1 (3) {
  ["n"]=>
  string(3) "Foo"
  ["m"]=>
  array(1) {
    ["Foo"]=>
    int(1)
  }
  ["s"]=>
  string(3) "Foo"
}"##, 0);
}

#[test]
fn inherited_default_parent() {
    check(r##"class A { const C = "a"; } class Foo extends A { const C = "foo"; public $p = parent::C; public $e = E::X; } enum E { case X; } class Bar extends Foo { const C = "bar"; } var_dump((new Bar)->p, (new Bar)->e);"##, r##"string(1) "a"
enum(E::X)"##, 0);
}

#[test]
fn inherited_default_typed() {
    check(r##"class Foo { const N = 5; public int $n = self::N * 2; public array $l = [self::N]; } class Bar extends Foo { const N = 7; public string $own = self::N . "x"; } var_dump(new Bar);"##, r##"object(Bar)#1 (3) {
  ["n"]=>
  int(10)
  ["l"]=>
  array(1) {
    [0]=>
    int(5)
  }
  ["own"]=>
  string(2) "7x"
}"##, 0);
}

#[test]
fn inherited_default_paths() {
    check(r##"class Foo { const C = "foo"; public $p = self::C; } $o = new class extends Foo { const C = "anon"; }; var_dump($o->p); abstract class Ab { const K = "ab"; protected $k = self::K; function k() { return $this->k; } } final class Im extends Ab { const K = "im"; } var_dump((new Im)->k()); var_dump(unserialize(serialize(new Im))->k(), (clone new Im)->k()); class Foo3 { const C = "foo"; public static $s = self::C; public $i = self::C; static function mk() { return new static; } } class Bar extends Foo3 { const C = "bar"; } var_dump(Bar::$s, Bar::mk()->i, Foo3::mk()->i, (new ReflectionClass("Bar"))->newInstanceWithoutConstructor()->i);"##, r##"string(3) "foo"
string(2) "ab"
string(2) "ab"
string(2) "ab"
string(3) "foo"
string(3) "foo"
string(3) "foo"
string(3) "foo""##, 0);
}
