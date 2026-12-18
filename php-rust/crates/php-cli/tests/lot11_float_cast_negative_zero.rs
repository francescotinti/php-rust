//! S-195, lot 11: `(float)"-0"` is -0.0, as strtod reads it.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn fc_a() {
    check(r##"$s="-0"; var_dump(+(float)"-0"); var_dump(+(float)$s); $f=(float)"-0"; var_dump($f, +$f); var_dump(+(float)"-0.0"); var_dump(+(int)"-0", -(float)"0", +(float)"-1", (float)" -0", (float)"-0x", (float)"-", (float)"-a", (float)"0", (float)"-0e5"); var_dump((float)"-.0", (float)"-.", (float)"-.5", (float)"\n-0", (float)"- 0");"##, r##"float(-0)
float(-0)
float(-0)
float(-0)
float(-0)
int(0)
float(-0)
float(-1)
float(-0)
float(-0)
float(0)
float(0)
float(0)
float(-0)
float(-0)
float(0)
float(-0.5)
float(-0)
float(0)"##, 0);
}
