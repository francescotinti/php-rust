//! S-195, cure 70 — a `callable` parameter of an internal function is validated where its arguments are parsed
//! (Zend's Z_PARAM_FUNC): TypeError "must be a valid callback, <reason>" before the builtin does anything.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn c70_callable_zpp_0() {
    check(r##"$a = [2, 1]; try { $r = usort($a, "nofn"); echo "#0 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#0 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map("nofunc", [1]); echo "#1 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#1 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_filter([1], "nofn"); echo "#2 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#2 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_walk($a, "nofn"); echo "#3 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#3 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = call_user_func("nofn"); echo "#4 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#4 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = call_user_func_array("nofn", []); echo "#5 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#5 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = spl_autoload_register(5); echo "#6 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#6 ", get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"#0 TypeError: usort(): Argument #2 ($callback) must be a valid callback, function "nofn" not found or invalid function name
#1 TypeError: array_map(): Argument #1 ($callback) must be a valid callback or null, function "nofunc" not found or invalid function name
#2 TypeError: array_filter(): Argument #2 ($callback) must be a valid callback or null, function "nofn" not found or invalid function name
#3 TypeError: array_walk(): Argument #2 ($callback) must be a valid callback, function "nofn" not found or invalid function name
#4 TypeError: call_user_func(): Argument #1 ($callback) must be a valid callback, function "nofn" not found or invalid function name
#5 TypeError: call_user_func_array(): Argument #1 ($callback) must be a valid callback, function "nofn" not found or invalid function name
#6 TypeError: spl_autoload_register(): Argument #1 ($callback) must be a valid callback or null, no array or string given"##, 0);
}

