//! S-195 p.86 — a named argument collected by a variadic keeps its name in a trace, and the closure made by the
//! `f(...)` syntax over a magic receiver reflects its one variadic parameter.
//! Expected output = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

#[test]
fn p86_trace_pack_names() {
    let script = r##"function f(...$a){ var_dump((new Exception)->getTrace()[0]["args"]); echo (new Exception)->getTraceAsString(), "\n"; } f(1, bar: "x"); f(bar: "x", baz: [1]); f(1,2);"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"array(2) {
  [0]=>
  int(1)
  ["bar"]=>
  string(1) "x"
}
#0 Command line code(1): f(1, bar: 'x')
#1 {main}
array(2) {
  ["bar"]=>
  string(1) "x"
  ["baz"]=>
  array(1) {
    [0]=>
    int(1)
  }
}
#0 Command line code(1): f(bar: 'x', baz: Array)
#1 {main}
array(2) {
  [0]=>
  int(1)
  [1]=>
  int(2)
}
#0 Command line code(1): f(1, 2)
#1 {main}"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p86_backtrace_names() {
    let script = r##"function f($p, ...$a){ debug_print_backtrace(); var_dump(debug_backtrace()[0]["args"]); } f(1, bar: "x"); f(p: 2, q: 3);"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#0 Command line code(1): f(1, bar: 'x')
array(2) {
  [0]=>
  int(1)
  ["bar"]=>
  string(1) "x"
}
#0 Command line code(1): f(2, q: 3)
array(2) {
  [0]=>
  int(2)
  ["q"]=>
  int(3)
}"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p86_invoke_names() {
    let script = r##"class C { function __invoke(...$args) { echo (new Exception)->getTraceAsString(), "\n"; } function m(...$r) { throw new Exception("e"); } } $c = new C; $c(bar: "bar"); $c(1, k: 2); try { $c->m(z: 9.5, o: $c, n: null, b: true, s: str_repeat("a", 30)); } catch (Exception $e) { echo $e->getTraceAsString(), "\n"; var_dump(array_keys($e->getTrace()[0]["args"])); }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#0 Command line code(1): C->__invoke(bar: 'bar')
#1 {main}
#0 Command line code(1): C->__invoke(1, k: 2)
#1 {main}
#0 Command line code(1): C->m(z: 9.5, o: Object(C), n: NULL, b: true, s: 'aaaaaaaaaaaaaaa...')
#1 {main}
array(5) {
  [0]=>
  string(1) "z"
  [1]=>
  string(1) "o"
  [2]=>
  string(1) "n"
  [3]=>
  string(1) "b"
  [4]=>
  string(1) "s"
}"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p86_uncaught_names() {
    let script = r##"function g(...$a) { throw new Exception("x"); } try { g(a: 1, b: "two"); } catch (Exception $e) { echo $e->getTraceAsString(), "\n"; var_dump($e->getTrace()[0]["args"]); } try { g(1, c: [2]); } catch (Exception $e) { echo $e->getTraceAsString(), "\n"; }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#0 Command line code(1): g(a: 1, b: 'two')
#1 {main}
array(2) {
  ["a"]=>
  int(1)
  ["b"]=>
  string(3) "two"
}
#0 Command line code(1): g(1, c: Array)
#1 {main}"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p86_spread_names() {
    let script = r##"function h(int ...$n) { echo (new Exception)->getTraceAsString(), "\n"; var_dump(func_get_args()); } h(...["x" => 1, "y" => 2]); h(...[1, 2], z: 3); $f = "h"; $f(4, w: 5); (function (...$r) { debug_print_backtrace(); })(1, a: 2);"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#0 Command line code(1): h(x: 1, y: 2)
#1 {main}
array(0) {
}
#0 Command line code(1): h(1, 2, z: 3)
#1 {main}
array(2) {
  [0]=>
  int(1)
  [1]=>
  int(2)
}
#0 Command line code(1): h(4, w: 5)
#1 {main}
array(1) {
  [0]=>
  int(4)
}
#0 Command line code(1): {closure:Command line code:1}(1, a: 2)"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p86_trampoline_params() {
    let script = r##"class T { public function __call($n, $a) { var_dump($n, $a); } public static function __callStatic($n, $a) { var_dump($n, $a); } } $r = new ReflectionFunction(T::fail(...)); $p = $r->getParameters()[0]; var_dump(count($r->getParameters()), $p->isVariadic(), $p->getType()->getName(), $p->getPosition(), $p->isOptional(), $p->allowsNull(), $p->isPassedByReference(), $p->isDefaultValueAvailable(), $r->getNumberOfParameters(), $r->getNumberOfRequiredParameters(), $r->getName(), $r->isVariadic(), $p->name, (string)$p);"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"int(1)
bool(true)
string(5) "mixed"
int(0)
bool(true)
bool(true)
bool(false)
bool(false)
int(1)
int(0)
string(4) "fail"
bool(true)
string(9) "arguments"
string(47) "Parameter #0 [ <optional> mixed ...$arguments ]""##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p86_trampoline_instance() {
    let script = r##"class T { public function __call($n, $a) { var_dump($n, $a); } } $t = new T; $r = new ReflectionFunction($t->x(...)); var_dump($r->getNumberOfParameters(), $r->isVariadic(), $r->getParameters()[0]->name); $r2 = new ReflectionFunction(Closure::fromCallable([$t, "zz"])); var_dump(count($r2->getParameters()), $r2->getNumberOfParameters(), $r2->isVariadic()); $t->x(...)(1, k: 2);"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"int(1)
bool(true)
string(9) "arguments"
int(0)
int(0)
bool(false)
string(1) "x"
array(2) {
  [0]=>
  int(1)
  ["k"]=>
  int(2)
}"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}
