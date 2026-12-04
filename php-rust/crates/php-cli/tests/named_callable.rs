//! S-195 (04/12): string keys are named arguments through `call_user_func_array` and through a spread on a
//! dynamic call, on every callable shape; the pins dropped the keys and bound by position. A named call whose
//! missing arguments are all trailing reports "Too few arguments", a hole reports "not passed". A function or
//! method carrying `#[\Deprecated]` raises E_USER_DEPRECATED at the caller's line. Found by the eighth pre-pin
//! review of S-195. Expected output = the oracle's (php 8.5.7 CLI), same script.
use std::process::{Command, Stdio};

#[test]
fn string_keys_are_named_arguments_through_a_callable() {
    let script = r##"declare(strict_types=1); function f(float|string $a, float|string $b = 'b') { return var_export($a, true) . '/' . var_export($b, true); } function v($a, ...$r) { return json_encode([$a, $r]); } function g2($a, $b) { return 1; } class C { function m($a, $b = 2) { return "m:$a:$b"; } static function s($a, $b = 2) { return "s:$a:$b"; } function __invoke($a, $b = 2) { return "i:$a:$b"; } function __call($n, $x) { return $n . json_encode($x); } } function t($f) { try { echo $f(), PHP_EOL; } catch (Throwable $e) { echo get_class($e), ': ', preg_replace('/ in .* on line \d+/', '', $e->getMessage()), PHP_EOL; } } t(fn() => call_user_func_array('f', ['b' => 5, 'a' => 6])); t(fn() => call_user_func_array('f', [5, 'x' => 1])); t(fn() => call_user_func_array('f', [5, 'a' => 6])); t(fn() => call_user_func_array('f', ['b' => 5])); t(fn() => call_user_func_array('f', ['a' => 1, 2])); t(fn() => call_user_func_array('v', [1, 2, 'k' => 3])); t(fn() => call_user_func_array([new C, 'm'], ['b' => 5, 'a' => 6])); t(fn() => call_user_func_array('C::s', ['b' => 5, 'a' => 6])); t(fn() => call_user_func_array(new C, ['b' => 5, 'a' => 6])); t(fn() => call_user_func_array([new C, 'nope'], [1, 'k' => 2])); t(fn() => call_user_func_array(fn($a, $b) => "c:$a:$b", ['b' => 5, 'a' => 6])); t(function() { $g = 'f'; return $g(...['b' => 5, 'a' => 6]); }); t(function() { $g = f(...); return $g(...['b' => 5, 'a' => 6]); }); t(function() { $g = fn($a, $b) => "c:$a:$b"; return $g(...['b' => 5, 'a' => 6]); }); t(fn() => call_user_func_array('str_replace', ['subject' => 'abc', 'search' => 'b', 'replace' => 'X'])); t(fn() => g2(a: 5)); t(fn() => g2(b: 5)); t(fn() => call_user_func_array('g2', ['a' => 5]));"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"6.0/5.0
Error: Unknown named parameter $x
Error: Named parameter $a overwrites previous argument
ArgumentCountError: f(): Argument #1 ($a) not passed
Error: Cannot use positional argument after named argument
[1,{"0":2,"k":3}]
m:6:5
s:6:5
i:6:5
nope{"0":1,"k":2}
c:6:5
6.0/5.0
6.0/5.0
c:6:5
aXc
ArgumentCountError: Too few arguments to function g2(), 1 passed and exactly 2 expected
ArgumentCountError: g2(): Argument #1 ($a) not passed
ArgumentCountError: Too few arguments to function g2(), 1 passed and exactly 2 expected"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn a_deprecated_function_warns_at_the_call_line() {
    let script = r##"#[\Deprecated('old', since: '1.2')] function fd($a) { return $a; }
class K { #[\Deprecated] function m() { return 1; } #[\Deprecated(since: '3')] static function s() { return 2; } }
set_error_handler(function($n, $s, $f, $l) { echo "$n:$s@$l", PHP_EOL; return true; });
fd(1);
$f = 'fd'; $f(1);
call_user_func('fd', 1);
array_map('fd', [1]);
(new K)->m();
K::s();
$c = fd(...); $c(1);
echo 'end';"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .env("PATH", "/usr/bin:/bin")
        .arg("-r")
        .arg(script)
        .stdin(Stdio::null())
        .output()
        .expect("spawn phpr");
    let expected = r##"16384:Function fd() is deprecated since 1.2, old@4
16384:Function fd() is deprecated since 1.2, old@5
16384:Function fd() is deprecated since 1.2, old@6
16384:Function fd() is deprecated since 1.2, old@7
16384:Method K::m() is deprecated@8
16384:Method K::s() is deprecated since 3@9
16384:Function fd() is deprecated since 1.2, old@10
end"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}
