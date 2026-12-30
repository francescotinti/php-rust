//! S-195, lot 85: a delegate shared by several generators, the temporaries of a destroyed generator, the loops an
//! uncaught exception leaves open.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn a_delegate_shared_by_two_generators_is_read_live() {
    check(
        r#"function it() { yield 'k1' => 1; yield 'k2' => 2; yield 'k3' => 3; return 9; }
function bar($g) { $r = yield from $g; echo "ret $r\n"; yield 100; }
$gen = it(); $a = bar($gen); $b = bar($gen);
var_dump($a->current(), $b->current()); $gen->next(); var_dump($a->current(), $b->current(), $a->key());
$gen->next(); $gen->next(); var_dump($gen->valid(), $a->valid(), $a->current(), $a->key());
$a->next(); var_dump($a->current()); $b->next(); var_dump($b->current());
function ab() { yield 1; throw new Exception('boom'); }
function w($g, $n) { try { yield from $g; } catch (Exception $e) { echo "$n caught ", get_class($e), ': ', $e->getMessage(), "\n"; } yield "after$n"; }
$gen = ab(); $a = w($gen, 'a'); $b = w($gen, 'b'); $a->current(); $b->current(); $a->next();
var_dump($a->current(), $b->current(), $b->valid(), class_exists('ClosedGeneratorException'));"#,
        r#"int(1)
int(1)
int(2)
int(2)
string(2) "k2"
bool(false)
bool(true)
int(3)
NULL
ret 9
int(100)
ret 9
int(100)
a caught Exception: boom
b caught ClosedGeneratorException: Generator yielded from aborted, no return value available
string(6) "aftera"
string(6) "afterb"
bool(true)
bool(true)
"#,
        0,
    );
}

#[test]
fn the_temporaries_of_a_destroyed_generator_die_before_its_finally() {
    check(
        r#"class D { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D{$this->n}\n"; } }
class T { function __destruct() { echo "T\n"; throw new Exception('dt'); } }
function g1() { try { foreach ([new D(1), new D(2)] as $v) { yield $v; } } finally { echo "Finally1\n"; } }
$g = g1(); $g->rewind(); echo "a\n"; unset($g); echo "b\n";
function g2() { $l = new D(3); try { var_dump(new D(4), yield); } finally { echo "Finally2\n"; } }
$g = g2(); $g->rewind(); unset($g); echo "c\n";
function g3() { try { foreach (g1() as $v) { yield $v; } } finally { echo "Finally3\n"; } }
$g = g3(); $g->rewind(); unset($g); echo "d\n";
function g4() { try { foreach ([1, new T] as $v) { yield $v; } } finally { echo "Finally4\n"; } }
$g = g4(); $g->rewind(); try { unset($g); } catch (Exception $e) { echo 'caught ', $e->getMessage(), "\n"; } echo "e\n";"#,
        r#"a
D2
Finally1
D1
b
D4
Finally2
D3
c
D2
Finally1
Finally3
D1
d
T
Finally4
caught dt
e
"#,
        0,
    );
}

#[test]
fn an_uncaught_exception_closes_the_open_loops_before_the_report() {
    check(
        r#"class D { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "D{$this->n}\n"; } }
function gen() { try { yield new D(1); yield 2; } finally { echo "finally\n"; } }
function f($a, $b) { }
foreach (gen() as $i) { f(new D(5), throw new Exception('top')); }"#,
        r#"D5
finally

Fatal error: Uncaught Exception: top in Command line code:4
Stack trace:
#0 {main}
  thrown in Command line code on line 4
D1
"#,
        255,
    );
}
