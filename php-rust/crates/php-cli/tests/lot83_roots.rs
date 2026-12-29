//! S-195, lot 83: the life of objects — a WeakMap hands out its element for a write, a generator that dies by an
//! exception carries what a destructor throws, an aborted `yield from` releases its delegate at once.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn a_weakmap_hands_out_its_element_for_a_write() {
    check(
        r#"$m = new WeakMap; $o = new stdClass; $m[$o] = 41; $m[$o]++; $m[$o] += 5; echo $m[$o], "\n";
$m[$o] = []; $m[$o][] = 1; $m[$o]['k']['j'] = 2; echo json_encode($m[$o]), "\n";
function addone(&$x) { $x++; } $m[$o] = 5; addone($m[$o]); echo $m[$o], "\n";
$r = &$m[$o]; $r = 9; unset($r); echo $m[$o], "\n";
try { $p = new stdClass; $m[$p][] = 1; } catch (Error $e) { echo get_class($e), ': ', preg_replace('/#\d+/', '#N', $e->getMessage()), "\n"; }
$m[$o] = [3, 1, 2]; sort($m[$o]); echo json_encode($m[$o]), "\n";
$m[$o] = [1, 2]; unset($m[$o][0]); echo json_encode($m[$o]), "\n";
echo json_encode(in_array('__offsetRef', get_class_methods($m))), count($m), "\n";"#,
        r#"47
{"0":1,"k":{"j":2}}
6
9
Error: Object stdClass#N not contained in WeakMap
[1,2,3]

Notice: Indirect modification of overloaded element of WeakMap has no effect in Command line code on line 7
[1,2]
false1
"#,
        0,
    );
}

#[test]
fn a_generator_that_dies_carries_what_a_destructor_throws() {
    check(
        r#"class T { function __destruct() { throw new Exception('dtor'); } }
function g() { $a = new T; yield 1; yield 2; }
$g = g(); $g->current();
try { $g->throw(new Error('in')); } catch (Throwable $e) { echo get_class($e), ':', $e->getMessage(), ' <- ', get_class($e->getPrevious()), ':', $e->getPrevious()->getMessage(), "\n"; }
function h() { $a = new T; yield 1; throw new LogicException('body'); }
$g = h(); $g->current();
try { $g->next(); } catch (Throwable $e) { echo get_class($e), ' <- ', get_class($e->getPrevious()), "\n"; }
function q() { $a = new stdClass; yield 1; }
$g = q(); $g->current();
try { $g->throw(new Error('plain')); } catch (Throwable $e) { echo get_class($e), ':', $e->getMessage(), json_encode($e->getPrevious()), "\n"; }"#,
        r#"Exception:dtor <- Error:in
Exception <- LogicException
Error:plainnull
"#,
        0,
    );
}

#[test]
fn an_aborted_yield_from_releases_its_delegate() {
    check(
        r#"class D { public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "dtor{$this->n}\n"; } }
function g() { yield from [1, new D(1)]; }
$g = g(); try { $g->throw(new Error('in')); } catch (Throwable $e) { echo "caught\n"; } echo "end\n";
function h() { try { yield from [1, new D(2)]; } catch (Error $e) { echo "in catch\n"; } yield 5; }
$g = h(); $g->current(); echo $g->throw(new Error('in')), "end\n";
class T { function __destruct() { throw new Exception('dtor'); } }
function k() { yield from [1, new T]; }
$g = k(); $g->current();
try { $g->throw(new Error('in')); } catch (Throwable $e) { echo get_class($e), ':', $e->getMessage(), ' <- ', $e->getPrevious()->getMessage(), "\n", $e->getTraceAsString(), "\n"; }
function z() { yield from [1, new D(3)]; echo "after\n"; }
foreach (z() as $v) { } unset($v); echo "done\n";"#,
        r#"dtor1
caught
end
dtor2
in catch
5end
Exception:dtor <- in
#0 Command line code(7): T->__destruct()
#1 [internal function]: k()
#2 Command line code(9): Generator->throw(Object(Error))
#3 {main}
after
dtor3
done
"#,
        0,
    );
}