#[test]
fn c70_callable_zpp_1() {
    check(r##"$a = [2, 1]; try { $r = array_reduce([1], "nofn"); echo "#7 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#7 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = uasort($a, "nofn"); echo "#8 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#8 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = uksort($a, "nofn"); echo "#9 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#9 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = preg_replace_callback("/a/", "nofn", "a"); echo "#10 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#10 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map([new stdClass, "nomethod"], [1]); echo "#11 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#11 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map("stdClass::nomethod", [1]); echo "#12 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#12 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map(["NoClass", "m"], [1]); echo "#13 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#13 ", get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"#7 TypeError: array_reduce(): Argument #2 ($callback) must be a valid callback, function "nofn" not found or invalid function name
#8 TypeError: uasort(): Argument #2 ($callback) must be a valid callback, function "nofn" not found or invalid function name
#9 TypeError: uksort(): Argument #2 ($callback) must be a valid callback, function "nofn" not found or invalid function name
#10 TypeError: preg_replace_callback(): Argument #2 ($callback) must be a valid callback, function "nofn" not found or invalid function name
#11 TypeError: array_map(): Argument #1 ($callback) must be a valid callback or null, class stdClass does not have a method "nomethod"
#12 TypeError: array_map(): Argument #1 ($callback) must be a valid callback or null, class stdClass does not have a method "nomethod"
#13 TypeError: array_map(): Argument #1 ($callback) must be a valid callback or null, class "NoClass" not found"##, 0);
}

#[test]
fn c70_callable_zpp_2() {
    check(r##"$a = [2, 1]; try { $r = array_map(5, [1]); echo "#14 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#14 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = usort($a, [1, 2, 3]); echo "#15 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#15 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = register_shutdown_function("nofn"); echo "#16 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#16 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = set_error_handler("nofn"); echo "#17 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#17 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = set_exception_handler("nofn"); echo "#18 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#18 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = is_callable("nofn"); echo "#19 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#19 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map(null, [1]); echo "#20 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#20 ", get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"#14 TypeError: array_map(): Argument #1 ($callback) must be a valid callback or null, no array or string given
#15 TypeError: usort(): Argument #2 ($callback) must be a valid callback, array callback must have exactly two members
#16 TypeError: register_shutdown_function(): Argument #1 ($callback) must be a valid callback, function "nofn" not found or invalid function name
#17 TypeError: set_error_handler(): Argument #1 ($callback) must be a valid callback or null, function "nofn" not found or invalid function name
#18 TypeError: set_exception_handler(): Argument #1 ($callback) must be a valid callback or null, function "nofn" not found or invalid function name
#19 none false
#20 none [1]"##, 0);
}

#[test]
fn c70_callable_zpp_3() {
    check(r##"$a = [2, 1]; try { $r = header_register_callback("nofn"); echo "#21 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#21 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = register_tick_function("nofn"); echo "#22 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#22 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_walk_recursive($a, "nofn"); echo "#23 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#23 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = forward_static_call("nofn"); echo "#24 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#24 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = func_overload_x(); echo "#25 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#25 ", get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"#21 TypeError: header_register_callback(): Argument #1 ($callback) must be a valid callback, function "nofn" not found or invalid function name
#22 TypeError: register_tick_function(): Argument #1 ($callback) must be a valid callback, function "nofn" not found or invalid function name
#23 TypeError: array_walk_recursive(): Argument #2 ($callback) must be a valid callback, function "nofn" not found or invalid function name
#24 TypeError: forward_static_call(): Argument #1 ($callback) must be a valid callback, function "nofn" not found or invalid function name
#25 Error: Call to undefined function func_overload_x()"##, 0);
}

#[test]
fn c70_callable_zpp_4() {
    check(r##"abstract class Ab { abstract function am(); static function sm() {} } class K { private function pv() {} protected static function pt() {} function im() {} static function sm() {} function __invoke() {} } class Mg { function __call($n, $a) { return 1; } static function __callStatic($n, $a) { return 2; } } $a = [2, 1]; try { $r = array_map("K::pv", [1]); echo "#28 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#28 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map(["K", "pt"], [1]); echo "#29 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#29 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map("K::im", [1]); echo "#30 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#30 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map(["K", "im"], [1]); echo "#31 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#31 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map([new K, "pv"], [1]); echo "#32 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#32 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map("self::x", [1]); echo "#33 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#33 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map("parent::x", [1]); echo "#34 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#34 ", get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"#28 TypeError: array_map(): Argument #1 ($callback) must be a valid callback or null, non-static method K::pv() cannot be called statically
#29 TypeError: array_map(): Argument #1 ($callback) must be a valid callback or null, cannot access protected method K::pt()
#30 TypeError: array_map(): Argument #1 ($callback) must be a valid callback or null, non-static method K::im() cannot be called statically
#31 TypeError: array_map(): Argument #1 ($callback) must be a valid callback or null, non-static method K::im() cannot be called statically
#32 TypeError: array_map(): Argument #1 ($callback) must be a valid callback or null, cannot access private method K::pv()
#33 TypeError: array_map(): Argument #1 ($callback) must be a valid callback or null, cannot access "self" when no class scope is active
#34 TypeError: array_map(): Argument #1 ($callback) must be a valid callback or null, cannot access "parent" when no class scope is active"##, 0);
}

#[test]
fn c70_callable_zpp_5() {
    check(r##"abstract class Ab { abstract function am(); static function sm() {} } class K { private function pv() {} protected static function pt() {} function im() {} static function sm() {} function __invoke() {} } class Mg { function __call($n, $a) { return 1; } static function __callStatic($n, $a) { return 2; } } $a = [2, 1]; try { $r = array_map("static::x", [1]); echo "#35 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#35 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map([1, "x"], [1]); echo "#36 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#36 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map(["K", 2], [1]); echo "#37 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#37 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map(["a" => "K", "b" => "sm"], [1]); echo "#38 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#38 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map([], [1]); echo "#39 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#39 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map(new stdClass, [1]); echo "#40 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#40 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map(1.5, [1]); echo "#41 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#41 ", get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"#35 TypeError: array_map(): Argument #1 ($callback) must be a valid callback or null, cannot access "static" when no class scope is active
#36 TypeError: array_map(): Argument #1 ($callback) must be a valid callback or null, first array member is not a valid class name or object
#37 TypeError: array_map(): Argument #1 ($callback) must be a valid callback or null, second array member is not a valid method
#38 TypeError: array_map(): Argument #1 ($callback) must be a valid callback or null, array callback has to contain indices 0 and 1
#39 TypeError: array_map(): Argument #1 ($callback) must be a valid callback or null, array callback must have exactly two members
#40 TypeError: array_map(): Argument #1 ($callback) must be a valid callback or null, no array or string given
#41 TypeError: array_map(): Argument #1 ($callback) must be a valid callback or null, no array or string given"##, 0);
}

#[test]
fn c70_callable_zpp_6() {
    check(r##"abstract class Ab { abstract function am(); static function sm() {} } class K { private function pv() {} protected static function pt() {} function im() {} static function sm() {} function __invoke() {} } class Mg { function __call($n, $a) { return 1; } static function __callStatic($n, $a) { return 2; } } $a = [2, 1]; try { $r = array_map(true, [1]); echo "#42 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#42 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map("", [1]); echo "#43 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#43 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map("K::", [1]); echo "#44 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#44 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map("::sm", [1]); echo "#45 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#45 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map("NoClass::m", [1]); echo "#46 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#46 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map([new Mg, "zz"], [1]); echo "#47 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#47 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map("Mg::zz", [1]); echo "#48 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#48 ", get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"#42 TypeError: array_map(): Argument #1 ($callback) must be a valid callback or null, no array or string given
#43 TypeError: array_map(): Argument #1 ($callback) must be a valid callback or null, function "" not found or invalid function name
#44 TypeError: array_map(): Argument #1 ($callback) must be a valid callback or null, class K does not have a method ""
#45 TypeError: array_map(): Argument #1 ($callback) must be a valid callback or null, invalid function name
#46 TypeError: array_map(): Argument #1 ($callback) must be a valid callback or null, class "NoClass" not found
#47 none [1]
#48 none [2]"##, 0);
}

#[test]
fn c70_callable_zpp_7() {
    check(r##"abstract class Ab { abstract function am(); static function sm() {} } class K { private function pv() {} protected static function pt() {} function im() {} static function sm() {} function __invoke() {} } class Mg { function __call($n, $a) { return 1; } static function __callStatic($n, $a) { return 2; } } $a = [2, 1]; try { $r = array_map(new K, [1]); echo "#49 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#49 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map("K::sm", [1]); echo "#50 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#50 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map("\\strlen", ["ab"]); echo "#51 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#51 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map("STRLEN", ["ab"]); echo "#52 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#52 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = usort($a, null); echo "#53 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#53 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_filter([1], null); echo "#54 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#54 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = call_user_func([new K, "nope"]); echo "#55 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#55 ", get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"#49 none [null]
#50 none [null]
#51 none [2]
#52 none [2]
#53 TypeError: usort(): Argument #2 ($callback) must be a valid callback, no array or string given
#54 none [1]
#55 TypeError: call_user_func(): Argument #1 ($callback) must be a valid callback, class K does not have a method "nope""##, 0);
}

#[test]
fn c70_callable_zpp_8() {
    check(r##"abstract class Ab { abstract function am(); static function sm() {} } class K { private function pv() {} protected static function pt() {} function im() {} static function sm() {} function __invoke() {} } class Mg { function __call($n, $a) { return 1; } static function __callStatic($n, $a) { return 2; } } $a = [2, 1]; try { $r = array_map("K::sm::x", [1]); echo "#56 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#56 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map(fn($x) => $x, [1]); echo "#57 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#57 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map("is_int", [1]); echo "#58 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#58 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map("count", [[1]]); echo "#59 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#59 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map("exit", []); echo "#60 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#60 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map("isset", [1]); echo "#61 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#61 ", get_class($e), ": ", $e->getMessage(), "\n"; }
$a = [2, 1]; try { $r = array_map("echo", [1]); echo "#62 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#62 ", get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"#56 TypeError: array_map(): Argument #1 ($callback) must be a valid callback or null, class "K::sm" not found
#57 none [1]
#58 none [true]
#59 none [1]
#60 none []
#61 TypeError: array_map(): Argument #1 ($callback) must be a valid callback or null, function "isset" not found or invalid function name
#62 TypeError: array_map(): Argument #1 ($callback) must be a valid callback or null, function "echo" not found or invalid function name"##, 0);
}

#[test]
fn c70_callable_zpp_9() {
    check(r##"abstract class Ab { abstract function am(); static function sm() {} } class K { private function pv() {} protected static function pt() {} function im() {} static function sm() {} function __invoke() {} } class Mg { function __call($n, $a) { return 1; } static function __callStatic($n, $a) { return 2; } } $a = [2, 1]; try { $r = array_map("array_map", []); echo "#63 none ", json_encode($r), "\n"; } catch (Throwable $e) { echo "#63 ", get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"#63 none []"##, 0);
}

#[test]
fn c70_callable_zpp_10() {
    check(r##"function f() { usort($GLOBALS["a"], "nofn"); } $a = [2, 1]; f();"##, r##"
Fatal error: Uncaught TypeError: usort(): Argument #2 ($callback) must be a valid callback, function "nofn" not found or invalid function name in Command line code:1
Stack trace:
#0 Command line code(1): usort(Array, 'nofn')
#1 Command line code(1): f()
#2 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn c70_callable_zpp_11() {
    check(r##"function g($x) { return array_map("nofn", $x); } try { g([1]); } catch (TypeError $e) { echo $e->getLine(), "\n", $e->getTraceAsString(); }"##, r##"1
#0 Command line code(1): array_map('nofn', Array)
#1 Command line code(1): g(Array)
#2 {main}"##, 0);
}

#[test]
fn c70_callable_zpp_12() {
    check(r##"spl_autoload_register(function ($c) { echo "load $c\n"; }); try { array_map("Lazy::m", [1]); } catch (TypeError $e) { echo $e->getMessage(); }"##, r##"load Lazy
array_map(): Argument #1 ($callback) must be a valid callback or null, class "Lazy" not found"##, 0);
}

#[test]
fn c70_callable_zpp_13() {
    check(r##"enum Z: int { case A = 1; } var_dump(is_callable(["Z", "from"]), is_callable("Z::tryFrom"), is_callable(["Z", "cases"]), is_callable([Z::A, "from"]));"##, r##"bool(true)
bool(true)
bool(true)
bool(true)"##, 0);
}

#[test]
fn c70_callable_zpp_14() {
    check(r##"enum Z: int { case A = 1; } echo json_encode(array_map(["Z", "from"], [1])), json_encode(array_map("Z::tryFrom", [1, 9])), json_encode(call_user_func("Z::cases")), json_encode(call_user_func_array([Z::class, "from"], ["value" => 1]));"##, r##"[1][1,null][1]1"##, 0);
}

#[test]
fn c70_callable_zpp_15() {
    check(r##"enum U { case P; } var_dump(is_callable("U::cases"), is_callable("U::from")); try { array_map("U::from", [1]); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(); }"##, r##"bool(true)
bool(false)
TypeError: array_map(): Argument #1 ($callback) must be a valid callback or null, class U does not have a method "from""##, 0);
}

#[test]
fn c70_callable_zpp_16() {
    check(r##"class A { private function gp() { return "A.gp"; } function run($o) { return array_map([$o, "gp"], [1]); } } class B extends A { private function gp() { return "B.gp"; } } echo json_encode((new A)->run(new B)), json_encode(call_user_func_array([new A, "run"], [new B]));"##, r##"["A.gp"]["A.gp"]"##, 0);
}

#[test]
fn c70_callable_zpp_17() {
    check(r##"class G { function __call($n, $a) { return "Gcall:$n"; } } class P extends G { function a() { return @array_map("P::nope", [1]); } static function s() { try { return array_map("P::nope", [1]); } catch (TypeError $e) { return $e->getMessage(); } } } echo json_encode((new P)->a()), json_encode(P::s());"##, r##"["Gcall:nope"]"array_map(): Argument #1 ($callback) must be a valid callback or null, class P does not have a method \"nope\"""##, 0);
}
