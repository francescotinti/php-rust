//! S-195, lot 56: the life of objects — value of `=&`, destructors nested in destructors, the loop variable a `foreach` displaces, what a value assignment displaces, fibers in dumps and in the cycle collector.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn ref_assign_yields_the_bound_cell() {
    check(r##"class T { function __destruct() { global $a; $a = null; } } function f() { global $a; $tmp = new T; var_dump($a = &$tmp); } $a = new T; f(); f(); echo "end";"##, r##"object(T)#2 (0) {
}
object(T)#2 (0) {
}
end"##, 0);
}

#[test]
fn ref_assign_prop_yields_the_bound_cell() {
    check(r##"class Box { public $v; } class T { function __destruct() { global $box; $box->v = null; } } function f($box) { $tmp = new T; var_dump($box->v = &$tmp); } $box = new Box; $box->v = new T; f($box); f($box); echo "end";"##, r##"NULL
object(T)#2 (0) {
}
end"##, 0);
}

#[test]
fn ref_assign_statement_is_unchanged() {
    check(r##"class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } $a = new D(1); $t = new D(2); $a = &$t; echo "bound "; $a = null; echo "end";"##, r##"~1 bound ~2 end"##, 0);
}

#[test]
fn nested_destructor_runs_inside_the_outer() {
    check(r##"class B { function __destruct() { echo "~B "; } } class A { public $b; function __destruct() { echo "A1 "; $this->b = null; echo "A2 "; } } $a = new A; $a->b = new B; $a = null; echo "end";"##, r##"A1 ~B A2 end"##, 0);
}

#[test]
fn nested_destructor_in_a_callee() {
    check(r##"class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } class A { public $b; function drop() { $this->b = null; echo "dropped "; } function __destruct() { echo "A1 "; $this->drop(); echo "A2 "; } } $a = new A; $a->b = new D(1); $a = null; echo "end";"##, r##"A1 ~1 dropped A2 end"##, 0);
}

#[test]
fn nested_destructor_three_deep() {
    check(r##"class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } class A { public $x; function __construct(public $n) {} function __destruct() { echo "[{$this->n} "; $this->x = null; echo "{$this->n}] "; } } $a = new A(1); $a->x = new A(2); $a->x->x = new D(3); $a = null; echo "end";"##, r##"[1 [2 ~3 2] 1] end"##, 0);
}

#[test]
fn born_inside_a_destructor_dies_there() {
    check(r##"class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } class A { function __destruct() { echo "A1 "; $t = new D(1); $t = null; echo "A2 "; new D(2); echo "A3 "; } } $a = new A; $a = null; echo "end";"##, r##"A1 ~1 A2 ~2 A3 end"##, 0);
}

#[test]
fn destructor_that_throws_leaves_the_queue_sound() {
    check(r##"class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } class A { function __destruct() { throw new Exception("x"); } } function f() { $a = new A; $d = new D(1); } try { f(); } catch (Exception $e) { echo "c "; } $k = new D(2); $k = null; echo "end";"##, r##"~1 c ~2 end"##, 0);
}

#[test]
fn caught_inside_a_destructor() {
    check(r##"class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } class A { function __destruct() { echo "[ "; try { foreach ([new D(1)] as $v) { unset($v); throw new Exception("q"); } } catch (Exception $e) { echo "c "; } echo "] "; } } $a = new A; $a = null; echo "end";"##, r##"[ ~1 c ] end"##, 0);
}

#[test]
fn foreach_displaces_the_loop_variable() {
    check(r##"class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } $v = new D(1); foreach ([1, 2] as $v) { echo "i$v "; } echo "end";"##, r##"~1 i1 i2 end"##, 0);
}

#[test]
fn foreach_displaces_the_key_variable() {
    check(r##"class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } $k = new D(1); foreach ([7 => 1] as $k => $v) { echo "k$k "; } echo "end";"##, r##"~1 k7 end"##, 0);
}

#[test]
fn foreach_over_object_displaces_the_loop_variable() {
    check(r##"class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } $o = new stdClass; $o->a = 1; $o->b = 2; $v = new D(1); foreach ($o as $v) { echo "i$v "; } echo "end";"##, r##"~1 i1 i2 end"##, 0);
}

#[test]
fn foreach_step_destroys_the_previous_element() {
    check(r##"class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } foreach ([new D(1), new D(2)] as $v) { echo "i{$v->n} "; } echo "end";"##, r##"i1 i2 ~1 end~2"##, 0);
}

#[test]
fn displaced_by_a_value_assignment_dies_first() {
    check(r##"class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } class B { public $p; public $a = []; } $b = new B; $b->p = new D(1); echo ($b->p = new D(2))->n, " "; $b->a[0] = new D(3); echo ($b->a[0] = new D(4))->n, " "; echo "end";"##, r##"~1 2 ~3 4 end~2 ~4"##, 0);
}

#[test]
fn assignment_among_call_arguments() {
    check(r##"class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } class B { public $p; } function f(...$x) { echo "f "; } $b = new B; $b->p = new D(1); f(new D(9), $b->p = new D(2), new D(8)); echo "after "; $b = null; echo "end";"##, r##"~1 f ~9 ~8 after ~2 end"##, 0);
}

#[test]
fn fiber_dumps_without_properties() {
    check(r##"$f = new Fiber(function () {}); var_dump($f, (array)$f, get_object_vars($f)); print_r($f); var_export($f); echo json_encode($f); var_dump(count((new ReflectionObject($f))->getProperties()));"##, r##"object(Fiber)#1 (0) {
}
array(0) {
}
array(0) {
}
Fiber Object
(
)
\Fiber::__set_state(array(
)){}int(0)"##, 0);
}

#[test]
fn fiber_refuses_serialization() {
    check(r##"$f = new Fiber(function () {}); try { serialize($f); } catch (Exception $e) { echo $e->getMessage(), "|"; } try { unserialize('O:5:"Fiber":0:{}'); } catch (Exception $e) { echo $e->getMessage(), "|"; } try { clone $f; } catch (Error $e) { echo $e->getMessage(); }"##, r##"Serialization of 'Fiber' is not allowed|Unserialization of 'Fiber' is not allowed|Trying to clone an uncloneable object of class Fiber"##, 0);
}

#[test]
fn suspended_fiber_cycle_is_collected() {
    check(r##"class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } function mk() { $f = new Fiber(function () { $me = Fiber::getCurrent(); $x = new D(1); try { Fiber::suspend(); } finally { echo "fin "; } }); $f->start(); } mk(); echo "after "; gc_collect_cycles(); echo "end";"##, r##"after fin ~1 end"##, 0);
}

#[test]
fn suspended_fiber_held_through_a_closure_cycle() {
    check(r##"class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } function mk() { $o = new stdClass; $o->f = new Fiber(function () use ($o) { $x = new D(1); Fiber::suspend(); echo "never "; }); $o->f->start(); } mk(); echo "after "; gc_collect_cycles(); echo "end";"##, r##"after ~1 end"##, 0);
}

#[test]
fn live_fiber_survives_collection() {
    check(r##"class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } $f = new Fiber(function () { $x = new D(1); $me = Fiber::getCurrent(); Fiber::suspend(); echo "back {$x->n} "; }); $f->start(); gc_collect_cycles(); gc_collect_cycles(); $f->resume(); echo "end";"##, r##"back 1 ~1 end"##, 0);
}

#[test]
fn fiber_inside_fiber_survives_collection() {
    check(r##"class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } $o = new Fiber(function () { $i = new Fiber(function () { $x = new D(1); Fiber::suspend(); echo "inner "; }); $i->start(); gc_collect_cycles(); Fiber::suspend(); $i->resume(); }); $o->start(); gc_collect_cycles(); echo "main "; $o->resume(); echo "end";"##, r##"main inner ~1 end"##, 0);
}

#[test]
fn fiber_parked_under_a_builtin_survives() {
    check(r##"class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } function mk() { $o = new stdClass; $o->f = new Fiber(function () use ($o) { array_map(function ($v) use ($o) { $x = new D($v); Fiber::suspend(); echo "cb "; }, [1]); }); $o->f->start(); return $o; } $k = mk(); gc_collect_cycles(); echo "mid "; $k->f->resume(); $k = null; gc_collect_cycles(); echo "end";"##, r##"mid cb ~1 end"##, 0);
}

#[test]
fn fiber_destructor_frame_is_not_in_traces() {
    check(r##"$f = new Fiber(function () { try { Fiber::suspend(); } finally { throw new Exception("boom"); } }); $f->start(); try { $f = null; } catch (Exception $e) { echo $e->getMessage(), "
", $e->getTraceAsString(); }"##, r##"boom
#0 [internal function]: {closure:Command line code:1}()
#1 {main}"##, 0);
}

#[test]
fn destroyed_fibers_chain_their_exceptions() {
    check(r##"$fiber = new Fiber(function () { $f1 = new Fiber(function () { try { Fiber::suspend(); } finally { throw new Exception("t1"); } }); $f1->start(); $f2 = new Fiber(function () { try { Fiber::suspend(); } finally { throw new Exception("t2"); } }); $f2->start(); Fiber::suspend(); }); $fiber->start(); try { $fiber = null; } catch (Exception $e) { echo $e->getMessage(), "<", $e->getPrevious()?->getMessage(); }"##, r##"t2<t1"##, 0);
}

#[test]
fn assigned_value_outlives_the_displaced_destructor() {
    check(r##"class Box { public $value; } class T { public $n; function __construct() { static $c = 0; $this->n = ++$c; } function __destruct() { global $box; echo "d{$this->n} "; $box->value = null; } } function test($box) { var_dump($box->value = new T); echo "after "; } $box = new Box; $box->value = new T; test($box); test($box); echo "end";"##, r##"d1 object(T)#3 (1) {
  ["n"]=>
  int(2)
}
d2 after object(T)#3 (1) {
  ["n"]=>
  int(3)
}
after endd3"##, 0);
}

#[test]
fn foreach_displaces_key_over_object() {
    check(r##"class D { function __construct(public $n) {} function __destruct() { echo "~{$this->n} "; } } $o = new stdClass; $o->a = 1; $k = new D(1); foreach ($o as $k => $v) { echo "k$k "; } echo "end";"##, r##"~1 ka end"##, 0);
}
