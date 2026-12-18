//! S-195, lot 13: `new C(args)` on a constructor-less class still evaluates the arguments.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn nc_a() {
    check(r##"class NoCtor {} new NoCtor(print("evaluated2\n")); try { new stdClass([] + 0); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } try { new NoCtor(nope()); } catch (Error $e) { echo $e->getMessage(), "\n"; } function se($x) { echo "se $x\n"; return $x; } $o = new NoCtor(se(1), se(2)); var_dump($o); new NoCtor(...[print("x\n")]); new NoCtor;"##, r##"evaluated2
Unsupported operand types: array + int
Call to undefined function nope()
se 1
se 2
object(NoCtor)#2 (0) {
}
x"##, 0);
}

#[test]
fn nc_b() {
    check(r##"class P {} class C extends P {} $i = 0; $a = new C($i++, $i++); var_dump($i); abstract class Ab {} try { new Ab(print("ab\n")); } catch (Error $e) { echo $e->getMessage(), "\n"; } enum E { case A; } try { new E(print("en\n")); } catch (Error $e) { echo $e->getMessage(), "\n"; } var_dump(new class(print("anon\n")) {});"##, r##"int(2)
Cannot instantiate abstract class Ab
Cannot instantiate enum E
anon
object(class@anonymous)#2 (0) {
}"##, 0);
}
