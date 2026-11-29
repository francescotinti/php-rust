//! S-195 (29/11): `$closure->__invoke(...)` is the call `$closure(...)`.
//!
//! The pin answered "Call to undefined method Closure::__invoke()": a closure
//! receiver knew only `bindTo` and `call`. PHP gives every closure an
//! `__invoke` with the closure's own signature, by-reference parameters
//! included. Expected output = the oracle's (php 8.5.7 CLI), same script.
use std::process::{Command, Stdio};

#[test]
fn a_closure_answers_invoke_like_a_direct_call() {
    let script = "$f = function($a, $b = 2) { return $a + $b; }; var_dump($f->__invoke(1)); var_dump($f->__invoke(1, 5)); $g = fn(&$x) => $x++; $y = 1; $g->__invoke($y); var_dump($y); var_dump(method_exists($f, '__invoke')); var_dump(is_callable([$f, '__invoke'])); echo call_user_func([$f, '__invoke'], 3), \"\\n\"; $h = strlen(...); var_dump($h->__invoke('abc')); $m = '__INVOKE'; var_dump($f->$m(10)); var_dump($f?->__invoke(4)); class K { function m($v) { return $v * 2; } } $k = (new K)->m(...); var_dump($k->__invoke(21)); try { $f->__invoke(); } catch (Error $e) { echo get_class($e), \"\\n\"; } try { $f->nope(); } catch (Error $e) { echo $e->getMessage(), \"\\n\"; }";
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = "int(3)\nint(6)\nint(2)\nbool(true)\nbool(true)\n5\nint(3)\nint(12)\nint(6)\nint(42)\nArgumentCountError\nCall to undefined method Closure::nope()";
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected.trim_end());
}
