//! S-195, cure 89 — `unset($a[$k])` (and every element removed through a path: nested, a property's array, an
//! `offsetUnset` written in PHP) releases what the element held at once: its destructor runs at the unset, not at
//! the end of the function or of the script.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn c89_unset_releases_0() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $a = [5 => new Dv("direct")]; echo "set\n"; unset($a[5]); echo "removed\n";"##, r##"set
D:direct
removed"##, 0);
}

#[test]
fn c89_unset_releases_1() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $a = [5 => [new Dv("nested")]]; echo "set\n"; unset($a[5]); echo "removed\n";"##, r##"set
D:nested
removed"##, 0);
}

#[test]
fn c89_unset_releases_2() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $a = [5 => [1, new Dv("nested2")]]; echo "set\n"; unset($a[5]); echo "removed\n";"##, r##"set
D:nested2
removed"##, 0);
}

#[test]
fn c89_unset_releases_3() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $a = [5 => [[new Dv("deep")]]]; echo "set\n"; unset($a[5]); echo "removed\n";"##, r##"set
D:deep
removed"##, 0);
}

#[test]
fn c89_unset_releases_4() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $a = [5 => [new Dv("ovw")]]; echo "set\n"; $a[5] = 1; echo "overwritten\n";"##, r##"set
D:ovw
overwritten"##, 0);
}

#[test]
fn c89_unset_releases_5() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $a = [5 => [new Dv("whole")]]; echo "set\n"; $a = null; echo "nulled\n";"##, r##"set
D:whole
nulled"##, 0);
}

#[test]
fn c89_unset_releases_6() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $a = [5 => [new Dv("unsetvar")]]; echo "set\n"; unset($a); echo "gone\n";"##, r##"set
D:unsetvar
gone"##, 0);
}

#[test]
fn c89_unset_releases_7() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $a = [[new Dv("pop")]]; echo "set\n"; array_pop($a); echo "popped\n";"##, r##"set
D:pop
popped"##, 0);
}

#[test]
fn c89_unset_releases_8() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $o = new stdClass; $o->p = [5 => [new Dv("prop")]]; echo "set\n"; unset($o->p[5]); echo "removed\n";"##, r##"set
D:prop
removed"##, 0);
}

#[test]
fn c89_unset_releases_9() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $a = [5 => [new Dv("x")]]; function f(&$a) { unset($a[5]); echo "in f\n"; } f($a); echo "out\n";"##, r##"D:x
in f
out"##, 0);
}

#[test]
fn c89_unset_releases_10() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $a = ["k" => ["j" => new Dv("2lvl")]]; echo "set\n"; unset($a["k"]["j"]); echo "removed\n";"##, r##"set
D:2lvl
removed"##, 0);
}

#[test]
fn c89_unset_releases_11() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $a = [5 => [new Dv("shift")]]; echo "set\n"; array_shift($a); echo "shifted\n";"##, r##"set
D:shift
shifted"##, 0);
}

#[test]
fn c89_unset_releases_12() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $a = [5 => [new Dv("splice")]]; echo "set\n"; array_splice($a, 0, 1); echo "spliced\n";"##, r##"set
D:splice
spliced"##, 0);
}

#[test]
fn c89_unset_releases_13() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} class W { private $e = []; function set($k, $v) { $this->e[$k] = [1, $v]; } function del($k) { unset($this->e[$k]); } } $w = new W; $w->set(5, new Dv("u")); echo "set\n"; $w->del(5); echo "removed\n";"##, r##"set
D:u
removed"##, 0);
}

#[test]
fn c89_unset_releases_14() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} class W implements ArrayAccess { private $e = []; function offsetSet($k, $v): void { $this->e[$k] = [1, $v]; } function offsetUnset($k): void { unset($this->e[$k]); } function offsetGet($k): mixed { return $this->e[$k][1]; } function offsetExists($k): bool { return isset($this->e[$k]); } } $w = new W; $w[5] = new Dv("u"); echo "set\n"; unset($w[5]); echo "removed\n"; $w[6] = new Dv("a"); $w[6] = new Dv("b"); echo "replaced\n";"##, r##"set
D:u
removed
D:a
replaced
D:b"##, 0);
}

