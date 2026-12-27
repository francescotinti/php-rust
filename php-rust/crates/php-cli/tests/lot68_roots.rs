//! S-195, lot 68: a self-containing array in comparisons, the type of a get hook, precision in comparisons, illegal unset keys, nullsafe and piped values to a by-reference parameter, __call seen by is_callable, ErrorException line.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn an_array_that_contains_itself_is_refused_by_comparisons() {
    check(r##"function t($f) { try { $r = $f(); echo is_object($r) ? get_class($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } $a = [&$a]; $b = [&$b]; $l = [[]]; t(fn() => $a === [[]]); t(fn() => [[]] === $a); t(fn() => $a === $a); t(fn() => $a == [[]]); t(fn() => $a === $b); t(fn() => $a == $b); t(fn() => $a <=> $b); t(fn() => $a < $b); t(fn() => $l === $a); t(fn() => $a !== [[]]); t(fn() => $a === [1, 2]); t(fn() => [[], 1] === $a); t(fn() => [[[1]]] === [[[1]]]); t(fn() => match($a) { default => 2 });"##, r##"Error: Nesting level too deep - recursive dependency?
Error: Nesting level too deep - recursive dependency?
true
Error: Nesting level too deep - recursive dependency?
Error: Nesting level too deep - recursive dependency?
Error: Nesting level too deep - recursive dependency?
Error: Nesting level too deep - recursive dependency?
Error: Nesting level too deep - recursive dependency?
false
Error: Nesting level too deep - recursive dependency?
false
false
true
2"##, 0);
}

