//! S-195, lot 18: get_mangled_object_vars() returns the property table with its mangled keys
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn lot18gmo_a() {
    check(r##"#[AllowDynamicProperties] class A { public $pub = 1; protected $prot = 2; private $priv = 3; } class B extends A { private $priv = 4; } $o = new B; $o->dyn = 5; $o->{"6"} = 6; var_export(get_mangled_object_vars($o)); echo "\n"; var_dump(get_mangled_object_vars(new stdClass));"##, r##"array (
  'pub' => 1,
  '' . "\0" . '*' . "\0" . 'prot' => 2,
  '' . "\0" . 'A' . "\0" . 'priv' => 3,
  '' . "\0" . 'B' . "\0" . 'priv' => 4,
  'dyn' => 5,
  6 => 6,
)
array(0) {
}"##, 0);
}

#[test]
fn lot18gmo_b() {
    check(r##"try { get_mangled_object_vars(5); } catch (TypeError $e) { echo $e->getMessage(), "\n"; }"##, r##"get_mangled_object_vars(): Argument #1 ($object) must be of type object, int given"##, 0);
}
