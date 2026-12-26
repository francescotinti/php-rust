//! S-195, lot 59: putenv, typed-reference ++/--, SPL dumps, false-to-array Deprecated, trace arguments and include frames, exit() rules, caseless enum export.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn putenv_empty_is_a_value_error() {
    check(r##"function t($f) { try { echo json_encode($f()); } catch (Throwable $e) { echo get_class($e), ":", $e->getMessage(); } echo "\n"; } t(fn() => putenv("")); t(fn() => putenv("=x")); t(fn() => putenv("PHPR59_A=1")); echo getenv("PHPR59_A"), "\n";"##, r##"ValueError:putenv(): Argument #1 ($assignment) must have a valid syntax
ValueError:putenv(): Argument #1 ($assignment) must have a valid syntax
true
1"##, 0);
}

#[test]
fn incdec_past_the_range_through_a_typed_reference() {
    check(r##"class C { public int $i = PHP_INT_MAX; public int|float $u = PHP_INT_MAX; public int $m = PHP_INT_MIN; } $c = new C; $r = &$c->i; try { $r++; } catch (TypeError $e) { echo $e->getMessage(), "\n"; } try { ++$r; } catch (TypeError $e) { echo $e->getMessage(), "\n"; } $m = &$c->m; try { $m--; } catch (TypeError $e) { echo $e->getMessage(), "\n"; } $u = &$c->u; $u++; var_dump($c->i === PHP_INT_MAX, $c->m === PHP_INT_MIN, $u);"##, r##"Cannot increment a reference held by property C::$i of type int past its maximal value
Cannot increment a reference held by property C::$i of type int past its maximal value
Cannot decrement a reference held by property C::$m of type int past its minimal value
bool(true)
bool(true)
float(9.223372036854776E+18)"##, 0);
}

#[test]
fn incdec_typed_reference_in_array_and_global() {
    check(r##"class C { public int $i = PHP_INT_MAX; } $c = new C; $a = [&$c->i]; try { $a[0]++; } catch (TypeError $e) { echo $e->getMessage(), "\n"; } function g() { global $c; $x = &$c->i; try { $x++; } catch (TypeError $e) { echo $e->getMessage(), "\n"; } } g(); $n = PHP_INT_MAX; $q = &$n; $q++; var_dump($n, $c->i === PHP_INT_MAX);"##, r##"Cannot increment a reference held by property C::$i of type int past its maximal value
Cannot increment a reference held by property C::$i of type int past its maximal value
float(9.223372036854776E+18)
bool(true)"##, 0);
}

#[test]
fn incdec_plain_reference_still_overflows_to_float() {
    check(r##"$n = PHP_INT_MAX; $r = &$n; $r++; var_dump($n); $m = PHP_INT_MIN; $s = &$m; $s--; var_dump($m); class C { public $p = PHP_INT_MAX; public ?float $f = null; } $c = new C; $x = &$c->p; $x++; var_dump($c->p);"##, r##"float(9.223372036854776E+18)
float(-9.223372036854776E+18)
float(9.223372036854776E+18)"##, 0);
}

#[test]
fn arrayobject_dump_shows_storage() {
    check(r##"$a = new ArrayObject([1, "k" => 2]); var_dump($a); print_r($a); echo "\n"; var_export($a); echo "\n"; $i = new ArrayIterator(["x"]); var_dump($i); var_export($i); echo "\n";"##, r##"object(ArrayObject)#1 (1) {
  ["storage":"ArrayObject":private]=>
  array(2) {
    [0]=>
    int(1)
    ["k"]=>
    int(2)
  }
}
ArrayObject Object
(
    [storage:ArrayObject:private] => Array
        (
            [0] => 1
            [k] => 2
        )

)

\ArrayObject::__set_state(array(
   0 => 1,
   'k' => 2,
))
object(ArrayIterator)#2 (1) {
  ["storage":"ArrayIterator":private]=>
  array(1) {
    [0]=>
    string(1) "x"
  }
}
\ArrayIterator::__set_state(array(
   0 => 'x',
))"##, 0);
}

#[test]
fn arrayobject_subclass_dump_keeps_own_props() {
    check(r##"class My extends ArrayObject { public $p = 1; protected $q = 2; } $m = new My(["a" => 1]); var_dump($m); print_r($m); var_dump(count((array) $m), json_encode($m), serialize($m) === serialize(unserialize(serialize($m))));"##, r##"object(My)#1 (3) {
  ["p"]=>
  int(1)
  ["q":protected]=>
  int(2)
  ["storage":"ArrayObject":private]=>
  array(1) {
    ["a"]=>
    int(1)
  }
}
My Object
(
    [p] => 1
    [q:protected] => 2
    [storage:ArrayObject:private] => Array
        (
            [a] => 1
        )

)
int(1)
string(7) "{"a":1}"
bool(true)"##, 0);
}

#[test]
fn false_to_array_is_deprecated_on_write() {
    check(r##"set_error_handler(function ($n, $s, $f, $l) { echo "[$s]"; return true; }); function t($f) { try { echo json_encode($f()); } catch (Throwable $e) { echo get_class($e), ":", $e->getMessage(); } echo "\n"; } t(function () { $a = false; $a[] = 1; return $a; }); t(function () { $a = false; $a["k"] = 1; return $a; }); t(function () { $a = false; $a["x"]["y"] = 2; return $a; }); t(function () { $a = ["f" => false]; $a["f"][] = 1; $a["f"][] = 2; return $a; }); t(function () { $o = new stdClass; $o->p = false; $o->p[] = 1; return $o; });"##, r##"[Automatic conversion of false to array is deprecated][1]
[Automatic conversion of false to array is deprecated]{"k":1}
[Automatic conversion of false to array is deprecated]{"x":{"y":2}}
[Automatic conversion of false to array is deprecated]{"f":[1,2]}
[Automatic conversion of false to array is deprecated]{"p":[1]}"##, 0);
}

#[test]
fn false_to_array_is_said_once_on_rw_ops() {
    check(r##"set_error_handler(function ($n, $s, $f, $l) { echo "[$s]"; return true; }); function t($f) { try { echo json_encode($f()); } catch (Throwable $e) { echo get_class($e), ":", $e->getMessage(); } echo "\n"; } t(function () { $a = false; $a["k"]++; return $a; }); t(function () { $a = false; $a["k"] += 2; return $a; }); t(function () { $a = ["f" => false]; $a["f"]["k"] .= "x"; return $a; }); t(function () { $o = new stdClass; $o->p = false; $o->p["k"]++; return $o; }); t(function () { $a = false; $a["k"] += 1; $b = false; $b[] = 2; return [$a, $b]; });"##, r##"[Automatic conversion of false to array is deprecated][Undefined array key "k"]{"k":1}
[Automatic conversion of false to array is deprecated][Undefined array key "k"]{"k":2}
[Automatic conversion of false to array is deprecated][Undefined array key "k"]{"f":{"k":"x"}}
[Automatic conversion of false to array is deprecated][Undefined array key "k"]{"p":{"k":1}}
[Automatic conversion of false to array is deprecated][Undefined array key "k"][Automatic conversion of false to array is deprecated][{"k":1},[2]]"##, 0);
}

#[test]
fn false_to_array_through_references_and_lists() {
    check(r##"set_error_handler(function ($n, $s, $f, $l) { echo "[$s]"; return true; }); function t($f) { try { echo json_encode($f()); } catch (Throwable $e) { echo get_class($e), ":", $e->getMessage(); } echo "\n"; } t(function () { $a = false; $r = &$a["k"]; $r = 1; return $a; }); t(function () { $a = false; $f = function (&$x) { $x = 1; }; $f($a["q"]); return $a; }); t(function () { $a = false; [$a["x"], $a["y"]] = [1, 2]; return $a; }); t(function () { $a = false; foreach ([1, 2] as $a[]) {} return $a; }); t(function () { $a = false; $a["k"] ??= 5; return $a; });"##, r##"[Automatic conversion of false to array is deprecated]{"k":1}
[Automatic conversion of false to array is deprecated]{"q":1}
[Automatic conversion of false to array is deprecated]{"x":1,"y":2}
[Automatic conversion of false to array is deprecated][1,2]
[Automatic conversion of false to array is deprecated]{"k":5}"##, 0);
}

#[test]
fn false_to_array_negative_forms_stay_silent() {
    check(r##"set_error_handler(function ($n, $s, $f, $l) { echo "[$s]"; return true; }); function t($f) { try { echo json_encode($f()); } catch (Throwable $e) { echo get_class($e), ":", $e->getMessage(); } echo "\n"; } t(function () { $a = null; $a[] = 1; $b["x"] = 1; return [$a, $b]; }); t(function () { $a = false; return [isset($a["k"]), empty($a["k"]), $a["k"] ?? "d", $a]; }); t(function () { $a = true; $a[] = 1; return $a; }); t(function () { $a = ""; $a[] = 1; return $a; }); t(function () { $a = []; $a[] = 1; return $a; });"##, r##"[[1],{"x":1}]
[false,true,"d",false]
Error:Cannot use a scalar value as an array
Error:[] operator not supported for strings
[1]"##, 0);
}

#[test]
fn unset_on_false_says_the_conversion() {
    check(r##"set_error_handler(function ($n, $s, $f, $l) { echo "[$s]"; return true; }); function t($f) { try { echo json_encode($f()); } catch (Throwable $e) { echo get_class($e), ":", $e->getMessage(); } echo "\n"; } t(function () { $a = false; unset($a["k"]); return $a; }); t(function () { $a = ["f" => false]; unset($a["f"]["k"]); return $a; }); t(function () { $a = false; $r = &$a; unset($a[0]); return $a; }); t(function () { $a = null; unset($a["k"]); return $a; });"##, r##"[Automatic conversion of false to array is deprecated]false
[Automatic conversion of false to array is deprecated]{"f":false}
[Automatic conversion of false to array is deprecated]false
null"##, 0);
}

#[test]
fn trace_shows_a_whole_float_with_its_fraction() {
    check(r##"function f($a, $b, $c, $d) { return (new Exception)->getTraceAsString(); } echo f(1.0, -2.0, 1.5, 1e100), "\n"; echo f(0.0, 100000.0, 3, "1.0"), "\n";"##, r##"#0 Command line code(1): f(1.0, -2.0, 1.5, 1.0E+100)
#1 {main}
#0 Command line code(1): f(0.0, 100000.0, 3, '1.0')
#1 {main}"##, 0);
}

#[test]
fn trace_shows_the_included_path() {
    check(r##"$d = sys_get_temp_dir() . "/phpr59_" . getmypid(); @mkdir($d); register_shutdown_function(function () use ($d) { foreach (glob("$d/*") as $f) { unlink($f); } rmdir($d); }); file_put_contents("$d/a.php", "<?php\nfunction thr() { throw new Exception(\"i\"); }\nif (isset(\$go)) { thr(); }\nreturn 1;\n"); file_put_contents("$d/b.php", "<?php\n\$go = 1; include __DIR__ . \"/a.php\";\n"); function sh($s) { return preg_replace("~\(\d+\)~", "(N)", str_replace(["/private", sys_get_temp_dir() . "/phpr59_" . getmypid()], ["", "D"], $s)); } try { require "$d/b.php"; } catch (Exception $e) { echo str_replace(substr($d, 0, 10), "P", ""), preg_replace("~'[^']*'~", "Q", sh($e->getTraceAsString())), "\n"; foreach ($e->getTrace() as $f) { echo $f["function"], " ", json_encode(array_keys($f)), " ", isset($f["args"]) ? json_encode(array_map(fn($a) => is_string($a) ? basename($a) : $a, $f["args"])) : "-", "\n"; } }"##, r##"#0 D/a.php(N): thr()
#1 D/b.php(N): include(Q)
#2 Command line code(N): require(Q)
#3 {main}
thr ["file","line","function","args"] []
include ["file","line","args","function"] ["a.php"]
require ["file","line","args","function"] ["b.php"]"##, 0);
}

#[test]
fn backtrace_names_an_include_frame() {
    check(r##"$d = sys_get_temp_dir() . "/phpr59_" . getmypid(); @mkdir($d); register_shutdown_function(function () use ($d) { foreach (glob("$d/*") as $f) { unlink($f); } rmdir($d); }); file_put_contents("$d/a.php", "<?php\ndbt();\n"); file_put_contents("$d/b.php", "<?php\nreturn 1;\n"); function sh($s) { return preg_replace("~\(\d+\)~", "(N)", str_replace(["/private", sys_get_temp_dir() . "/phpr59_" . getmypid()], ["", "D"], $s)); } function dbt() { echo json_encode(array_map(fn($f) => [$f["function"], isset($f["args"]) ? array_map("basename", array_filter($f["args"], "is_string")) : "-"], debug_backtrace())), "\n"; } include "$d/a.php"; function m2() { global $d; require "$d/a.php"; } m2(); function m3() { global $d; include_once "$d/a.php"; echo "once\n"; } m3();"##, r##"[["dbt",[]],["include",["a.php"]]]
[["dbt",[]],["require",["a.php"]],["m2",[]]]
once"##, 0);
}

#[test]
fn innermost_include_frame_has_no_args() {
    check(r##"$d = sys_get_temp_dir() . "/phpr59_" . getmypid(); @mkdir($d); register_shutdown_function(function () use ($d) { foreach (glob("$d/*") as $f) { unlink($f); } rmdir($d); }); file_put_contents("$d/a.php", "<?php\necho json_encode(array_map(fn(\$f) => [\$f[\"function\"], array_key_exists(\"args\", \$f)], debug_backtrace())), \"\\n\"; echo count((new Exception)->getTrace()[0]), \"\\n\";\n"); file_put_contents("$d/b.php", "<?php\n"); function sh($s) { return preg_replace("~\(\d+\)~", "(N)", str_replace(["/private", sys_get_temp_dir() . "/phpr59_" . getmypid()], ["", "D"], $s)); } include "$d/a.php"; function w() { global $d; require "$d/a.php"; } w();"##, r##"[["include",false]]
3
[["require",false],["w",true]]
3"##, 0);
}

#[test]
fn argument_type_error_names_the_defining_file() {
    check(r##"$d = sys_get_temp_dir() . "/phpr59_" . getmypid(); @mkdir($d); register_shutdown_function(function () use ($d) { foreach (glob("$d/*") as $f) { unlink($f); } rmdir($d); }); file_put_contents("$d/a.php", "<?php\nfunction typed(int \$x) { return \$x; }\n"); file_put_contents("$d/b.php", "<?php\n"); function sh($s) { return preg_replace("~\(\d+\)~", "(N)", str_replace(["/private", sys_get_temp_dir() . "/phpr59_" . getmypid()], ["", "D"], $s)); } require "$d/a.php"; try { typed("abc"); } catch (TypeError $e) { echo sh($e->getMessage()), "\n", basename($e->getFile()) === "a.php" ? "def" : "call", "\n"; }"##, r##"typed(): Argument #1 ($x) must be of type int, string given, called in Command line code on line 1
def"##, 0);
}

#[test]
fn reflection_export_of_a_caseless_enum() {
    check(r##"enum E {} echo new ReflectionClass("E"); enum F { case A; const X = 1; } echo new ReflectionClass("F");"##, r##"Enum [ <user> enum E implements UnitEnum ] {
  @@ Command line code 1-1

  - Constants [0] {
  }

  - Static properties [0] {
  }

  - Static methods [1] {
    Method [ <internal, prototype UnitEnum> static public method cases ] {

      - Parameters [0] {
      }
      - Return [ array ]
    }
  }

  - Properties [1] {
    Property [ public protected(set) readonly string $name ]
  }

  - Methods [0] {
  }
}
Enum [ <user> enum F implements UnitEnum ] {
  @@ Command line code 1-1

  - Enum cases [1] {
    Case A
  }

  - Constants [1] {
    Constant [ public int X ] { 1 }
  }

  - Static properties [0] {
  }

  - Static methods [1] {
    Method [ <internal, prototype UnitEnum> static public method cases ] {

      - Parameters [0] {
      }
      - Return [ array ]
    }
  }

  - Properties [1] {
    Property [ public protected(set) readonly string $name ]
  }

  - Methods [0] {
  }
}"##, 0);
}

#[test]
fn exit_takes_a_named_status() {
    check(r##"register_shutdown_function(function () { echo "bye\n"; }); echo "a\n"; exit(status: 7);"##, r##"a
bye"##, 7);
}

#[test]
fn die_takes_a_named_status_string() {
    check(r##"echo "a\n"; die(status: "msg\n");"##, r##"a
msg"##, 0);
}

#[test]
fn exit_null_is_deprecated() {
    check(r##"set_error_handler(function ($n, $s, $f, $l) { echo "[$s]"; return true; }); echo "a"; exit(null);"##, r##"a[exit(): Passing null to parameter #1 ($status) of type string|int is deprecated]"##, 0);
}

#[test]
fn exit_fractional_float_is_deprecated() {
    check(r##"set_error_handler(function ($n, $s, $f, $l) { echo "[$s]"; return true; }); echo "a"; exit(15.5);"##, r##"a[Implicit conversion from float 15.5 to int loses precision]"##, 15);
}

#[test]
fn exit_whole_float_and_scalars_stay_silent() {
    check(r##"set_error_handler(function ($n, $s, $f, $l) { echo "[$s]"; return true; }); register_shutdown_function(function () { echo "end\n"; }); try { exit([]); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } echo "a"; exit(3.0);"##, r##"exit(): Argument #1 ($status) must be of type string|int, array given
aend"##, 3);
}

#[test]
fn exit_float_without_an_int_is_printed() {
    check(r##"set_error_handler(function ($n, $s, $f, $l) { echo "[$s]"; return true; }); $n = INF; echo "a"; exit($n);"##, r##"aINF"##, 0);
}

#[test]
fn exit_nan_is_printed_with_its_warning() {
    check(r##"set_error_handler(function ($n, $s, $f, $l) { echo "[$s]"; return true; }); $n = NAN; echo "a"; exit($n);"##, r##"a[unexpected NAN value was coerced to string]NAN"##, 0);
}

#[test]
fn arrayobject_typed_uninit_and_private_props() {
    check(r##"class My extends ArrayObject { public int $u; private $pv = 3; protected ?My $n = null; } $m = new My([1]); var_dump($m); class It extends ArrayIterator { protected $z = "z"; } print_r(new It(["k" => "v"]));"##, r##"object(My)#1 (3) {
  ["pv":"My":private]=>
  int(3)
  ["n":protected]=>
  NULL
  ["storage":"ArrayObject":private]=>
  array(1) {
    [0]=>
    int(1)
  }
}
It Object
(
    [z:protected] => z
    [storage:ArrayIterator:private] => Array
        (
            [k] => v
        )

)"##, 0);
}
