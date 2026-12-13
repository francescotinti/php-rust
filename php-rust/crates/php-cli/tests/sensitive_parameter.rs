//! S-195, cure 97 — #[SensitiveParameter] masks the argument in every backtrace (SensitiveParameterValue)
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn c97_sensitive_0() {
    check(r##"function g(#[SensitiveParameter] $p, $q) { throw new Exception("e"); } try { g("secret", 2); } catch (Exception $e) { var_dump($e->getTrace()[0]["args"]); echo $e->getTraceAsString(), "\n"; }"##, r##"array(2) {
  [0]=>
  object(SensitiveParameterValue)#2 (0) {
  }
  [1]=>
  int(2)
}
#0 Command line code(1): g(Object(SensitiveParameterValue), 2)
#1 {main}"##, 0);
}

#[test]
fn c97_sensitive_1() {
    check(r##"function h(#[SensitiveParameter] $p) { var_dump(debug_backtrace()[0]["args"]); debug_print_backtrace(); } h("pw");"##, r##"array(1) {
  [0]=>
  object(SensitiveParameterValue)#1 (0) {
  }
}
#0 Command line code(1): h(Object(SensitiveParameterValue))"##, 0);
}

#[test]
fn c97_sensitive_2() {
    check(r##"class U { function login(string $user, #[SensitiveParameter] string $pw) { throw new RuntimeException("bad"); } static function st(#[\SensitiveParameter] $k, $z = 1) { return debug_backtrace(); } }
try { (new U)->login("bob", "hunter2"); } catch (Exception $e) { echo $e->getTraceAsString(), "\n"; var_dump($e->getTrace()[0]["args"][1] instanceof SensitiveParameterValue, $e->getTrace()[0]["args"][1]->getValue(), $e->getTrace()[0]["args"][0]); }
$b = U::st("key"); var_dump($b[0]["args"][0]->getValue(), count($b[0]["args"]));"##, r##"#0 Command line code(2): U->login('bob', Object(SensitiveParameterValue))
#1 {main}
bool(true)
string(7) "hunter2"
string(3) "bob"
string(3) "key"
int(1)"##, 0);
}

#[test]
fn c97_sensitive_3() {
    check(r##"function v(#[SensitiveParameter] ...$all) { return (new Exception)->getTraceAsString(); } echo v(1, "two", [3]), "\n"; function n($a, #[SensitiveParameter] $b = "dflt", $c = 3) { debug_print_backtrace(); return debug_backtrace()[0]["args"]; } var_dump(count(n(1))); var_dump(n(1, c: 5)); $r = n(b: "sec", a: 0, c: 1); var_dump($r[1] instanceof SensitiveParameterValue);"##, r##"#0 Command line code(1): v(Object(SensitiveParameterValue), Object(SensitiveParameterValue), Object(SensitiveParameterValue))
#1 {main}
#0 Command line code(1): n(1)
int(1)
#0 Command line code(1): n(1, Object(SensitiveParameterValue), 5)
array(3) {
  [0]=>
  int(1)
  [1]=>
  object(SensitiveParameterValue)#1 (0) {
  }
  [2]=>
  int(5)
}
#0 Command line code(1): n(0, Object(SensitiveParameterValue), 1)
bool(true)"##, 0);
}

#[test]
fn c97_sensitive_4() {
    check(r##"$f = function (#[SensitiveParameter] $s, $t) { throw new LogicException("x"); }; try { $f("pw", 2); } catch (Exception $e) { echo $e->getTraceAsString(), "\n"; } $g = fn(#[SensitiveParameter] $s) => debug_backtrace()[0]["args"][0]::class; var_dump($g("q"));"##, r##"#0 Command line code(1): {closure:Command line code:1}(Object(SensitiveParameterValue), 2)
#1 {main}
string(23) "SensitiveParameterValue""##, 0);
}

#[test]
fn c97_sensitive_5() {
    check(r##"function inner(#[SensitiveParameter] $a) { throw new Exception("deep"); } function outer($x, #[SensitiveParameter] $y) { inner($x . $y); } try { outer("a", "b"); } catch (Exception $e) { echo $e->getTraceAsString(), "\n"; foreach ($e->getTrace() as $f) { foreach ($f["args"] as $a) { echo is_object($a) ? get_class($a) : $a, " "; } echo "\n"; } }"##, r##"#0 Command line code(1): inner(Object(SensitiveParameterValue))
#1 Command line code(1): outer('a', Object(SensitiveParameterValue))
#2 {main}
SensitiveParameterValue 
a SensitiveParameterValue"##, 0);
}

#[test]
fn c97_sensitive_6() {
    check(r##"function leak(#[SensitiveParameter] $pw) { throw new Exception("uncaught"); } leak("topsecret");"##, r##"
Fatal error: Uncaught Exception: uncaught in Command line code:1
Stack trace:
#0 Command line code(1): leak(Object(SensitiveParameterValue))
#1 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn c97_sensitive_7() {
    check(r##"function w(#[SensitiveParameter] $pw) { return debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS); } var_dump(isset(w("p")[0]["args"])); function plain($a) { return debug_backtrace()[0]["args"]; } var_dump(plain("visible")); function ty(#[SensitiveParameter] int $n) {} try { ty("zz"); } catch (TypeError $e) { echo $e->getMessage(), "\n", $e->getTraceAsString(), "\n"; }"##, r##"bool(false)
array(1) {
  [0]=>
  string(7) "visible"
}
ty(): Argument #1 ($n) must be of type int, string given, called in Command line code on line 1
#0 Command line code(1): ty(Object(SensitiveParameterValue))
#1 {main}"##, 0);
}

#[test]
fn c97_sensitive_8() {
    check(r##"namespace App; use SensitiveParameter; function a(#[SensitiveParameter] $p) { return \debug_backtrace()[0]["args"][0]; } function b(#[\SensitiveParameter] $p) { return \debug_backtrace()[0]["args"][0]; } var_dump(a("x") instanceof \SensitiveParameterValue, b("y") instanceof \SensitiveParameterValue);"##, r##"bool(true)
bool(true)"##, 0);
}

#[test]
fn c97_sensitive_9() {
    check(r##"function e2(#[SensitiveParameter] $p) { trigger_error("boom", E_USER_WARNING); } set_error_handler(function () { echo (new Exception)->getTraceAsString(), "\n"; return true; }); e2("hide");"##, r##"#0 [internal function]: {closure:Command line code:1}(512, 'boom', 'Command line co...', 1)
#1 Command line code(1): trigger_error('boom', 512)
#2 Command line code(1): e2(Object(SensitiveParameterValue))
#3 {main}"##, 0);
}
