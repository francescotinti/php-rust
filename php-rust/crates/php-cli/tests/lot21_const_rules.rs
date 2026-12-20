//! S-195, lot 21: a class constant may not override a final one, narrow its visibility or come from two places.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn konst_k_fin_a() {
    check(r##"class A { final const X = 1; } class B extends A { const X = 2; } echo "x";"##, r##"Fatal error: B::X cannot override final constant A::X in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn konst_k_fin_b() {
    check(r##"interface I { final const X = 1; } class B implements I { const X = 2; } echo "x";"##, r##"Fatal error: B::X cannot override final constant I::X in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn konst_k_fin_c() {
    check(r##"class A { final const X = 1; } class M extends A {} class B extends M { const X = 2; } echo "x";"##, r##"Fatal error: B::X cannot override final constant A::X in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn konst_k_acc_a() {
    check(r##"class A { public const X = 1; } class B extends A { protected const X = 2; } echo "x";"##, r##"Fatal error: Access level to B::X must be public (as in class A) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn konst_k_acc_b() {
    check(r##"class A { protected const X = 1; } class B extends A { private const X = 2; } echo "x";"##, r##"Fatal error: Access level to B::X must be protected (as in class A) or weaker in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn konst_k_acc_c() {
    check(r##"interface I { const X = 1; } class B implements I { protected const X = 2; } echo "x";"##, r##"Fatal error: Access level to B::X must be public (as in interface I) in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn konst_k_acc_ok() {
    check(r##"class A { private const X = 1; protected const Y = 1; } class B extends A { private const X = 2; public const Y = 2; } echo "x";"##, r##"x"##, 0);
}

#[test]
fn konst_k_amb_a() {
    check(r##"interface I { const X = 1; } interface J { const X = 2; } class B implements I, J {} echo "x";"##, r##"Fatal error: Class B inherits both I::X and J::X, which is ambiguous in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn konst_k_inh_if() {
    check(r##"interface I { final const X = 1; } class A implements I {} class B extends A { const X = 2; } echo "x";"##, r##"Fatal error: B::X cannot override final constant I::X in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn konst_k_amb_p() {
    check(r##"class A { const X = 1; } interface I { const X = 2; } class B extends A implements I {} echo "x";"##, r##"Fatal error: Class B inherits both A::X and I::X, which is ambiguous in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn konst_k_amb_ok() {
    check(r##"interface K { const X = 1; } interface I extends K {} interface J extends K {} class B implements I, J {} class A implements I {} class C extends A implements J {} echo "x";"##, r##"x"##, 0);
}

#[test]
fn konst_k_amb_if() {
    check(r##"interface I { const X = 1; } interface J { const X = 2; } interface M extends I, J {} echo "x";"##, r##"Fatal error: Interface M inherits both I::X and J::X, which is ambiguous in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn konst_k_amb_ovr() {
    check(r##"interface I { const X = 1; } interface J { const X = 2; } class B implements I, J { const X = 3; } echo "x";"##, r##"x"##, 0);
}

#[test]
fn konst_k_enum() {
    check(r##"interface I { const X = 1; } enum E implements I { const X = 2; case A; } echo "x";"##, r##"x"##, 0);
}

#[test]
fn konst_k_tr() {
    check(r##"class A { final const X = 1; } trait T { const X = 1; } class B extends A { use T; } echo "x";"##, r##"Fatal error: B::X cannot override final constant A::X in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}
