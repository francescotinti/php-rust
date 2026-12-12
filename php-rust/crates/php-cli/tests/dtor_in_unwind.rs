//! S-195, cure 93 — a destructor that throws while an exception unwinds the frame: its exception takes the one in
//! flight as `previous` and goes on unwinding in its place (two locals: the second carries the first).
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn c93_dtor_in_unwind_0() {
    check(r##"class D { function __destruct() { throw new Exception("dtor"); } } function f() { $d = new D; throw new Exception("body"); } try { f(); } catch (Exception $e) { for ($x = $e; $x; $x = $x->getPrevious()) echo $x->getMessage(), " "; echo "\n"; }"##, r##"dtor body"##, 0);
}

#[test]
fn c93_dtor_in_unwind_1() {
    check(r##"class D { public $n; function __construct($n) { $this->n = $n; } function __destruct() { throw new Exception("d" . $this->n); } } function f() { $a = new D(1); $b = new D(2); throw new Exception("body"); } try { f(); } catch (Exception $e) { for ($x = $e; $x; $x = $x->getPrevious()) echo $x->getMessage(), " "; echo "\n"; }"##, r##"d2 d1 body"##, 0);
}

#[test]
fn c93_dtor_in_unwind_2() {
    check(r##"class D { public $n; function __construct($n) { $this->n = $n; } function __destruct() { throw new Exception("d" . $this->n); } } function f() { $a = new D(1); $b = new D(2); return 5; } try { f(); } catch (Exception $e) { for ($x = $e; $x; $x = $x->getPrevious()) echo $x->getMessage(), " "; echo "\n"; }"##, r##"d2 d1"##, 0);
}

#[test]
fn c93_dtor_in_unwind_3() {
    check(r##"class D { function __destruct() { throw new Exception("dtor"); } } function f() { $d = new D; g(); } function g() { throw new Exception("deep"); } try { f(); } catch (Exception $e) { for ($x = $e; $x; $x = $x->getPrevious()) echo $x->getMessage(), " "; echo "\n"; }"##, r##"dtor deep"##, 0);
}

#[test]
fn c93_dtor_in_unwind_4() {
    check(r##"class D { function __destruct() { throw new Exception("dtor"); } } try { $d = new D; unset($d); echo "no\n"; } catch (Exception $e) { echo $e->getMessage(), "\n"; }"##, r##"dtor"##, 0);
}

#[test]
fn c93_dtor_in_unwind_5() {
    check(r##"class D { function __destruct() { throw new Exception("dtor"); } } function f() { try { $d = new D; throw new Exception("body"); } finally { echo "fin\n"; } } try { f(); } catch (Exception $e) { for ($x = $e; $x; $x = $x->getPrevious()) echo $x->getMessage(), " "; echo "\n"; }"##, r##"fin
dtor body"##, 0);
}

#[test]
fn c93_dtor_in_unwind_6() {
    check(r##"class D { function __destruct() { throw new Exception("dtor"); } } function f(D $d) { throw new Exception("body"); } try { f(new D); } catch (Exception $e) { for ($x = $e; $x; $x = $x->getPrevious()) echo $x->getMessage(), " "; echo "\n"; }"##, r##"body 

Fatal error: Uncaught Exception: dtor in Command line code:1
Stack trace:
#0 [internal function]: D->__destruct()
#1 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn c93_dtor_in_unwind_7() {
    check(r##"class D { function __destruct() { echo "quiet\n"; } } function f() { $d = new D; throw new Exception("body"); } try { f(); } catch (Exception $e) { echo $e->getMessage(), "\n"; }"##, r##"quiet
body"##, 0);
}

#[test]
fn c93_dtor_in_unwind_8() {
    check(r##"class D { public $n; function __construct($n = "dtor") { $this->n = $n; } function __destruct() { throw new Exception($this->n); } } function ch($e) { $s = ""; for ($x = $e; $x; $x = $x->getPrevious()) $s .= get_class($x) . ":" . $x->getMessage() . " "; return $s . "\n"; } function f() { $d = new D; throw new Exception("body"); } f();"##, r##"
Fatal error: Uncaught Exception: body in Command line code:1
Stack trace:
#0 Command line code(1): f()
#1 {main}

Next Exception: dtor in Command line code:1
Stack trace:
#0 Command line code(1): D->__destruct()
#1 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn c93_dtor_in_unwind_9() {
    check(r##"class D { public $n; function __construct($n = "dtor") { $this->n = $n; } function __destruct() { throw new Exception($this->n); } } function ch($e) { $s = ""; for ($x = $e; $x; $x = $x->getPrevious()) $s .= get_class($x) . ":" . $x->getMessage() . " "; return $s . "\n"; } function a() { $x = new D("a"); b(); } function b() { $y = new D("b"); throw new Exception("body"); } try { a(); } catch (Exception $e) { echo ch($e); }"##, r##"Exception:a Exception:b Exception:body"##, 0);
}

#[test]
fn c93_dtor_in_unwind_10() {
    check(r##"class D { public $n; function __construct($n = "dtor") { $this->n = $n; } function __destruct() { throw new Exception($this->n); } } function ch($e) { $s = ""; for ($x = $e; $x; $x = $x->getPrevious()) $s .= get_class($x) . ":" . $x->getMessage() . " "; return $s . "\n"; } class C { function m() { $d = new D("m"); throw new LogicException("body"); } } try { (new C)->m(); } catch (Exception $e) { echo ch($e); }"##, r##"Exception:m LogicException:body"##, 0);
}

#[test]
fn c93_dtor_in_unwind_11() {
    check(r##"class D { public $n; function __construct($n = "dtor") { $this->n = $n; } function __destruct() { throw new Exception($this->n); } } function ch($e) { $s = ""; for ($x = $e; $x; $x = $x->getPrevious()) $s .= get_class($x) . ":" . $x->getMessage() . " "; return $s . "\n"; } function f() { $d = new D; echo intdiv(1, 0); } try { f(); } catch (Throwable $e) { echo ch($e); }"##, r##"Exception:dtor DivisionByZeroError:Division by zero"##, 0);
}

#[test]
fn c93_dtor_in_unwind_12() {
    check(r##"class D { public $n; function __construct($n = "dtor") { $this->n = $n; } function __destruct() { throw new Exception($this->n); } } function ch($e) { $s = ""; for ($x = $e; $x; $x = $x->getPrevious()) $s .= get_class($x) . ":" . $x->getMessage() . " "; return $s . "\n"; } function f() { $d = new D; try { throw new Exception("inner"); } catch (RuntimeException $r) { echo "no\n"; } } try { f(); } catch (Exception $e) { echo ch($e); }"##, r##"Exception:dtor Exception:inner"##, 0);
}

#[test]
fn c93_dtor_in_unwind_13() {
    check(r##"class D { public $n; function __construct($n = "dtor") { $this->n = $n; } function __destruct() { throw new Exception($this->n); } } function ch($e) { $s = ""; for ($x = $e; $x; $x = $x->getPrevious()) $s .= get_class($x) . ":" . $x->getMessage() . " "; return $s . "\n"; } $f = function () { $d = new D("clo"); throw new Exception("body"); }; try { $f(); } catch (Exception $e) { echo ch($e); } echo "end\n";"##, r##"Exception:clo Exception:body 
end"##, 0);
}

#[test]
fn c93_dtor_in_unwind_14() {
    check(r##"class D { public $n; function __construct($n = "dtor") { $this->n = $n; } function __destruct() { throw new Exception($this->n); } } function ch($e) { $s = ""; for ($x = $e; $x; $x = $x->getPrevious()) $s .= get_class($x) . ":" . $x->getMessage() . " "; return $s . "\n"; } function f() { $d = new D; throw new Exception("body"); } try { f(); } catch (Exception $e) { echo ch($e); } try { f(); } catch (Exception $e) { echo ch($e); }"##, r##"Exception:dtor Exception:body 
Exception:dtor Exception:body"##, 0);
}

#[test]
fn c93_dtor_in_unwind_15() {
    check(r##"class D { public $n; function __construct($n = "dtor") { $this->n = $n; } function __destruct() { throw new Exception($this->n); } } function ch($e) { $s = ""; for ($x = $e; $x; $x = $x->getPrevious()) $s .= get_class($x) . ":" . $x->getMessage() . " "; return $s . "\n"; } function f() { $a = [new D("in array")]; throw new Exception("body"); } try { f(); } catch (Exception $e) { echo ch($e); }"##, r##"Exception:in array Exception:body"##, 0);
}

#[test]
fn c93_dtor_in_unwind_16() {
    check(r##"class D { public $n; function __construct($n = "dtor") { $this->n = $n; } function __destruct() { throw new Exception($this->n); } } function ch($e) { $s = ""; for ($x = $e; $x; $x = $x->getPrevious()) $s .= get_class($x) . ":" . $x->getMessage() . " "; return $s . "\n"; } function f() { $d = new D; try { throw new Exception("body"); } finally { echo "fin\n"; } } try { f(); } catch (Exception $e) { echo ch($e); } echo "end\n";"##, r##"fin
Exception:dtor Exception:body 
end"##, 0);
}
