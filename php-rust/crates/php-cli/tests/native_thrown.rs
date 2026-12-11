//! S-195 p.96, stage 2 — an internal function that throws of its own is frame #0 of the trace (but for the ones Zend
//! compiles into an opcode), and an engine error raised under a callback keeps the frames it was raised in when it
//! is caught outside the builtin. Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn p96_native_thrown_0() {
    check(r##"function f() { array_map(function ($x) { return 1 % 0; }, [1]); } try { f(); } catch (Error $e) { echo $e->getTraceAsString(), "\n"; }"##, r##"#0 [internal function]: {closure:f():1}(1)
#1 Command line code(1): array_map(Object(Closure), Array)
#2 Command line code(1): f()
#3 {main}"##, 0);
}

#[test]
fn p96_native_thrown_1() {
    check(r##"function f() { array_map(function ($x) { return 1 % 0; }, [1]); } f();"##, r##"Fatal error: Uncaught DivisionByZeroError: Modulo by zero in Command line code:1
Stack trace:
#0 [internal function]: {closure:f():1}(1)
#1 Command line code(1): array_map(Object(Closure), Array)
#2 Command line code(1): f()
#3 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn p96_native_thrown_2() {
    check(r##"function g(int $i) {} function f() { array_map("g", ["x"]); } try { f(); } catch (Error $e) { echo get_class($e), $e->getLine(), "\n", $e->getTraceAsString(), "\n"; }"##, r##"TypeError1
#0 [internal function]: g('x')
#1 Command line code(1): array_map('g', Array)
#2 Command line code(1): f()
#3 {main}"##, 0);
}

#[test]
fn p96_native_thrown_3() {
    check(r##"class C implements Countable { function count(): int { return 1 % 0; } } try { count(new C); } catch (Error $e) { echo $e->getTraceAsString(), "\n"; }"##, r##"#0 Command line code(1): C->count()
#1 {main}"##, 0);
}

#[test]
fn p96_native_thrown_4() {
    check(r##"try { array_chunk([1], 0); } catch (Error $e) { echo $e->getTraceAsString(), "\n"; } try { strlen(); } catch (Error $e) { echo $e->getTraceAsString(), "\n"; } try { array_map("strlen", [[]]); } catch (Error $e) { echo $e->getTraceAsString(), "\n"; }"##, r##"#0 Command line code(1): array_chunk(Array, 0)
#1 {main}
#0 Command line code(1): strlen()
#1 {main}
#0 [internal function]: strlen(Array)
#1 Command line code(1): array_map('strlen', Array)
#2 {main}"##, 0);
}

#[test]
fn p96_native_thrown_5() {
    check(r##"try { str_repeat("x", -1); } catch (Error $e) { var_dump($e->getTrace()[0]); }"##, r##"array(4) {
  ["file"]=>
  string(17) "Command line code"
  ["line"]=>
  int(1)
  ["function"]=>
  string(10) "str_repeat"
  ["args"]=>
  array(2) {
    [0]=>
    string(1) "x"
    [1]=>
    int(-1)
  }
}"##, 0);
}

#[test]
fn p96_native_thrown_6() {
    check(r##"try { (function () { return intdiv(1, 0); })(); } catch (Error $e) { echo $e->getTraceAsString(), "\n"; } try { new DateTime("garbage"); } catch (Exception $e) { echo $e->getTraceAsString(), "\n"; }"##, r##"#0 Command line code(1): intdiv(1, 0)
#1 Command line code(1): {closure:Command line code:1}()
#2 {main}
#0 Command line code(1): DateTime->__construct('garbage')
#1 {main}"##, 0);
}

#[test]
fn p96_native_thrown_7() {
    check(r##"try { json_decode("{", flags: JSON_THROW_ON_ERROR); } catch (Exception $e) { echo $e->getTraceAsString(), "\n"; } try { unserialize(); } catch (Error $e) { echo $e->getTraceAsString(), "\n"; } try { $r = new ReflectionClass("Nope"); } catch (Exception $e) { echo $e->getTraceAsString(), "\n"; }"##, r##"#0 Command line code(1): json_decode('{', NULL, 512, 4194304)
#1 {main}
#0 Command line code(1): unserialize()
#1 {main}
#0 Command line code(1): ReflectionClass->__construct('Nope')
#1 {main}"##, 0);
}

#[test]
fn p96_native_thrown_8() {
    check(r##"error_reporting(0); try { strlen([]); echo "#0 none\n"; } catch (Throwable $e) { echo "#0 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { count(5); echo "#1 none\n"; } catch (Throwable $e) { echo "#1 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { get_class(5); echo "#2 none\n"; } catch (Throwable $e) { echo "#2 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { array_key_exists(1, 5); echo "#3 none\n"; } catch (Throwable $e) { echo "#3 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { key_exists(1, 5); echo "#4 none\n"; } catch (Throwable $e) { echo "#4 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { count(); echo "#5 none\n"; } catch (Throwable $e) { echo "#5 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { strlen(); echo "#6 none\n"; } catch (Throwable $e) { echo "#6 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { in_array(1, 5); echo "#7 none\n"; } catch (Throwable $e) { echo "#7 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; }"##, r##"#0 strlen(): Argument #1 ($string) must be of type string, array given | #0 {main}
#1 count(): Argument #1 ($value) must be of type Countable|array, int given | #0 {main}
#2 get_class(): Argument #1 ($object) must be of type object, int given | #0 {main}
#3 array_key_exists(): Argument #2 ($array) must be of type array, int given | #0 {main}
#4 key_exists(): Argument #2 ($array) must be of type array, int given | #0 Command line code(1): key_exists(1, 5) #1 {main}
#5 count() expects at least 1 argument, 0 given | #0 Command line code(1): count() #1 {main}
#6 strlen() expects exactly 1 argument, 0 given | #0 Command line code(1): strlen() #1 {main}
#7 in_array(): Argument #2 ($haystack) must be of type array, int given | #0 Command line code(1): in_array(1, 5) #1 {main}"##, 0);
}

#[test]
fn p96_native_thrown_9() {
    check(r##"error_reporting(0); try { str_contains([], "a"); echo "#8 none\n"; } catch (Throwable $e) { echo "#8 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { intval([], []); echo "#9 none\n"; } catch (Throwable $e) { echo "#9 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { array_slice(5, 1); echo "#10 none\n"; } catch (Throwable $e) { echo "#10 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { sprintf(); echo "#11 none\n"; } catch (Throwable $e) { echo "#11 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { sprintf("%d %s", 1); echo "#12 none\n"; } catch (Throwable $e) { echo "#12 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { trim([]); echo "#13 none\n"; } catch (Throwable $e) { echo "#13 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { min(); echo "#14 none\n"; } catch (Throwable $e) { echo "#14 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { max(1); echo "#15 none\n"; } catch (Throwable $e) { echo "#15 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; }"##, r##"#8 str_contains(): Argument #1 ($haystack) must be of type string, array given | #0 Command line code(1): str_contains(Array, 'a') #1 {main}
#9 intval(): Argument #2 ($base) must be of type int, array given | #0 Command line code(1): intval(Array, Array) #1 {main}
#10 array_slice(): Argument #1 ($array) must be of type array, int given | #0 Command line code(1): array_slice(5, 1) #1 {main}
#11 sprintf() expects at least 1 argument, 0 given | #0 Command line code(1): sprintf() #1 {main}
#12 3 arguments are required, 2 given | #0 Command line code(1): sprintf('%d %s', 1) #1 {main}
#13 trim(): Argument #1 ($string) must be of type string, array given | #0 Command line code(1): trim(Array) #1 {main}
#14 min() expects at least 1 argument, 0 given | #0 Command line code(1): min() #1 {main}
#15 max(): Argument #1 ($value) must be of type array, int given | #0 Command line code(1): max(1) #1 {main}"##, 0);
}

#[test]
fn p96_native_thrown_10() {
    check(r##"error_reporting(0); try { array_map("strlen", [[]]); echo "#16 none\n"; } catch (Throwable $e) { echo "#16 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { array_map("count", [5]); echo "#17 none\n"; } catch (Throwable $e) { echo "#17 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { call_user_func("strlen", []); echo "#18 none\n"; } catch (Throwable $e) { echo "#18 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { call_user_func_array("count", [5]); echo "#19 none\n"; } catch (Throwable $e) { echo "#19 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { str_repeat("a", -1); echo "#20 none\n"; } catch (Throwable $e) { echo "#20 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { array_fill(0, -1, 1); echo "#21 none\n"; } catch (Throwable $e) { echo "#21 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { range(1, 2, 0); echo "#22 none\n"; } catch (Throwable $e) { echo "#22 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { json_decode("{", flags: JSON_THROW_ON_ERROR); echo "#23 none\n"; } catch (Throwable $e) { echo "#23 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; }"##, r##"#16 strlen(): Argument #1 ($string) must be of type string, array given | #0 [internal function]: strlen(Array) #1 Command line code(1): array_map('strlen', Array) #2 {main}
#17 count(): Argument #1 ($value) must be of type Countable|array, int given | #0 [internal function]: count(5) #1 Command line code(1): array_map('count', Array) #2 {main}
#18 strlen(): Argument #1 ($string) must be of type string, array given | #0 Command line code(1): strlen(Array) #1 {main}
#19 count(): Argument #1 ($value) must be of type Countable|array, int given | #0 Command line code(1): count(5) #1 {main}
#20 str_repeat(): Argument #2 ($times) must be greater than or equal to 0 | #0 Command line code(1): str_repeat('a', -1) #1 {main}
#21 array_fill(): Argument #2 ($count) must be greater than or equal to 0 | #0 Command line code(1): array_fill(0, -1, 1) #1 {main}
#22 range(): Argument #3 ($step) cannot be 0 | #0 Command line code(1): range(1, 2, 0) #1 {main}
#23 Syntax error | #0 Command line code(1): json_decode('{', NULL, 512, 4194304) #1 {main}"##, 0);
}

#[test]
fn p96_native_thrown_11() {
    check(r##"error_reporting(0); try { new DateTimeZone("x/y"); echo "#24 none\n"; } catch (Throwable $e) { echo "#24 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { array_combine([1], []); echo "#25 none\n"; } catch (Throwable $e) { echo "#25 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { array_rand([]); echo "#26 none\n"; } catch (Throwable $e) { echo "#26 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { mb_strlen("a", "nope"); echo "#27 none\n"; } catch (Throwable $e) { echo "#27 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { preg_match([], "a"); echo "#28 none\n"; } catch (Throwable $e) { echo "#28 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { constant("NOPE"); echo "#29 none\n"; } catch (Throwable $e) { echo "#29 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { unserialize([]); echo "#30 none\n"; } catch (Throwable $e) { echo "#30 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { get_class(); echo "#31 none\n"; } catch (Throwable $e) { echo "#31 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; }"##, r##"#24 DateTimeZone::__construct(): Unknown or bad timezone (x/y) | #0 Command line code(1): DateTimeZone->__construct('x/y') #1 {main}
#25 array_combine(): Argument #1 ($keys) and argument #2 ($values) must have the same number of elements | #0 Command line code(1): array_combine(Array, Array) #1 {main}
#26 array_rand(): Argument #1 ($array) must not be empty | #0 Command line code(1): array_rand(Array) #1 {main}
#27 mb_strlen(): Argument #2 ($encoding) must be a valid encoding, "nope" given | #0 Command line code(1): mb_strlen('a', 'nope') #1 {main}
#28 preg_match(): Argument #1 ($pattern) must be of type string, array given | #0 Command line code(1): preg_match(Array, 'a') #1 {main}
#29 Undefined constant "NOPE" | #0 Command line code(1): constant('NOPE') #1 {main}
#30 unserialize(): Argument #1 ($data) must be of type string, array given | #0 Command line code(1): unserialize(Array) #1 {main}
#31 get_class() without arguments must be called from within a class | #0 {main}"##, 0);
}

#[test]
fn p96_native_thrown_12() {
    check(r##"error_reporting(0); try { gettype(); echo "#32 none\n"; } catch (Throwable $e) { echo "#32 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { is_int(); echo "#33 none\n"; } catch (Throwable $e) { echo "#33 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { chr(); echo "#34 none\n"; } catch (Throwable $e) { echo "#34 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { array_walk($u, "nofn"); echo "#35 none\n"; } catch (Throwable $e) { echo "#35 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { usort($u2, "strcmp"); echo "#36 none\n"; } catch (Throwable $e) { echo "#36 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { substr_count("a", ""); echo "#37 none\n"; } catch (Throwable $e) { echo "#37 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { str_pad("a", 5, ""); echo "#38 none\n"; } catch (Throwable $e) { echo "#38 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { array_chunk([1], 0); echo "#39 none\n"; } catch (Throwable $e) { echo "#39 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; }"##, r##"#32 gettype() expects exactly 1 argument, 0 given | #0 Command line code(1): gettype() #1 {main}
#33 is_int() expects exactly 1 argument, 0 given | #0 Command line code(1): is_int() #1 {main}
#34 chr() expects exactly 1 argument, 0 given | #0 Command line code(1): chr() #1 {main}
#35 array_walk(): Argument #1 ($array) must be of type array, null given | #0 Command line code(1): array_walk(NULL, 'nofn') #1 {main}
#36 usort(): Argument #1 ($array) must be of type array, null given | #0 Command line code(1): usort(NULL, 'strcmp') #1 {main}
#37 substr_count(): Argument #2 ($needle) must not be empty | #0 Command line code(1): substr_count('a', '') #1 {main}
#38 str_pad(): Argument #3 ($pad_string) must not be empty | #0 Command line code(1): str_pad('a', 5, '') #1 {main}
#39 array_chunk(): Argument #2 ($length) must be greater than 0 | #0 Command line code(1): array_chunk(Array, 0) #1 {main}"##, 0);
}

#[test]
fn p96_native_thrown_13() {
    check(r##"error_reporting(0); try { random_int(5, 1); echo "#40 none\n"; } catch (Throwable $e) { echo "#40 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { intdiv(1, 0); echo "#41 none\n"; } catch (Throwable $e) { echo "#41 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { fdiv(); echo "#42 none\n"; } catch (Throwable $e) { echo "#42 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { array_column(5, 1); echo "#43 none\n"; } catch (Throwable $e) { echo "#43 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { abs("x"); echo "#44 none\n"; } catch (Throwable $e) { echo "#44 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { htmlspecialchars([]); echo "#45 none\n"; } catch (Throwable $e) { echo "#45 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { explode("", "a"); echo "#46 none\n"; } catch (Throwable $e) { echo "#46 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { array_search(); echo "#47 none\n"; } catch (Throwable $e) { echo "#47 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; }"##, r##"#40 random_int(): Argument #1 ($min) must be less than or equal to argument #2 ($max) | #0 Command line code(1): random_int(5, 1) #1 {main}
#41 Division by zero | #0 Command line code(1): intdiv(1, 0) #1 {main}
#42 fdiv() expects exactly 2 arguments, 0 given | #0 Command line code(1): fdiv() #1 {main}
#43 array_column(): Argument #1 ($array) must be of type array, int given | #0 Command line code(1): array_column(5, 1) #1 {main}
#44 abs(): Argument #1 ($num) must be of type int|float, string given | #0 Command line code(1): abs('x') #1 {main}
#45 htmlspecialchars(): Argument #1 ($string) must be of type string, array given | #0 Command line code(1): htmlspecialchars(Array) #1 {main}
#46 explode(): Argument #1 ($separator) must not be empty | #0 Command line code(1): explode('', 'a') #1 {main}
#47 array_search() expects at least 2 arguments, 0 given | #0 Command line code(1): array_search() #1 {main}"##, 0);
}

#[test]
fn p96_native_thrown_14() {
    check(r##"error_reporting(0); try { strpos("a", "b", 9); echo "#48 none\n"; } catch (Throwable $e) { echo "#48 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { number_format("x"); echo "#49 none\n"; } catch (Throwable $e) { echo "#49 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { array_keys(5); echo "#50 none\n"; } catch (Throwable $e) { echo "#50 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { function_exists(); echo "#51 none\n"; } catch (Throwable $e) { echo "#51 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { define(); echo "#52 none\n"; } catch (Throwable $e) { echo "#52 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { ini_set([], 1); echo "#53 none\n"; } catch (Throwable $e) { echo "#53 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { error_log(); echo "#54 none\n"; } catch (Throwable $e) { echo "#54 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { serialize(fn() => 1); echo "#55 none\n"; } catch (Throwable $e) { echo "#55 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; }"##, r##"#48 strpos(): Argument #3 ($offset) must be contained in argument #1 ($haystack) | #0 Command line code(1): strpos('a', 'b', 9) #1 {main}
#49 number_format(): Argument #1 ($num) must be of type int|float, string given | #0 Command line code(1): number_format('x') #1 {main}
#50 array_keys(): Argument #1 ($array) must be of type array, int given | #0 Command line code(1): array_keys(5) #1 {main}
#51 function_exists() expects exactly 1 argument, 0 given | #0 Command line code(1): function_exists() #1 {main}
#52 define() expects at least 2 arguments, 0 given | #0 Command line code(1): define() #1 {main}
#53 ini_set(): Argument #1 ($option) must be of type string, array given | #0 Command line code(1): ini_set(Array, 1) #1 {main}
#54 error_log() expects at least 1 argument, 0 given | #0 Command line code(1): error_log() #1 {main}
#55 Serialization of 'Closure' is not allowed | #0 Command line code(1): serialize(Object(Closure)) #1 {main}"##, 0);
}

#[test]
fn p96_native_thrown_15() {
    check(r##"error_reporting(0); try { printf(); echo "#56 none\n"; } catch (Throwable $e) { echo "#56 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; } try { str_replace(); echo "#57 none\n"; } catch (Throwable $e) { echo "#57 ", $e->getMessage(), " | ", str_replace("\n", " ", $e->getTraceAsString()), "\n"; }"##, r##"#56 printf() expects at least 1 argument, 0 given | #0 Command line code(1): printf() #1 {main}
#57 str_replace() expects at least 3 arguments, 0 given | #0 Command line code(1): str_replace() #1 {main}"##, 0);
}

#[test]
fn p96_native_thrown_16() {
    check(r##"function tt($f) { try { $f(); } catch (Throwable $e) { echo get_class($e), " ", $e->getLine(), " ", $e->getFile(), "\n"; } }
tt(fn() => hash_init(1));
tt(fn() => call_user_func_array("hash_update", ["context" => 1, "zzz" => 1]));
tt(fn() => new DateTimeZone("Nowhere/None"));
function g() { return hash_init(algo: 1); }
tt("g");"##, r##"ValueError 2 Command line code
Error 3 Command line code
DateInvalidTimeZoneException 4 Command line code
ValueError 5 Command line code"##, 0);
}

#[test]
fn p96_native_thrown_17() {
    check(r##"class C { function ev($c) { return eval($c); } function inc($c) { return eval($c) + 1; } function __destruct() { echo "[d]"; } }
function thrower() { throw new Error("u"); }
foreach (["return 1 % 0;", "return \$this->nope();", "return nope();", "return strlen();", "thrower();"] as $c) { try { (new C)->ev($c); } catch (Error $e) { echo "A"; echo "B\n"; } }
try { (new C)->inc("return [] > 1 ? 1 : intdiv(1, 0);"); } catch (Error $e) { echo "A"; echo "B\n"; }"##, r##"[d]AB
[d]AB
[d]AB
[d]AB
[d]AB
[d]"##, 0);
}
