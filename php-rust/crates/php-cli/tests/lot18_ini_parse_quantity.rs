//! S-195, lot 18: ini_parse_quantity() reads the shorthand of an ini size
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn lot18ipq_a() {
    check(r##"foreach (["1K", "2M", "1G", " 5 ", "0x1A", "0b11", "0o17", "017", "-1", "-0x0B", "0xbeef", "1 k", "+7", "0", "0k", ""] as $q) { echo ini_parse_quantity($q), "\n"; }"##, r##"1024
2097152
1073741824
5
26
3
15
15
-1
-11
48879
1024
7
0
0
0"##, 0);
}

#[test]
fn lot18ipq_b() {
    check(r##"set_error_handler(function ($n, $m) { echo "W: $m\n"; return true; }); foreach (["abc", "1X", "1KK", "0x", "0x 0", "0z1", "99999999999999999999", "9223372036854775807K", "1.5M", "-", "0b-0", "1\x01K", "0x0x1", "08", "1 2 k"] as $q) { var_dump(ini_parse_quantity($q)); }"##, r##"W: Invalid quantity "abc": no valid leading digits, interpreting as "0" for backwards compatibility
int(0)
W: Invalid quantity "1X": unknown multiplier "X", interpreting as "1" for backwards compatibility
int(1)
W: Invalid quantity "1KK", interpreting as "1K" for backwards compatibility
int(1024)
W: Invalid quantity "0x": no digits after base prefix, interpreting as "0" for backwards compatibility
int(0)
W: Invalid quantity "0x 0": no digits after base prefix, interpreting as "0" for backwards compatibility
int(0)
W: Invalid prefix "0z", interpreting as "0" for backwards compatibility
int(0)
W: Invalid quantity "99999999999999999999": value is out of range, using overflow result for backwards compatibility
int(-1)
W: Invalid quantity "9223372036854775807K": value is out of range, using overflow result for backwards compatibility
int(-1024)
W: Invalid quantity "1.5M", interpreting as "1M" for backwards compatibility
int(1048576)
W: Invalid quantity "-": no valid leading digits, interpreting as "0" for backwards compatibility
int(0)
W: Invalid quantity "0b-0": no digits after base prefix, interpreting as "0" for backwards compatibility
int(0)
W: Invalid quantity "1\x01K", interpreting as "1K" for backwards compatibility
int(1024)
W: Invalid quantity "0x0x1": no digits after base prefix, interpreting as "0" for backwards compatibility
int(0)
W: Invalid quantity "08": unknown multiplier "8", interpreting as "0" for backwards compatibility
int(0)
W: Invalid quantity "1 2 k", interpreting as "1 k" for backwards compatibility
int(1024)"##, 0);
}
