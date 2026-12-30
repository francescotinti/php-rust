//! S-195, lot 87: after a fatal error no destructor runs any more; an uncaught exception still runs them (guard).
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn no_destructor_runs_after_a_fatal_error() {
    check(
        r#"class D { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "dtor{$this->n}\n"; } }
function g() { try { yield 1; } finally { echo "not executed\n"; } }
$d = new D(1); $cycle = new D(2); $cycle->n = [2, $cycle]; unset($cycle);
$gen = g(); $gen->current();
$f = new Fiber(function () { try { Fiber::suspend(1); } finally { echo "not executed\n"; } }); $f->start();
register_shutdown_function(function () { echo "shutdown\n"; $x = new D(3); unset($x); echo "after\n"; $GLOBALS['late'] = new D(4); });
function t() { $local = new D(5); @trigger_error('fatal', E_USER_ERROR); }
t();
echo "not executed\n";"#,
        r#"Fatal error: fatal in Command line code on line 7
Stack trace:
#0 Command line code(7): trigger_error('fatal', 256)
#1 Command line code(8): t()
#2 {main}
shutdown
dtor3
after
dtor4
"#,
        255,
    );
}

#[test]
fn an_uncaught_exception_still_runs_the_destructors() {
    check(
        r#"class D { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "dtor{$this->n}\n"; } }
function g() { try { yield 1; } finally { echo "finally\n"; } }
$d = new D(1); $gen = g(); $gen->current();
register_shutdown_function(function () { echo "shutdown\n"; });
throw new Exception('uncaught');"#,
        r#"Fatal error: Uncaught Exception: uncaught in Command line code:5
Stack trace:
#0 {main}
  thrown in Command line code on line 5
shutdown
finally
dtor1
"#,
        255,
    );
}
