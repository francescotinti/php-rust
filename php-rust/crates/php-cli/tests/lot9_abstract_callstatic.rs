//! S-195, lot 9: a static call that only an abstract __callStatic could serve is "Cannot call abstract method".
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn lot9cs_cs_a() {
    check(r##"interface I { public static function __callStatic($m, $a); } try { I::bar(); } catch (Error $e) { echo $e->getMessage(), "\n"; } abstract class Ab { abstract static function __callStatic($m, $a); abstract static function real(); } try { Ab::bar(); } catch (Error $e) { echo $e->getMessage(), "\n"; } try { Ab::real(); } catch (Error $e) { echo $e->getMessage(), "\n"; } try { I::__callStatic("x", []); } catch (Error $e) { echo $e->getMessage(), "\n"; }"##, r##"Cannot call abstract method I::bar()
Cannot call abstract method Ab::bar()
Cannot call abstract method Ab::real()
Cannot call abstract method I::__callStatic()"##, 0);
}

#[test]
fn lot9cs_cs_b() {
    check(r##"abstract class Ab { abstract static function __callStatic($m, $a); } class Co extends Ab { static function __callStatic($m, $a) { return "t:$m"; } } var_dump(Co::bar()); class N {} try { N::zip(); } catch (Error $e) { echo $e->getMessage(), "\n"; } try { (new N)->zip(); } catch (Error $e) { echo $e->getMessage(), "\n"; } try { (new Co)->inst(); } catch (Error $e) { echo $e->getMessage(), "\n"; }"##, r##"string(5) "t:bar"
Call to undefined method N::zip()
Call to undefined method N::zip()
Call to undefined method Co::inst()"##, 0);
}
