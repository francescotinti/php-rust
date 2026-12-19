//! S-195, lot 18: get_included_files() / get_required_files() list the files loaded, in load order
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn lot18gif_a() {
    check(r##"$f = sys_get_temp_dir() . "/phpr_l18_" . getmypid() . ".tmp"; register_shutdown_function(function () use ($f) { @unlink($f); }); file_put_contents($f, "<?php return 1;"); $n = count(get_included_files()); include $f; include_once $f; require $f; $l = get_included_files(); var_dump(count($l) - $n, basename(end($l)) === basename($f), get_required_files() === $l);"##, r##"int(1)
bool(true)
bool(true)"##, 0);
}
