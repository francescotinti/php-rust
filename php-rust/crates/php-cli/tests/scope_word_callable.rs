//! S-195, cure 74 — `self`, `parent`, `static` as the class of a string or array callable are read against the calling
//! frame: a forwarding call for the callable functions, `is_callable`, `Closure::fromCallable`.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn c74_scope_word_callable_0() {
    check(r##"class G { static function sm($x = 0) { return "G.sm/" . static::class; } function im($x = 0) { return "G.im/" . static::class; } } class K extends G { static function sm($x = 0) { return "K.sm/" . static::class; } static function ks($x = 0) { return "K.ks"; } function im($x = 0) { return "K.im"; } function run($c) { try { return json_encode($c()); } catch (Throwable $e) { return get_class($e) . ": " . $e->getMessage(); } } static function srun($c) { try { return json_encode($c()); } catch (Throwable $e) { return get_class($e) . ": " . $e->getMessage(); } } } class L extends K {} error_reporting(E_ALL & ~E_DEPRECATED); echo (new L)->run(fn() => (function () { $a = [1]; return call_user_func("self::sm"); })->call(new K)), "\n"; echo (new L)->run(fn() => Closure::bind(static function () { $a = [1]; return call_user_func("self::sm"); }, null, L::class)()), "\n"; echo (new L)->run(fn() => (function () { $a = [1]; return call_user_func("parent::sm"); })->call(new K)), "\n"; echo (new L)->run(fn() => Closure::bind(static function () { $a = [1]; return call_user_func("parent::sm"); }, null, L::class)()), "\n"; echo (new L)->run(fn() => (function () { $a = [1]; return call_user_func("static::sm"); })->call(new K)), "\n";"##, r##""K.sm\/K"
"K.sm\/L"
"G.sm\/K"
"K.sm\/L"
"K.sm\/K""##, 0);
}

