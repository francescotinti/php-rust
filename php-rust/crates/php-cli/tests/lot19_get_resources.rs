//! S-195, lot 19: get_resources() lists the live resources by id, closed ones as Unknown while held
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn lot19grs_a() {
    check(r##"$f = fopen('php://memory', 'r'); $g = fopen('php://memory', 'r'); $n = count(get_resources()); fclose($g); var_dump(count(get_resources()) - $n); var_dump(array_map('get_resource_type', array_slice(get_resources(), -2, 2, true))); unset($g); var_dump(count(get_resources()) - $n); $c = stream_context_create(); var_dump(count(get_resources()) - $n, count(get_resources('Unknown')), count(get_resources('process'))); var_dump(get_resources(null) === get_resources()); try { get_resources('nope'); } catch (ValueError $e) { echo $e->getMessage(), "\n"; } fclose(fopen("php://temp","w+")); $count = count(get_resources()); fclose(fopen("php://temp","w+")); var_dump(count(get_resources()) == $count); foreach (get_resources('stream') as $k => $r) { var_dump((int) $r === $k, get_resource_type($r)); }"##, r##"int(0)
array(2) {
  [5]=>
  string(6) "stream"
  [6]=>
  string(7) "Unknown"
}
int(-1)
int(0)
int(0)
int(0)
bool(true)
get_resources(): Argument #1 ($type) must be a valid resource type
bool(true)
bool(true)
string(6) "stream"
bool(true)
string(6) "stream"
bool(true)
string(6) "stream"
bool(true)
string(6) "stream""##, 0);
}
