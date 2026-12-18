//! S-195, lot 12: the by-reference Warning of call_user_func[_array] names the class that declares the method.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn br_a() {
    check(r##"class P { function bar(&$a){} static function sb(&$a){} } class M extends P {} call_user_func_array([new M,"bar"],[1]); call_user_func([new M,"bar"],1); call_user_func("M::sb",1); call_user_func_array(["M","sb"],[1]); trait T { function tb(&$x){} } class U { use T; } call_user_func([new U,"tb"],1); function g(&$z){} call_user_func("g",1);"##, r##"Warning: P::bar(): Argument #1 ($a) must be passed by reference, value given in Command line code on line 1

Warning: P::bar(): Argument #1 ($a) must be passed by reference, value given in Command line code on line 1

Warning: P::sb(): Argument #1 ($a) must be passed by reference, value given in Command line code on line 1

Warning: P::sb(): Argument #1 ($a) must be passed by reference, value given in Command line code on line 1

Warning: U::tb(): Argument #1 ($x) must be passed by reference, value given in Command line code on line 1

Warning: g(): Argument #1 ($z) must be passed by reference, value given in Command line code on line 1"##, 0);
}
