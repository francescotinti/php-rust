//! S-195, cure 90 — a key object that dies leaves its `WeakMap`s at once: the entry goes where the object is freed, so
//! the destructor of the value runs there (before those of what the key itself held), not at the next read of the
//! map or at the end of the script.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn c90_weak_key_dies_0() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; $o = new K; $m[$o] = new Dv("v"); echo "before\n"; unset($o); echo "after\n"; var_dump(count($m));"##, r##"before
D:v
after
int(0)"##, 0);
}

#[test]
fn c90_weak_key_dies_1() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; $m[new K] = new Dv("tmp"); echo "after\n"; var_dump(count($m));"##, r##"D:tmp
after
int(0)"##, 0);
}

#[test]
fn c90_weak_key_dies_2() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; $o = new K; $m[$o] = new Dv("v"); echo "before\n"; $o = null; echo "after\n";"##, r##"before
D:v
after"##, 0);
}

#[test]
fn c90_weak_key_dies_3() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; function f($m) { $o = new K; $m[$o] = new Dv("local"); echo "in\n"; } f($m); echo "out\n"; var_dump(count($m));"##, r##"in
D:local
out
int(0)"##, 0);
}

#[test]
fn c90_weak_key_dies_4() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; $o = new Dv("key"); $m[$o] = new Dv("val"); echo "before\n"; unset($o); echo "after\n";"##, r##"before
D:key
D:val
after"##, 0);
}

#[test]
fn c90_weak_key_dies_5() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; $m2 = new WeakMap; $o = new K; $m[$o] = new Dv("a"); $m2[$o] = new Dv("b"); echo "before\n"; unset($o); echo "after\n"; var_dump(count($m), count($m2));"##, r##"before
D:a
D:b
after
int(0)
int(0)"##, 0);
}

#[test]
fn c90_weak_key_dies_6() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; $o = new K; $v = new Dv("held"); $m[$o] = $v; unset($o); echo "after\n"; var_dump(count($m)); unset($v); echo "end\n";"##, r##"after
int(0)
D:held
end"##, 0);
}

#[test]
fn c90_weak_key_dies_7() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; $a = new K; $b = new K; $m[$a] = $b; $m[$b] = new Dv("chain"); unset($b); echo "b unset\n"; unset($a); echo "a unset\n"; var_dump(count($m));"##, r##"b unset
D:chain
a unset
int(0)"##, 0);
}

#[test]
fn c90_weak_key_dies_8() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; $o = new K; $m[$o] = new Dv("v"); $h = [$o]; unset($o); echo "still held\n"; var_dump(count($m)); $h = []; echo "released\n"; var_dump(count($m));"##, r##"still held
int(1)
D:v
released
int(0)"##, 0);
}

#[test]
fn c90_weak_key_dies_9() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; $p = new stdClass; $p->k = new K; $m[$p->k] = new Dv("prop"); echo "before\n"; unset($p); echo "after\n"; var_dump(count($m));"##, r##"before
D:prop
after
int(0)"##, 0);
}

#[test]
fn c90_weak_key_dies_10() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; $p = new stdClass; $p->k = new K; $m[$p->k] = new Dv("prop"); echo "before\n"; $p->k = null; echo "after\n"; var_dump(count($m));"##, r##"before
D:prop
after
int(0)"##, 0);
}

#[test]
fn c90_weak_key_dies_11() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; $o = new K; $m[$o] = new Dv("v"); echo "before\n"; unset($m); echo "map gone\n"; unset($o); echo "end\n";"##, r##"before
D:v
map gone
end"##, 0);
}

#[test]
fn c90_weak_key_dies_12() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; $o = new K; $m[$o] = new Dv("one"); $m[$o] = new Dv("two"); echo "replaced\n"; unset($m[$o]); echo "removed\n";"##, r##"D:one
replaced
D:two
removed"##, 0);
}

#[test]
fn c90_weak_key_dies_13() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; $o = new K; $m[$o] = 1; unset($o); $n = new K; var_dump(isset($m[$n]), count($m)); $m[$n] = 2; var_dump(count($m), $m[$n]);"##, r##"bool(false)
int(0)
int(1)
int(2)"##, 0);
}

#[test]
fn c90_weak_key_dies_14() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; $o = new K; $m[$o] = new Dv("v"); $w = WeakReference::create($o); unset($o); echo "after\n"; var_dump($w->get(), count($m));"##, r##"D:v
after
NULL
int(0)"##, 0);
}

