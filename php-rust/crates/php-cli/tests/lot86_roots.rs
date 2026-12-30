//! S-195, lot 86: closures behind weak references, the closure a generator was made from, the exception a script
//! dies of while a fiber is suspended.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn a_closure_is_held_weakly_by_weak_references() {
    check(
        r#"$f = function () { return 1; }; $r = WeakReference::create($f); var_dump($r->get() === $f, WeakReference::create($f) === $r); $f(); $h = $f; unset($f); var_dump($r->get() === $h); unset($h); var_dump($r->get());
function gen() { yield 1; } $g = gen(); $r = WeakReference::create($g); var_dump($r->get() === $g); unset($g); var_dump($r->get());
$m = new WeakMap; $f = function () { }; $g = function () { }; $m[$f] = 'f'; $m[$g] = 'g'; var_dump(count($m), $m[$f]); unset($f); var_dump(count($m)); foreach ($m as $k => $v) { var_dump($k === $g, $v); } unset($g); var_dump(count($m));"#,
        r#"bool(true)
bool(true)
bool(true)
NULL
bool(true)
NULL
int(2)
string(1) "f"
int(1)
bool(true)
string(1) "g"
int(1)
"#,
        0,
    );
}

#[test]
fn a_generator_keeps_the_closure_it_was_made_from() {
    check(
        r#"class A { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "A{$this->n} dies\n"; } }
$f = function () { yield 1; yield 2; }; $r = WeakReference::create($f); $g = $f(); unset($f); var_dump($r->get() === null); foreach ($g as $v) { } var_dump($r->get() === null); unset($g); var_dump($r->get() === null);
$f = (function () { yield 1; })->bindTo(new A(2)); $g = $f(); unset($f); echo "1\n"; foreach ($g as $v) { } echo "2\n"; unset($g); echo "3\n";
function mk() { $a = new A(3); return function () use ($a) { yield 1; }; } $g = mk()(); echo "1\n"; foreach ($g as $v) { } echo "2\n"; unset($g); echo "3\n";"#,
        r#"bool(false)
bool(false)
bool(true)
1
2
A2 dies
3
1
2
A3 dies
3
"#,
        0,
    );
}

#[test]
fn an_uncaught_exception_is_reported_with_a_fiber_suspended() {
    check(
        r#"function t() { $f = new Fiber(function () { try { Fiber::suspend(); } finally { echo "fin\n"; } }); $f->start(); throw new Exception('mine'); }
t();"#,
        r#"fin

Fatal error: Uncaught Exception: mine in Command line code:1
Stack trace:
#0 Command line code(2): t()
#1 {main}
  thrown in Command line code on line 1
"#,
        255,
    );
}
