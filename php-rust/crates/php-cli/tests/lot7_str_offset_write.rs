//! S-195, lot 7: string offset write — NULL on an illegal negative offset, a leading-numeric key warns and uses its prefix.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn lot7so_so_a() {
    check(r##"$s = ""; var_dump($s[-1] = "a"); $s = "abc"; var_dump($s[-5] = "x"); var_dump($s); function f() { $s = "ab"; return $s[-9] = "q"; } var_dump(f());"##, r##"Warning: Illegal string offset -1 in Command line code on line 1
NULL

Warning: Illegal string offset -5 in Command line code on line 1
NULL
string(3) "abc"

Warning: Illegal string offset -9 in Command line code on line 1
NULL"##, 0);
}

#[test]
fn lot7so_so_b() {
    check(r##"set_error_handler(function ($n, $e) { echo "[$n] $e\n"; }); $s = "1"; $s["2a"] = 1; var_dump($s); $s[" 1"] = "x"; var_dump($s); $s["1 "] = "y"; var_dump($s); foreach (["a", "1.5", ""] as $k) { try { $s[$k] = "z"; } catch (TypeError $e) { echo $e->getMessage(), "\n"; } } $s[1.7] = "f"; $s[true] = "t"; $s[null] = "n"; var_dump($s); $t = "abc"; $t["1"] = "Q"; $t["-1"] = "Z"; var_dump($t);"##, r##"[2] Illegal string offset "2a"
string(3) "1 1"
string(3) "1x1"
string(3) "1y1"
Cannot access offset of type string on string
Cannot access offset of type string on string
Cannot access offset of type string on string
[2] String offset cast occurred
[2] String offset cast occurred
[2] String offset cast occurred
string(3) "nt1"
string(3) "aQZ""##, 0);
}
