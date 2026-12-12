//! S-195, cure 85 — the entries of a WeakMap are ephemerons for the cycle collector: an entry whose value reaches its key
//! dies with the key (the map does not keep it), and stays while key and map both live.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn c85_weakmap_ephemeron_0() {
    check(r##"class K { public $n; function __construct($n = "k") { $this->n = $n; } } class V { public $k; public $o; } class Dk { public $n; public $x; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } $m = new WeakMap; $k = new K; $m[$k] = $k; $k = null; echo gc_collect_cycles(), "|", count($m), "|", gc_collect_cycles(), "|", count($m), "\n";"##, r##"1|0|0|0"##, 0);
}

#[test]
fn c85_weakmap_ephemeron_1() {
    check(r##"class K { public $n; function __construct($n = "k") { $this->n = $n; } } class V { public $k; public $o; } class Dk { public $n; public $x; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } $m = new WeakMap; $k = new K; $m[$k] = [$k]; $k = null; echo gc_collect_cycles(), "|", count($m), "|", gc_collect_cycles(), "|", count($m), "\n";"##, r##"2|0|0|0"##, 0);
}

#[test]
fn c85_weakmap_ephemeron_2() {
    check(r##"class K { public $n; function __construct($n = "k") { $this->n = $n; } } class V { public $k; public $o; } class Dk { public $n; public $x; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } $m = new WeakMap; $k = new K; $v = new V; $v->k = $k; $m[$k] = $v; unset($k, $v); echo gc_collect_cycles(), "|", count($m), "|", gc_collect_cycles(), "|", count($m), "\n";"##, r##"2|0|0|0"##, 0);
}

#[test]
fn c85_weakmap_ephemeron_3() {
    check(r##"class K { public $n; function __construct($n = "k") { $this->n = $n; } } class V { public $k; public $o; } class Dk { public $n; public $x; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } $m = new WeakMap; $k = new K; $v = new V; $v->k = $k; $m[$k] = $v; unset($k); echo gc_collect_cycles(), "|", count($m), "|", gc_collect_cycles(), "|", count($m), "\n";"##, r##"0|1|0|1"##, 0);
}

#[test]
fn c85_weakmap_ephemeron_4() {
    check(r##"class K { public $n; function __construct($n = "k") { $this->n = $n; } } class V { public $k; public $o; } class Dk { public $n; public $x; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } $m = new WeakMap; $k = new K; $v = new V; $v->k = $k; $m[$k] = $v; unset($v); echo gc_collect_cycles(), "|", count($m), "|", gc_collect_cycles(), "|", count($m), "\n";"##, r##"0|1|0|1"##, 0);
}

#[test]
fn c85_weakmap_ephemeron_5() {
    check(r##"class K { public $n; function __construct($n = "k") { $this->n = $n; } } class V { public $k; public $o; } class Dk { public $n; public $x; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } $m = new WeakMap; $k = new K; $m[$k] = 1; $k = null; echo gc_collect_cycles(), "|", count($m), "|", gc_collect_cycles(), "|", count($m), "\n";"##, r##"0|0|0|0"##, 0);
}

#[test]
fn c85_weakmap_ephemeron_6() {
    check(r##"class K { public $n; function __construct($n = "k") { $this->n = $n; } } class V { public $k; public $o; } class Dk { public $n; public $x; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } $m = new WeakMap; $k = new K; $m[$k] = new V; $k = null; echo gc_collect_cycles(), "|", count($m), "|", gc_collect_cycles(), "|", count($m), "\n";"##, r##"0|0|0|0"##, 0);
}

#[test]
fn c85_weakmap_ephemeron_7() {
    check(r##"class K { public $n; function __construct($n = "k") { $this->n = $n; } } class V { public $k; public $o; } class Dk { public $n; public $x; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } $m = new WeakMap; $a = new K; $b = new K; $m[$a] = $b; $m[$b] = $a; unset($a, $b); echo gc_collect_cycles(), "|", count($m), "|", gc_collect_cycles(), "|", count($m), "\n";"##, r##"2|0|0|0"##, 0);
}

#[test]
fn c85_weakmap_ephemeron_8() {
    check(r##"class K { public $n; function __construct($n = "k") { $this->n = $n; } } class V { public $k; public $o; } class Dk { public $n; public $x; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } $m = new WeakMap; $a = new K; $b = new K; $m[$a] = $b; $m[$b] = $a; unset($a); echo gc_collect_cycles(), "|", count($m), "|", gc_collect_cycles(), "|", count($m), "\n";"##, r##"0|2|0|2"##, 0);
}

#[test]
fn c85_weakmap_ephemeron_9() {
    check(r##"class K { public $n; function __construct($n = "k") { $this->n = $n; } } class V { public $k; public $o; } class Dk { public $n; public $x; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } $m = new WeakMap; $m2 = new WeakMap; $k = new K; $m[$k] = $k; $m2[$k] = [$k]; $k = null; echo count($m2), "\n"; echo gc_collect_cycles(), "|", count($m), "|", gc_collect_cycles(), "|", count($m), "\n";"##, r##"1
2|0|0|0"##, 0);
}

#[test]
fn c85_weakmap_ephemeron_10() {
    check(r##"class K { public $n; function __construct($n = "k") { $this->n = $n; } } class V { public $k; public $o; } class Dk { public $n; public $x; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } $m = new WeakMap; $k = new Dk("k"); $m[$k] = $k; $k = null; echo gc_collect_cycles(), "|", count($m), "|", gc_collect_cycles(), "|", count($m), "\n";"##, r##"D:k
1|0|0|0"##, 0);
}

#[test]
fn c85_weakmap_ephemeron_11() {
    check(r##"class K { public $n; function __construct($n = "k") { $this->n = $n; } } class V { public $k; public $o; } class Dk { public $n; public $x; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } $m = new WeakMap; $c = new Dk("c"); $k = new Dk("k"); $c->x = $k; $m[$k] = $c; unset($c, $k); echo gc_collect_cycles(), "|", count($m), "|", gc_collect_cycles(), "|", count($m), "\n";"##, r##"D:c
D:k
2|0|0|0"##, 0);
}

#[test]
fn c85_weakmap_ephemeron_12() {
    check(r##"class K { public $n; function __construct($n = "k") { $this->n = $n; } } class V { public $k; public $o; } class Dk { public $n; public $x; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } $m = new WeakMap; class R { function __destruct() { $GLOBALS["keep"] = $this; echo "R\n"; } } $k = new R; $m[$k] = $k; $k = null; echo gc_collect_cycles(), "|", count($m), "|", gc_collect_cycles(), "|", count($m), "\n";"##, r##"R
0|1|0|1"##, 0);
}

#[test]
fn c85_weakmap_ephemeron_13() {
    check(r##"class K { public $n; function __construct($n = "k") { $this->n = $n; } } class V { public $k; public $o; } class Dk { public $n; public $x; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } $m = new WeakMap; $k = new K; $m[$k] = $k; $m[$k] = 5; $k = null; echo gc_collect_cycles(), "|", count($m), "|", gc_collect_cycles(), "|", count($m), "\n";"##, r##"0|0|0|0"##, 0);
}

#[test]
fn c85_weakmap_ephemeron_14() {
    check(r##"class K { public $n; function __construct($n = "k") { $this->n = $n; } } class V { public $k; public $o; } class Dk { public $n; public $x; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } $m = new WeakMap; $k = new K; $m[$k] = $k; unset($m[$k]); $k = null; echo gc_collect_cycles(), "|", count($m), "|", gc_collect_cycles(), "|", count($m), "\n";"##, r##"0|0|0|0"##, 0);
}

#[test]
fn c85_weakmap_ephemeron_15() {
    check(r##"class K { public $n; function __construct($n = "k") { $this->n = $n; } } class V { public $k; public $o; } class Dk { public $n; public $x; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } $m = new WeakMap; $k = new K; $m[$k] = [$k, $m]; $k = null; echo gc_collect_cycles(), "|", count($m), "|", gc_collect_cycles(), "|", count($m), "\n";"##, r##"2|0|0|0"##, 0);
}

#[test]
fn c85_weakmap_ephemeron_16() {
    check(r##"class K { public $n; function __construct($n = "k") { $this->n = $n; } } class V { public $k; public $o; } class Dk { public $n; public $x; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } $m = new WeakMap; $m[$m] = 1; echo count($m), "\n"; $k = null; echo gc_collect_cycles(), "|", count($m), "|", gc_collect_cycles(), "|", count($m), "\n";"##, r##"1
0|1|0|1"##, 0);
}

#[test]
fn c85_weakmap_ephemeron_17() {
    check(r##"class K { public $n; function __construct($n = "k") { $this->n = $n; } } class V { public $k; public $o; } class Dk { public $n; public $x; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } $m0 = new WeakMap; $k = new K; $m0[$k] = $k; $k->n = $m0; $m = new WeakMap; unset($m0, $k); echo gc_collect_cycles(), "|", count($m), "|", gc_collect_cycles(), "|", count($m), "\n";"##, r##"2|0|0|0"##, 0);
}

#[test]
fn c85_weakmap_ephemeron_18() {
    check(r##"class K { public $n; function __construct($n = "k") { $this->n = $n; } } class V { public $k; public $o; } class Dk { public $n; public $x; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } $m0 = new WeakMap; $k = new K; $v = new V; $v->o = $m0; $m0[$k] = $v; $m = new WeakMap; unset($m0, $v); echo "k alive\n"; echo gc_collect_cycles(), "|", count($m), "|", gc_collect_cycles(), "|", count($m), "\n";"##, r##"k alive
2|0|0|0"##, 0);
}

#[test]
fn c85_weakmap_ephemeron_19() {
    check(r##"class K { public $n; function __construct($n = "k") { $this->n = $n; } } class V { public $k; public $o; } class Dk { public $n; public $x; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } $m = new WeakMap; $h = new V; $h->o = $m; $m[$h] = 1; $k = new K; $m[$k] = $k; $k = null; gc_collect_cycles(); echo gc_collect_cycles(), "|", count($m), "|", gc_collect_cycles(), "|", count($m), "\n";"##, r##"0|1|0|1"##, 0);
}

#[test]
fn c85_weakmap_ephemeron_20() {
    check(r##"class K { public $n; function __construct($n = "k") { $this->n = $n; } } class V { public $k; public $o; } class Dk { public $n; public $x; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } $m = new WeakMap; $k = new K; $m[$k] = $k; $c = clone $m; $k = null; echo count($c), "\n"; echo gc_collect_cycles(), "|", count($m), "|", gc_collect_cycles(), "|", count($m), "\n";"##, r##"1
1|0|0|0"##, 0);
}

#[test]
fn c85_weakmap_ephemeron_21() {
    check(r##"class K { public $n; function __construct($n = "k") { $this->n = $n; } } class V { public $k; public $o; } class Dk { public $n; public $x; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } $m = new WeakMap; $k = new K("a"); $j = new K("b"); $m[$k] = $k; $m[$j] = 2; $k = null; gc_collect_cycles(); foreach ($m as $kk => $vv) { echo $kk->n, "=", $vv, "\n"; } echo gc_collect_cycles(), "|", count($m), "|", gc_collect_cycles(), "|", count($m), "\n";"##, r##"b=2
0|1|0|1"##, 0);
}

#[test]
fn c85_weakmap_ephemeron_22() {
    check(r##"class K { public $n; function __construct($n = "k") { $this->n = $n; } } class V { public $k; public $o; } class Dk { public $n; public $x; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } $m = new WeakMap; $k = new K; $m[$k] = function () use ($k) { return $k; }; $k = null; echo gc_collect_cycles(), "|", count($m), "|", gc_collect_cycles(), "|", count($m), "\n";"##, r##"2|0|0|0"##, 0);
}

#[test]
fn c85_weakmap_ephemeron_23() {
    check(r##"class K { public $n; function __construct($n = "k") { $this->n = $n; } } class V { public $k; public $o; } class Dk { public $n; public $x; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } $m = new WeakMap; $k = new K; $m[$k] = (function () use ($k) { yield $k; })(); $k = null; echo gc_collect_cycles(), "|", count($m), "|", gc_collect_cycles(), "|", count($m), "\n";"##, r##"3|0|0|0"##, 0);
}

#[test]
fn c85_weakmap_ephemeron_24() {
    check(r##"class K { public $n; function __construct($n = "k") { $this->n = $n; } } class V { public $k; public $o; } class Dk { public $n; public $x; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } $m = new WeakMap; $k = new K; $w = WeakReference::create($k); $m[$k] = $k; $k = null; gc_collect_cycles(); var_dump($w->get()); echo gc_collect_cycles(), "|", count($m), "|", gc_collect_cycles(), "|", count($m), "\n";"##, r##"NULL
0|0|0|0"##, 0);
}

#[test]
fn c85_weakmap_ephemeron_25() {
    check(r##"class K { public $n; function __construct($n = "k") { $this->n = $n; } } class V { public $k; public $o; } class Dk { public $n; public $x; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } $m = new WeakMap; $k = new K; $m[$k] = 1; $k = null; $j = new K; $m[$j] = $j; $j = null; echo gc_collect_cycles(), "|", count($m), "|", gc_collect_cycles(), "|", count($m), "\n";"##, r##"1|0|0|0"##, 0);
}

#[test]
fn c85_weakmap_ephemeron_26() {
    check(r##"class K { public $n; function __construct($n = "k") { $this->n = $n; } } class V { public $k; public $o; } class Dk { public $n; public $x; function __construct($n) { $this->n = $n; } function __destruct() { echo "D:", $this->n, "\n"; } } $m = new WeakMap; $k = new K; $m[$k] = $k; $k = null; gc_collect_cycles(); var_dump($m); echo gc_collect_cycles(), "|", count($m), "|", gc_collect_cycles(), "|", count($m), "\n";"##, r##"object(WeakMap)#1 (0) {
}
0|0|0|0"##, 0);
}
