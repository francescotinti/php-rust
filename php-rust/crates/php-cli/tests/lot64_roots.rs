//! S-195, lot 64: a callable value never takes the caller's $this; unserialize reports the dynamic properties it creates and reaches private ones by plain name.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn dynamic_call_never_takes_the_callers_this() {
    check(r##"class Base { function bar() { echo "Base::bar\n"; } } class Foo extends Base { function bar($x = 0) { echo "bar ", isset($this) ? 'this' : 'nothis', " $x\n"; } static function st() { echo "st ", static::class, "\n"; } private function mine() { echo "mine\n"; } function __call($n, $a) { echo "__call $n\n"; } static function __callStatic($n, $a) { echo "__callStatic $n\n"; } function run($k) { $f = ['Foo', 'bar']; $s = 'Foo::bar'; $args = [1]; switch ($k) { case 0: ['Foo', 'bar'](); break; case 1: 'Foo::bar'(2); break; case 2: $f(); break; case 3: $s(); break; case 4: $f(...$args); break; case 5: 'Foo::bar'(...$args); break; case 6: ['Foo', 'st'](); break; case 7: $t = 'Foo::st'; $t(); break; case 8: ['Foo', 'nope'](); break; case 9: ['Base', 'bar'](); break; case 10: ['Foo', 'BAR'](); break; case 11: ['foo', 'mine'](); break; case 12: [$this, 'bar'](3); break; case 13: (fn() => ['Foo', 'bar']())(); break; case 14: call_user_func($f, 4); break; case 15: array_map($s, [5]); break; case 16: $c = 'Foo'; $c::bar(6); break; case 17: 'Foo::nope'(); break; case 18: ['Foo', 'parent::bar'](); break; case 19: $h = [new Foo, 'bar']; $h(7); break; } } static function srun($k) { $f = ['Foo', 'bar']; switch ($k) { case 0: $f(); break; case 1: ['Foo', 'nope'](); break; case 2: ['Foo', 'st'](); break; } } } for ($k = 0; $k < 20; $k++) { try { echo "$k: "; (new Foo)->run($k); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } for ($k = 0; $k < 3; $k++) { try { echo "o$k: "; (new Foo)->srun($k); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }"##, r##"0: Error: Non-static method Foo::bar() cannot be called statically
1: bar this 2
2: Error: Non-static method Foo::bar() cannot be called statically
3: Error: Non-static method Foo::bar() cannot be called statically
4: Error: Non-static method Foo::bar() cannot be called statically
5: bar this 1
6: st Foo
7: st Foo
8: Error: Non-static method Foo::nope() cannot be called statically
9: Error: Non-static method Base::bar() cannot be called statically
10: Error: Non-static method Foo::bar() cannot be called statically
11: Error: Non-static method Foo::mine() cannot be called statically
12: bar this 3
13: Error: Non-static method Foo::bar() cannot be called statically
14: bar this 4
15: bar this 5
16: bar this 6
17: __call nope
18: Error: Non-static method Foo::parent::bar() cannot be called statically
19: bar this 7
o0: Error: Non-static method Foo::bar() cannot be called statically
o1: __callStatic nope
o2: st Foo"##, 0);
}

