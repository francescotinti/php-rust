//! S-195, cure 73 — more arguments than an internal function takes are an ArgumentCountError raised on entry, in the
//! words of Zend (`expects exactly|at most N argument(s), M given`).
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn c73_arity_many_0() {
    check(r##"$a = [2, 1]; $s = "1"; try { $r = @strlen("a", 1); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @trim("a", "b", "c"); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @usort($a, "strcmp", 3); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @array_filter([1], null, 0, 9); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"ArgumentCountError: strlen() expects exactly 1 argument, 2 given
ArgumentCountError: trim() expects at most 2 arguments, 3 given
ArgumentCountError: usort() expects exactly 2 arguments, 3 given
ArgumentCountError: array_filter() expects at most 3 arguments, 4 given"##, 0);
}

#[test]
fn c73_arity_many_1() {
    check(r##"$a = [2, 1]; $s = "1"; try { $r = @set_error_handler(null, 1, 2); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @count([1], 0, 3); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @in_array(1, [1], true, 4); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @str_replace("a", "b", "c", $n, 5); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"ArgumentCountError: set_error_handler() expects at most 2 arguments, 3 given
ArgumentCountError: count() expects at most 2 arguments, 3 given
ArgumentCountError: in_array() expects at most 3 arguments, 4 given
ArgumentCountError: str_replace() expects at most 4 arguments, 5 given"##, 0);
}

#[test]
fn c73_arity_many_2() {
    check(r##"$a = [2, 1]; $s = "1"; try { $r = @time(1); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @array_keys([1], 1, true, 4); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @implode(",", [1], 3); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @strpos("a", "b", 0, 1); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"ArgumentCountError: time() expects exactly 0 arguments, 1 given
ArgumentCountError: array_keys() expects at most 3 arguments, 4 given
ArgumentCountError: implode() expects at most 2 arguments, 3 given
ArgumentCountError: strpos() expects at most 3 arguments, 4 given"##, 0);
}

#[test]
fn c73_arity_many_3() {
    check(r##"$a = [2, 1]; $s = "1"; try { $r = @is_int(1, 2); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @gettype(1, 2); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @json_encode(1, 0, 512, 4); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @function_exists("a", "b"); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"ArgumentCountError: is_int() expects exactly 1 argument, 2 given
ArgumentCountError: gettype() expects exactly 1 argument, 2 given
ArgumentCountError: json_encode() expects at most 3 arguments, 4 given
ArgumentCountError: function_exists() expects exactly 1 argument, 2 given"##, 0);
}

#[test]
fn c73_arity_many_4() {
    check(r##"$a = [2, 1]; $s = "1"; try { $r = @define("QQ", 1, false, 4); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @abs(1, 2); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @intval(1, 10, 3); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @array_walk($a, "strlen", 1, 2); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"ArgumentCountError: define() expects at most 3 arguments, 4 given
ArgumentCountError: abs() expects exactly 1 argument, 2 given
ArgumentCountError: intval() expects at most 2 arguments, 3 given
ArgumentCountError: array_walk() expects at most 3 arguments, 4 given"##, 0);
}

#[test]
fn c73_arity_many_5() {
    check(r##"$a = [2, 1]; $s = "1"; try { $r = @php_sapi_name(1); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @ucfirst("a", "b"); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @strtolower("A", 1); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @array_pop($a, 1); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"ArgumentCountError: php_sapi_name() expects exactly 0 arguments, 1 given
ArgumentCountError: ucfirst() expects exactly 1 argument, 2 given
ArgumentCountError: strtolower() expects exactly 1 argument, 2 given
ArgumentCountError: array_pop() expects exactly 1 argument, 2 given"##, 0);
}

#[test]
fn c73_arity_many_6() {
    check(r##"$a = [2, 1]; $s = "1"; try { $r = @sort($a, 0, 1); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @array_merge([1], [2], [3]); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @max(1, 2, 3, 4); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @sprintf("%d", 1, 2, 3); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"ArgumentCountError: sort() expects at most 2 arguments, 3 given
none
none
none"##, 0);
}

#[test]
fn c73_arity_many_7() {
    check(r##"$a = [2, 1]; $s = "1"; try { $r = @var_dump(); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @microtime(true, 1); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @is_callable("a", false, $n, 4); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @preg_match("/a/", "a", $m, 0, 0, 9); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"ArgumentCountError: var_dump() expects at least 1 argument, 0 given
ArgumentCountError: microtime() expects at most 1 argument, 2 given
ArgumentCountError: is_callable() expects at most 3 arguments, 4 given
ArgumentCountError: preg_match() expects at most 5 arguments, 6 given"##, 0);
}

#[test]
fn c73_arity_many_8() {
    check(r##"$a = [2, 1]; $s = "1"; try { $r = @explode(",", "a", 1, 2); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @date("Y", 1, 2); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @array_slice([1], 0, 1, false, 5); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @call_user_func_array("strlen", ["a"], 3); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"ArgumentCountError: explode() expects at most 3 arguments, 4 given
ArgumentCountError: date() expects at most 2 arguments, 3 given
ArgumentCountError: array_slice() expects at most 4 arguments, 5 given
ArgumentCountError: call_user_func_array() expects exactly 2 arguments, 3 given"##, 0);
}

#[test]
fn c73_arity_many_9() {
    check(r##"$a = [2, 1]; $s = "1"; try { $r = @strrev("a", "b"); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @ord("a", 1); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @chr(65, 1); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @htmlspecialchars("a", 0, "UTF-8", true, 5); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"ArgumentCountError: strrev() expects exactly 1 argument, 2 given
ArgumentCountError: ord() expects exactly 1 argument, 2 given
ArgumentCountError: chr() expects exactly 1 argument, 2 given
ArgumentCountError: htmlspecialchars() expects at most 4 arguments, 5 given"##, 0);
}

#[test]
fn c73_arity_many_10() {
    check(r##"$a = [2, 1]; $s = "1"; try { $r = @array_push($a, 1, 2, 3); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @array_unshift($a, 1, 2); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @shuffle($a, 1); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @rsort($a, 0, 1); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"none
none
ArgumentCountError: shuffle() expects exactly 1 argument, 2 given
ArgumentCountError: rsort() expects at most 2 arguments, 3 given"##, 0);
}

#[test]
fn c73_arity_many_11() {
    check(r##"$a = [2, 1]; $s = "1"; try { $r = @ksort($a, 0, 9); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @array_shift($a, 1); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @array_splice($a, 0, 1, [], 5); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @reset($a, 1); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"ArgumentCountError: ksort() expects at most 2 arguments, 3 given
ArgumentCountError: array_shift() expects exactly 1 argument, 2 given
ArgumentCountError: array_splice() expects at most 4 arguments, 5 given
ArgumentCountError: reset() expects exactly 1 argument, 2 given"##, 0);
}

#[test]
fn c73_arity_many_12() {
    check(r##"$a = [2, 1]; $s = "1"; try { $r = @next($a, 1); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @current($a, 1); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @key($a, 1); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @each($a); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"ArgumentCountError: next() expects exactly 1 argument, 2 given
ArgumentCountError: current() expects exactly 1 argument, 2 given
ArgumentCountError: key() expects exactly 1 argument, 2 given
Error: Call to undefined function each()"##, 0);
}

#[test]
fn c73_arity_many_13() {
    check(r##"$a = [2, 1]; $s = "1"; try { $r = @settype($s, "int", 3); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @array_walk_recursive($a, "strlen", 1, 2); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @uasort($a, "strcmp", 1); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @str_replace("a", "b", "c", $n); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"ArgumentCountError: settype() expects exactly 2 arguments, 3 given
ArgumentCountError: array_walk_recursive() expects at most 3 arguments, 4 given
ArgumentCountError: uasort() expects exactly 2 arguments, 3 given
none"##, 0);
}

#[test]
fn c73_arity_many_14() {
    check(r##"$a = [2, 1]; $s = "1"; try { $r = @preg_match_all("/a/", "a", $m, 0, 0, 1); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @compact("a", "b", "c"); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @extract($a, 0, "p", 1); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @func_get_args(1); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"ArgumentCountError: preg_match_all() expects at most 5 arguments, 6 given
none
ArgumentCountError: extract() expects at most 3 arguments, 4 given
ArgumentCountError: func_get_args() expects exactly 0 arguments, 1 given"##, 0);
}

#[test]
fn c73_arity_many_15() {
    check(r##"$a = [2, 1]; $s = "1"; try { $r = @assert(true, "m", 3); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @var_dump(1, 2, 3) ?? 1; echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @min(1, 2, 3); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @array_multisort($a, 4, 0, $a); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"ArgumentCountError: assert() expects at most 2 arguments, 3 given
int(1)
int(2)
int(3)
none
none
none"##, 0);
}

#[test]
fn c73_arity_many_16() {
    check(r##"$a = [2, 1]; $s = "1"; try { $r = @isset($a); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @printf("%d %d", 1, 2, 3); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @unserialize("i:1;", [], 3); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @strtr("a", "b", "c", "d"); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"none
1 2none
ArgumentCountError: unserialize() expects at most 2 arguments, 3 given
ArgumentCountError: strtr() expects exactly 3 arguments, 4 given"##, 0);
}

#[test]
fn c73_arity_many_17() {
    check(r##"$a = [2, 1]; $s = "1"; try { $r = @number_format(1.5, 2, ".", ",", 9); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @mb_strlen("a", "UTF-8", 1); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @array_key_exists(1, [1], 2); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @call_user_func("strlen", "a", 2); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"ArgumentCountError: number_format() expects at most 4 arguments, 5 given
ArgumentCountError: mb_strlen() expects at most 2 arguments, 3 given
ArgumentCountError: array_key_exists() expects exactly 2 arguments, 3 given
ArgumentCountError: strlen() expects exactly 1 argument, 2 given"##, 0);
}

#[test]
fn c73_arity_many_18() {
    check(r##"$a = [2, 1]; $s = "1"; try { $r = @array_map("strlen", ["a"], ["b"]); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @define("QQ2", 1, false); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @error_reporting(1, 2); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @ob_start(null, 0, 0, 1); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"ArgumentCountError: strlen() expects exactly 1 argument, 2 given
none
ArgumentCountError: error_reporting() expects at most 1 argument, 2 given
ArgumentCountError: ob_start() expects at most 3 arguments, 4 given"##, 0);
}

#[test]
fn c73_arity_many_19() {
    check(r##"$a = [2, 1]; $s = "1"; try { $r = @spl_autoload_register(null, true, false, 1); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } try { $r = @method_exists("A", "b", "c"); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"ArgumentCountError: spl_autoload_register() expects at most 3 arguments, 4 given
ArgumentCountError: method_exists() expects exactly 2 arguments, 3 given"##, 0);
}
