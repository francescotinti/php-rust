//! S-195, cure 69 — the wrong count of arguments to an internal function is an ArgumentCountError (Zend's
//! zend_wrong_parameters_count_error), not a plain Error. Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn c69_arity_class_0() {
    check(r##"try { gettype(); echo "#0 none\n"; } catch (ArgumentCountError $e) { echo "#0 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { is_int(); echo "#1 none\n"; } catch (ArgumentCountError $e) { echo "#1 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { chr(); echo "#2 none\n"; } catch (ArgumentCountError $e) { echo "#2 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { ord(); echo "#3 none\n"; } catch (ArgumentCountError $e) { echo "#3 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { abs(); echo "#4 none\n"; } catch (ArgumentCountError $e) { echo "#4 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { strlen(); echo "#5 none\n"; } catch (ArgumentCountError $e) { echo "#5 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { strval(); echo "#6 none\n"; } catch (ArgumentCountError $e) { echo "#6 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { strtolower(); echo "#7 none\n"; } catch (ArgumentCountError $e) { echo "#7 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { ucfirst(); echo "#8 none\n"; } catch (ArgumentCountError $e) { echo "#8 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { is_array(); echo "#9 none\n"; } catch (ArgumentCountError $e) { echo "#9 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { ctype_digit(); echo "#10 none\n"; } catch (ArgumentCountError $e) { echo "#10 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { base64_encode(); echo "#11 none\n"; } catch (ArgumentCountError $e) { echo "#11 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { serialize(); echo "#12 none\n"; } catch (ArgumentCountError $e) { echo "#12 ", get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"#0 ArgumentCountError: gettype() expects exactly 1 argument, 0 given
#1 ArgumentCountError: is_int() expects exactly 1 argument, 0 given
#2 ArgumentCountError: chr() expects exactly 1 argument, 0 given
#3 ArgumentCountError: ord() expects exactly 1 argument, 0 given
#4 ArgumentCountError: abs() expects exactly 1 argument, 0 given
#5 ArgumentCountError: strlen() expects exactly 1 argument, 0 given
#6 ArgumentCountError: strval() expects exactly 1 argument, 0 given
#7 ArgumentCountError: strtolower() expects exactly 1 argument, 0 given
#8 ArgumentCountError: ucfirst() expects exactly 1 argument, 0 given
#9 ArgumentCountError: is_array() expects exactly 1 argument, 0 given
#10 ArgumentCountError: ctype_digit() expects exactly 1 argument, 0 given
#11 ArgumentCountError: base64_encode() expects exactly 1 argument, 0 given
#12 ArgumentCountError: serialize() expects exactly 1 argument, 0 given"##, 0);
}