#[test]
fn a_get_hook_returns_the_type_of_its_property() {
    check(r##"set_error_handler(function($n, $s) { echo "[$s]\n"; return true; }); class H { public int $p1 { get { return "foobar"; } } public int $p2 { get { return "42"; } } public ?int $p3 { get => null; } public string $p4 { get => 5; } public int $p5 { get => 1.5; } public array $p6 { get => 3; } public float $p9 { get => 3; } public bool $pa { get => "a"; } public self $pc { get => new stdClass; } public $p8 { get => "x"; } public int $v = 3 { get => $this->v . "1"; } function __construct(public int $pr = 1 { get => $this->pr . "7"; }) {} } $t = new H; foreach (['p1', 'p2', 'p3', 'p4', 'p5', 'p6', 'p9', 'pa', 'pc', 'p8', 'v', 'pr'] as $p) { try { var_dump($t->$p); } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } }"##, r##"TypeError: H::$p1::get(): Return value must be of type int, string returned
int(42)
NULL
string(1) "5"
[Implicit conversion from float 1.5 to int loses precision]
int(1)
TypeError: H::$p6::get(): Return value must be of type array, int returned
float(3)
bool(true)
TypeError: H::$pc::get(): Return value must be of type H, stdClass returned
string(1) "x"
int(31)
int(17)"##, 0);
}

#[test]
fn a_float_against_a_non_numeric_string_follows_precision() {
    check(r##"$f = 1.75; ini_set('precision', 14); var_dump($f <=> "1.75abc", $f == "1.75abc", $f < "1.75abc"); ini_set('precision', 0); var_dump($f <=> "1.75abc", $f < "1.75abc", $f > "1.75abc"); ini_set('precision', 2); var_dump($f <=> "1.8", $f <=> "1.8x", 0.1 + 0.2 <=> "0.3x"); ini_set('precision', -1); var_dump(0.1 + 0.2 <=> "0.30000000000000004x", $f <=> "1.75");"##, r##"int(-1)
bool(false)
bool(true)
int(1)
bool(false)
bool(true)
int(-1)
int(-1)
int(-1)
int(-1)
int(0)"##, 0);
}

#[test]
fn unset_refuses_an_array_or_an_object_as_key() {
    check(r##"function t($f) { try { $r = $f(); echo is_object($r) ? get_class($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } set_error_handler(function($n, $s) { echo "[$s]\n"; return true; }); $a = [1, 'k' => [1]]; $o = new stdClass; t(function() use ($a) { unset($a[[]]); }); t(function() use ($a, $o) { unset($a[$o]); }); t(function() use ($a) { unset($a[fn() => 1]); }); t(function() use ($a) { unset($a['k'][[1]]); }); t(function() use ($a) { unset($a['zz'][[1]]); }); t(function() use ($a) { unset($a[[1]]['q']); }); t(function() { $n = null; unset($n[[]]); }); t(function() use ($o) { $o->p = [1]; unset($o->p[[]]); }); t(function() use ($a) { unset($a[1.5], $a[true], $a[null]); echo count($a), "\n"; });"##, r##"TypeError: Cannot unset offset of type array on array
TypeError: Cannot unset offset of type stdClass on array
TypeError: Cannot unset offset of type Closure on array
TypeError: Cannot unset offset of type array on array
NULL
TypeError: Cannot access offset of type array on array
NULL
TypeError: Cannot unset offset of type array on array
[Implicit conversion from float 1.5 to int loses precision]
2
NULL"##, 0);
}

#[test]
fn a_nullsafe_read_or_a_piped_value_is_no_reference() {
    check(r##"function t($f) { try { $r = $f(); echo is_object($r) ? get_class($r) : var_export($r, true), "\n"; } catch (Throwable $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } class F { public $bar; } function setr(&$ref, $v) { $ref = $v; return 1; } function inc(int &$a): string { $a++; return "foo"; } $n = null; $o = new F; $i = 5; t(fn() => setr($n?->bar, 'b')); t(fn() => setr($o?->bar, 'b')); t(fn() => ('set' . 'r')($o?->bar, 'b')); t(fn() => setr($o->bar, 'c')); var_dump($o->bar); t(fn() => $i |> inc(...)); t(fn() => $i |> 'inc'); t(fn() => $i |> strval(...)); t(fn() => $i |> (fn($x) => $x + 1));"##, r##"Error: setr(): Argument #1 ($ref) could not be passed by reference
Error: setr(): Argument #1 ($ref) could not be passed by reference
Error: setr(): Argument #1 ($ref) could not be passed by reference
1
string(1) "c"
Error: inc(): Argument #1 ($a) could not be passed by reference
Error: inc(): Argument #1 ($a) could not be passed by reference
'5'
6"##, 0);
}

#[test]
fn is_callable_sees_call_from_inside_the_instance() {
    check(r##"class A { public function __call($m, $a) { return "__call $m"; } function go() { $c = get_class($this); var_dump(is_callable([$c, 'nope']), is_callable("$c::nope"), is_callable([$this, 'nope']), is_callable(['A', 'nope']), is_callable(['Z', 'nope'])); echo call_user_func([$c, 'nope']), "\n"; } static function sgo() { var_dump(is_callable(['A', 'nope'])); } } class B extends A {} class Z { function __call($m, $a) {} } class U { function go() { var_dump(is_callable(['A', 'nope'])); } } (new B)->go(); (new A)->go(); A::sgo(); (new U)->go(); var_dump(is_callable(['A', 'nope']));"##, r##"bool(true)
bool(true)
bool(true)
bool(true)
bool(false)
__call nope
bool(true)
bool(true)
bool(true)
bool(true)
bool(false)
__call nope
bool(false)
bool(false)
bool(false)"##, 0);
}

#[test]
fn error_exception_with_a_file_and_no_line_is_on_line_zero() {
    check(r##"$e = new ErrorException("a", 0, E_ERROR, "abc.php"); var_dump($e->getFile(), $e->getLine()); $e = new ErrorException("b", 0, E_ERROR, "abc.php", null); var_dump($e->getLine()); $e = new ErrorException("c", 0, E_ERROR, "abc.php", 12); var_dump($e->getLine()); $e = new ErrorException("d", 0, E_ERROR, null, 34); var_dump($e->getLine()); $e = new ErrorException("e"); var_dump($e->getLine() > 0);"##, r##"string(7) "abc.php"
int(0)
int(0)
int(12)
int(34)
bool(true)"##, 0);
}
