//! S-195, lot 9: an object compared with a number raises a Notice (a cast keeps the Warning).
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn lot9cmp_cmp_a() {
    check(r##"class Bar {} $b = new Bar; var_dump($b == 1, 1 == $b, $b != 1, $b < 2, $b <=> 1);"##, r##"Notice: Object of class Bar could not be converted to int in Command line code on line 1

Notice: Object of class Bar could not be converted to int in Command line code on line 1

Notice: Object of class Bar could not be converted to int in Command line code on line 1

Notice: Object of class Bar could not be converted to int in Command line code on line 1

Notice: Object of class Bar could not be converted to int in Command line code on line 1
bool(true)
bool(true)
bool(false)
bool(true)
int(0)"##, 0);
}

#[test]
fn lot9cmp_cmp_b() {
    check(r##"class Bar {} $b = new Bar; var_dump($b == 1.5, $b > 1.0, $b == "1", $b == [1], $b === "x"); var_dump((int)$b, intval($b), (float)$b);"##, r##"Notice: Object of class Bar could not be converted to float in Command line code on line 1

Notice: Object of class Bar could not be converted to float in Command line code on line 1
bool(false)
bool(false)
bool(false)
bool(false)
bool(false)

Warning: Object of class Bar could not be converted to int in Command line code on line 1

Warning: Object of class Bar could not be converted to int in Command line code on line 1

Warning: Object of class Bar could not be converted to float in Command line code on line 1
int(1)
int(1)
float(1)"##, 0);
}
