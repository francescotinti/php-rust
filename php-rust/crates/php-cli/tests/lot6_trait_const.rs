//! S-195, lot 6: a constant a used trait brings must agree with the one the class or an earlier trait has
//! (visibility, finality, literal value): otherwise a Fatal where the declaration executes.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn lot6tc_c5() {
    check(r##"trait T { public const C = 42; } echo "pre\n"; class A { use T; private const C = 42; } echo "post\n";"##, r##"pre

Fatal error: A and T define the same constant (C) in the composition of A. However, the definition differs and is considered incompatible. Class was composed in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn lot6tc_c6() {
    check(r##"trait T { public const C = 42; } echo "pre\n"; class A { use T; public const C = 43; } echo "post\n";"##, r##"pre

Fatal error: A and T define the same constant (C) in the composition of A. However, the definition differs and is considered incompatible. Class was composed in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn lot6tc_c7() {
    check(r##"trait T { public const C = 42; } echo "pre\n"; class A { use T; public final const C = 42; } echo "post\n";"##, r##"pre

Fatal error: A and T define the same constant (C) in the composition of A. However, the definition differs and is considered incompatible. Class was composed in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn lot6tc_c8() {
    check(r##"trait T { public const C = 42; } echo "pre\n"; class A { use T; public const C = 42; } echo "post\n"; echo A::C;"##, r##"pre
post
42"##, 0);
}

#[test]
fn lot6tc_c9() {
    check(r##"trait T { public const C = 42; } trait U { public const C = 43; } echo "pre\n"; class A { use T, U; } echo "post\n";"##, r##"pre

Fatal error: T and U define the same constant (C) in the composition of A. However, the definition differs and is considered incompatible. Class was composed in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn lot6tc_c10() {
    check(r##"trait T { public const C = 42; } class P { public const C = 42; } echo "pre\n"; class A extends P { use T; } echo "post\n";"##, r##"pre
post"##, 0);
}

#[test]
fn lot6tc_c12() {
    check(r##"trait T { public const C = 42; } interface I { const C = 42; } echo "pre\n"; class A implements I { use T; } echo "post\n";"##, r##"pre
post"##, 0);
}

#[test]
fn lot6tc_c14() {
    check(r##"trait T { final public const C = 42; } trait U { public const C = 42; } echo "pre\n"; class A { use T, U; } echo "post\n";"##, r##"pre

Fatal error: T and U define the same constant (C) in the composition of A. However, the definition differs and is considered incompatible. Class was composed in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn lot6tc_c15() {
    check(r##"trait T { public const C = 1 + 41; } echo "pre\n"; class A { use T; public const C = 42; } echo "post\n";"##, r##"pre
post"##, 0);
}

#[test]
fn lot6tc_c17() {
    check(r##"namespace N; trait T { const C = "a"; } echo "pre\n"; class A { use T; const C = "b"; } echo "post\n";"##, r##"pre

Fatal error: N\A and N\T define the same constant (C) in the composition of N\A. However, the definition differs and is considered incompatible. Class was composed in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn lot6tc_c18() {
    check(r##"trait T { const C = 1; } trait U { const C = 1; } echo "pre\n"; class A { use T, U; const C = 1; } echo A::C, "post\n";"##, r##"pre
1post"##, 0);
}

#[test]
fn lot6tc_c19() {
    check(r##"trait T { const C = 1; } echo "pre\n"; $o = new class { use T; const C = 2; }; echo "post\n";"##, r##"pre

Fatal error: class@anonymous and T define the same constant (C) in the composition of class@anonymous. However, the definition differs and is considered incompatible. Class was composed in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn lot6tc_c20() {
    check(r##"trait T { const C = 1; } echo "pre\n"; enum E { use T; const C = 2; } echo "post\n";"##, r##"pre

Fatal error: E and T define the same constant (C) in the composition of E. However, the definition differs and is considered incompatible. Class was composed in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn lot6tc_c21() {
    check(r##"trait T { const C = 1; const D = self::C; } echo "pre\n"; class A { use T; const D = 1; } echo A::D, "post\n";"##, r##"pre
1post"##, 0);
}

#[test]
fn lot6tc_c22() {
    check(r##"trait T { const C = 1.0; } echo "pre\n"; class A { use T; const C = 1; } echo "post\n";"##, r##"pre

Fatal error: A and T define the same constant (C) in the composition of A. However, the definition differs and is considered incompatible. Class was composed in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}
