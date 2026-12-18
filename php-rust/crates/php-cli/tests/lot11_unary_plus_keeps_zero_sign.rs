//! S-195, lot 11: unary plus is `x * 1`: the sign of a float zero survives.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn up_a() {
    check(r##"$x=-0.0; var_dump(+(-0.0), +$x, -$x, 0+$x, $x*1, +"-0.0", +"-0");"##, r##"float(-0)
float(-0)
float(0)
float(0)
float(-0)
float(-0)
int(0)"##, 0);
}

#[test]
fn up_b() {
    check(r##"var_dump(+"12", +"1.5", +" 3", +true, +null, +"1e3", +PHP_INT_MAX, +"9223372036854775808"); var_dump(+"5 apples");"##, r##"int(12)
float(1.5)
int(3)
int(1)
int(0)
float(1000)
int(9223372036854775807)
float(9.223372036854776E+18)

Warning: A non-numeric value encountered in Command line code on line 1
int(5)"##, 0);
}

#[test]
fn up_c() {
    check(r##"try { var_dump(+"abc"); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } try { var_dump(+[]); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } try { var_dump(+new stdClass); } catch (TypeError $e) { echo $e->getMessage(), "\n"; }"##, r##"Unsupported operand types: string * int
Unsupported operand types: array * int
Unsupported operand types: stdClass * int"##, 0);
}

#[test]
fn up_d() {
    check(r##"const K = +"-0.0"; class A { const C = +(-0.0); public $p = +1.5; } var_dump(K, A::C, (new A)->p); function f($a = +(-0.0)) { var_dump($a); } f();"##, r##"float(-0)
float(-0)
float(1.5)
float(-0)"##, 0);
}
