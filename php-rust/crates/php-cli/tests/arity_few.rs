//! S-195, cure 82 — fewer arguments than a builtin requires are refused on entry, in the words of Zend ("exactly" when it
//! has no optional parameter, else "at least").
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn c82_arity_few_0() {
    check(r##"try { json_encode(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { usort(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { intval(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { round(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { ini_get(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { strlen(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { str_replace("a"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { str_replace("a", "b"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_map(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_map("strlen"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { in_array(1); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { substr("a"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n";"##, r##"ArgumentCountError: json_encode() expects at least 1 argument, 0 given
ArgumentCountError: usort() expects exactly 2 arguments, 0 given
ArgumentCountError: intval() expects at least 1 argument, 0 given
ArgumentCountError: round() expects at least 1 argument, 0 given
ArgumentCountError: ini_get() expects exactly 1 argument, 0 given
ArgumentCountError: strlen() expects exactly 1 argument, 0 given
ArgumentCountError: str_replace() expects at least 3 arguments, 1 given
ArgumentCountError: str_replace() expects at least 3 arguments, 2 given
ArgumentCountError: array_map() expects at least 2 arguments, 0 given
ArgumentCountError: array_map() expects at least 2 arguments, 1 given
ArgumentCountError: in_array() expects at least 2 arguments, 1 given
ArgumentCountError: substr() expects at least 2 arguments, 1 given"##, 0);
}

#[test]
fn c82_arity_few_1() {
    check(r##"try { implode(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { explode(","); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { count(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { sort(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { preg_match("/a/"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_key_exists(1); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { sprintf(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { printf(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { max(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { min(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { var_dump(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_merge(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n";"##, r##"ArgumentCountError: implode() expects at least 1 argument, 0 given
ArgumentCountError: explode() expects at least 2 arguments, 1 given
ArgumentCountError: count() expects at least 1 argument, 0 given
ArgumentCountError: sort() expects at least 1 argument, 0 given
ArgumentCountError: preg_match() expects at least 2 arguments, 1 given
ArgumentCountError: array_key_exists() expects exactly 2 arguments, 1 given
ArgumentCountError: sprintf() expects at least 1 argument, 0 given
ArgumentCountError: printf() expects at least 1 argument, 0 given
ArgumentCountError: max() expects at least 1 argument, 0 given
ArgumentCountError: min() expects at least 1 argument, 0 given
ArgumentCountError: var_dump() expects at least 1 argument, 0 given
no error"##, 0);
}

#[test]
fn c82_arity_few_2() {
    check(r##"try { compact(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { define("A"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { is_int(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { strpos("a"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { trim(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_push(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_push($a); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { str_repeat("a"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_filter(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { call_user_func(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { func_get_arg(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { range(1); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n";"##, r##"ArgumentCountError: compact() expects at least 1 argument, 0 given
ArgumentCountError: define() expects at least 2 arguments, 1 given
ArgumentCountError: is_int() expects exactly 1 argument, 0 given
ArgumentCountError: strpos() expects at least 2 arguments, 1 given
ArgumentCountError: trim() expects at least 1 argument, 0 given
ArgumentCountError: array_push() expects at least 1 argument, 0 given
TypeError: array_push(): Argument #1 ($array) must be of type array, null given
ArgumentCountError: str_repeat() expects exactly 2 arguments, 1 given
ArgumentCountError: array_filter() expects at least 1 argument, 0 given
ArgumentCountError: call_user_func() expects at least 1 argument, 0 given
ArgumentCountError: func_get_arg() expects exactly 1 argument, 0 given
ArgumentCountError: range() expects at least 2 arguments, 1 given"##, 0);
}

#[test]
fn c82_arity_few_3() {
    check(r##"try { date(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { mb_strlen(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_keys(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { isset_x(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { fopen("a"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { file_get_contents(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_slice([1]); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { abs(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { pow(1); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { number_format(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { htmlspecialchars(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { unserialize(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n";"##, r##"ArgumentCountError: date() expects at least 1 argument, 0 given
ArgumentCountError: mb_strlen() expects at least 1 argument, 0 given
ArgumentCountError: array_keys() expects at least 1 argument, 0 given
Error: Call to undefined function isset_x()
ArgumentCountError: fopen() expects at least 2 arguments, 1 given
ArgumentCountError: file_get_contents() expects at least 1 argument, 0 given
ArgumentCountError: array_slice() expects at least 2 arguments, 1 given
ArgumentCountError: abs() expects exactly 1 argument, 0 given
ArgumentCountError: pow() expects exactly 2 arguments, 1 given
ArgumentCountError: number_format() expects at least 1 argument, 0 given
ArgumentCountError: htmlspecialchars() expects at least 1 argument, 0 given
ArgumentCountError: unserialize() expects at least 1 argument, 0 given"##, 0);
}

#[test]
fn c82_arity_few_4() {
    check(r##"try { serialize(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_combine([1]); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { str_pad("a"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { ucfirst(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { method_exists(1); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { class_exists(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { get_class(1, 2); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_walk($a); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { usleep(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { spl_object_id(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { iterator_to_array(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_search(1); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n";"##, r##"ArgumentCountError: serialize() expects exactly 1 argument, 0 given
ArgumentCountError: array_combine() expects exactly 2 arguments, 1 given
ArgumentCountError: str_pad() expects at least 2 arguments, 1 given
ArgumentCountError: ucfirst() expects exactly 1 argument, 0 given
ArgumentCountError: method_exists() expects exactly 2 arguments, 1 given
ArgumentCountError: class_exists() expects at least 1 argument, 0 given
ArgumentCountError: get_class() expects at most 1 argument, 2 given
ArgumentCountError: array_walk() expects at least 2 arguments, 1 given
ArgumentCountError: usleep() expects exactly 1 argument, 0 given
ArgumentCountError: spl_object_id() expects exactly 1 argument, 0 given
ArgumentCountError: iterator_to_array() expects at least 1 argument, 0 given
ArgumentCountError: array_search() expects at least 2 arguments, 1 given"##, 0);
}

#[test]
fn c82_arity_few_5() {
    check(r##"try { rsort(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_pop(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_shift(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { shuffle(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { end(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { reset(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_splice(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_unshift(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { uasort(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { ksort(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_walk(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { next(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n";"##, r##"ArgumentCountError: rsort() expects at least 1 argument, 0 given
ArgumentCountError: array_pop() expects exactly 1 argument, 0 given
ArgumentCountError: array_shift() expects exactly 1 argument, 0 given
ArgumentCountError: shuffle() expects exactly 1 argument, 0 given
ArgumentCountError: end() expects exactly 1 argument, 0 given
ArgumentCountError: reset() expects exactly 1 argument, 0 given
ArgumentCountError: array_splice() expects at least 2 arguments, 0 given
ArgumentCountError: array_unshift() expects at least 1 argument, 0 given
ArgumentCountError: uasort() expects exactly 2 arguments, 0 given
ArgumentCountError: ksort() expects at least 1 argument, 0 given
ArgumentCountError: array_walk() expects at least 2 arguments, 0 given
ArgumentCountError: next() expects exactly 1 argument, 0 given"##, 0);
}

#[test]
fn c82_arity_few_6() {
    check(r##"try { key(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { current(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { settype(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { preg_match(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { str_replace(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { extract(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { natsort(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { time(1); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { phpversion(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { time(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { microtime(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { rand(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n";"##, r##"ArgumentCountError: key() expects exactly 1 argument, 0 given
ArgumentCountError: current() expects exactly 1 argument, 0 given
ArgumentCountError: settype() expects exactly 2 arguments, 0 given
ArgumentCountError: preg_match() expects at least 2 arguments, 0 given
ArgumentCountError: str_replace() expects at least 3 arguments, 0 given
ArgumentCountError: extract() expects at least 1 argument, 0 given
ArgumentCountError: natsort() expects exactly 1 argument, 0 given
ArgumentCountError: time() expects exactly 0 arguments, 1 given
no error
no error
no error
no error"##, 0);
}

#[test]
fn c82_arity_few_7() {
    check(r##"try { uniqid(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { getcwd(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { gc_collect_cycles(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { ob_get_clean(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { pi(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { php_sapi_name(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { error_get_last(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { mt_rand(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { memory_get_usage(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { get_called_class(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { debug_backtrace(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n";"##, r##"no error
no error
no error
no error
no error
no error
no error
no error
no error
no error
Error: get_called_class() must be called from within a class
no error"##, 0);
}

#[test]
fn c82_arity_few_8() {
    check(r##"try { sys_get_temp_dir(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { date_default_timezone_get(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { each_x(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { mb_internal_encoding(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { spl_autoload_functions(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { get_declared_classes() === []; echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { hrtime(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { random_int(1); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { ob_start(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { ob_end_clean(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { error_reporting(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { ini_get_all() === []; echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n";"##, r##"no error
no error
Error: Call to undefined function each_x()
no error
no error
no error
no error
ArgumentCountError: random_int() expects exactly 2 arguments, 1 given
no error
no error
no error"##, 0);
}

#[test]
fn c82_arity_few_9() {
    check(r##"try { getenv() === []; echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { headers_sent(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { connection_status(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { gettype(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { is_null(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_key_last(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { ctype_digit(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { checkdate(1, 2); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { mktime(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { strtotime(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { gmdate(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { localtime() === []; echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n";"##, r##"no error
no error
no error
ArgumentCountError: gettype() expects exactly 1 argument, 0 given
ArgumentCountError: is_null() expects exactly 1 argument, 0 given
ArgumentCountError: array_key_last() expects exactly 1 argument, 0 given
ArgumentCountError: ctype_digit() expects exactly 1 argument, 0 given
ArgumentCountError: checkdate() expects exactly 3 arguments, 2 given
ArgumentCountError: mktime() expects at least 1 argument, 0 given
ArgumentCountError: strtotime() expects at least 1 argument, 0 given
ArgumentCountError: gmdate() expects at least 1 argument, 0 given
no error"##, 0);
}

#[test]
fn c82_arity_few_10() {
    check(r##"try { umask(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { session_id(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { flush(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { gc_enable(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { restore_error_handler(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { get_defined_vars(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { func_num_args(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { getmypid() > 0; echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { php_uname() === ""; echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { zend_version() === ""; echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { ob_get_level(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { get_include_path(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n";"##, r##"no error
no error
no error
no error
no error
no error
Error: func_num_args() must be called from a function context
no error
no error
no error
no error
no error"##, 0);
}

#[test]
fn c82_arity_few_11() {
    check(r##"try { date("Y") > 0; echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { max(1); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { min([]); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_merge_recursive(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_intersect(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_diff(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { str_contains("a"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { printf("a"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { var_export(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { print_r(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { serialize(1, 2); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { is_callable(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n";"##, r##"no error
TypeError: max(): Argument #1 ($value) must be of type array, int given
ValueError: min(): Argument #1 ($value) must contain at least one element
no error
ArgumentCountError: array_intersect() expects at least 1 argument, 0 given
ArgumentCountError: array_diff() expects at least 1 argument, 0 given
ArgumentCountError: str_contains() expects exactly 2 arguments, 1 given
ano error
ArgumentCountError: var_export() expects at least 1 argument, 0 given
ArgumentCountError: print_r() expects at least 1 argument, 0 given
ArgumentCountError: serialize() expects exactly 1 argument, 2 given
ArgumentCountError: is_callable() expects at least 1 argument, 0 given"##, 0);
}

#[test]
fn c82_arity_few_12() {
    check(r##"try { iterator_count(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { fclose(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { fwrite(STDOUT); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { file_put_contents("x"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_fill(1, 2); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_fill_keys([1]); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { str_split(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_chunk([1]); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_column([1]); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_flip(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { ucwords(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { nl2br(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n";"##, r##"ArgumentCountError: iterator_count() expects exactly 1 argument, 0 given
ArgumentCountError: fclose() expects exactly 1 argument, 0 given
ArgumentCountError: fwrite() expects at least 2 arguments, 1 given
ArgumentCountError: file_put_contents() expects at least 2 arguments, 1 given
ArgumentCountError: array_fill() expects exactly 3 arguments, 2 given
ArgumentCountError: array_fill_keys() expects exactly 2 arguments, 1 given
ArgumentCountError: str_split() expects at least 1 argument, 0 given
ArgumentCountError: array_chunk() expects at least 2 arguments, 1 given
ArgumentCountError: array_column() expects at least 2 arguments, 1 given
ArgumentCountError: array_flip() expects exactly 1 argument, 0 given
ArgumentCountError: ucwords() expects at least 1 argument, 0 given
ArgumentCountError: nl2br() expects at least 1 argument, 0 given"##, 0);
}

#[test]
fn c82_arity_few_13() {
    check(r##"try { bin2hex(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { md5(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { crc32(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { base64_encode(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { urlencode(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { http_build_query(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { parse_url(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { basename(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { dirname(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { pathinfo(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { realpath(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { is_file(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n";"##, r##"ArgumentCountError: bin2hex() expects exactly 1 argument, 0 given
ArgumentCountError: md5() expects at least 1 argument, 0 given
ArgumentCountError: crc32() expects exactly 1 argument, 0 given
ArgumentCountError: base64_encode() expects exactly 1 argument, 0 given
ArgumentCountError: urlencode() expects exactly 1 argument, 0 given
ArgumentCountError: http_build_query() expects at least 1 argument, 0 given
ArgumentCountError: parse_url() expects at least 1 argument, 0 given
ArgumentCountError: basename() expects at least 1 argument, 0 given
ArgumentCountError: dirname() expects at least 1 argument, 0 given
ArgumentCountError: pathinfo() expects at least 1 argument, 0 given
ArgumentCountError: realpath() expects exactly 1 argument, 0 given
ArgumentCountError: is_file() expects exactly 1 argument, 0 given"##, 0);
}

#[test]
fn c82_arity_few_14() {
    check(r##"try { mb_substr("a"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { mb_strtoupper(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { iconv("a", "b"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { preg_split("/a/"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { preg_quote(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { preg_replace("/a/", "b"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_reduce([1]); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_sum(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_product(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_unique(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_reverse(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { array_values(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n";"##, r##"ArgumentCountError: mb_substr() expects at least 2 arguments, 1 given
ArgumentCountError: mb_strtoupper() expects at least 1 argument, 0 given
ArgumentCountError: iconv() expects exactly 3 arguments, 2 given
ArgumentCountError: preg_split() expects at least 2 arguments, 1 given
ArgumentCountError: preg_quote() expects at least 1 argument, 0 given
ArgumentCountError: preg_replace() expects at least 3 arguments, 2 given
ArgumentCountError: array_reduce() expects at least 2 arguments, 1 given
ArgumentCountError: array_sum() expects exactly 1 argument, 0 given
ArgumentCountError: array_product() expects exactly 1 argument, 0 given
ArgumentCountError: array_unique() expects at least 1 argument, 0 given
ArgumentCountError: array_reverse() expects at least 1 argument, 0 given
ArgumentCountError: array_values() expects exactly 1 argument, 0 given"##, 0);
}

#[test]
fn c82_arity_few_15() {
    check(r##"try { array_pad([1], 2); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { floor(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { ceil(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { sqrt(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { fmod(1); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { intdiv(1); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { is_numeric(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { floatval(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { strval(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { boolval(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { settype($a); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { constant(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n";"##, r##"ArgumentCountError: array_pad() expects exactly 3 arguments, 2 given
ArgumentCountError: floor() expects exactly 1 argument, 0 given
ArgumentCountError: ceil() expects exactly 1 argument, 0 given
ArgumentCountError: sqrt() expects exactly 1 argument, 0 given
ArgumentCountError: fmod() expects exactly 2 arguments, 1 given
ArgumentCountError: intdiv() expects exactly 2 arguments, 1 given
ArgumentCountError: is_numeric() expects exactly 1 argument, 0 given
ArgumentCountError: floatval() expects exactly 1 argument, 0 given
ArgumentCountError: strval() expects exactly 1 argument, 0 given
ArgumentCountError: boolval() expects exactly 1 argument, 0 given
ArgumentCountError: settype() expects exactly 2 arguments, 1 given
ArgumentCountError: constant() expects exactly 1 argument, 0 given"##, 0);
}

#[test]
fn c82_arity_few_16() {
    check(r##"try { defined(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { function_exists(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { property_exists(1); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { get_object_vars(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { get_parent_class(1, 2); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { is_a(1); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { is_subclass_of(1); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { spl_object_hash(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { iterator_apply(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { call_user_func_array("strlen"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { func_get_arg(0, 1); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { usleep(1, 2); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n";"##, r##"ArgumentCountError: defined() expects exactly 1 argument, 0 given
ArgumentCountError: function_exists() expects exactly 1 argument, 0 given
ArgumentCountError: property_exists() expects exactly 2 arguments, 1 given
ArgumentCountError: get_object_vars() expects exactly 1 argument, 0 given
ArgumentCountError: get_parent_class() expects at most 1 argument, 2 given
ArgumentCountError: is_a() expects at least 2 arguments, 1 given
ArgumentCountError: is_subclass_of() expects at least 2 arguments, 1 given
ArgumentCountError: spl_object_hash() expects exactly 1 argument, 0 given
ArgumentCountError: iterator_apply() expects at least 2 arguments, 0 given
ArgumentCountError: call_user_func_array() expects exactly 2 arguments, 1 given
ArgumentCountError: func_get_arg() expects exactly 1 argument, 2 given
ArgumentCountError: usleep() expects exactly 1 argument, 2 given"##, 0);
}

#[test]
fn c82_arity_few_17() {
    check(r##"try { sleep(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { set_error_handler(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { set_exception_handler(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { register_shutdown_function(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { spl_autoload_register(1, 2, 3, 4); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { trigger_error(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { error_log(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { assert(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { version_compare("1"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { password_hash("a"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { random_bytes(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { str_word_count(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n";"##, r##"ArgumentCountError: sleep() expects exactly 1 argument, 0 given
ArgumentCountError: set_error_handler() expects at least 1 argument, 0 given
ArgumentCountError: set_exception_handler() expects exactly 1 argument, 0 given
ArgumentCountError: register_shutdown_function() expects at least 1 argument, 0 given
ArgumentCountError: spl_autoload_register() expects at most 3 arguments, 4 given
ArgumentCountError: trigger_error() expects at least 1 argument, 0 given
ArgumentCountError: error_log() expects at least 1 argument, 0 given
ArgumentCountError: assert() expects at least 1 argument, 0 given
ArgumentCountError: version_compare() expects at least 2 arguments, 1 given
ArgumentCountError: password_hash() expects at least 2 arguments, 1 given
ArgumentCountError: random_bytes() expects exactly 1 argument, 0 given
ArgumentCountError: str_word_count() expects at least 1 argument, 0 given"##, 0);
}

#[test]
fn c82_arity_few_18() {
    check(r##"try { levenshtein("a"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { similar_text("a"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { number_format(1, 2, 3, 4, 5); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { vsprintf("a"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { substr_count("a"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { ltrim(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { strrev(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { lcfirst(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { wordwrap(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { chunk_split(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { addslashes(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { strip_tags(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n";"##, r##"ArgumentCountError: levenshtein() expects at least 2 arguments, 1 given
ArgumentCountError: similar_text() expects at least 2 arguments, 1 given
ArgumentCountError: number_format() expects at most 4 arguments, 5 given
ArgumentCountError: vsprintf() expects exactly 2 arguments, 1 given
ArgumentCountError: substr_count() expects at least 2 arguments, 1 given
ArgumentCountError: ltrim() expects at least 1 argument, 0 given
ArgumentCountError: strrev() expects exactly 1 argument, 0 given
ArgumentCountError: lcfirst() expects exactly 1 argument, 0 given
ArgumentCountError: wordwrap() expects at least 1 argument, 0 given
ArgumentCountError: chunk_split() expects at least 1 argument, 0 given
ArgumentCountError: addslashes() expects exactly 1 argument, 0 given
ArgumentCountError: strip_tags() expects at least 1 argument, 0 given"##, 0);
}

#[test]
fn c82_arity_few_19() {
    check(r##"try { html_entity_decode(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { json_decode(); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { unserialize(1, 2, 3); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { var_dump(1) === null; echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { gettype(1, 2); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n"; try { strtr("a"); echo "no error"; } catch (Error $e) { echo get_class($e), ": ", $e->getMessage(); } echo "\n";"##, r##"ArgumentCountError: html_entity_decode() expects at least 1 argument, 0 given
ArgumentCountError: json_decode() expects at least 1 argument, 0 given
ArgumentCountError: unserialize() expects at most 2 arguments, 3 given
int(1)
no error
ArgumentCountError: gettype() expects exactly 1 argument, 2 given
ArgumentCountError: strtr() expects exactly 2 arguments, 1 given"##, 0);
}
