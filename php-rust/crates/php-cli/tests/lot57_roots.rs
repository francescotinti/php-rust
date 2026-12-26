//! S-195, lot 57: how a destructor starts on the error path — the sweep a throwing destructor interrupted, the temporaries of an uncaught statement, the loops a `return` leaves.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn return_frees_the_loop_before_the_locals() {
    check(r##"class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } class T { function __construct(public $n) {} function __destruct() { echo "~T{$this->n} "; throw new Exception("t{$this->n}"); } } class It implements IteratorAggregate { function __construct(public $n) {} function getIterator(): Iterator { return new ArrayIterator([1, 2]); } function __destruct() { echo "~It{$this->n} "; } } function f() { $l = new D("local"); foreach ([new D(1), new D(2)] as $v) { return $v->n; } } echo f(), " | "; echo "end\n";"##, r##"~2 ~local ~1 1 | end"##, 0);
}

#[test]
fn return_frees_nested_loops_innermost_first() {
    check(r##"class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } class T { function __construct(public $n) {} function __destruct() { echo "~T{$this->n} "; throw new Exception("t{$this->n}"); } } class It implements IteratorAggregate { function __construct(public $n) {} function getIterator(): Iterator { return new ArrayIterator([1, 2]); } function __destruct() { echo "~It{$this->n} "; } } function f() { $l = new D("local"); foreach (new It(1) as $v) { foreach (new It(2) as $w) { return new D("ret"); } } } $r = f(); echo "| got "; $r = null; echo "end\n";"##, r##"~It1 ~It2 ~local | got ~ret end"##, 0);
}

#[test]
fn returned_loop_value_survives() {
    check(r##"class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } class T { function __construct(public $n) {} function __destruct() { echo "~T{$this->n} "; throw new Exception("t{$this->n}"); } } class It implements IteratorAggregate { function __construct(public $n) {} function getIterator(): Iterator { return new ArrayIterator([1, 2]); } function __destruct() { echo "~It{$this->n} "; } } function f() { foreach ([new D(1)] as $v) { return $v; } } $r = f(); echo "got {$r->n} "; $r = null; echo "end\n";"##, r##"got 1 ~1 end"##, 0);
}

#[test]
fn generator_return_inside_a_loop() {
    check(r##"class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } class T { function __construct(public $n) {} function __destruct() { echo "~T{$this->n} "; throw new Exception("t{$this->n}"); } } class It implements IteratorAggregate { function __construct(public $n) {} function getIterator(): Iterator { return new ArrayIterator([1, 2]); } function __destruct() { echo "~It{$this->n} "; } } function g() { foreach (new It(1) as $v) { yield $v; return 7; } } $g = g(); foreach ($g as $x) { echo "y$x "; } echo $g->getReturn(), " end\n";"##, r##"~It1 y1 7 end"##, 0);
}

#[test]
fn return_inside_a_by_reference_loop() {
    check(r##"class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } class T { function __construct(public $n) {} function __destruct() { echo "~T{$this->n} "; throw new Exception("t{$this->n}"); } } class It implements IteratorAggregate { function __construct(public $n) {} function getIterator(): Iterator { return new ArrayIterator([1, 2]); } function __destruct() { echo "~It{$this->n} "; } } function f() { $a = [new D(1), new D(2)]; foreach ($a as &$v) { return 1; } } f(); echo "end\n";"##, r##"~2 ~1 end"##, 0);
}

#[test]
fn return_through_finally_inside_a_loop() {
    check(r##"class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } class T { function __construct(public $n) {} function __destruct() { echo "~T{$this->n} "; throw new Exception("t{$this->n}"); } } class It implements IteratorAggregate { function __construct(public $n) {} function getIterator(): Iterator { return new ArrayIterator([1, 2]); } function __destruct() { echo "~It{$this->n} "; } } function f() { foreach (new It(1) as $v) { try { return "r"; } finally { echo "fin "; } } } echo f(), " end\n";"##, r##"~It1 fin r end"##, 0);
}

#[test]
fn return_inside_a_loop_inside_try_finally() {
    check(r##"class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } class T { function __construct(public $n) {} function __destruct() { echo "~T{$this->n} "; throw new Exception("t{$this->n}"); } } class It implements IteratorAggregate { function __construct(public $n) {} function getIterator(): Iterator { return new ArrayIterator([1, 2]); } function __destruct() { echo "~It{$this->n} "; } } function f() { try { foreach (new It(1) as $v) { return "r"; } } finally { echo "fin "; } } echo f(), " end\n";"##, r##"~It1 fin r end"##, 0);
}

#[test]
fn loop_destructor_exception_skips_a_try_inside_the_loop() {
    check(r##"class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } class T { function __construct(public $n) {} function __destruct() { echo "~T{$this->n} "; throw new Exception("t{$this->n}"); } } class It implements IteratorAggregate { function __construct(public $n) {} function getIterator(): Iterator { return new ArrayIterator([1, 2]); } function __destruct() { echo "~It{$this->n} "; } } function f() { foreach ([new T(1)] as $v) { unset($v); try { return 1; } catch (Exception $e) { echo "inner "; } } } try { f(); } catch (Exception $e) { echo "outer ", $e->getMessage(), "\n"; }"##, r##"~T1 outer t1"##, 0);
}

#[test]
fn loop_destructor_exception_is_caught_around_the_loop() {
    check(r##"class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } class T { function __construct(public $n) {} function __destruct() { echo "~T{$this->n} "; throw new Exception("t{$this->n}"); } } class It implements IteratorAggregate { function __construct(public $n) {} function getIterator(): Iterator { return new ArrayIterator([1, 2]); } function __destruct() { echo "~It{$this->n} "; } } function f() { try { foreach ([new T(1)] as $v) { unset($v); return 1; } } catch (Exception $e) { echo "inner ", $e->getMessage(), " "; } return 2; } echo f(), "\n";"##, r##"~T1 inner t1 2"##, 0);
}

#[test]
fn two_loop_destructors_chain_on_return() {
    check(r##"class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } class T { function __construct(public $n) {} function __destruct() { echo "~T{$this->n} "; throw new Exception("t{$this->n}"); } } class It implements IteratorAggregate { function __construct(public $n) {} function getIterator(): Iterator { return new ArrayIterator([1, 2]); } function __destruct() { echo "~It{$this->n} "; } } function f() { foreach ([new T(1)] as $v) { unset($v); foreach ([new T(2)] as $w) { unset($w); return 1; } } } try { f(); } catch (Exception $e) { echo $e->getMessage(), "<", $e->getPrevious()?->getMessage(), "\n"; }"##, r##"~T2 ~T1 t1<t2"##, 0);
}

#[test]
fn plain_returns_in_loops_keep_their_values() {
    check(r##"class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } class T { function __construct(public $n) {} function __destruct() { echo "~T{$this->n} "; throw new Exception("t{$this->n}"); } } class It implements IteratorAggregate { function __construct(public $n) {} function getIterator(): Iterator { return new ArrayIterator([1, 2]); } function __destruct() { echo "~It{$this->n} "; } } function f($x) { foreach ($x as $v) { if ($v > 1) return $v; } return 0; } echo f([1, 2, 3]), f(new ArrayIterator([5])), f([]), "\n"; $it = new It(9); echo f($it), " kept\n";"##, r##"250
2 kept
~It9"##, 0);
}

#[test]
fn return_from_a_switch_inside_a_loop() {
    check(r##"class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } class T { function __construct(public $n) {} function __destruct() { echo "~T{$this->n} "; throw new Exception("t{$this->n}"); } } class It implements IteratorAggregate { function __construct(public $n) {} function getIterator(): Iterator { return new ArrayIterator([1, 2]); } function __destruct() { echo "~It{$this->n} "; } } function f() { foreach ([new D(1)] as $v) { switch (1) { case 1: return 5; } } } echo f(), " end\n";"##, r##"~1 5 end"##, 0);
}

#[test]
fn trace_inside_a_loop_return() {
    check(r##"class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } class T { function __construct(public $n) {} function __destruct() { echo "~T{$this->n} "; throw new Exception("t{$this->n}"); } } class It implements IteratorAggregate { function __construct(public $n) {} function getIterator(): Iterator { return new ArrayIterator([1, 2]); } function __destruct() { echo "~It{$this->n} "; } } $f = function () { foreach (new It(1) as $v) { return (new Exception)->getTraceAsString(); } }; echo $f(), "\n";"##, r##"~It1 #0 Command line code(1): {closure:Command line code:1}()
#1 {main}"##, 0);
}

#[test]
fn return_of_a_call_inside_a_loop() {
    check(r##"class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } class T { function __construct(public $n) {} function __destruct() { echo "~T{$this->n} "; throw new Exception("t{$this->n}"); } } class It implements IteratorAggregate { function __construct(public $n) {} function getIterator(): Iterator { return new ArrayIterator([1, 2]); } function __destruct() { echo "~It{$this->n} "; } } function f() { foreach (new It(1) as $v) { return (function () { return new D("c"); })(); } } $r = f(); echo "| "; $r = null; echo "end\n";"##, r##"~It1 | ~c end"##, 0);
}

#[test]
fn return_by_reference_inside_a_loop() {
    check(r##"class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } class T { function __construct(public $n) {} function __destruct() { echo "~T{$this->n} "; throw new Exception("t{$this->n}"); } } class It implements IteratorAggregate { function __construct(public $n) {} function getIterator(): Iterator { return new ArrayIterator([1, 2]); } function __destruct() { echo "~It{$this->n} "; } } function &f(array &$a) { foreach ([new D(1)] as $v) { return $a[0]; } } $a = [1]; $r = &f($a); $r = 2; echo $a[0], " end\n";"##, r##"~1 2 end"##, 0);
}

#[test]
fn return_through_two_finallys_inside_loops() {
    check(r##"class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } class T { function __construct(public $n) {} function __destruct() { echo "~T{$this->n} "; throw new Exception("t{$this->n}"); } } class It implements IteratorAggregate { function __construct(public $n) {} function getIterator(): Iterator { return new ArrayIterator([1, 2]); } function __destruct() { echo "~It{$this->n} "; } } function f() { foreach ([1] as $v) { foreach (new It(1) as $w) { try { try { return 1; } finally { echo "f1 "; } } finally { echo "f2 "; } } } } echo f(), " end\n";"##, r##"~It1 f1 f2 1 end"##, 0);
}

#[test]
fn local_destructor_chains_on_the_exception_in_flight() {
    check(r##"class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } class T { function __construct(public $n) {} function __destruct() { echo "~T{$this->n} "; throw new Exception("t{$this->n}"); } } class It implements IteratorAggregate { function __construct(public $n) {} function getIterator(): Iterator { return new ArrayIterator([1, 2]); } function __destruct() { echo "~It{$this->n} "; } } class X { function __destruct() { echo "~X "; throw new Exception("x"); } } function f() { $a = new X; $b = new D(1); throw new LogicException("l"); } try { f(); } catch (Exception $e) { echo get_class($e), ":", $e->getMessage(), "<", $e->getPrevious()?->getMessage(), "\n"; }"##, r##"~X ~1 Exception:x<l"##, 0);
}

#[test]
fn array_elements_all_die_when_one_destructor_throws() {
    check(r##"class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } class T { function __construct(public $n) {} function __destruct() { echo "~T{$this->n} "; throw new Exception("t{$this->n}"); } } class It implements IteratorAggregate { function __construct(public $n) {} function getIterator(): Iterator { return new ArrayIterator([1, 2]); } function __destruct() { echo "~It{$this->n} "; } } $ar = [new T(1), new D(5), new T(2), new D(6)]; try { unset($ar); } catch (Exception $e) { echo "| ", $e->getMessage(), "<", $e->getPrevious()?->getMessage(), "\n"; } echo "end\n";"##, r##"~T1 ~5 ~T2 ~6 | t2<t1
end"##, 0);
}

#[test]
fn nested_destructor_finishes_its_array_on_a_throw() {
    check(r##"class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } class T { function __construct(public $n) {} function __destruct() { echo "~T{$this->n} "; throw new Exception("t{$this->n}"); } } class It implements IteratorAggregate { function __construct(public $n) {} function getIterator(): Iterator { return new ArrayIterator([1, 2]); } function __destruct() { echo "~It{$this->n} "; } } class N { public $c; function __destruct() { echo "~N "; $this->c = null; echo "N2 "; } } $n = new N; $n->c = [new T(1), new D(1), new T(2)]; try { $n = null; } catch (Exception $e) { echo "| ", $e->getMessage(), "<", $e->getPrevious()?->getMessage(), "\n"; } echo "end\n";"##, r##"~N ~T1 ~1 ~T2 | t2<t1
end"##, 0);
}

#[test]
fn destructor_throw_at_function_leave() {
    check(r##"class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } class T { function __construct(public $n) {} function __destruct() { echo "~T{$this->n} "; throw new Exception("t{$this->n}"); } } class It implements IteratorAggregate { function __construct(public $n) {} function getIterator(): Iterator { return new ArrayIterator([1, 2]); } function __destruct() { echo "~It{$this->n} "; } } function f() { $t = new T(1); $d = new D(1); } try { f(); echo "not "; } catch (Exception $e) { echo "| ", $e->getMessage(), "\n"; } $k = new D(9); $k = null; echo "end\n";"##, r##"~T1 ~1 | t1
~9 end"##, 0);
}

#[test]
fn uncaught_error_frees_the_call_arguments_first() {
    check(r##"class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } class T { function __construct(public $n) {} function __destruct() { echo "~T{$this->n} "; throw new Exception("t{$this->n}"); } } class It implements IteratorAggregate { function __construct(public $n) {} function getIterator(): Iterator { return new ArrayIterator([1, 2]); } function __destruct() { echo "~It{$this->n} "; } } function h($a, $b) {} h(new D(1), UNDEF_CONST);"##, r##"~1 
Fatal error: Uncaught Error: Undefined constant "UNDEF_CONST" in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn uncaught_error_leaves_the_variables_to_shutdown() {
    check(r##"class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } class T { function __construct(public $n) {} function __destruct() { echo "~T{$this->n} "; throw new Exception("t{$this->n}"); } } class It implements IteratorAggregate { function __construct(public $n) {} function getIterator(): Iterator { return new ArrayIterator([1, 2]); } function __destruct() { echo "~It{$this->n} "; } } $x = new D("var"); echo strlen(new D("tmp") . "");"##, r##"~tmp 
Fatal error: Uncaught Error: Object of class D could not be converted to string in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1
~var"##, 255);
}

#[test]
fn uncaught_error_frees_the_open_loop_first() {
    check(r##"class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } class T { function __construct(public $n) {} function __destruct() { echo "~T{$this->n} "; throw new Exception("t{$this->n}"); } } class It implements IteratorAggregate { function __construct(public $n) {} function getIterator(): Iterator { return new ArrayIterator([1, 2]); } function __destruct() { echo "~It{$this->n} "; } } foreach ([new D(1)] as $v) { unset($v); nofunc(); }"##, r##"~1 
Fatal error: Uncaught Error: Call to undefined function nofunc() in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn undefined_return_in_a_loop_belongs_to_the_caller() {
    check(r##"set_error_handler(function ($n, $s) { throw new ErrorException($s); }); $f = function () { foreach ([1, 2] as $v) { try { return $u; } catch (ErrorException $e) { echo "C"; } } return "end"; }; try { echo $f(); } catch (ErrorException $e) { echo "out"; }"##, r##"out"##, 0);
}

#[test]
fn three_destructors_one_fatal() {
    check(r##"class A { static $max = 0; function __destruct() { if (self::$max-- < 0) { throw new Exception("second"); } $a = new A; throw new Exception("first"); } } try { new A; } catch (Exception $e) { echo $e->getMessage(), "<", $e->getPrevious()?->getMessage(); }"##, r##"second<first"##, 0);
}
