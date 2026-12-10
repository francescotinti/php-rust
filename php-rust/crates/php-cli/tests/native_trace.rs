//! S-195 p.96 — internal functions in a trace: a host builtin, a `Generator` or `Fiber` method that is running shows
//! as a frame with its arguments, and what it called has `[internal function]` for a call site.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn p96_native_trace_0() {
    check(r##"$f = new Fiber(function () { throw new Exception("x"); }); try { $f->start(); } catch (Exception $e) { echo $e->getTraceAsString(), "\n"; }"##, r##"#0 [internal function]: {closure:Command line code:1}()
#1 Command line code(1): Fiber->start()
#2 {main}"##, 0);
}

#[test]
fn p96_native_trace_1() {
    check(r##"function inner() { Fiber::suspend(1); throw new Exception("x"); } $f = new Fiber(function ($a) { inner(); }); $f->start(5); try { $f->resume(7); } catch (Exception $e) { echo $e->getTraceAsString(), "\n"; }"##, r##"#0 Command line code(1): inner()
#1 [internal function]: {closure:Command line code:1}(5)
#2 Command line code(1): Fiber->resume(7)
#3 {main}"##, 0);
}

#[test]
fn p96_native_trace_2() {
    check(r##"$f = new Fiber(function () { debug_print_backtrace(); var_dump(count(debug_backtrace())); }); function go($f) { $f->start(); } go($f);"##, r##"#0 [internal function]: {closure:Command line code:1}()
#1 Command line code(1): Fiber->start()
#2 Command line code(1): go(Object(Fiber))
int(3)"##, 0);
}

#[test]
fn p96_native_trace_3() {
    check(r##"array_map(function ($x) { debug_print_backtrace(); }, [1]);"##, r##"#0 [internal function]: {closure:Command line code:1}(1)
#1 Command line code(1): array_map(Object(Closure), Array)"##, 0);
}

#[test]
fn p96_native_trace_4() {
    check(r##"function f() { array_map(function ($x) { echo (new Exception)->getTraceAsString(), "\n"; }, [1]); } f();"##, r##"#0 [internal function]: {closure:f():1}(1)
#1 Command line code(1): array_map(Object(Closure), Array)
#2 Command line code(1): f()
#3 {main}"##, 0);
}

#[test]
fn p96_native_trace_5() {
    check(r##"function gen() { debug_print_backtrace(); yield 1; } foreach (gen() as $v) {} $g = gen(); $g->current();"##, r##"#0 Command line code(1): gen()
#0 [internal function]: gen()
#1 Command line code(1): Generator->current()"##, 0);
}

#[test]
fn p96_native_trace_6() {
    check(r##"try { strlen([]); } catch (TypeError $e) { echo $e->getTraceAsString(), "\n"; }"##, r##"#0 {main}"##, 0);
}

#[test]
fn p96_native_trace_7() {
    check(r##"try { call_user_func(function () { throw new Exception("x"); }); } catch (Exception $e) { echo $e->getTraceAsString(), "\n"; }"##, r##"#0 Command line code(1): {closure:Command line code:1}()
#1 {main}"##, 0);
}

#[test]
fn p96_native_trace_8() {
    check(r##"class A { function m() { throw new Exception("x"); } } try { call_user_func_array([new A, "m"], []); } catch (Exception $e) { echo $e->getTraceAsString(), "\n"; }"##, r##"#0 Command line code(1): A->m()
#1 {main}"##, 0);
}

#[test]
fn p96_native_trace_9() {
    check(r##"try { new DateTime("garbage"); } catch (Exception $e) { echo $e->getTraceAsString(), "\n"; }"##, r##"#0 Command line code(1): DateTime->__construct('garbage')
#1 {main}"##, 0);
}

#[test]
fn p96_native_trace_10() {
    check(r##"try { (new ReflectionClass("Nope")); } catch (Exception $e) { echo $e->getTraceAsString(), "\n"; }"##, r##"#0 Command line code(1): ReflectionClass->__construct('Nope')
#1 {main}"##, 0);
}

#[test]
fn p96_native_trace_11() {
    check(r##"spl_autoload_register(function ($c) { debug_print_backtrace(); }); class_exists("Zzz");"##, r##"#0 [internal function]: {closure:Command line code:1}('Zzz')
#1 Command line code(1): class_exists('Zzz')"##, 0);
}

#[test]
fn p96_native_trace_12() {
    check(r##"function cmp($a, $b) { echo (new Exception)->getTraceAsString(), "\n"; return 0; } $a = [2, 1]; usort($a, "cmp");"##, r##"#0 [internal function]: cmp(2, 1)
#1 Command line code(1): usort(Array, 'cmp')
#2 {main}"##, 0);
}

#[test]
fn p96_native_trace_13() {
    check(r##"function f() { return array_map(fn($x) => debug_backtrace(), [1]); } $t = f()[0]; echo count($t), " ", $t[0]["function"], " ", isset($t[0]["file"]) ? "file" : "nofile", " ", $t[1]["function"], " ", $t[1]["line"], " ", count($t[1]["args"]), " ", $t[2]["function"], "\n";"##, r##"3 {closure:f():1} nofile array_map 1 2 f"##, 0);
}

#[test]
fn p96_native_trace_14() {
    check(r##"echo json_encode(array_map(fn($x) => count(debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 2)), [1])), "\n";"##, r##"[2]"##, 0);
}

#[test]
fn p96_native_trace_15() {
    check(r##"try { array_map(function ($x) { throw new Exception("e"); }, [1, 2]); } catch (Exception $e) { echo $e->getTraceAsString(), "\n"; } echo (new Exception)->getTraceAsString(), "\n";"##, r##"#0 [internal function]: {closure:Command line code:1}(1)
#1 Command line code(1): array_map(Object(Closure), Array)
#2 {main}
#0 {main}"##, 0);
}

#[test]
fn p96_native_trace_16() {
    check(r##"$f = new Fiber(function () { array_map(function ($x) { Fiber::suspend(); echo (new Exception)->getTraceAsString(), "\n"; }, [1]); }); $f->start(); echo (new Exception)->getTraceAsString(), "\n"; $f->resume();"##, r##"#0 {main}
#0 [internal function]: {closure:{closure:Command line code:1}:1}(1)
#1 Command line code(1): array_map(Object(Closure), Array)
#2 [internal function]: {closure:Command line code:1}()
#3 Command line code(1): Fiber->resume()
#4 {main}"##, 0);
}

#[test]
fn p96_native_trace_17() {
    check(r##"echo implode(",", array_map("strtoupper", ["a"])), call_user_func(function () { return (new Exception)->getTraceAsString(); }), "\n";"##, r##"A#0 Command line code(1): {closure:Command line code:1}()
#1 {main}"##, 0);
}

#[test]
fn p96_native_trace_18() {
    check(r##"function g() { yield 1; echo (new Exception)->getTraceAsString(), "\n"; yield 2; } foreach (g() as $v) {} $g = g(); $g->current(); $g->next(); iterator_to_array(g());"##, r##"#0 Command line code(1): g()
#1 {main}
#0 [internal function]: g()
#1 Command line code(1): Generator->next()
#2 {main}
#0 [internal function]: g()
#1 Command line code(1): iterator_to_array(Object(Generator))
#2 {main}"##, 0);
}

#[test]
fn p96_json_closure() {
    check(r##"function g(){yield 1;} var_dump(json_encode(g()), json_encode([g(), function(){}, fn() => 1]), json_last_error_msg(), json_encode(function(){}, JSON_PRETTY_PRINT));"##, r##"string(2) "{}"
string(10) "[{},{},{}]"
string(8) "No error"
string(2) "{}""##, 0);
}
