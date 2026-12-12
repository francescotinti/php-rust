//! S-195, cure 91 — the cycle collector calls the destructor of every garbage object of its pass even when one throws:
//! the exceptions are chained (the last thrown carries the earlier ones as `previous`) and leave `gc_collect_cycles()`.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn c91_gc_dtors_chain_0() {
    check(r##"class F { public $f; public $n; function __construct($n) { $this->n = $n; } function __destruct() { throw new Exception("ex" . $this->n); } } $a = new F(1); $b = new F(2); $a->f = $b; $b->f = $a; unset($a, $b); try { gc_collect_cycles(); } catch (Exception $e) { echo $e->getMessage(), "|", $e->getPrevious()?->getMessage(), "|", var_export($e->getPrevious()?->getPrevious(), true), "\n"; } echo "end\n";"##, r##"ex2|ex1|NULL
end"##, 0);
}

#[test]
fn c91_gc_dtors_chain_1() {
    check(r##"class F { public $f; public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "d", $this->n, "\n"; if ($this->n == 1) throw new Exception("only1"); } } $a = new F(1); $b = new F(2); $c = new F(3); $a->f = $b; $b->f = $c; $c->f = $a; unset($a, $b, $c); try { var_dump(gc_collect_cycles()); } catch (Exception $e) { echo get_class($e), ":", $e->getMessage(), "\n"; } echo "after\n"; var_dump(gc_collect_cycles());"##, r##"d1
d2
d3
Exception:only1
after
int(0)"##, 0);
}

#[test]
fn c91_gc_dtors_chain_2() {
    check(r##"class F { public $f; public $n; function __construct($n) { $this->n = $n; } function __destruct() { throw new Exception("ex" . $this->n); } } $a = new F(1); $b = new F(2); $c = new F(3); $a->f = $b; $b->f = $c; $c->f = $a; unset($a, $b, $c); try { gc_collect_cycles(); } catch (Exception $e) { for ($x = $e; $x; $x = $x->getPrevious()) echo $x->getMessage(), " "; echo "\n"; }"##, r##"ex3 ex2 ex1"##, 0);
}

#[test]
fn c91_gc_dtors_chain_3() {
    check(r##"class F { public $f; function __destruct() { throw new Error("err"); } } class G { public $f; function __destruct() { throw new RuntimeException("rt"); } } $a = new F; $b = new G; $a->f = $b; $b->f = $a; unset($a, $b); try { gc_collect_cycles(); } catch (Throwable $e) { echo get_class($e), "<-", get_class($e->getPrevious()), "\n"; }"##, r##"RuntimeException<-Error"##, 0);
}

#[test]
fn c91_gc_dtors_chain_4() {
    check(r##"class F { public $f; public $n; function __construct($n) { $this->n = $n; } function __destruct() { echo "d", $this->n, "\n"; throw new Exception("ex" . $this->n); } } function mk() { $a = new F(1); $b = new F(2); $a->f = $b; $b->f = $a; } mk(); try { gc_collect_cycles(); } catch (Exception $e) { echo "caught ", $e->getMessage(), "\n"; } echo "again\n"; try { var_dump(gc_collect_cycles()); } catch (Exception $e) { echo "caught2\n"; } echo "end\n";"##, r##"d1
d2
caught ex2
again
int(0)
end"##, 0);
}
