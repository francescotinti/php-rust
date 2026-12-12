//! S-195, cure 88 — the cycle collector reruns once: a destructor it calls may create a new cycle with a destructor;
//! those run in the first pass and in one rerun, the rest waits for the next collection (it used not to end).
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn c88_gc_rerun_once_0() {
    check(r##"class Cy { public $r; public $fx; function __construct($fx) { $this->fx = $fx; $this->r = new stdClass; $this->r->x = $this; } function __destruct() { ($this->fx)(); } } $n = 0; $mk = function () use (&$mk, &$n) { new Cy(function () use (&$mk, &$n) { $n++; echo "d$n ", gc_status()["running"] ? "run" : "idle", "\n"; if ($n < 20) $mk(); }); }; $mk(); echo gc_collect_cycles(), "\n"; echo gc_collect_cycles(), "\n"; echo gc_collect_cycles(), "\n"; $n = 100; echo "end\n";"##, r##"d1 run
d2 run
3
d3 run
d4 run
6
d5 run
d6 run
6
end
d101 idle"##, 0);
}

#[test]
fn c88_gc_rerun_once_1() {
    check(r##"class Cy { public $r; public $fx; function __construct($fx) { $this->fx = $fx; $this->r = new stdClass; $this->r->x = $this; } function __destruct() { ($this->fx)(); } } $n = 0; $mk = function () use (&$mk, &$n) { new Cy(function () use (&$mk, &$n) { $n++; echo "d$n\n"; if ($n < 3) $mk(); }); }; $mk(); echo gc_collect_cycles(), "|", gc_collect_cycles(), "|", gc_collect_cycles(), "|", gc_collect_cycles(), "\n"; echo "end\n";"##, r##"d1
d2
3|d3
6|0|0
end"##, 0);
}

#[test]
fn c88_gc_rerun_once_2() {
    check(r##"class Cy { public $r; public $fx; function __construct($fx) { $this->fx = $fx; $this->r = new stdClass; $this->r->x = $this; } function __destruct() { ($this->fx)(); } } new Cy(function () { echo "a\n"; }); new Cy(function () { echo "b\n"; }); echo gc_collect_cycles(), "|", gc_collect_cycles(), "\n";"##, r##"a
b
6|0"##, 0);
}

#[test]
fn c88_gc_rerun_once_3() {
    check(r##"class Cy { public $r; public $fx; function __construct($fx) { $this->fx = $fx; $this->r = new stdClass; $this->r->x = $this; } function __destruct() { ($this->fx)(); } } $n = 0; $mk = function () use (&$mk, &$n) { new Cy(function () use (&$mk, &$n) { $n++; echo "d$n\n"; if ($n < 6) { $mk(); $mk(); } }); }; $mk(); echo gc_collect_cycles(), "\n"; echo gc_collect_cycles(), "\n"; echo gc_collect_cycles(), "\n"; $n = 100; echo "end\n";"##, r##"d1
d2
d3
3
d4
d5
d6
d7
d8
d9
d10
d11
18
12
end"##, 0);
}

#[test]
fn c88_gc_rerun_once_4() {
    check(r##"class Cy { public $r; public $fx; function __construct($fx) { $this->fx = $fx; $this->r = new stdClass; $this->r->x = $this; } function __destruct() { ($this->fx)(); } } $r = gc_status()["runs"]; new Cy(function () { echo "x\n"; }); gc_collect_cycles(); echo gc_status()["runs"] - $r, "\n"; $a = []; $a[] = &$a; unset($a); gc_collect_cycles(); echo gc_status()["runs"] - $r, "\n"; gc_collect_cycles(); echo gc_status()["runs"] - $r, "\n";"##, r##"x
2
3
3"##, 0);
}

#[test]
fn c88_gc_rerun_once_5() {
    check(r##"class A { public $o; function __destruct() { echo "A\n"; $b = new B; $b->o = $b; } } class B { public $o; function __destruct() { echo "B\n"; $c = new C; $c->o = $c; } } class C { public $o; function __destruct() { echo "C\n"; } } $a = new A; $a->o = $a; unset($a); echo gc_collect_cycles(), "\n"; echo "--\n"; echo gc_collect_cycles(), "\n"; echo "--\n"; echo gc_collect_cycles(), "\n"; echo "end\n";"##, r##"A
B
1
--
C
2
--
0
end"##, 0);
}

#[test]
fn c88_gc_rerun_once_6() {
    check(r##"class A { public $o; public $k; function __destruct() { echo "A\n"; } } $a = new A; $a->o = $a; $a->k = new A; $a->k->o = new A; unset($a); echo gc_collect_cycles(), "|", gc_collect_cycles(), "\n";"##, r##"A
A
A
3|0"##, 0);
}
