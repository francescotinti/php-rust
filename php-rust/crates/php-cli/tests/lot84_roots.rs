//! S-195, lot 84: the moment an object dies — the operands of the statement at fault before the handler runs, the
//! generators still suspended when the script ends, what a finished generator last yielded.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn the_operands_of_the_statement_at_fault_die_before_the_handler() {
    check(
        r#"class F { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "d{$this->n}\n"; } }
class T { function __destruct() { echo "T\n"; throw new Exception('dtor'); } }
function boom() { throw new Exception('x'); }
function f($a, $b) { }
try { f(new F(1), boom()); } catch (Exception $e) { echo "caught1\n"; }
$keep = new F(2); try { $x = [$keep, new F(3), boom()]; } catch (Exception $e) { echo "caught2\n"; }
function g() { try { return [new F(4), boom()]; } finally { echo "finally\n"; } }
try { g(); } catch (Exception $e) { echo "caught3\n"; }
try { echo new F(5) . boom(); } catch (Throwable $e) { echo get_class($e), "\n"; }
try { f(new T, boom()); } catch (Exception $e) { echo $e->getMessage(), ' <- ', $e->getPrevious()->getMessage(), "\n"; }
foreach ([1, 2] as $i) { try { f(new F(10 + $i), boom()); } catch (Exception $e) { echo "caught$i\n"; } }
echo "end\n";"#,
        r#"d1
caught1
d3
caught2
d4
finally
caught3
d5
Exception
T
dtor <- x
d11
caught1
d12
caught2
end
d2
"#,
        0,
    );
}

#[test]
fn the_generators_still_suspended_are_destroyed_at_the_end() {
    check(
        r#"class F { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "d{$this->n}\n"; } }
function gen($n) { $o = new F($n); try { yield; } finally { echo "finally$n\n"; } }
function nofin() { try { yield; } catch (Exception $e) { echo "no\n"; } echo "no\n"; }
$x = new F(0); $a = gen(1); $a->rewind(); $b = gen(2); $b->rewind();
$c = gen(3); $c->rewind(); $held = function () use ($c) { }; unset($c);
function st() { static $g; $g = gen(4); $g->rewind(); } st();
$n = nofin(); $n->rewind(); $fresh = gen(5); $done = gen(6); foreach ($done as $v) { }
register_shutdown_function(function () { echo "shutdown\n"; });
echo "end\n";"#,
        r#"finally6
d6
end
shutdown
finally3
d3
finally2
d2
finally1
d1
d0
finally4
d4
"#,
        0,
    );
}

#[test]
fn a_finished_generator_keeps_what_it_last_yielded() {
    check(
        r#"class D { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "dtor{$this->n}\n"; } }
function g1() { yield from [new D(1), new D(2)]; echo "after\n"; }
$g = g1(); $g->current(); try { $g->throw(new Error('x')); } catch (Throwable $e) { echo "caught\n"; } var_dump($g->current(), $g->key(), $g->valid()); unset($g); echo "a\n";
function g2() { yield from [new D(3), new D(4)]; }
$g = g2(); foreach ($g as $v) { echo $v->n, "\n"; } unset($v); echo "b\n"; unset($g); echo "c\n";
function g3() { yield new D(5); return 7; }
$g = g3(); foreach ($g as $v) { } unset($v); var_dump($g->getReturn(), $g->current()); echo "d\n"; $g = null; echo "e\n";
function g4() { yield new D(6); yield new D(7); }
$g = g4(); $g->current(); $g->next(); echo "f\n"; var_dump($g->send(1)); echo "g\n"; unset($g); echo "h\n";"#,
        r#"dtor2
caught
NULL
NULL
bool(false)
dtor1
a
3
4
dtor3
b
dtor4
c
int(7)
NULL
d
dtor5
e
dtor6
f
NULL
g
dtor7
h
"#,
        0,
    );
}