#[test]
fn c74_scope_word_callable_1() {
    check(r##"class G { static function sm($x = 0) { return "G.sm/" . static::class; } function im($x = 0) { return "G.im/" . static::class; } } class K extends G { static function sm($x = 0) { return "K.sm/" . static::class; } static function ks($x = 0) { return "K.ks"; } function im($x = 0) { return "K.im"; } function run($c) { try { return json_encode($c()); } catch (Throwable $e) { return get_class($e) . ": " . $e->getMessage(); } } static function srun($c) { try { return json_encode($c()); } catch (Throwable $e) { return get_class($e) . ": " . $e->getMessage(); } } } class L extends K {} error_reporting(E_ALL & ~E_DEPRECATED); echo (new L)->run(fn() => Closure::bind(static function () { $a = [1]; return call_user_func("static::sm"); }, null, L::class)()), "\n"; echo (new L)->run(fn() => (function () { $a = [1]; return call_user_func(["self", "sm"]); })->call(new K)), "\n"; echo (new L)->run(fn() => Closure::bind(static function () { $a = [1]; return call_user_func(["self", "sm"]); }, null, L::class)()), "\n"; echo (new L)->run(fn() => (function () { $a = [1]; return call_user_func(["parent", "sm"]); })->call(new K)), "\n"; echo (new L)->run(fn() => Closure::bind(static function () { $a = [1]; return call_user_func(["parent", "sm"]); }, null, L::class)()), "\n";"##, r##""K.sm\/L"
"K.sm\/K"
"K.sm\/L"
"G.sm\/K"
"K.sm\/L""##, 0);
}

#[test]
fn c74_scope_word_callable_2() {
    check(r##"class G { static function sm($x = 0) { return "G.sm/" . static::class; } function im($x = 0) { return "G.im/" . static::class; } } class K extends G { static function sm($x = 0) { return "K.sm/" . static::class; } static function ks($x = 0) { return "K.ks"; } function im($x = 0) { return "K.im"; } function run($c) { try { return json_encode($c()); } catch (Throwable $e) { return get_class($e) . ": " . $e->getMessage(); } } static function srun($c) { try { return json_encode($c()); } catch (Throwable $e) { return get_class($e) . ": " . $e->getMessage(); } } } class L extends K {} error_reporting(E_ALL & ~E_DEPRECATED); echo (new L)->run(fn() => (function () { $a = [1]; return call_user_func(["static", "sm"]); })->call(new K)), "\n"; echo (new L)->run(fn() => Closure::bind(static function () { $a = [1]; return call_user_func(["static", "sm"]); }, null, L::class)()), "\n"; echo (new L)->run(fn() => (function () { $a = [1]; return array_map("self::ks", [1]); })->call(new K)), "\n"; echo (new L)->run(fn() => Closure::bind(static function () { $a = [1]; return array_map("self::ks", [1]); }, null, L::class)()), "\n"; echo (new L)->run(fn() => (function () { $a = [1]; return array_map(["parent", "sm"], [1]); })->call(new K)), "\n";"##, r##""K.sm\/K"
"K.sm\/L"
["K.ks"]
["K.ks"]
["G.sm\/K"]"##, 0);
}

#[test]
fn c74_scope_word_callable_3() {
    check(r##"class G { static function sm($x = 0) { return "G.sm/" . static::class; } function im($x = 0) { return "G.im/" . static::class; } } class K extends G { static function sm($x = 0) { return "K.sm/" . static::class; } static function ks($x = 0) { return "K.ks"; } function im($x = 0) { return "K.im"; } function run($c) { try { return json_encode($c()); } catch (Throwable $e) { return get_class($e) . ": " . $e->getMessage(); } } static function srun($c) { try { return json_encode($c()); } catch (Throwable $e) { return get_class($e) . ": " . $e->getMessage(); } } } class L extends K {} error_reporting(E_ALL & ~E_DEPRECATED); echo (new L)->run(fn() => Closure::bind(static function () { $a = [1]; return array_map(["parent", "sm"], [1]); }, null, L::class)()), "\n"; echo (new L)->run(fn() => (function () { $a = [1]; return array_map("static::sm", [1]); })->call(new K)), "\n"; echo (new L)->run(fn() => Closure::bind(static function () { $a = [1]; return array_map("static::sm", [1]); }, null, L::class)()), "\n"; echo (new L)->run(fn() => (function () { $a = [1]; return is_callable("self::sm"); })->call(new K)), "\n"; echo (new L)->run(fn() => Closure::bind(static function () { $a = [1]; return is_callable("self::sm"); }, null, L::class)()), "\n";"##, r##"["K.sm\/L"]
["K.sm\/K"]
["K.sm\/L"]
true
true"##, 0);
}

#[test]
fn c74_scope_word_callable_4() {
    check(r##"class G { static function sm($x = 0) { return "G.sm/" . static::class; } function im($x = 0) { return "G.im/" . static::class; } } class K extends G { static function sm($x = 0) { return "K.sm/" . static::class; } static function ks($x = 0) { return "K.ks"; } function im($x = 0) { return "K.im"; } function run($c) { try { return json_encode($c()); } catch (Throwable $e) { return get_class($e) . ": " . $e->getMessage(); } } static function srun($c) { try { return json_encode($c()); } catch (Throwable $e) { return get_class($e) . ": " . $e->getMessage(); } } } class L extends K {} error_reporting(E_ALL & ~E_DEPRECATED); echo (new L)->run(fn() => (function () { $a = [1]; return is_callable(["parent", "sm"]); })->call(new K)), "\n"; echo (new L)->run(fn() => Closure::bind(static function () { $a = [1]; return is_callable(["parent", "sm"]); }, null, L::class)()), "\n"; echo (new L)->run(fn() => (function () { $a = [1]; return is_callable("static::ks"); })->call(new K)), "\n"; echo (new L)->run(fn() => Closure::bind(static function () { $a = [1]; return is_callable("static::ks"); }, null, L::class)()), "\n"; echo (new L)->run(fn() => (function () { $a = [1]; return call_user_func_array("parent::sm", [1]); })->call(new K)), "\n";"##, r##"true
true
true
true
"G.sm\/K""##, 0);
}

#[test]
fn c74_scope_word_callable_5() {
    check(r##"class G { static function sm($x = 0) { return "G.sm/" . static::class; } function im($x = 0) { return "G.im/" . static::class; } } class K extends G { static function sm($x = 0) { return "K.sm/" . static::class; } static function ks($x = 0) { return "K.ks"; } function im($x = 0) { return "K.im"; } function run($c) { try { return json_encode($c()); } catch (Throwable $e) { return get_class($e) . ": " . $e->getMessage(); } } static function srun($c) { try { return json_encode($c()); } catch (Throwable $e) { return get_class($e) . ": " . $e->getMessage(); } } } class L extends K {} error_reporting(E_ALL & ~E_DEPRECATED); echo (new L)->run(fn() => Closure::bind(static function () { $a = [1]; return call_user_func_array("parent::sm", [1]); }, null, L::class)()), "\n"; echo (new L)->run(fn() => (function () { $a = [1]; return usort($a, "self::ks"); })->call(new K)), "\n"; echo (new L)->run(fn() => Closure::bind(static function () { $a = [1]; return usort($a, "self::ks"); }, null, L::class)()), "\n"; echo (new L)->run(fn() => (function () { $a = [1]; return call_user_func("self::nope"); })->call(new K)), "\n"; echo (new L)->run(fn() => Closure::bind(static function () { $a = [1]; return call_user_func("self::nope"); }, null, L::class)()), "\n";"##, r##""K.sm\/L"
true
true
TypeError: call_user_func(): Argument #1 ($callback) must be a valid callback, class K does not have a method "nope"
TypeError: call_user_func(): Argument #1 ($callback) must be a valid callback, class L does not have a method "nope""##, 0);
}

#[test]
fn c74_scope_word_callable_6() {
    check(r##"class G { static function sm($x = 0) { return "G.sm/" . static::class; } function im($x = 0) { return "G.im/" . static::class; } } class K extends G { static function sm($x = 0) { return "K.sm/" . static::class; } static function ks($x = 0) { return "K.ks"; } function im($x = 0) { return "K.im"; } function run($c) { try { return json_encode($c()); } catch (Throwable $e) { return get_class($e) . ": " . $e->getMessage(); } } static function srun($c) { try { return json_encode($c()); } catch (Throwable $e) { return get_class($e) . ": " . $e->getMessage(); } } } class L extends K {} error_reporting(E_ALL & ~E_DEPRECATED); echo (new L)->run(fn() => (function () { $a = [1]; return array_map("parent::nope", [1]); })->call(new K)), "\n"; echo (new L)->run(fn() => Closure::bind(static function () { $a = [1]; return array_map("parent::nope", [1]); }, null, L::class)()), "\n"; echo (new L)->run(fn() => (function () { $a = [1]; return Closure::fromCallable("self::sm")(); })->call(new K)), "\n"; echo (new L)->run(fn() => Closure::bind(static function () { $a = [1]; return Closure::fromCallable("self::sm")(); }, null, L::class)()), "\n"; echo (new L)->run(fn() => (function () { $a = [1]; return Closure::fromCallable(["parent", "sm"])(); })->call(new K)), "\n";"##, r##"TypeError: array_map(): Argument #1 ($callback) must be a valid callback or null, class G does not have a method "nope"
TypeError: array_map(): Argument #1 ($callback) must be a valid callback or null, class K does not have a method "nope"
"K.sm\/K"
"K.sm\/L"
"G.sm\/K""##, 0);
}

#[test]
fn c74_scope_word_callable_7() {
    check(r##"class G { static function sm($x = 0) { return "G.sm/" . static::class; } function im($x = 0) { return "G.im/" . static::class; } } class K extends G { static function sm($x = 0) { return "K.sm/" . static::class; } static function ks($x = 0) { return "K.ks"; } function im($x = 0) { return "K.im"; } function run($c) { try { return json_encode($c()); } catch (Throwable $e) { return get_class($e) . ": " . $e->getMessage(); } } static function srun($c) { try { return json_encode($c()); } catch (Throwable $e) { return get_class($e) . ": " . $e->getMessage(); } } } class L extends K {} error_reporting(E_ALL & ~E_DEPRECATED); echo (new L)->run(fn() => Closure::bind(static function () { $a = [1]; return Closure::fromCallable(["parent", "sm"])(); }, null, L::class)()), "\n"; echo (new L)->run(fn() => (function () { $a = [1]; return ("self::sm")(); })->call(new K)), "\n"; echo (new L)->run(fn() => Closure::bind(static function () { $a = [1]; return ("self::sm")(); }, null, L::class)()), "\n"; echo (new L)->run(fn() => (function () { $a = [1]; return (["static", "sm"])(); })->call(new K)), "\n"; echo (new L)->run(fn() => Closure::bind(static function () { $a = [1]; return (["static", "sm"])(); }, null, L::class)()), "\n";"##, r##""K.sm\/L"
Error: Class "self" not found
Error: Class "self" not found
Error: Class "static" not found
Error: Class "static" not found"##, 0);
}

#[test]
fn c74_scope_word_callable_8() {
    check(r##"class G { static function sm($x = 0) { return "G.sm/" . static::class; } function im($x = 0) { return "G.im/" . static::class; } } class K extends G { static function sm($x = 0) { return "K.sm/" . static::class; } static function ks($x = 0) { return "K.ks"; } function im($x = 0) { return "K.im"; } function run($c) { try { return json_encode($c()); } catch (Throwable $e) { return get_class($e) . ": " . $e->getMessage(); } } static function srun($c) { try { return json_encode($c()); } catch (Throwable $e) { return get_class($e) . ": " . $e->getMessage(); } } } class L extends K {} error_reporting(E_ALL & ~E_DEPRECATED); echo (new L)->run(fn() => (function () { $a = [1]; return array_filter([1], "self::ks"); })->call(new K)), "\n"; echo (new L)->run(fn() => Closure::bind(static function () { $a = [1]; return array_filter([1], "self::ks"); }, null, L::class)()), "\n"; echo (new L)->run(fn() => (function () { $a = [1]; return call_user_func("SELF::sm"); })->call(new K)), "\n"; echo (new L)->run(fn() => Closure::bind(static function () { $a = [1]; return call_user_func("SELF::sm"); }, null, L::class)()), "\n"; echo (new L)->run(fn() => (function () { $a = [1]; return is_callable("self::sm", true); })->call(new K)), "\n";"##, r##"[1]
[1]
"K.sm\/K"
"K.sm\/L"
true"##, 0);
}

#[test]
fn c74_scope_word_callable_9() {
    check(r##"class G { static function sm($x = 0) { return "G.sm/" . static::class; } function im($x = 0) { return "G.im/" . static::class; } } class K extends G { static function sm($x = 0) { return "K.sm/" . static::class; } static function ks($x = 0) { return "K.ks"; } function im($x = 0) { return "K.im"; } function run($c) { try { return json_encode($c()); } catch (Throwable $e) { return get_class($e) . ": " . $e->getMessage(); } } static function srun($c) { try { return json_encode($c()); } catch (Throwable $e) { return get_class($e) . ": " . $e->getMessage(); } } } class L extends K {} error_reporting(E_ALL & ~E_DEPRECATED); echo (new L)->run(fn() => Closure::bind(static function () { $a = [1]; return is_callable("self::sm", true); }, null, L::class)()), "\n"; echo (new L)->run(fn() => (function () { $a = [1]; return array_map(["self", "im"], [1]); })->call(new K)), "\n"; echo (new L)->run(fn() => Closure::bind(static function () { $a = [1]; return array_map(["self", "im"], [1]); }, null, L::class)()), "\n"; echo (new L)->run(fn() => (function () { $a = [1]; return call_user_func("parent::im"); })->call(new K)), "\n"; echo (new L)->run(fn() => Closure::bind(static function () { $a = [1]; return call_user_func("parent::im"); }, null, L::class)()), "\n";"##, r##"true
["K.im"]
TypeError: array_map(): Argument #1 ($callback) must be a valid callback or null, non-static method L::im() cannot be called statically
"G.im\/K"
TypeError: call_user_func(): Argument #1 ($callback) must be a valid callback, non-static method K::im() cannot be called statically"##, 0);
}

#[test]
fn c74_scope_word_callable_10() {
    check(r##"class G { static function sm($x = 0) { return "G.sm/" . static::class; } function im($x = 0) { return "G.im/" . static::class; } } class K extends G { static function sm($x = 0) { return "K.sm/" . static::class; } static function ks($x = 0) { return "K.ks"; } function im($x = 0) { return "K.im"; } function run($c) { try { return json_encode($c()); } catch (Throwable $e) { return get_class($e) . ": " . $e->getMessage(); } } static function srun($c) { try { return json_encode($c()); } catch (Throwable $e) { return get_class($e) . ": " . $e->getMessage(); } } } class L extends K {} set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; }); echo (new L)->run(fn() => (function () { $a = [1]; return call_user_func("self::sm"); })->call(new K)), "\n"; echo (new L)->run(fn() => (function () { $a = [1]; return call_user_func(["parent", "sm"]); })->call(new K)), "\n"; echo (new L)->run(fn() => (function () { $a = [1]; return array_map("static::sm", [1]); })->call(new K)), "\n"; echo (new L)->run(fn() => (function () { $a = [1]; return is_callable("self::sm"); })->call(new K)), "\n";"##, r##"[E8192:Use of "self" in callables is deprecated]"K.sm\/K"
[E8192:Use of "parent" in callables is deprecated]"G.sm\/K"
[E8192:Use of "static" in callables is deprecated]["K.sm\/K"]
[E8192:Use of "self" in callables is deprecated]true"##, 0);
}

#[test]
fn c74_scope_word_callable_11() {
    check(r##"class G { static function sm($x = 0) { return "G.sm/" . static::class; } function im($x = 0) { return "G.im/" . static::class; } } class K extends G { static function sm($x = 0) { return "K.sm/" . static::class; } static function ks($x = 0) { return "K.ks"; } function im($x = 0) { return "K.im"; } function run($c) { try { return json_encode($c()); } catch (Throwable $e) { return get_class($e) . ": " . $e->getMessage(); } } static function srun($c) { try { return json_encode($c()); } catch (Throwable $e) { return get_class($e) . ": " . $e->getMessage(); } } } class L extends K {} set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; }); echo (new L)->run(fn() => (function () { $a = [1]; return is_callable(["parent", "sm"]); })->call(new K)), "\n"; echo (new L)->run(fn() => (function () { $a = [1]; return Closure::fromCallable("self::sm")(); })->call(new K)), "\n"; echo (new L)->run(fn() => (function () { $a = [1]; return Closure::fromCallable(["static", "sm"])(); })->call(new K)), "\n"; echo (new L)->run(fn() => (function () { $a = [1]; return usort($a, "self::ks"); })->call(new K)), "\n";"##, r##"[E8192:Use of "parent" in callables is deprecated]true
[E8192:Use of "self" in callables is deprecated]"K.sm\/K"
[E8192:Use of "static" in callables is deprecated]"K.sm\/K"
[E8192:Use of "self" in callables is deprecated]true"##, 0);
}

#[test]
fn c74_scope_word_callable_12() {
    check(r##"class G { static function sm($x = 0) { return "G.sm/" . static::class; } function im($x = 0) { return "G.im/" . static::class; } } class K extends G { static function sm($x = 0) { return "K.sm/" . static::class; } static function ks($x = 0) { return "K.ks"; } function im($x = 0) { return "K.im"; } function run($c) { try { return json_encode($c()); } catch (Throwable $e) { return get_class($e) . ": " . $e->getMessage(); } } static function srun($c) { try { return json_encode($c()); } catch (Throwable $e) { return get_class($e) . ": " . $e->getMessage(); } } } class L extends K {} set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; }); echo (new L)->run(fn() => (function () { $a = [1]; return call_user_func_array("parent::sm", [1]); })->call(new K)), "\n"; echo (new L)->run(fn() => (function () { $a = [1]; return array_map("SELF::sm", [1]); })->call(new K)), "\n"; echo (new L)->run(fn() => (function () { $a = [1]; return array_filter([1, 2], "self::ks"); })->call(new K)), "\n"; echo (new L)->run(fn() => (function () { $a = [1]; return is_callable("parent::nope"); })->call(new K)), "\n";"##, r##"[E8192:Use of "parent" in callables is deprecated]"G.sm\/K"
[E8192:Use of "self" in callables is deprecated]["K.sm\/K"]
[E8192:Use of "self" in callables is deprecated][1,2]
[E8192:Use of "parent" in callables is deprecated]false"##, 0);
}

#[test]
fn c74_scope_word_callable_13() {
    check(r##"class G { static function sm($x = 0) { return "G.sm/" . static::class; } function im($x = 0) { return "G.im/" . static::class; } } class K extends G { static function sm($x = 0) { return "K.sm/" . static::class; } static function ks($x = 0) { return "K.ks"; } function im($x = 0) { return "K.im"; } function run($c) { try { return json_encode($c()); } catch (Throwable $e) { return get_class($e) . ": " . $e->getMessage(); } } static function srun($c) { try { return json_encode($c()); } catch (Throwable $e) { return get_class($e) . ": " . $e->getMessage(); } } } class L extends K {} set_error_handler(function ($n, $s) { echo "[E$n:$s]"; return true; }); echo (new L)->run(fn() => (function () { $a = [1]; return call_user_func("parent::nope"); })->call(new K)), "\n";"##, r##"[E8192:Use of "parent" in callables is deprecated]TypeError: call_user_func(): Argument #1 ($callback) must be a valid callback, class G does not have a method "nope""##, 0);
}
