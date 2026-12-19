//! S-195, lot 16: unset() of an offset of a string or a scalar throws
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn uns_a() {
    check(r##"function t($f){ try { $f(); echo "ok\n"; } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; } } t(function(){ $s = "abc"; unset($s[0]); }); t(function(){ $a = ["k"=>"abc"]; unset($a["k"][0]); }); t(function(){ $o = new stdClass; $o->p = "str"; unset($o->p[1]); }); t(function(){ $s = "abc"; $r = &$s; unset($r[0]); }); t(function(){ $n = null; unset($n[0]); });"##, r##"Error: Cannot unset string offsets
Error: Cannot unset string offsets
Error: Cannot unset string offsets
Error: Cannot unset string offsets
ok"##, 0);
}

#[test]
fn uns_b() {
    check(r##"function t($f){ try { $f(); echo "ok\n"; } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; } } foreach (["lvl1", "1", 1, "1x", [], ""] as $k) { t(function() use ($k) { $s = "test"; unset($s[$k]["b"]); }); t(function() use ($k) { $s = "test"; unset($s[$k]->p); }); t(function() use ($k) { $o = new stdClass; $o->p = "test"; unset($o->p[$k]["b"]); }); }"##, r##"Error: Cannot unset string offsets
Error: Cannot unset string offsets
Error: Cannot unset string offsets
Error: Cannot use string offset as an array
Error: Cannot use string offset as an object
Error: Cannot use string offset as an array
Error: Cannot use string offset as an array
Error: Cannot use string offset as an object
Error: Cannot use string offset as an array
Error: Cannot use string offset as an array
Error: Cannot use string offset as an object
Error: Cannot use string offset as an array
Error: Cannot unset string offsets
Error: Cannot unset string offsets
Error: Cannot unset string offsets
Error: Cannot unset string offsets
Error: Cannot unset string offsets
Error: Cannot unset string offsets"##, 0);
}

#[test]
fn uns_c() {
    check(r##"function t($f){ try { $f(); echo "ok\n"; } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; } } t(function(){ $i = 5; unset($i[0]); }); t(function(){ $b = true; unset($b[0]); }); t(function(){ $d = 1.5; unset($d[0]); }); t(function(){ $a = ["k"=>5]; unset($a["k"][0][1]); }); t(function(){ $o = new stdClass; $o->p = 5; unset($o->p[1]); }); t(function(){ $a = ["k"=>null]; unset($a["k"][0][1]); });"##, r##"Error: Cannot unset offset in a non-array variable
Error: Cannot unset offset in a non-array variable
Error: Cannot unset offset in a non-array variable
Error: Cannot unset offset in a non-array variable
Error: Cannot unset offset in a non-array variable
ok"##, 0);
}