#[test]
fn unserialize_reports_the_dynamic_properties_it_creates() {
    check(r##"class P { private $pp = 1; protected $pq = 2; public $pr; } class T extends P { public int $ti; private $c = 1; static $st = 1; } #[AllowDynamicProperties] class D { public $a; } class E extends D {} class M { function __set($n, $v) { echo "set $n\n"; } } class W { public $a; function __wakeup() { echo "wake\n"; } } set_error_handler(function ($no, $s, $f, $l) { echo "[$no] $s\n"; return true; }); foreach (['O:1:"T":2:{s:1:"x";i:3;s:2:"ti";i:4;}', 'O:1:"T":3:{s:1:"x";i:3;s:1:"y";i:4;s:1:"x";i:5;}', 'O:1:"T":1:{i:5;i:3;}', 'O:1:"T":1:{s:2:"st";i:3;}', 'O:1:"D":1:{s:1:"x";i:3;}', 'O:1:"E":1:{s:1:"x";i:3;}', 'O:1:"M":1:{s:1:"x";i:3;}', 'O:1:"W":1:{s:1:"x";i:3;}', 'O:8:"stdClass":1:{s:1:"x";i:3;}', 'O:1:"Z":1:{s:1:"x";i:3;}', 'O:1:"T":1:{s:1:"x";O:1:"T":1:{s:1:"y";i:1;}}', 'a:2:{i:0;O:1:"T":1:{s:1:"x";i:3;}i:1;O:1:"T":1:{s:1:"q";i:3;}}'] as $s) { $o = unserialize($s); echo json_encode(array_map(fn($k) => addcslashes($k, "\0"), array_keys((array)$o))), "\n"; }"##, r##"[8192] Creation of dynamic property T::$x is deprecated
["\\000P\\000pp","\\000*\\000pq","pr","ti","\\000T\\000c","x"]
[8192] Creation of dynamic property T::$x is deprecated
[8192] Creation of dynamic property T::$y is deprecated
["\\000P\\000pp","\\000*\\000pq","pr","\\000T\\000c","x","y"]
[8192] Creation of dynamic property T::$5 is deprecated
["\\000P\\000pp","\\000*\\000pq","pr","\\000T\\000c","5"]
["\\000P\\000pp","\\000*\\000pq","pr","\\000T\\000c","st"]
["a","x"]
["a","x"]
[8192] Creation of dynamic property M::$x is deprecated
["x"]
[8192] Creation of dynamic property W::$x is deprecated
wake
["a","x"]
["x"]
["__PHP_Incomplete_Class_Name","x"]
[8192] Creation of dynamic property T::$x is deprecated
[8192] Creation of dynamic property T::$y is deprecated
["\\000P\\000pp","\\000*\\000pq","pr","\\000T\\000c","x"]
[8192] Creation of dynamic property T::$x is deprecated
[8192] Creation of dynamic property T::$q is deprecated
["0","1"]"##, 0);
}

#[test]
fn unserialize_plain_name_reaches_the_private_property() {
    check(r##"class P { private $pp = 1; protected $pq = 2; public $pr; } class T extends P { private $c = 1; } set_error_handler(function ($no, $s) { echo "[$no] $s\n"; return true; }); foreach (['O:1:"T":1:{s:1:"c";i:3;}', 'O:1:"T":1:{s:2:"pp";i:3;}', 'O:1:"T":1:{s:2:"pq";i:3;}', 'O:1:"T":1:{s:2:"pr";i:3;}', 'O:1:"P":1:{s:2:"pp";i:7;}'] as $s) { var_dump(unserialize($s)); }"##, r##"object(T)#2 (4) {
  ["pp":"P":private]=>
  int(1)
  ["pq":protected]=>
  int(2)
  ["pr"]=>
  NULL
  ["c":"T":private]=>
  int(3)
}
object(T)#2 (4) {
  ["pp":"P":private]=>
  int(3)
  ["pq":protected]=>
  int(2)
  ["pr"]=>
  NULL
  ["c":"T":private]=>
  int(1)
}
object(T)#2 (4) {
  ["pp":"P":private]=>
  int(1)
  ["pq":protected]=>
  int(3)
  ["pr"]=>
  NULL
  ["c":"T":private]=>
  int(1)
}
object(T)#2 (4) {
  ["pp":"P":private]=>
  int(1)
  ["pq":protected]=>
  int(2)
  ["pr"]=>
  int(3)
  ["c":"T":private]=>
  int(1)
}
object(P)#2 (3) {
  ["pp":"P":private]=>
  int(7)
  ["pq":protected]=>
  int(2)
  ["pr"]=>
  NULL
}"##, 0);
}
