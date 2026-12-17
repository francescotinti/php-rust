//! S-195, lot 5: "X cannot use Y - it is not a trait" when the used name is a class, an interface or an enum.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn lot5nt_nt_a() {
    check(r##"interface abc {} echo 1; class A { use abc; }"##, r##"1
Fatal error: Uncaught Error: A cannot use abc - it is not a trait in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn lot5nt_nt_b() {
    check(r##"class abc {} echo 1; class A { use Abc; }"##, r##"1
Fatal error: Uncaught Error: A cannot use abc - it is not a trait in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn lot5nt_nt_c() {
    check(r##"enum abc {} echo 1; $o = new class { use Abc; };"##, r##"1
Fatal error: Uncaught Error: class@anonymous cannot use abc - it is not a trait in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn lot5nt_nt_d() {
    check(r##"echo 1; class A { use Nope; }"##, r##"1
Fatal error: Uncaught Error: Trait "Nope" not found in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn lot5nt_nt_e() {
    check(r##"namespace N; interface I {} echo 1; try { eval('namespace N; class A { use I; }'); } catch (\Error $e) { echo $e->getMessage(), "\n"; } class B { use \stdClass; }"##, r##"1N\A cannot use N\I - it is not a trait

Fatal error: Uncaught Error: N\B cannot use stdClass - it is not a trait in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn lot5nt_nt_f() {
    check(r##"trait T {} interface I {} echo 1; class A { use T, I; }"##, r##"1
Fatal error: Uncaught Error: A cannot use I - it is not a trait in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn lot5nt_nt_g() {
    check(r##"spl_autoload_register(function ($c) { echo "load $c\n"; if ($c === "Late") { eval("interface Late {}"); } }); class A { use Late; }"##, r##"load Late

Fatal error: Uncaught Error: A cannot use Late - it is not a trait in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn lot5nt_nt_h() {
    check(r##"echo 1; class A extends Nope {}"##, r##"1
Fatal error: Uncaught Error: Class "Nope" not found in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn lot5nt_nt_i() {
    check(r##"echo 1; class A implements Nope {}"##, r##"1
Fatal error: Uncaught Error: Interface "Nope" not found in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##, 255);
}
