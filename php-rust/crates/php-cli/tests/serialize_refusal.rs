//! S-195, cure 124: serialize() refuses an anonymous class only where it reaches one, after __sleep / __serialize
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn serialize_refusal_0() {
    check(r##"class A { protected $collection = [1]; protected $initialized = true; } class PC { public $em; public $c = 2; function __construct() { $this->em = new class {}; } function __serialize(): array { return ["c" => $this->c]; } } echo serialize(new PC), "\n";"##, r##"O:2:"PC":1:{s:1:"c";i:2;}"##, 0);
}

#[test]
fn serialize_refusal_1() {
    check(r##"class A { protected $collection = [1]; protected $initialized = true; } final class PC { private $em; public $c = 1; function __construct() { $this->em = new class {}; } function __sleep(): array { return ["c"]; } } echo serialize(new PC), "\n";"##, r##"O:2:"PC":1:{s:1:"c";i:1;}"##, 0);
}

#[test]
fn serialize_refusal_2() {
    check(r##"class A { protected $collection = [1]; protected $initialized = true; } class PC { public $em; function __construct() { $this->em = new class {}; } function __serialize(): array { return ["em" => $this->em]; } } try { echo serialize(new PC), "\n"; } catch (Exception $e) { echo $e->getMessage(), "\n"; }"##, r##"Serialization of 'class@anonymous' is not allowed"##, 0);
}

#[test]
fn serialize_refusal_3() {
    check(r##"class A { protected $collection = [1]; protected $initialized = true; } class PC { public $em; function __construct() { $this->em = new class {}; } function __sleep(): array { return ["em"]; } } try { echo serialize(new PC), "\n"; } catch (Exception $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"Exception: Serialization of 'class@anonymous' is not allowed"##, 0);
}

#[test]
fn serialize_refusal_4() {
    check(r##"class A { protected $collection = [1]; protected $initialized = true; } try { echo serialize(new class {}); } catch (Exception $e) { echo $e->getMessage(), "\n"; }"##, r##"Serialization of 'class@anonymous' is not allowed"##, 0);
}

#[test]
fn serialize_refusal_5() {
    check(r##"class A { protected $collection = [1]; protected $initialized = true; } try { echo serialize([1, [new class {}]]); } catch (Exception $e) { echo $e->getMessage(), "\n"; }"##, r##"Serialization of 'class@anonymous' is not allowed"##, 0);
}

#[test]
fn serialize_refusal_6() {
    check(r##"class A { protected $collection = [1]; protected $initialized = true; } $o = new stdClass; $o->x = new class {}; try { echo serialize($o); } catch (Exception $e) { echo $e->getMessage(), "\n"; }"##, r##"Serialization of 'class@anonymous' is not allowed"##, 0);
}

#[test]
fn serialize_refusal_7() {
    check(r##"class A { protected $collection = [1]; protected $initialized = true; } class S { public $n; function __construct($n) { $this->n = $n; } function __sleep(): array { echo "sleep ", $this->n, "\n"; return ["n"]; } } try { echo serialize([new S(1), new class {}, new S(2)]); } catch (Exception $e) { echo $e->getMessage(), "\n"; }"##, r##"sleep 1
Serialization of 'class@anonymous' is not allowed"##, 0);
}

#[test]
fn serialize_refusal_8() {
    check(r##"class A { protected $collection = [1]; protected $initialized = true; } $o = new class extends A {}; try { echo serialize($o); } catch (Exception $e) { echo $e->getMessage(), "\n"; }"##, r##"Serialization of 'A@anonymous' is not allowed"##, 0);
}

#[test]
fn serialize_refusal_9() {
    check(r##"class A { protected $collection = [1]; protected $initialized = true; } $o = new class { function __serialize(): array { echo "called\n"; return []; } }; try { echo serialize($o); } catch (Exception $e) { echo $e->getMessage(), "\n"; }"##, r##"Serialization of 'class@anonymous' is not allowed"##, 0);
}

#[test]
fn serialize_refusal_10() {
    check(r##"class A { protected $collection = [1]; protected $initialized = true; } $o = new class { public $a = 1; function __sleep(): array { echo "called\n"; return ["a"]; } }; try { echo serialize($o); } catch (Exception $e) { echo $e->getMessage(), "\n"; }"##, r##"Serialization of 'class@anonymous' is not allowed"##, 0);
}

#[test]
fn serialize_refusal_11() {
    check(r##"class A { protected $collection = [1]; protected $initialized = true; } class In { public $em; public $k = 1; function __construct() { $this->em = new class {}; } function __sleep(): array { return ["k"]; } } class Out { public $in; function __construct() { $this->in = new In; } } echo serialize(new Out), "\n"; echo serialize([new In, new In]), "\n";"##, r##"O:3:"Out":1:{s:2:"in";O:2:"In":1:{s:1:"k";i:1;}}
a:2:{i:0;O:2:"In":1:{s:1:"k";i:1;}i:1;O:2:"In":1:{s:1:"k";i:1;}}"##, 0);
}

#[test]
fn serialize_refusal_12() {
    check(r##"class A { protected $collection = [1]; protected $initialized = true; } class PC { public $f; public $c = 1; function __construct() { $this->f = function () {}; } function __sleep(): array { return ["c"]; } } echo serialize(new PC), "\n";"##, r##"O:2:"PC":1:{s:1:"c";i:1;}"##, 0);
}

#[test]
fn serialize_refusal_13() {
    check(r##"class A { protected $collection = [1]; protected $initialized = true; } class PC { public $em; public $c = 1; function __sleep(): array { return ["c"]; } } $p = new PC; $x = new class {}; $p->em = &$x; echo serialize($p), "\n";"##, r##"O:2:"PC":1:{s:1:"c";i:1;}"##, 0);
}

#[test]
fn serialize_refusal_14() {
    check(r##"class A { protected $collection = [1]; protected $initialized = true; } class PC { public $em; public $c = 1; function __sleep(): array { return ["c"]; } } $p = new PC; $p->em = [new class {}]; echo serialize([$p, $p]), "\n";"##, r##"a:2:{i:0;O:2:"PC":1:{s:1:"c";i:1;}i:1;r:2;}"##, 0);
}

#[test]
fn serialize_refusal_15() {
    check(r##"class A { protected $collection = [1]; protected $initialized = true; } class Hk { public $k = 1; function __sleep(): array { return ["k"]; } } $s = new stdClass; $s->in = [new class {}]; try { echo serialize([new Hk, $s]); } catch (Exception $e) { echo $e->getMessage(), "\n"; }"##, r##"Serialization of 'class@anonymous' is not allowed"##, 0);
}

#[test]
fn serialize_refusal_16() {
    check(r##"class A { protected $collection = [1]; protected $initialized = true; } class Hk { public $k = 1; function __sleep(): array { return ["k"]; } } $x = new class {}; $a = [new Hk, &$x]; try { echo serialize($a); } catch (Exception $e) { echo $e->getMessage(), "\n"; }"##, r##"Serialization of 'class@anonymous' is not allowed"##, 0);
}