#[test]
fn c69_arity_class_1() {
    check(r##"try { gettype(); echo "#13 none\n"; } catch (Throwable $e) { echo "#13 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { is_int(); echo "#14 none\n"; } catch (Throwable $e) { echo "#14 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { chr(); echo "#15 none\n"; } catch (Throwable $e) { echo "#15 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { ord(); echo "#16 none\n"; } catch (Throwable $e) { echo "#16 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { abs(); echo "#17 none\n"; } catch (Throwable $e) { echo "#17 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { strlen(); echo "#18 none\n"; } catch (Throwable $e) { echo "#18 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { strval(); echo "#19 none\n"; } catch (Throwable $e) { echo "#19 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { strtolower(); echo "#20 none\n"; } catch (Throwable $e) { echo "#20 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { ucfirst(); echo "#21 none\n"; } catch (Throwable $e) { echo "#21 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { is_array(); echo "#22 none\n"; } catch (Throwable $e) { echo "#22 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { ctype_digit(); echo "#23 none\n"; } catch (Throwable $e) { echo "#23 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { base64_encode(); echo "#24 none\n"; } catch (Throwable $e) { echo "#24 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { serialize(); echo "#25 none\n"; } catch (Throwable $e) { echo "#25 ", get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"#13 ArgumentCountError: gettype() expects exactly 1 argument, 0 given
#14 ArgumentCountError: is_int() expects exactly 1 argument, 0 given
#15 ArgumentCountError: chr() expects exactly 1 argument, 0 given
#16 ArgumentCountError: ord() expects exactly 1 argument, 0 given
#17 ArgumentCountError: abs() expects exactly 1 argument, 0 given
#18 ArgumentCountError: strlen() expects exactly 1 argument, 0 given
#19 ArgumentCountError: strval() expects exactly 1 argument, 0 given
#20 ArgumentCountError: strtolower() expects exactly 1 argument, 0 given
#21 ArgumentCountError: ucfirst() expects exactly 1 argument, 0 given
#22 ArgumentCountError: is_array() expects exactly 1 argument, 0 given
#23 ArgumentCountError: ctype_digit() expects exactly 1 argument, 0 given
#24 ArgumentCountError: base64_encode() expects exactly 1 argument, 0 given
#25 ArgumentCountError: serialize() expects exactly 1 argument, 0 given"##, 0);
}

#[test]
fn c69_arity_class_2() {
    check(r##"try { array_search(); echo "#26 none\n"; } catch (ArgumentCountError $e) { echo "#26 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { in_array(1); echo "#27 none\n"; } catch (ArgumentCountError $e) { echo "#27 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { strpos("a"); echo "#28 none\n"; } catch (ArgumentCountError $e) { echo "#28 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { substr("a"); echo "#29 none\n"; } catch (ArgumentCountError $e) { echo "#29 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { explode(","); echo "#30 none\n"; } catch (ArgumentCountError $e) { echo "#30 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { str_replace(); echo "#31 none\n"; } catch (ArgumentCountError $e) { echo "#31 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { str_repeat("a"); echo "#32 none\n"; } catch (ArgumentCountError $e) { echo "#32 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { array_key_exists(1); echo "#33 none\n"; } catch (ArgumentCountError $e) { echo "#33 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { array_keys(); echo "#34 none\n"; } catch (ArgumentCountError $e) { echo "#34 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { count(); echo "#35 none\n"; } catch (ArgumentCountError $e) { echo "#35 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { implode(); echo "#36 none\n"; } catch (ArgumentCountError $e) { echo "#36 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { trim(); echo "#37 none\n"; } catch (ArgumentCountError $e) { echo "#37 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { var_dump(); echo "#38 none\n"; } catch (ArgumentCountError $e) { echo "#38 ", get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"#26 ArgumentCountError: array_search() expects at least 2 arguments, 0 given
#27 ArgumentCountError: in_array() expects at least 2 arguments, 1 given
#28 ArgumentCountError: strpos() expects at least 2 arguments, 1 given
#29 ArgumentCountError: substr() expects at least 2 arguments, 1 given
#30 ArgumentCountError: explode() expects at least 2 arguments, 1 given
#31 ArgumentCountError: str_replace() expects at least 3 arguments, 0 given
#32 ArgumentCountError: str_repeat() expects exactly 2 arguments, 1 given
#33 ArgumentCountError: array_key_exists() expects exactly 2 arguments, 1 given
#34 ArgumentCountError: array_keys() expects at least 1 argument, 0 given
#35 ArgumentCountError: count() expects at least 1 argument, 0 given
#36 ArgumentCountError: implode() expects at least 1 argument, 0 given
#37 ArgumentCountError: trim() expects at least 1 argument, 0 given
#38 ArgumentCountError: var_dump() expects at least 1 argument, 0 given"##, 0);
}

#[test]
fn c69_arity_class_3() {
    check(r##"try { array_search(); echo "#39 none\n"; } catch (Throwable $e) { echo "#39 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { in_array(1); echo "#40 none\n"; } catch (Throwable $e) { echo "#40 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { strpos("a"); echo "#41 none\n"; } catch (Throwable $e) { echo "#41 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { substr("a"); echo "#42 none\n"; } catch (Throwable $e) { echo "#42 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { explode(","); echo "#43 none\n"; } catch (Throwable $e) { echo "#43 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { str_replace(); echo "#44 none\n"; } catch (Throwable $e) { echo "#44 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { str_repeat("a"); echo "#45 none\n"; } catch (Throwable $e) { echo "#45 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { array_key_exists(1); echo "#46 none\n"; } catch (Throwable $e) { echo "#46 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { array_keys(); echo "#47 none\n"; } catch (Throwable $e) { echo "#47 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { count(); echo "#48 none\n"; } catch (Throwable $e) { echo "#48 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { implode(); echo "#49 none\n"; } catch (Throwable $e) { echo "#49 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { trim(); echo "#50 none\n"; } catch (Throwable $e) { echo "#50 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { var_dump(); echo "#51 none\n"; } catch (Throwable $e) { echo "#51 ", get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"#39 ArgumentCountError: array_search() expects at least 2 arguments, 0 given
#40 ArgumentCountError: in_array() expects at least 2 arguments, 1 given
#41 ArgumentCountError: strpos() expects at least 2 arguments, 1 given
#42 ArgumentCountError: substr() expects at least 2 arguments, 1 given
#43 ArgumentCountError: explode() expects at least 2 arguments, 1 given
#44 ArgumentCountError: str_replace() expects at least 3 arguments, 0 given
#45 ArgumentCountError: str_repeat() expects exactly 2 arguments, 1 given
#46 ArgumentCountError: array_key_exists() expects exactly 2 arguments, 1 given
#47 ArgumentCountError: array_keys() expects at least 1 argument, 0 given
#48 ArgumentCountError: count() expects at least 1 argument, 0 given
#49 ArgumentCountError: implode() expects at least 1 argument, 0 given
#50 ArgumentCountError: trim() expects at least 1 argument, 0 given
#51 ArgumentCountError: var_dump() expects at least 1 argument, 0 given"##, 0);
}

#[test]
fn c69_arity_class_4() {
    check(r##"try { define(); echo "#52 none\n"; } catch (ArgumentCountError $e) { echo "#52 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { constant(); echo "#53 none\n"; } catch (ArgumentCountError $e) { echo "#53 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { shell_exec(); echo "#54 none\n"; } catch (ArgumentCountError $e) { echo "#54 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { json_last_error(1); echo "#55 none\n"; } catch (ArgumentCountError $e) { echo "#55 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { json_last_error_msg(1); echo "#56 none\n"; } catch (ArgumentCountError $e) { echo "#56 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { date(); echo "#57 none\n"; } catch (ArgumentCountError $e) { echo "#57 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { strtotime(); echo "#58 none\n"; } catch (ArgumentCountError $e) { echo "#58 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { mb_strlen(); echo "#59 none\n"; } catch (ArgumentCountError $e) { echo "#59 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { mb_substr("a"); echo "#60 none\n"; } catch (ArgumentCountError $e) { echo "#60 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { pack(); echo "#61 none\n"; } catch (ArgumentCountError $e) { echo "#61 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { number_format(); echo "#62 none\n"; } catch (ArgumentCountError $e) { echo "#62 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { http_build_query(); echo "#63 none\n"; } catch (ArgumentCountError $e) { echo "#63 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { array_rand(); echo "#64 none\n"; } catch (ArgumentCountError $e) { echo "#64 ", get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"#52 ArgumentCountError: define() expects at least 2 arguments, 0 given
#53 ArgumentCountError: constant() expects exactly 1 argument, 0 given
#54 ArgumentCountError: shell_exec() expects exactly 1 argument, 0 given
#55 ArgumentCountError: json_last_error() expects exactly 0 arguments, 1 given
#56 ArgumentCountError: json_last_error_msg() expects exactly 0 arguments, 1 given
#57 ArgumentCountError: date() expects at least 1 argument, 0 given
#58 ArgumentCountError: strtotime() expects at least 1 argument, 0 given
#59 ArgumentCountError: mb_strlen() expects at least 1 argument, 0 given
#60 ArgumentCountError: mb_substr() expects at least 2 arguments, 1 given
#61 ArgumentCountError: pack() expects at least 1 argument, 0 given
#62 ArgumentCountError: number_format() expects at least 1 argument, 0 given
#63 ArgumentCountError: http_build_query() expects at least 1 argument, 0 given
#64 ArgumentCountError: array_rand() expects at least 1 argument, 0 given"##, 0);
}

#[test]
fn c69_arity_class_5() {
    check(r##"try { define(); echo "#65 none\n"; } catch (Throwable $e) { echo "#65 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { constant(); echo "#66 none\n"; } catch (Throwable $e) { echo "#66 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { shell_exec(); echo "#67 none\n"; } catch (Throwable $e) { echo "#67 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { json_last_error(1); echo "#68 none\n"; } catch (Throwable $e) { echo "#68 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { json_last_error_msg(1); echo "#69 none\n"; } catch (Throwable $e) { echo "#69 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { date(); echo "#70 none\n"; } catch (Throwable $e) { echo "#70 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { strtotime(); echo "#71 none\n"; } catch (Throwable $e) { echo "#71 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { mb_strlen(); echo "#72 none\n"; } catch (Throwable $e) { echo "#72 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { mb_substr("a"); echo "#73 none\n"; } catch (Throwable $e) { echo "#73 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { pack(); echo "#74 none\n"; } catch (Throwable $e) { echo "#74 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { number_format(); echo "#75 none\n"; } catch (Throwable $e) { echo "#75 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { http_build_query(); echo "#76 none\n"; } catch (Throwable $e) { echo "#76 ", get_class($e), ": ", $e->getMessage(), "\n"; }
try { array_rand(); echo "#77 none\n"; } catch (Throwable $e) { echo "#77 ", get_class($e), ": ", $e->getMessage(), "\n"; }"##, r##"#65 ArgumentCountError: define() expects at least 2 arguments, 0 given
#66 ArgumentCountError: constant() expects exactly 1 argument, 0 given
#67 ArgumentCountError: shell_exec() expects exactly 1 argument, 0 given
#68 ArgumentCountError: json_last_error() expects exactly 0 arguments, 1 given
#69 ArgumentCountError: json_last_error_msg() expects exactly 0 arguments, 1 given
#70 ArgumentCountError: date() expects at least 1 argument, 0 given
#71 ArgumentCountError: strtotime() expects at least 1 argument, 0 given
#72 ArgumentCountError: mb_strlen() expects at least 1 argument, 0 given
#73 ArgumentCountError: mb_substr() expects at least 2 arguments, 1 given
#74 ArgumentCountError: pack() expects at least 1 argument, 0 given
#75 ArgumentCountError: number_format() expects at least 1 argument, 0 given
#76 ArgumentCountError: http_build_query() expects at least 1 argument, 0 given
#77 ArgumentCountError: array_rand() expects at least 1 argument, 0 given"##, 0);
}

#[test]
fn c69_arity_class_6() {
    check(r##"function f() { return chr(); } f();"##, r##"
Fatal error: Uncaught ArgumentCountError: chr() expects exactly 1 argument, 0 given in Command line code:1
Stack trace:
#0 Command line code(1): chr()
#1 Command line code(1): f()
#2 {main}
  thrown in Command line code on line 1"##, 255);
}