#[test]
fn c89_unset_releases_15() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new ArrayObject; $m[5] = new Dv("ao"); echo "set\n"; unset($m[5]); echo "removed\n";"##, r##"set
D:ao
removed"##, 0);
}

#[test]
fn c89_unset_releases_16() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new SplObjectStorage; $k = new K; $m[$k] = new Dv("sos"); echo "set\n"; unset($m[$k]); echo "removed\n";"##, r##"set
D:sos
removed"##, 0);
}

#[test]
fn c89_unset_releases_17() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $a = []; $a[5] = new Dv("assigned"); echo "set\n"; unset($a[5]); echo "removed\n"; echo "more\n"; $x = 1; echo "end\n";"##, r##"set
D:assigned
removed
more
end"##, 0);
}

#[test]
fn c89_unset_releases_18() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $d = new Dv("var"); $a = [5 => $d]; unset($d); echo "set\n"; unset($a[5]); echo "removed\n";"##, r##"set
D:var
removed"##, 0);
}

#[test]
fn c89_unset_releases_19() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} function g() { $a = []; $a[5] = new Dv("infn"); echo "set\n"; unset($a[5]); echo "removed\n"; } g(); echo "out\n";"##, r##"set
D:infn
removed
out"##, 0);
}

#[test]
fn c89_unset_releases_20() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $d = new Dv("shared"); $a = [1 => $d, 2 => $d]; unset($a[1]); echo "one\n"; unset($a[2]); echo "two\n"; unset($d); echo "three\n";"##, r##"one
two
D:shared
three"##, 0);
}

#[test]
fn c89_unset_releases_21() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $a = [1 => new Dv("x")]; $b = $a; unset($a[1]); echo "cow\n"; unset($b[1]); echo "both\n";"##, r##"cow
D:x
both"##, 0);
}

#[test]
fn c89_unset_releases_22() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $a = [1 => new Dv("r")]; $r = &$a[1]; unset($a[1]); echo "ref holds\n"; unset($r); echo "freed\n";"##, r##"ref holds
D:r
freed"##, 0);
}

#[test]
fn c89_unset_releases_23() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $a = ["x" => ["y" => ["z" => new Dv("3lvl")]]]; unset($a["x"]["y"]); echo "mid\n"; unset($a["nope"]["y"]); echo "missing\n";"##, r##"D:3lvl
mid
missing"##, 0);
}

#[test]
fn c89_unset_releases_24() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $GLOBALS["g"] = [1 => new Dv("glob")]; unset($GLOBALS["g"][1]); echo "after\n";"##, r##"D:glob
after"##, 0);
}

#[test]
fn c89_unset_releases_25() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $a = [new Dv("a0"), new Dv("a1"), new Dv("a2")]; foreach ($a as $k => $v) { unset($a[$k]); echo "u$k\n"; } unset($v); echo "end\n";"##, r##"u0
u1
u2
D:a0
D:a1
D:a2
end"##, 0);
}

#[test]
fn c89_unset_releases_26() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $o = new stdClass; $o->list = [new Dv("p0"), new Dv("p1")]; unset($o->list[0]); echo "first\n"; unset($o->list); echo "all\n";"##, r##"D:p0
first
D:p1
all"##, 0);
}

#[test]
fn c89_unset_releases_27() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $a = [1 => new Dv("thrower")]; try { unset($a[1]); throw new Exception("x"); } catch (Exception $e) { echo "caught\n"; }"##, r##"D:thrower
caught"##, 0);
}

#[test]
fn c89_unset_releases_28() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $a = [1 => 5, 2 => "s", 3 => [1, 2]]; unset($a[1], $a[2], $a[3], $a[9]); var_dump($a);"##, r##"array(0) {
}"##, 0);
}
