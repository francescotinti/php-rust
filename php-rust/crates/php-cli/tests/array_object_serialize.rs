//! S-195, cure 123: ArrayObject / ArrayIterator serialize through __serialize / __unserialize, in PHP's own format
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn array_object_serialize_0() {
    check(r##"class M extends ArrayObject {} class P extends ArrayObject { public $a = 1; protected $b = 2; private $c = 3; } class I extends ArrayIterator { public $z = 9; } echo serialize(new M([1, 2])), "\n";"##, r##"O:1:"M":4:{i:0;i:0;i:1;a:2:{i:0;i:1;i:1;i:2;}i:2;a:0:{}i:3;N;}"##, 0);
}

#[test]
fn array_object_serialize_1() {
    check(r##"class M extends ArrayObject {} class P extends ArrayObject { public $a = 1; protected $b = 2; private $c = 3; } class I extends ArrayIterator { public $z = 9; } echo str_replace("\0", "~", serialize(new P(["k" => 1]))), "\n";"##, r##"O:1:"P":4:{i:0;i:0;i:1;a:1:{s:1:"k";i:1;}i:2;a:3:{s:1:"a";i:1;s:4:"~*~b";i:2;s:4:"~P~c";i:3;}i:3;N;}"##, 0);
}

#[test]
fn array_object_serialize_2() {
    check(r##"class M extends ArrayObject {} class P extends ArrayObject { public $a = 1; protected $b = 2; private $c = 3; } class I extends ArrayIterator { public $z = 9; } echo serialize(new ArrayObject), "\n", serialize(new ArrayIterator), "\n";"##, r##"O:11:"ArrayObject":4:{i:0;i:0;i:1;a:0:{}i:2;a:0:{}i:3;N;}
O:13:"ArrayIterator":4:{i:0;i:0;i:1;a:0:{}i:2;a:0:{}i:3;N;}"##, 0);
}

#[test]
fn array_object_serialize_3() {
    check(r##"class M extends ArrayObject {} class P extends ArrayObject { public $a = 1; protected $b = 2; private $c = 3; } class I extends ArrayIterator { public $z = 9; } echo serialize(new ArrayIterator([1, 2])), "\n"; echo serialize(new I(["a" => 1])), "\n"; echo serialize(new RecursiveArrayIterator([[1]])), "\n";"##, r##"O:13:"ArrayIterator":4:{i:0;i:0;i:1;a:2:{i:0;i:1;i:1;i:2;}i:2;a:0:{}i:3;N;}
O:1:"I":4:{i:0;i:0;i:1;a:1:{s:1:"a";i:1;}i:2;a:1:{s:1:"z";i:9;}i:3;N;}
O:22:"RecursiveArrayIterator":4:{i:0;i:0;i:1;a:1:{i:0;a:1:{i:0;i:1;}}i:2;a:0:{}i:3;N;}"##, 0);
}

#[test]
fn array_object_serialize_4() {
    check(r##"class M extends ArrayObject {} class P extends ArrayObject { public $a = 1; protected $b = 2; private $c = 3; } class I extends ArrayIterator { public $z = 9; } $o = new ArrayObject([1]); @$o->dyn = 5; echo serialize($o), "\n";"##, r##"O:11:"ArrayObject":4:{i:0;i:0;i:1;a:1:{i:0;i:1;}i:2;a:1:{s:3:"dyn";i:5;}i:3;N;}"##, 0);
}

#[test]
fn array_object_serialize_5() {
    check(r##"class M extends ArrayObject {} class P extends ArrayObject { public $a = 1; protected $b = 2; private $c = 3; } class I extends ArrayIterator { public $z = 9; } echo serialize(new ArrayObject(["id" => 1, "n" => "b"])), "\n";"##, r##"O:11:"ArrayObject":4:{i:0;i:0;i:1;a:2:{s:2:"id";i:1;s:1:"n";s:1:"b";}i:2;a:0:{}i:3;N;}"##, 0);
}

#[test]
fn array_object_serialize_6() {
    check(r##"class M extends ArrayObject {} class P extends ArrayObject { public $a = 1; protected $b = 2; private $c = 3; } class I extends ArrayIterator { public $z = 9; } $i = new ArrayObject(["x" => new ArrayObject([1])]); echo serialize($i), "\n"; echo serialize([new M([1]), new M([2])]), "\n";"##, r##"O:11:"ArrayObject":4:{i:0;i:0;i:1;a:1:{s:1:"x";O:11:"ArrayObject":4:{i:0;i:0;i:1;a:1:{i:0;i:1;}i:2;a:0:{}i:3;N;}}i:2;a:0:{}i:3;N;}
a:2:{i:0;O:1:"M":4:{i:0;i:0;i:1;a:1:{i:0;i:1;}i:2;a:0:{}i:3;N;}i:1;O:1:"M":4:{i:0;i:0;i:1;a:1:{i:0;i:2;}i:2;a:0:{}i:3;N;}}"##, 0);
}

#[test]
fn array_object_serialize_7() {
    check(r##"class M extends ArrayObject {} class P extends ArrayObject { public $a = 1; protected $b = 2; private $c = 3; } class I extends ArrayIterator { public $z = 9; } $o = new M(["id" => 1]); $u = unserialize(serialize($o)); var_dump(get_class($u), $u == $o, $u->getArrayCopy());"##, r##"string(1) "M"
bool(true)
array(1) {
  ["id"]=>
  int(1)
}"##, 0);
}

#[test]
fn array_object_serialize_8() {
    check(r##"class M extends ArrayObject {} class P extends ArrayObject { public $a = 1; protected $b = 2; private $c = 3; } class I extends ArrayIterator { public $z = 9; } $o = new ArrayObject([1]); @$o->dyn = 5; $u = unserialize(serialize($o)); var_dump($u->dyn, $u[0]);"##, r##"Deprecated: Creation of dynamic property ArrayObject::$dyn is deprecated in Command line code on line 1
int(5)
int(1)"##, 0);
}

#[test]
fn array_object_serialize_9() {
    check(r##"class M extends ArrayObject {} class P extends ArrayObject { public $a = 1; protected $b = 2; private $c = 3; } class I extends ArrayIterator { public $z = 9; } $o = new P(["k" => 1]); $o->a = 7; $u = unserialize(serialize($o)); var_dump($u == $o, $u->a, $u->getArrayCopy());"##, r##"bool(true)
int(7)
array(1) {
  ["k"]=>
  int(1)
}"##, 0);
}

#[test]
fn array_object_serialize_10() {
    check(r##"class M extends ArrayObject {} class P extends ArrayObject { public $a = 1; protected $b = 2; private $c = 3; } class I extends ArrayIterator { public $z = 9; } $o = new ArrayIterator([3, 4]); $u = unserialize(serialize($o)); var_dump($u == $o, iterator_to_array($u)); $u = unserialize(serialize(new I(["a" => 1]))); var_dump($u->z, $u["a"]);"##, r##"bool(true)
array(2) {
  [0]=>
  int(3)
  [1]=>
  int(4)
}
int(9)
int(1)"##, 0);
}

#[test]
fn array_object_serialize_11() {
    check(r##"class M extends ArrayObject {} class P extends ArrayObject { public $a = 1; protected $b = 2; private $c = 3; } class I extends ArrayIterator { public $z = 9; } var_dump((new ArrayObject(["id" => 1]))->__serialize(), (new ArrayIterator([1]))->__serialize());"##, r##"array(4) {
  [0]=>
  int(0)
  [1]=>
  array(1) {
    ["id"]=>
    int(1)
  }
  [2]=>
  array(0) {
  }
  [3]=>
  NULL
}
array(4) {
  [0]=>
  int(0)
  [1]=>
  array(1) {
    [0]=>
    int(1)
  }
  [2]=>
  array(0) {
  }
  [3]=>
  NULL
}"##, 0);
}

#[test]
fn array_object_serialize_12() {
    check(r##"class M extends ArrayObject {} class P extends ArrayObject { public $a = 1; protected $b = 2; private $c = 3; } class I extends ArrayIterator { public $z = 9; } var_dump(array_map(fn($v) => is_array($v) ? array_map(null, array_map(fn($k) => str_replace("\0", "~", (string) $k), array_keys($v)), $v) : $v, (new P([1]))->__serialize()));"##, r##"array(4) {
  [0]=>
  int(0)
  [1]=>
  array(1) {
    [0]=>
    array(2) {
      [0]=>
      string(1) "0"
      [1]=>
      int(1)
    }
  }
  [2]=>
  array(3) {
    [0]=>
    array(2) {
      [0]=>
      string(1) "a"
      [1]=>
      int(1)
    }
    [1]=>
    array(2) {
      [0]=>
      string(4) "~*~b"
      [1]=>
      int(2)
    }
    [2]=>
    array(2) {
      [0]=>
      string(4) "~P~c"
      [1]=>
      int(3)
    }
  }
  [3]=>
  NULL
}"##, 0);
}

#[test]
fn array_object_serialize_13() {
    check(r##"class M extends ArrayObject {} class P extends ArrayObject { public $a = 1; protected $b = 2; private $c = 3; } class I extends ArrayIterator { public $z = 9; } var_dump(unserialize('O:11:"ArrayObject":4:{i:0;i:0;i:1;a:2:{s:2:"id";i:1;s:1:"n";s:1:"b";}i:2;a:0:{}i:3;N;}')->getArrayCopy());"##, r##"array(2) {
  ["id"]=>
  int(1)
  ["n"]=>
  string(1) "b"
}"##, 0);
}

#[test]
fn array_object_serialize_14() {
    check(r##"class M extends ArrayObject {} class P extends ArrayObject { public $a = 1; protected $b = 2; private $c = 3; } class I extends ArrayIterator { public $z = 9; } $m = new ReflectionMethod("ArrayObject", "__serialize"); var_dump($m->isPublic(), (string) $m->getReturnType(), $m->getNumberOfParameters()); $m = new ReflectionMethod("ArrayObject", "__unserialize"); var_dump($m->getNumberOfParameters(), (string) $m->getParameters()[0]->getType());"##, r##"bool(true)
string(0) ""
int(0)
int(1)
string(5) "array""##, 0);
}

#[test]
fn array_object_serialize_15() {
    check(r##"class M extends ArrayObject {} class P extends ArrayObject { public $a = 1; protected $b = 2; private $c = 3; } class I extends ArrayIterator { public $z = 9; } foreach ([[], [0, [], []], ["a", [], []], [0, 5, []], [0, [], 5], [0, [1], [], 5], [0, [1], [], "stdClass"]] as $d) { try { $o = new ArrayObject; $o->__unserialize($d); echo "ok ", count($o), "\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }"##, r##"UnexpectedValueException: Incomplete or ill-typed serialization data
ok 0
UnexpectedValueException: Incomplete or ill-typed serialization data
InvalidArgumentException: Passed variable is not an array or object
UnexpectedValueException: Incomplete or ill-typed serialization data
UnexpectedValueException: Incomplete or ill-typed serialization data
UnexpectedValueException: Cannot deserialize ArrayObject with iterator class 'stdClass'; this class does not implement the Iterator interface"##, 0);
}

#[test]
fn array_object_serialize_16() {
    check(r##"class M extends ArrayObject {} class P extends ArrayObject { public $a = 1; protected $b = 2; private $c = 3; } class I extends ArrayIterator { public $z = 9; } $o = new ArrayObject([9]); $o->__unserialize([0, ["a" => 1], ["q" => 2]]); var_dump($o->getArrayCopy(), $o->q);"##, r##"Deprecated: Creation of dynamic property ArrayObject::$q is deprecated in Command line code on line 1
array(1) {
  ["a"]=>
  int(1)
}
int(2)"##, 0);
}

#[test]
fn array_object_serialize_17() {
    check(r##"class M extends ArrayObject {} class P extends ArrayObject { public $a = 1; protected $b = 2; private $c = 3; } class I extends ArrayIterator { public $z = 9; } foreach ([[], [0, []], ["a", [], []], [0, 5, []], [0, [1], []]] as $d) { try { $o = new ArrayIterator; $o->__unserialize($d); echo "ok ", count($o), "\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }"##, r##"UnexpectedValueException: Incomplete or ill-typed serialization data
UnexpectedValueException: Incomplete or ill-typed serialization data
UnexpectedValueException: Incomplete or ill-typed serialization data
InvalidArgumentException: Passed variable is not an array or object
ok 1"##, 0);
}

#[test]
fn array_object_serialize_18() {
    check(r##"class M extends ArrayObject {} class P extends ArrayObject { public $a = 1; protected $b = 2; private $c = 3; } class I extends ArrayIterator { public $z = 9; } $o = new M(["a" => 1]); $c = clone $o; $c["b"] = 2; var_dump(count($o), count($c), $o == $c, $o == new M(["a" => 1]));"##, r##"int(1)
int(2)
bool(false)
bool(true)"##, 0);
}

#[test]
fn array_object_serialize_19() {
    check(r##"class M extends ArrayObject {} class P extends ArrayObject { public $a = 1; protected $b = 2; private $c = 3; } class I extends ArrayIterator { public $z = 9; } class S extends ArrayObject { public $k = 1; function __serialize(): array { $d = parent::__serialize(); $d[9] = "x"; return $d; } function __unserialize(array $d): void { echo $d[9], "\n"; unset($d[9]); parent::__unserialize($d); } } $u = unserialize(serialize(new S([5]))); var_dump($u[0], $u->k);"##, r##"x
int(5)
int(1)"##, 0);
}

#[test]
fn array_object_serialize_20() {
    check(r##"class M extends ArrayObject {} class P extends ArrayObject { public $a = 1; protected $b = 2; private $c = 3; } class I extends ArrayIterator { public $z = 9; } class W extends ArrayObject { public $p = 1; public $q = 2; function __sleep() { return ["p"]; } } echo serialize(new W([7])), "\n";"##, r##"O:1:"W":4:{i:0;i:0;i:1;a:1:{i:0;i:7;}i:2;a:2:{s:1:"p";i:1;s:1:"q";i:2;}i:3;N;}"##, 0);
}

#[test]
fn array_object_serialize_21() {
    check(r##"class M extends ArrayObject {} class P extends ArrayObject { public $a = 1; protected $b = 2; private $c = 3; } class I extends ArrayIterator { public $z = 9; } $a = new ArrayObject(); $a["self"] = $a; $u = unserialize(serialize($a)); var_dump($u["self"] === $u, count($u));"##, r##"bool(true)
int(1)"##, 0);
}

#[test]
fn array_object_serialize_22() {
    check(r##"class M extends ArrayObject {} class P extends ArrayObject { public $a = 1; protected $b = 2; private $c = 3; } class I extends ArrayIterator { public $z = 9; } foreach (["Nope", "stdClass", "ArrayIterator", "RecursiveArrayIterator"] as $c) { try { $o = new ArrayObject; $o->__unserialize([0, [1], [], $c]); echo "ok ", count($o), "\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }"##, r##"UnexpectedValueException: Cannot deserialize ArrayObject with iterator class 'Nope'; no such class exists
UnexpectedValueException: Cannot deserialize ArrayObject with iterator class 'stdClass'; this class does not implement the Iterator interface
ok 1
ok 1"##, 0);
}

#[test]
fn array_object_serialize_23() {
    check(r##"class M extends ArrayObject {} class P extends ArrayObject { public $a = 1; protected $b = 2; private $c = 3; } class I extends ArrayIterator { public $z = 9; } echo json_encode(new ArrayObject(["a" => 1])), json_encode(new M([1, 2])), "\n";"##, r##"{"a":1}{"0":1,"1":2}"##, 0);
}

#[test]
fn array_object_serialize_24() {
    check(r##"class M extends ArrayObject {} class P extends ArrayObject { public $a = 1; protected $b = 2; private $c = 3; } class I extends ArrayIterator { public $z = 9; } $i = new ArrayIterator([1, 2, 3]); $i->next(); $u = unserialize(serialize($i)); var_dump($u->key(), $u->current(), iterator_to_array($u));"##, r##"int(0)
int(1)
array(3) {
  [0]=>
  int(1)
  [1]=>
  int(2)
  [2]=>
  int(3)
}"##, 0);
}

#[test]
fn array_object_serialize_25() {
    check(r##"class M extends ArrayObject {} class P extends ArrayObject { public $a = 1; protected $b = 2; private $c = 3; } class I extends ArrayIterator { public $z = 9; } $o = new M(["id" => 1, "n" => ["x" => new M([2])]]); $u = unserialize(serialize([$o, $o])); var_dump($u[0] === $u[1], $u[0] == $o, $u[0]["n"]["x"][0]);"##, r##"bool(true)
bool(true)
int(2)"##, 0);
}
