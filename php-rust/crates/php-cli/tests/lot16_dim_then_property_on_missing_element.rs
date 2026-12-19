//! S-195, lot 16: $a[k]->p = v on a missing element leaves NULL and refuses the property
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn nel_a() {
    check(r##"try { $a[1]->foo = 1; } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; } var_dump($a); $c = []; try { $c["k"]->foo = 1; } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; } var_dump($c); $o = new stdClass; try { $o->p[1]->foo = 1; } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; } var_dump($o); try { $w[1][2]->a = 1; } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; } var_dump($w);"##, r##"Error: Attempt to assign property "foo" on null
array(1) {
  [1]=>
  NULL
}
Error: Attempt to assign property "foo" on null
array(1) {
  ["k"]=>
  NULL
}
Error: Attempt to assign property "foo" on null
object(stdClass)#1 (1) {
  ["p"]=>
  array(1) {
    [1]=>
    NULL
  }
}
Error: Attempt to assign property "a" on null
array(1) {
  [1]=>
  array(1) {
    [2]=>
    NULL
  }
}"##, 0);
}

#[test]
fn nel_b() {
    check(r##"try { $d[]->foo = 1; } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; } var_dump($d); try { $z[]->a[] = 1; } catch (Error $e) { echo get_class($e),": ",$e->getMessage(),"\n"; } var_dump($z); $ok = [new stdClass]; $ok[0]->a = 1; $ok[1][2] = 3; var_dump($ok);"##, r##"Error: Attempt to assign property "foo" on null
array(1) {
  [0]=>
  NULL
}
Error: Attempt to modify property "a" on null
array(1) {
  [0]=>
  NULL
}
array(2) {
  [0]=>
  object(stdClass)#1 (1) {
    ["a"]=>
    int(1)
  }
  [1]=>
  array(1) {
    [2]=>
    int(3)
  }
}"##, 0);
}
