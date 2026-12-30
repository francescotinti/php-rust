//! S-195, lot 89: an object whose `new` never finished gathering its constructor arguments is never destructed.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn a_new_whose_arguments_throw_is_never_destructed() {
    check(
        r#"class D { function __construct(...$x) { echo "D ctor\n"; } function __destruct() { echo "D dies\n"; } }
class N { function __destruct() { echo "N dies\n"; } }
function h() { throw new Exception("h"); }
try { new D(h()); } catch (Exception $e) { echo "caught\n"; }
try { $o = new D(1, h()); } catch (Exception $e) { echo "caught\n"; }
try { new N(h()); } catch (Exception $e) { echo "caught\n"; }
try { new D(new D(1), new D(h())); } catch (Exception $e) { echo "caught\n"; }
$cls = 'D'; try { new $cls(h()); } catch (Exception $e) { echo "caught\n"; }
try { new D(...[1, h()]); } catch (Exception $e) { echo "caught\n"; }
try { new D(x: h()); } catch (Exception $e) { echo "caught\n"; }
echo "end\n";"#,
        r#"caught
caught
caught
D ctor
D dies
caught
caught
caught
caught
end"#,
        0,
    );
}

#[test]
fn an_object_twice_on_the_stack_keeps_its_destructor() {
    check(
        r#"class D { public $p = ''; function __construct(...$x) { echo "D ctor\n"; } function __destruct() { echo "D dies\n"; } function m() { return $this; } }
function h() { throw new Exception("h"); }
function two($a, $b, $c) {}
$o = new D(1);
try { $o->p .= h(); } catch (Exception $e) { echo "caught\n"; }
try { $o->m(h()); } catch (Exception $e) { echo "caught\n"; }
try { two($o, $o, h()); } catch (Exception $e) { echo "caught\n"; }
try { $x = [$o, $o, h()]; } catch (Exception $e) { echo "caught\n"; }
try { new D($o, $o, h()); } catch (Exception $e) { echo "caught\n"; }
unset($o);
echo "end\n";"#,
        r#"D ctor
caught
caught
caught
caught
caught
D dies
end"#,
        0,
    );
}

#[test]
fn a_new_left_waiting_at_a_yield_is_never_destructed() {
    check(
        r#"class D { function __construct(...$x) { echo "D ctor\n"; } function __destruct() { echo "D dies\n"; } }
function g() { new D(yield 1, yield 2); echo "built\n"; }
$g = g(); $g->current(); $g->send('a'); $g->send('b'); echo "A\n";
function k() { new D(yield 1); }
$g = k(); $g->current(); unset($g); echo "B\n";
$g = k(); $g->current(); try { $g->throw(new Exception("t")); } catch (Exception $e) { echo "caught\n"; }
function f() { try { new D(yield 1); } finally { echo "fin\n"; } }
$g = f(); $g->current(); unset($g);
echo "end\n";"#,
        r#"D ctor
D dies
built
A
B
caught
fin
end"#,
        0,
    );
}
