//! S-195, lot 12: `__METHOD__` in a trait method is `Trait::method`; `__TRAIT__` and it carry the namespace.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn tm_a() {
    check(r##"trait T { function f(){ var_dump(__METHOD__, __FUNCTION__, __TRAIT__); } static function s(){ return __METHOD__; } function __get($n){ return __METHOD__; } } class M { use T { T::f as private g; } function h(){ $this->g(); } } (new M)->f(); (new M)->h(); var_dump(M::s(), (new M)->zz);"##, r##"string(4) "T::f"
string(1) "f"
string(1) "T"
string(4) "T::f"
string(1) "f"
string(1) "T"
string(4) "T::s"
string(8) "T::__get""##, 0);
}

#[test]
fn tm_b() {
    check(r##"namespace N; trait T { function f(){ return __METHOD__; } } class M { use T; function m(){ return __METHOD__; } } function fn1(){ return __METHOD__; } var_dump((new M)->f(), (new M)->m(), fn1(), __METHOD__); trait U { function t(){ return __TRAIT__; } } class V { use U; } var_dump((new V)->t());"##, r##"string(6) "N\T::f"
string(6) "N\M::m"
string(5) "N\fn1"
string(0) ""
string(3) "N\U""##, 0);
}

#[test]
fn tm_c() {
    check(r##"trait T { function f(){ return [__TRAIT__, __METHOD__]; } } class M { use T; } var_dump((new M)->f(), __TRAIT__);"##, r##"array(2) {
  [0]=>
  string(1) "T"
  [1]=>
  string(4) "T::f"
}
string(0) """##, 0);
}