#[test]
fn c90_weak_key_dies_15() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; for ($i = 0; $i < 3; $i++) { $o = new K; $m[$o] = new Dv("i$i"); } echo "loop done\n"; var_dump(count($m)); unset($o); echo "end\n";"##, r##"D:i0
D:i1
loop done
int(1)
D:i2
end"##, 0);
}

#[test]
fn c90_weak_key_dies_16() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; $o = new K; $m[$o] = new Dv("v"); foreach ($m as $k => $v) { unset($o, $k); echo "in loop\n"; } echo "after loop\n"; unset($v); echo "end\n";"##, r##"in loop
after loop
D:v
end"##, 0);
}

#[test]
fn c90_weak_key_dies_17() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; $o = new K; $m[$o] = new Dv("v"); echo "exit\n";"##, r##"exit
D:v"##, 0);
}

#[test]
fn c90_weak_key_dies_18() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; $c = clone $m; $o = new K; $v = new Dv("shared"); $m[$o] = $v; $c[$o] = $v; unset($v); echo "before\n"; unset($o); echo "after\n";"##, r##"before
D:shared
after"##, 0);
}

#[test]
fn c90_weak_key_dies_19() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; $o = new K; $m[$o] = new Dv("v"); $x = (function () use ($o) { return 1; }); unset($o); echo "closure holds\n"; unset($x); echo "end\n";"##, r##"closure holds
D:v
end"##, 0);
}

#[test]
fn c90_weak_key_dies_20() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} class KP { public $p; } $m = new WeakMap; $o = new KP; $o->p = new Dv("kprop"); $m[$o] = new Dv("val"); echo "before\n"; unset($o); echo "after\n";"##, r##"before
D:val
D:kprop
after"##, 0);
}

#[test]
fn c90_weak_key_dies_21() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} class KD { public $p; function __destruct() { echo "KD\n"; } } $m = new WeakMap; $o = new KD; $o->p = new Dv("kprop"); $m[$o] = new Dv("val"); echo "before\n"; unset($o); echo "after\n";"##, r##"before
KD
D:val
D:kprop
after"##, 0);
}

#[test]
fn c90_weak_key_dies_22() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; $p = new stdClass; $p->k = new K; $p->z = new Dv("sibling"); $m[$p->k] = new Dv("val"); echo "before\n"; unset($p); echo "after\n";"##, r##"before
D:val
D:sibling
after"##, 0);
}

#[test]
fn c90_weak_key_dies_23() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; $p = new stdClass; $p->a = new Dv("first"); $p->k = new K; $m[$p->k] = new Dv("val"); echo "before\n"; unset($p); echo "after\n";"##, r##"before
D:first
D:val
after"##, 0);
}

#[test]
fn c90_weak_key_dies_24() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; $o = new K; $m[$o] = new Dv("v1"); $m2 = new WeakMap; $m2[$o] = $m; unset($m); echo "map held by map\n"; unset($o); echo "after\n";"##, r##"map held by map
D:v1
after"##, 0);
}

#[test]
fn c90_weak_key_dies_25() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; $o = new K; $m[$o] = [new Dv("in array")]; unset($o); echo "after\n";"##, r##"D:in array
after"##, 0);
}

#[test]
fn c90_weak_key_dies_26() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; $o = new K; $m[$o] = 1; $id = spl_object_id($o); unset($o); $n = new K; var_dump(spl_object_id($n) === $id, count($m), isset($m[$n]));"##, r##"bool(true)
int(0)
bool(false)"##, 0);
}

#[test]
fn c90_weak_key_dies_27() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; function mk($m) { $k = new K; $m[$k] = new Dv("ret"); return $k; } $k = mk($m); echo "alive\n"; var_dump(count($m)); $k = new K; echo "replaced\n"; var_dump(count($m));"##, r##"alive
int(1)
D:ret
replaced
int(0)"##, 0);
}

#[test]
fn c90_weak_key_dies_28() {
    check(r##"class Dv { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } class K {} $m = new WeakMap; $a = [new K, new K]; $m[$a[0]] = new Dv("e0"); $m[$a[1]] = new Dv("e1"); unset($a[0]); echo "one\n"; $a = []; echo "two\n";"##, r##"D:e0
one
D:e1
two"##, 0);
}
