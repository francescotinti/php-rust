//! S-195, cure 84 — the cycle collector walks through generators: a cycle that passes through a suspended generator is
//! collected (its destructors run at the collection, not at shutdown); one that something still holds is not. The
//! count follows Zend, where a generator is closed like a destructor runs.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn c84_gc_generators_0() {
    check(r##"class C { public $g; public $n; function __construct($n = "c") { $this->n = $n; } function __destruct() { echo "D:{$this->n}\n"; } function gen() { yield 1; yield 2; return 3; } } function f() {} function gen($x = null) { $y = yield 1; yield 2; return $x; } $g = (function ($c) { $me = yield; yield; })(new C); $g->current(); $g->send($g); $g = null; gc_collect_cycles(); echo "END\n";"##, r##"D:c
END"##, 0);
}

#[test]
fn c84_gc_generators_1() {
    check(r##"class C { public $g; public $n; function __construct($n = "c") { $this->n = $n; } function __destruct() { echo "D:{$this->n}\n"; } function gen() { yield 1; yield 2; return 3; } } function f() {} function gen($x = null) { $y = yield 1; yield 2; return $x; } $gen = function ($c) use (&$gen) { f($gen, yield); }; $gen = $gen(new C); foreach ($gen as $v) { break; } $gen = null; gc_collect_cycles(); echo "END\n";"##, r##"D:c
END"##, 0);
}

#[test]
fn c84_gc_generators_2() {
    check(r##"class C { public $g; public $n; function __construct($n = "c") { $this->n = $n; } function __destruct() { echo "D:{$this->n}\n"; } function gen() { yield 1; yield 2; return 3; } } function f() {} function gen($x = null) { $y = yield 1; yield 2; return $x; } $o = new C; $o->g = $o->gen(); $o->g->current(); $o = null; gc_collect_cycles(); echo "END\n";"##, r##"D:c
END"##, 0);
}

#[test]
fn c84_gc_generators_3() {
    check(r##"class C { public $g; public $n; function __construct($n = "c") { $this->n = $n; } function __destruct() { echo "D:{$this->n}\n"; } function gen() { yield 1; yield 2; return 3; } } function f() {} function gen($x = null) { $y = yield 1; yield 2; return $x; } $o = new C; $o->g = $o->gen(); $o = null; gc_collect_cycles(); echo "END\n";"##, r##"D:c
END"##, 0);
}

#[test]
fn c84_gc_generators_4() {
    check(r##"class C { public $g; public $n; function __construct($n = "c") { $this->n = $n; } function __destruct() { echo "D:{$this->n}\n"; } function gen() { yield 1; yield 2; return 3; } } function f() {} function gen($x = null) { $y = yield 1; yield 2; return $x; } $o = new C; $o->g = gen($o); $o->g->current(); $o = null; gc_collect_cycles(); echo "END\n";"##, r##"D:c
END"##, 0);
}

#[test]
fn c84_gc_generators_5() {
    check(r##"class C { public $g; public $n; function __construct($n = "c") { $this->n = $n; } function __destruct() { echo "D:{$this->n}\n"; } function gen() { yield 1; yield 2; return 3; } } function f() {} function gen($x = null) { $y = yield 1; yield 2; return $x; } $o = new C; $o->g = [gen($o)]; $o->g[0]->current(); $o = null; gc_collect_cycles(); echo "END\n";"##, r##"D:c
END"##, 0);
}

#[test]
fn c84_gc_generators_6() {
    check(r##"class C { public $g; public $n; function __construct($n = "c") { $this->n = $n; } function __destruct() { echo "D:{$this->n}\n"; } function gen() { yield 1; yield 2; return 3; } } function f() {} function gen($x = null) { $y = yield 1; yield 2; return $x; } $o = new C; $o->g = (function () use ($o) { yield from gen($o); })(); $o->g->current(); $o = null; gc_collect_cycles(); echo "END\n";"##, r##"D:c
END"##, 0);
}

#[test]
fn c84_gc_generators_7() {
    check(r##"class C { public $g; public $n; function __construct($n = "c") { $this->n = $n; } function __destruct() { echo "D:{$this->n}\n"; } function gen() { yield 1; yield 2; return 3; } } function f() {} function gen($x = null) { $y = yield 1; yield 2; return $x; } $o = new C; $o->g = (function () use ($o) { try { yield 1; } finally { echo "fin\n"; } })(); $o->g->current(); $o = null; gc_collect_cycles(); echo "END\n";"##, r##"D:c
fin
END"##, 0);
}

#[test]
fn c84_gc_generators_8() {
    check(r##"class C { public $g; public $n; function __construct($n = "c") { $this->n = $n; } function __destruct() { echo "D:{$this->n}\n"; } function gen() { yield 1; yield 2; return 3; } } function f() {} function gen($x = null) { $y = yield 1; yield 2; return $x; } $o = new C; $o->g = (function () use ($o) { foreach (gen($o) as $v) { yield $v; } })(); $o->g->current(); $o = null; gc_collect_cycles(); echo "END\n";"##, r##"D:c
END"##, 0);
}

#[test]
fn c84_gc_generators_9() {
    check(r##"class C { public $g; public $n; function __construct($n = "c") { $this->n = $n; } function __destruct() { echo "D:{$this->n}\n"; } function gen() { yield 1; yield 2; return 3; } } function f() {} function gen($x = null) { $y = yield 1; yield 2; return $x; } $a = new C("a"); $b = new C("b"); $a->g = gen($b); $b->g = gen($a); $a->g->current(); $a = $b = null; gc_collect_cycles(); echo "END\n";"##, r##"D:a
D:b
END"##, 0);
}

#[test]
fn c84_gc_generators_10() {
    check(r##"class C { public $g; public $n; function __construct($n = "c") { $this->n = $n; } function __destruct() { echo "D:{$this->n}\n"; } function gen() { yield 1; yield 2; return 3; } } function f() {} function gen($x = null) { $y = yield 1; yield 2; return $x; } $o = new C; $g = gen($o); $o->g = $g; $g->current(); $g->send($o); unset($o, $g); gc_collect_cycles(); echo "END\n";"##, r##"D:c
END"##, 0);
}

#[test]
fn c84_gc_generators_11() {
    check(r##"class C { public $g; public $n; function __construct($n = "c") { $this->n = $n; } function __destruct() { echo "D:{$this->n}\n"; } function gen() { yield 1; yield 2; return 3; } } function f() {} function gen($x = null) { $y = yield 1; yield 2; return $x; } $o = new C; $o->g = (function () use ($o) { $k = yield $o => $o; })(); $o->g->current(); $o = null; gc_collect_cycles(); echo "END\n";"##, r##"D:c
END"##, 0);
}

#[test]
fn c84_gc_generators_12() {
    check(r##"class C { public $g; public $n; function __construct($n = "c") { $this->n = $n; } function __destruct() { echo "D:{$this->n}\n"; } function gen() { yield 1; yield 2; return 3; } } function f() {} function gen($x = null) { $y = yield 1; yield 2; return $x; } $o = new C; $o->g = (function () use ($o) { return $o; yield; })(); $o->g->current(); $o = null; gc_collect_cycles(); echo "END\n";"##, r##"D:c
END"##, 0);
}

#[test]
fn c84_gc_generators_13() {
    check(r##"class C { public $g; public $n; function __construct($n = "c") { $this->n = $n; } function __destruct() { echo "D:{$this->n}\n"; } function gen() { yield 1; yield 2; return 3; } } function f() {} function gen($x = null) { $y = yield 1; yield 2; return $x; } function mk() { $o = new C; $o->g = gen($o); $o->g->current(); } mk(); echo "after\n"; gc_collect_cycles(); echo "END\n";"##, r##"after
D:c
END"##, 0);
}

#[test]
fn c84_gc_generators_14() {
    check(r##"class C { public $g; public $n; function __construct($n = "c") { $this->n = $n; } function __destruct() { echo "D:{$this->n}\n"; } function gen() { yield 1; yield 2; return 3; } } function f() {} function gen($x = null) { $y = yield 1; yield 2; return $x; } for ($i = 0; $i < 3; $i++) { $o = new C("c$i"); $o->g = gen($o); $o->g->current(); } $o = null; gc_collect_cycles(); echo "END\n";"##, r##"D:c0
D:c1
D:c2
END"##, 0);
}

#[test]
fn c84_gc_generators_15() {
    check(r##"class C { public $g; public $n; function __construct($n = "c") { $this->n = $n; } function __destruct() { echo "D:{$this->n}\n"; } function gen() { yield 1; yield 2; return 3; } } function f() {} function gen($x = null) { $y = yield 1; yield 2; return $x; } $o = new C; $o->g = gen($o); $o->g->current(); $keep = $o->g; $o = null; gc_collect_cycles(); echo "kept\n"; $keep->next(); var_dump($keep->current()); echo "END\n";"##, r##"kept
int(2)
END
D:c"##, 0);
}

#[test]
fn c84_gc_generators_16() {
    check(r##"class C { public $g; public $n; function __construct($n = "c") { $this->n = $n; } function __destruct() { echo "D:{$this->n}\n"; } function gen() { yield 1; yield 2; return 3; } } function f() {} function gen($x = null) { $y = yield 1; yield 2; return $x; } $o = new C; $g = gen($o); $o->g = $g; $g->current(); $o = null; gc_collect_cycles(); echo "kept\n"; $g->send(5); var_dump($g->current()); $g->next(); var_dump($g->getReturn() instanceof C); echo "END\n";"##, r##"kept
int(2)
bool(true)
END
D:c"##, 0);
}

#[test]
fn c84_gc_generators_17() {
    check(r##"class C { public $g; public $n; function __construct($n = "c") { $this->n = $n; } function __destruct() { echo "D:{$this->n}\n"; } function gen() { yield 1; yield 2; return 3; } } function f() {} function gen($x = null) { $y = yield 1; yield 2; return $x; } $o = new C; $o->g = (function () use ($o) { yield 1; gc_collect_cycles(); echo "inside\n"; yield 2; })(); foreach ($o->g as $v) { echo $v, "\n"; } echo "END\n";"##, r##"1
inside
2
END
D:c"##, 0);
}

#[test]
fn c84_gc_generators_18() {
    check(r##"class C { public $g; public $n; function __construct($n = "c") { $this->n = $n; } function __destruct() { echo "D:{$this->n}\n"; } function gen() { yield 1; yield 2; return 3; } } function f() {} function gen($x = null) { $y = yield 1; yield 2; return $x; } $o = new C; $o->g = (function () use ($o) { yield 1; yield 2; })(); foreach ($o->g as $v) { $o2 = $o; $o = null; gc_collect_cycles(); echo $v, "\n"; $o = $o2; $o2 = null; } echo "END\n";"##, r##"1
2
END
D:c"##, 0);
}

#[test]
fn c84_gc_generators_19() {
    check(r##"class C { public $g; public $n; function __construct($n = "c") { $this->n = $n; } function __destruct() { echo "D:{$this->n}\n"; } function gen() { yield 1; yield 2; return 3; } } function f() {} function gen($x = null) { $y = yield 1; yield 2; return $x; } function outer($o) { yield from inner($o); } function inner($o) { yield 1; gc_collect_cycles(); yield 2; } $o = new C; $o->g = outer($o); foreach ($o->g as $v) { echo $v, "\n"; } $o = null; echo "mid\n"; gc_collect_cycles(); echo "END\n";"##, r##"1
2
D:c
mid
END"##, 0);
}

#[test]
fn c84_gc_generators_20() {
    check(r##"class C { public $g; public $n; function __construct($n = "c") { $this->n = $n; } function __destruct() { echo "D:{$this->n}\n"; } function gen() { yield 1; yield 2; return 3; } } function f() {} function gen($x = null) { $y = yield 1; yield 2; return $x; } $st = []; $o = new C; $o->g = gen($o); $o->g->current(); $st[] = $o->g; $o = null; gc_collect_cycles(); echo count($st), "\n"; $st = null; echo "dropped\n"; gc_collect_cycles(); echo "END\n";"##, r##"1
dropped
D:c
END"##, 0);
}

#[test]
fn c84_gc_generators_21() {
    check(r##"class C { public $g; public $n; function __construct($n = "c") { $this->n = $n; } function __destruct() { echo "D:{$this->n}\n"; } function gen() { yield 1; yield 2; return 3; } } function f() {} function gen($x = null) { $y = yield 1; yield 2; return $x; } $o = new C; $f = new Fiber(function () use ($o) { $g = gen($o); $o->g = $g; $g->current(); Fiber::suspend(1); echo "resumed\n"; $g->next(); }); $f->start(); $o = null; gc_collect_cycles(); echo "kept\n"; $f->resume(); echo "END\n";"##, r##"kept
resumed
END
D:c"##, 0);
}

#[test]
fn c84_gc_generators_22() {
    check(r##"class C { public $g; public $n; function __construct($n = "c") { $this->n = $n; } function __destruct() { echo "D:{$this->n}\n"; } function gen() { yield 1; yield 2; return 3; } } function f() {} function gen($x = null) { $y = yield 1; yield 2; return $x; } $g = gen(new C); $g->current(); $h = $g; $g = null; gc_collect_cycles(); echo "kept\n"; $h = null; echo "END\n";"##, r##"kept
D:c
END"##, 0);
}

#[test]
fn c84_gc_generators_23() {
    check(r##"class C { public $g; public $n; function __construct($n = "c") { $this->n = $n; } function __destruct() { echo "D:{$this->n}\n"; } function gen() { yield 1; yield 2; return 3; } } function f() {} function gen($x = null) { $y = yield 1; yield 2; return $x; } $o = new C; $o->g = gen($o); $o->g->current(); $w = WeakReference::create($o); $o = null; var_dump($w->get() === null); gc_collect_cycles(); var_dump($w->get() === null); echo "END\n";"##, r##"bool(false)
D:c
bool(true)
END"##, 0);
}

#[test]
fn c84_gc_generators_24() {
    check(r##"class C { public $g; public $n; function __construct($n = "c") { $this->n = $n; } function __destruct() { echo "D:{$this->n}\n"; } function gen() { yield 1; yield 2; return 3; } } function f() {} function gen($x = null) { $y = yield 1; yield 2; return $x; } $gens = []; for ($i = 0; $i < 200; $i++) { $g = gen($i); $g->current(); $gens[] = $g; $x = $g; } $x = null; echo gc_collect_cycles(), "\n"; echo count($gens), "\n"; foreach ($gens as $g) { $g->next(); } echo "END\n";"##, r##"0
200
END"##, 0);
}

#[test]
fn c84_gc_generators_25() {
    check(r##"class C { public $g; public $n; function __construct($n = "c") { $this->n = $n; } function __destruct() { echo "D:{$this->n}\n"; } function gen() { yield 1; yield 2; return 3; } } function f() {} function gen($x = null) { $y = yield 1; yield 2; return $x; } $o = new C; $o->g = (function () use ($o) { $r = yield 1; echo "got $r\n"; yield 2; })(); $g = $o->g; $o = null; $g->current(); gc_collect_cycles(); $g->send("x"); $g = null; echo "mid\n"; gc_collect_cycles(); echo "END\n";"##, r##"got x
mid
D:c
END"##, 0);
}

#[test]
fn c84_gc_generators_26() {
    check(r##"class C { public $g; public $n; function __construct($n = "c") { $this->n = $n; } function __destruct() { echo "D:{$this->n}\n"; } function gen() { yield 1; yield 2; return 3; } } function f() {} function gen($x = null) { $y = yield 1; yield 2; return $x; } $o = new C; $it = (function () use ($o) { yield 1; yield 2; })(); $o->g = new IteratorIterator($it); $o = null; $it = null; gc_collect_cycles(); echo "END\n";"##, r##"D:c
END"##, 0);
}

#[test]
fn c84_gc_generators_27() {
    check(r##"class C { public $g; public $n; function __construct($n = "c") { $this->n = $n; } function __destruct() { echo "D:{$this->n}\n"; } function gen() { yield 1; yield 2; return 3; } } function f() {} function gen($x = null) { $y = yield 1; yield 2; return $x; } class H { static $x; } $a = new C; $a->g = $a; H::$x = $a; $a = null; H::$x = null; gc_collect_cycles(); echo "END\n";"##, r##"D:c
END"##, 0);
}

#[test]
fn c84_gc_generators_28() {
    check(r##"class C { public $g; public $n; function __construct($n = "c") { $this->n = $n; } function __destruct() { echo "D:{$this->n}\n"; } function gen() { yield 1; yield 2; return 3; } } function f() {} function gen($x = null) { $y = yield 1; yield 2; return $x; } class H { static $g; } $o = new C; $o->g = gen($o); H::$g = $o->g; $o->g->current(); $o = null; H::$g = null; gc_collect_cycles(); echo "END\n";"##, r##"D:c
END"##, 0);
}

#[test]
fn c84_gc_generators_29() {
    check(r##"class C { public $g; public $n; function __construct($n = "c") { $this->n = $n; } function __destruct() { echo "D:{$this->n}\n"; } function gen() { yield 1; yield 2; return 3; } } function f() {} function gen($x = null) { $y = yield 1; yield 2; return $x; } $o = new C; $o->g = gen($o); $k = $o->g; $o->g->current(); $o = null; $k = null; gc_collect_cycles(); echo "END\n";"##, r##"D:c
END"##, 0);
}

#[test]
fn c84_gc_generators_30() {
    check(r##"class C { public $g; public $n; function __construct($n = "c") { $this->n = $n; } function __destruct() { echo "D:{$this->n}\n"; } function gen() { yield 1; yield 2; return 3; } } function f() {} function gen($x = null) { $y = yield 1; yield 2; return $x; } $o = new C; $o->g = gen($o); $k = [$o->g]; $o->g->current(); $o = null; $k = null; gc_collect_cycles(); echo "END\n";"##, r##"D:c
END"##, 0);
}

#[test]
fn c84_gc_generators_31() {
    check(r##"class C { public $g; public $n; function __construct($n = "c") { $this->n = $n; } function __destruct() { echo "D:{$this->n}\n"; } function gen() { yield 1; yield 2; return 3; } } function f() {} function gen($x = null) { $y = yield 1; yield 2; return $x; } $o = new C; $o->g = gen($o); $k = new stdClass; $k->p = $o->g; $o->g->current(); $o = null; $k->p = null; gc_collect_cycles(); echo "END\n";"##, r##"D:c
END"##, 0);
}

#[test]
fn c84_gc_generators_32() {
    check(r##"class C { public $g; public $n; function __construct($n = "c") { $this->n = $n; } function __destruct() { echo "D:{$this->n}\n"; } function gen() { yield 1; yield 2; return 3; } } function f() {} function gen($x = null) { $y = yield 1; yield 2; return $x; } $o = new C; $o->g = gen($o); $k = new stdClass; $k->p = $o->g; $o->g->current(); $o = null; unset($k->p); gc_collect_cycles(); echo "END\n";"##, r##"D:c
END"##, 0);
}

#[test]
fn c84_gc_generators_33() {
    check(r##"class C { public $g; public $n; function __construct($n = "c") { $this->n = $n; } function __destruct() { echo "D:{$this->n}\n"; } function gen() { yield 1; yield 2; return 3; } } function f() {} function gen($x = null) { $y = yield 1; yield 2; return $x; } $o = new C; $o->g = gen($o); $k = [1 => $o->g]; $o->g->current(); $o = null; unset($k[1]); gc_collect_cycles(); echo "END\n";"##, r##"D:c
END"##, 0);
}

#[test]
fn c84_gc_generators_34() {
    check(r##"class C { public $g; public $n; function __construct($n = "c") { $this->n = $n; } function __destruct() { echo "D:{$this->n}\n"; } function gen() { yield 1; yield 2; return 3; } } function f() {} function gen($x = null) { $y = yield 1; yield 2; return $x; } $o = new C; $o->g = gen($o); $k = [1 => $o->g]; $o->g->current(); $o = null; $k[1] = 0; gc_collect_cycles(); echo "END\n";"##, r##"D:c
END"##, 0);
}

#[test]
fn c84_gc_generators_35() {
    check(r##"class C { public $g; public $n; function __construct($n = "c") { $this->n = $n; } function __destruct() { echo "D:{$this->n}\n"; } function gen() { yield 1; yield 2; return 3; } } function f() {} function gen($x = null) { $y = yield 1; yield 2; return $x; } function h($g) {} $o = new C; $o->g = gen($o); $o->g->current(); h($o->g); $o = null; gc_collect_cycles(); echo "END\n";"##, r##"D:c
END"##, 0);
}

#[test]
fn c84_gc_generators_36() {
    check(r##"class C { public $g; public $n; function __construct($n = "c") { $this->n = $n; } function __destruct() { echo "D:{$this->n}\n"; } function gen() { yield 1; yield 2; return 3; } } function f() {} function gen($x = null) { $y = yield 1; yield 2; return $x; } function h() { static $s; $s = func_get_arg(0); } $o = new C; $o->g = gen($o); $o->g->current(); h($o->g); $o = null; h(null); gc_collect_cycles(); echo "END\n";"##, r##"D:c
END"##, 0);
}

#[test]
fn c84_gc_generators_37() {
    check(r##"class C { public $g; public $n; function __construct($n = "c") { $this->n = $n; } function __destruct() { echo "D:{$this->n}\n"; } function gen() { yield 1; yield 2; return 3; } } function f() {} function gen($x = null) { $y = yield 1; yield 2; return $x; } $o = new C; $k = function () use ($o) {}; $o->g = $k; $o = null; gc_collect_cycles(); echo "kept\n"; $k = null; gc_collect_cycles(); echo "END\n";"##, r##"kept
D:c
END"##, 0);
}

#[test]
fn c84_gc_generators_38() {
    check(r##"class C { public $g; public $n; function __construct($n = "c") { $this->n = $n; } function __destruct() { echo "D:{$this->n}\n"; } function gen() { yield 1; yield 2; return 3; } } function f() {} function gen($x = null) { $y = yield 1; yield 2; return $x; } $o = new C; $k = gen($o); $o->g = $k; $k->current(); $o = null; gc_collect_cycles(); echo "kept\n"; $k = null; gc_collect_cycles(); echo "END\n";"##, r##"kept
D:c
END"##, 0);
}

#[test]
fn c84_gc_generators_39() {
    check(r##"class C { public $g; public $n; function __construct($n = "c") { $this->n = $n; } function __destruct() { echo "D:{$this->n}\n"; } function gen() { yield 1; yield 2; return 3; } } function f() {} function gen($x = null) { $y = yield 1; yield 2; return $x; } $o = new C; $k = gen($o); $o->g = $k; $k->current(); $o = null; gc_collect_cycles(); gc_collect_cycles(); echo "kept\n"; $k = null; gc_collect_cycles(); echo "END\n";"##, r##"kept
D:c
END"##, 0);
}

#[test]
fn c84_gc_generators_40() {
    check(r##"class C { function __destruct() { echo "D\n"; } } $g = (function ($c) { $me = yield; yield; })(new C); $g->current(); $g->send($g); $g = null; echo gc_collect_cycles(), "\n"; echo "END\n";"##, r##"D
2
END"##, 0);
}

#[test]
fn c84_gc_generators_41() {
    check(r##"function f() {} class C { function __destruct() { echo "D\n"; } } $gen = function ($c) use (&$gen) { f($gen, yield); }; $gen = $gen(new C); foreach ($gen as $v) { break; } $gen = null; echo gc_collect_cycles(), "\n"; echo "END\n";"##, r##"D
2
END"##, 0);
}

#[test]
fn c84_gc_generators_42() {
    check(r##"class C { function __destruct() { echo "D\n"; } } $o = new C; $o->g = (function () use ($o) { yield; })(); $o->g->current(); $o = null; echo gc_collect_cycles(), "\n"; echo "END\n";"##, r##"Deprecated: Creation of dynamic property C::$g is deprecated in Command line code on line 1
D
3
END"##, 0);
}

#[test]
fn c84_gc_generators_43() {
    check(r##"class C { public $g; function __destruct() { echo "D\n"; } function gen() { yield; } } $o = new C; $o->g = $o->gen(); $o->g->current(); $o = null; echo gc_collect_cycles(), "\n"; echo "END\n";"##, r##"D
1
END"##, 0);
}

#[test]
fn c84_gc_generators_44() {
    check(r##"class C { public $g; function __destruct() { echo "D\n"; } function gen() { yield; } } $o = new C; $o->g = $o->gen(); $o = null; echo gc_collect_cycles(), "\n"; echo "END\n";"##, r##"D
1
END"##, 0);
}

#[test]
fn c84_gc_generators_45() {
    check(r##"class C { public $g; function __destruct() { echo "D\n"; } } function gen($x) { yield; } $o = new C; $o->g = gen($o); $o->g->current(); $o = null; echo gc_collect_cycles(), "\n"; echo "END\n";"##, r##"D
1
END"##, 0);
}

#[test]
fn c84_gc_generators_46() {
    check(r##"class C { public $g; function __destruct() { echo "D\n"; } function gen() { yield; } } class N { public $g; function gen() { yield; } } function gen($x = null) { yield; } $o = new N; $o->g = $o->gen(); $o->g->current(); $o = null; echo gc_collect_cycles(), "|", gc_collect_cycles(), "\n";"##, r##"1|0"##, 0);
}

#[test]
fn c84_gc_generators_47() {
    check(r##"class C { public $g; function __destruct() { echo "D\n"; } function gen() { yield; } } class N { public $g; function gen() { yield; } } function gen($x = null) { yield; } $o = new N; $o->g = $o->gen(); $o = null; echo gc_collect_cycles(), "|", gc_collect_cycles(), "\n";"##, r##"1|0"##, 0);
}

#[test]
fn c84_gc_generators_48() {
    check(r##"class C { public $g; function __destruct() { echo "D\n"; } function gen() { yield; } } class N { public $g; function gen() { yield; } } function gen($x = null) { yield; } $o = new N; $o->g = gen($o); $o->g->current(); $o = null; echo gc_collect_cycles(), "|", gc_collect_cycles(), "\n";"##, r##"1|0"##, 0);
}

#[test]
fn c84_gc_generators_49() {
    check(r##"class C { public $g; function __destruct() { echo "D\n"; } function gen() { yield; } } class N { public $g; function gen() { yield; } } function gen($x = null) { yield; } $o = new N; $o->g = (function () use ($o) { yield; })(); $o->g->current(); $o = null; echo gc_collect_cycles(), "|", gc_collect_cycles(), "\n";"##, r##"3|0"##, 0);
}

#[test]
fn c84_gc_generators_50() {
    check(r##"class C { public $g; function __destruct() { echo "D\n"; } function gen() { yield; } } class N { public $g; function gen() { yield; } } function gen($x = null) { yield; } $o = new N; $o->g = (function () use ($o) { yield; })(); $o = null; echo gc_collect_cycles(), "|", gc_collect_cycles(), "\n";"##, r##"3|0"##, 0);
}

#[test]
fn c84_gc_generators_51() {
    check(r##"class C { public $g; function __destruct() { echo "D\n"; } function gen() { yield; } } class N { public $g; function gen() { yield; } } function gen($x = null) { yield; } $o = new C; $o->g = (function () use ($o) { yield; })(); $o->g->current(); $o = null; echo gc_collect_cycles(), "|", gc_collect_cycles(), "\n";"##, r##"D
3|0"##, 0);
}

#[test]
fn c84_gc_generators_52() {
    check(r##"class C { public $g; function __destruct() { echo "D\n"; } function gen() { yield; } } class N { public $g; function gen() { yield; } } function gen($x = null) { yield; } $o = new C; $o->g = (function () use ($o) { yield; })(); $o = null; echo gc_collect_cycles(), "|", gc_collect_cycles(), "\n";"##, r##"D
3|0"##, 0);
}

#[test]
fn c84_gc_generators_53() {
    check(r##"class C { public $g; function __destruct() { echo "D\n"; } function gen() { yield; } } class N { public $g; function gen() { yield; } } function gen($x = null) { yield; } $o = new C; $o->g = $o->gen(); $o->g->current(); $o = null; echo gc_collect_cycles(), "|", gc_collect_cycles(), "\n";"##, r##"D
1|0"##, 0);
}

#[test]
fn c84_gc_generators_54() {
    check(r##"class C { public $g; function __destruct() { echo "D\n"; } function gen() { yield; } } class N { public $g; function gen() { yield; } } function gen($x = null) { yield; } $o = new C; $o->g = gen($o); $o->g->current(); $o = null; echo gc_collect_cycles(), "|", gc_collect_cycles(), "\n";"##, r##"D
1|0"##, 0);
}

#[test]
fn c84_gc_generators_55() {
    check(r##"class C { public $g; function __destruct() { echo "D\n"; } function gen() { yield; } } class N { public $g; function gen() { yield; } } function gen($x = null) { yield; } $o = new N; $o->g = (function ($x) { yield; })($o); $o->g->current(); $o = null; echo gc_collect_cycles(), "|", gc_collect_cycles(), "\n";"##, r##"2|0"##, 0);
}

#[test]
fn c84_gc_generators_56() {
    check(r##"class C { public $g; function __destruct() { echo "D\n"; } function gen() { yield; } } class N { public $g; function gen() { yield; } } function gen($x = null) { yield; } $o = new N; $o->g = (static function () use ($o) { yield; })(); $o->g->current(); $o = null; echo gc_collect_cycles(), "|", gc_collect_cycles(), "\n";"##, r##"3|0"##, 0);
}

#[test]
fn c84_gc_generators_57() {
    check(r##"class C { public $g; function __destruct() { echo "D\n"; } function gen() { yield; } } class N { public $g; function gen() { yield; } } function gen($x = null) { yield; } $g = (function () { $me = yield; yield; })(); $g->current(); $g->send($g); $g = null; echo gc_collect_cycles(), "|", gc_collect_cycles(), "\n";"##, r##"2|0"##, 0);
}

#[test]
fn c84_gc_generators_58() {
    check(r##"class C { public $g; function __destruct() { echo "D\n"; } function gen() { yield; } } class N { public $g; function gen() { yield; } } function gen($x = null) { yield; } function sg() { $me = yield; yield; } $g = sg(); $g->current(); $g->send($g); $g = null; echo gc_collect_cycles(), "|", gc_collect_cycles(), "\n";"##, r##"1|0"##, 0);
}

#[test]
fn c84_gc_generators_59() {
    check(r##"class C { public $g; function __destruct() { echo "D\n"; } function gen() { yield; } } class N { public $g; function gen() { yield; } } function gen($x = null) { yield; } function sg($n) { $me = yield; yield; } $g = sg(new N); $g->current(); $g->send($g); $g = null; echo gc_collect_cycles(), "|", gc_collect_cycles(), "\n";"##, r##"1|0"##, 0);
}

#[test]
fn c84_gc_generators_60() {
    check(r##"class C { public $g; function __destruct() { echo "D\n"; } function gen() { yield; } } class N { public $g; function gen() { yield; } } function gen($x = null) { yield; } function sg($n) { $me = yield; yield; } $g = sg(new C); $g->current(); $g->send($g); $g = null; echo gc_collect_cycles(), "|", gc_collect_cycles(), "\n";"##, r##"D
1|0"##, 0);
}

#[test]
fn c84_gc_generators_61() {
    check(r##"class C { public $g; function __destruct() { echo "D\n"; } function gen() { yield; } } class N { public $g; function gen() { yield; } } function gen($x = null) { yield; } $a = new stdClass; $b = new stdClass; $a->b = $b; $b->a = $a; $a->f = gen(); $a = $b = null; echo gc_collect_cycles(), "|", gc_collect_cycles(), "\n";"##, r##"2|0"##, 0);
}

#[test]
fn c84_gc_generators_62() {
    check(r##"class C { public $g; function __destruct() { echo "D\n"; } function gen() { yield; } } class N { public $g; function gen() { yield; } } function gen($x = null) { yield; } $a = new stdClass; $b = new stdClass; $a->b = $b; $b->a = $a; $a->f = (function () { yield 2; })(); $a = $b = null; echo gc_collect_cycles(), "|", gc_collect_cycles(), "\n";"##, r##"2|0"##, 0);
}

#[test]
fn c84_gc_generators_63() {
    check(r##"class C { public $g; function __destruct() { echo "D\n"; } function gen() { yield; } } class N { public $g; function gen() { yield; } } function gen($x = null) { yield; } $a = new stdClass; $b = new stdClass; $a->b = $b; $b->a = $a; $a->f = gen([new stdClass]); $a = $b = null; echo gc_collect_cycles(), "|", gc_collect_cycles(), "\n";"##, r##"2|0"##, 0);
}

#[test]
fn c84_gc_generators_64() {
    check(r##"class C { public $g; function __destruct() { echo "D\n"; } function gen() { yield; } } class N { public $g; function gen() { yield; } } function gen($x = null) { yield; } class F { public $g; function gen() { try { yield; } finally { echo "fin\n"; } } } $o = new F; $o->g = $o->gen(); $o->g->current(); $o = null; echo gc_collect_cycles(), "|", gc_collect_cycles(), "\n";"##, r##"fin
1|0"##, 0);
}

#[test]
fn c84_gc_generators_65() {
    check(r##"class C { public $g; function __destruct() { echo "D\n"; } function gen() { yield; } } class N { public $g; function gen() { yield; } } function gen($x = null) { yield; } $o = new N; $o->g = [$o->gen(), $o->gen()]; $o->g[0]->current(); $o = null; echo gc_collect_cycles(), "|", gc_collect_cycles(), "\n";"##, r##"1|0"##, 0);
}

#[test]
fn c84_gc_generators_66() {
    check(r##"class C { public $g; function __destruct() { echo "D\n"; } function gen() { yield; } } class N { public $g; function gen() { yield; } } function gen($x = null) { yield; } $o = new N; $o->g = (function () use ($o) { yield from gen($o); })(); $o->g->current(); $o = null; echo gc_collect_cycles(), "|", gc_collect_cycles(), "\n";"##, r##"3|0"##, 0);
}

#[test]
fn c84_gc_generators_67() {
    check(r##"class C { public $g; function __destruct() { echo "D\n"; } function gen() { yield; } } class N { public $g; function gen() { yield; } } function gen($x = null) { yield; } $o = new N; $o->g = gen([$o, [1, [$o]]]); $o->g->current(); $o = null; echo gc_collect_cycles(), "|", gc_collect_cycles(), "\n";"##, r##"1|0"##, 0);
}

#[test]
fn c84_gc_generators_68() {
    check(r##"class C { public $g; function __destruct() { echo "D\n"; } function gen() { yield; } } class N { public $g; function gen() { yield; } } function gen($x = null) { yield; } $o = new N; $o->g = (function ($x) { yield $x => $x; })($o); $o->g->current(); $o = null; echo gc_collect_cycles(), "|", gc_collect_cycles(), "\n";"##, r##"3|0"##, 0);
}
