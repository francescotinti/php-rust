//! S-195, lot 47: the skipped tests of the runner — `(...)` where Zend refuses the closure, __halt_compiler() and a namespace statement inside a block, declare(encoding), include from a userland stream wrapper, auto_prepend_file, the variables of a unit included in a function when the main script has temporaries.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn fcc_new_expression() {
    check(r##"new Foo(...);"##, r##"Fatal error: Cannot create Closure for new expression in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn fcc_new_anonymous_class() {
    check(r##"$x = 1;
new class(...) {};"##, r##"Fatal error: Cannot create Closure for new expression in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn fcc_attribute_argument() {
    check(r##"#[A(...)]
final
class Foo {}"##, r##"Fatal error: Cannot create Closure as attribute argument in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn fcc_attribute_on_constant() {
    check(r##"class C {
 #[A(...)]
 const
 X = 1;
}"##, r##"Fatal error: Cannot create Closure as attribute argument in Command line code on line 4
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn fcc_nullsafe_direct() {
    check(r##"$a = null;
$a?->b(
...);"##, r##"Fatal error: Cannot combine nullsafe operator with Closure creation in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn fcc_nullsafe_chain() {
    check(r##"$a = null;
$a?->b
 ->c(...);"##, r##"Fatal error: Cannot combine nullsafe operator with Closure creation in Command line code on line 3
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn fcc_valid_forms() {
    check(r##"function foo() { return 1; } class A { function m() { return 2; } static function s() { return 3; } } $a = new A; $f = foo(...); $g = $a->m(...); $h = A::s(...); echo $f(), $g(), $h(), var_export($a?->m(), true);"##, r##"1232"##, 0);
}

#[test]
fn fcc_in_eval_is_fatal() {
    check(r##"echo "a"; eval('new Foo(...);'); echo "b";"##, r##"a
Fatal error: Cannot create Closure for new expression in Command line code(1) : eval()'d code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn halt_compiler_in_block() {
    check(r##"try { eval('if (true) { __HALT_COMPILER(); }'); } catch (CompileError $e) { echo get_class($e), ":", $e->getMessage(); }"##, r##"CompileError:__HALT_COMPILER() can only be used from the outermost scope"##, 0);
}

#[test]
fn halt_compiler_in_function() {
    check(r##"try { eval('function hf() { __halt_compiler(); }'); } catch (CompileError $e) { echo get_class($e), ":", $e->getMessage(); } echo "|"; eval('echo "top"; __halt_compiler(); junk {{{');"##, r##"CompileError:__HALT_COMPILER() can only be used from the outermost scope|top"##, 0);
}

#[test]
fn namespace_statement_in_braces() {
    check(r##"echo "a"; eval('namespace foo { class a {} namespace oops; }');"##, r##"a
Fatal error: Cannot mix bracketed namespace declarations with unbracketed namespace declarations in Command line code(1) : eval()'d code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn declare_encoding_not_literal() {
    check(r##"foreach (['declare(encoding=[]);', 'declare(encoding=M_PI);', 'declare(encoding=true);', 'declare(encoding=-1);'] as $c) { try { eval($c); } catch (CompileError $e) { echo get_class($e), ":", $e->getMessage(), "|"; } }"##, r##"CompileError:Encoding must be a literal|CompileError:Encoding must be a literal|CompileError:Encoding must be a literal|CompileError:Encoding must be a literal|"##, 0);
}

#[test]
fn declare_encoding_ignored() {
    check(r##"set_error_handler(function($n, $m) { echo "[E$n:$m]"; return true; }); declare(encoding="utf-8"); echo "x";"##, r##"Warning: declare(encoding=...) ignored because Zend multibyte feature is turned off by settings in Command line code on line 1

Fatal error: Encoding declaration pragma must be the very first statement in the script in Command line code on line 1
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn declare_encoding_not_first() {
    check(r##"echo "y";
declare(encoding="utf-8");
echo "x";"##, r##"Warning: declare(encoding=...) ignored because Zend multibyte feature is turned off by settings in Command line code on line 2

Fatal error: Encoding declaration pragma must be the very first statement in the script in Command line code on line 2
Stack trace:
#0 {main}"##, 255);
}

#[test]
fn include_from_wrapper() {
    check(r##"class W { public $context; static $f = []; private $b, $p; function stream_open($path, $mode, $o, &$op) { if (!isset(self::$f[$path])) return false; $this->b = self::$f[$path]; $this->p = 0; return true; } function stream_read($n) { $c = substr($this->b, $this->p, $n); $this->p += strlen($c); return $c; } function stream_eof() { return $this->p >= strlen($this->b); } function stream_stat() { return ["size" => strlen($this->b)]; } function stream_set_option($o, $a, $b) { return false; } function stream_close() {} } stream_wrapper_register("ww", "W"); W::$f["ww://a.php"] = '<?php echo "in:", __FILE__, ":", __LINE__, "\n"; function fromw() { return "fw"; } return 7;'; var_dump(include "ww://a.php"); echo fromw(), "\n"; var_dump(include_once "ww://a.php", include_once "ww://a.php", in_array("ww://a.php", get_included_files()));"##, r##"in:ww://a.php:1
int(7)
fw
bool(true)
bool(true)
bool(true)"##, 0);
}

#[test]
fn include_from_wrapper_open_fails() {
    check(r##"class W { public $context; static $f = []; private $b, $p; function stream_open($path, $mode, $o, &$op) { if (!isset(self::$f[$path])) return false; $this->b = self::$f[$path]; $this->p = 0; return true; } function stream_read($n) { $c = substr($this->b, $this->p, $n); $this->p += strlen($c); return $c; } function stream_eof() { return $this->p >= strlen($this->b); } function stream_stat() { return ["size" => strlen($this->b)]; } function stream_set_option($o, $a, $b) { return false; } function stream_close() {} } stream_wrapper_register("ww", "W"); set_error_handler(function($n, $m) { echo "[E$n:", preg_replace('/include_path=.*/', '', $m), "]"; return true; }); var_dump(include "ww://missing.php"); try { require "ww://missing.php"; } catch (Error $e) { echo preg_replace('/include_path=.*/', '', $e->getMessage()); }"##, r##"[E2:include(ww://missing.php): Failed to open stream: "W::stream_open" call failed][E2:include(): Failed opening 'ww://missing.php' for inclusion (]bool(false)
[E2:require(ww://missing.php): Failed to open stream: "W::stream_open" call failed]Failed opening required 'ww://missing.php' ("##, 0);
}

#[test]
fn include_from_wrapper_parse_error() {
    check(r##"class W { public $context; static $f = []; private $b, $p; function stream_open($path, $mode, $o, &$op) { if (!isset(self::$f[$path])) return false; $this->b = self::$f[$path]; $this->p = 0; return true; } function stream_read($n) { $c = substr($this->b, $this->p, $n); $this->p += strlen($c); return $c; } function stream_eof() { return $this->p >= strlen($this->b); } function stream_stat() { return ["size" => strlen($this->b)]; } function stream_set_option($o, $a, $b) { return false; } function stream_close() {} } stream_wrapper_register("ww", "W"); W::$f["ww://a.php"] = '<?php echo 1 +;'; try { include "ww://a.php"; } catch (ParseError $e) { echo get_class($e), ":", $e->getMessage(), ":", $e->getFile(), ":", $e->getLine(); }"##, r##"ParseError:syntax error, unexpected token ";":ww://a.php:1"##, 0);
}

#[test]
fn include_in_function_after_main_temporaries() {
    check(r##"class W { public $context; static $f = []; private $b, $p; function stream_open($path, $mode, $o, &$op) { if (!isset(self::$f[$path])) return false; $this->b = self::$f[$path]; $this->p = 0; return true; } function stream_read($n) { $c = substr($this->b, $this->p, $n); $this->p += strlen($c); return $c; } function stream_eof() { return $this->p >= strlen($this->b); } function stream_stat() { return ["size" => strlen($this->b)]; } function stream_set_option($o, $a, $b) { return false; } function stream_close() {} } stream_wrapper_register("ww", "W"); W::$f["ww://a.php"] = '<?php $x = 5; $y = 6; include "ww://b.php";'; W::$f["ww://b.php"] = '<?php echo "b sees ", $x ?? "none", "\n";'; function f() { $q = 0; include "ww://a.php"; echo $x, "\n"; var_dump(get_defined_vars()); } f(); include "ww://a.php"; var_dump($x, isset($GLOBALS["y"]));"##, r##"b sees 5
5
array(3) {
  ["q"]=>
  int(0)
  ["x"]=>
  int(5)
  ["y"]=>
  int(6)
}
b sees 5
int(5)
bool(true)"##, 0);
}

#[test]
fn one_letter_scheme_is_not_a_wrapper() {
    check(r##"class W { public $context; static $f = []; private $b, $p; function stream_open($path, $mode, $o, &$op) { if (!isset(self::$f[$path])) return false; $this->b = self::$f[$path]; $this->p = 0; return true; } function stream_read($n) { $c = substr($this->b, $this->p, $n); $this->p += strlen($c); return $c; } function stream_eof() { return $this->p >= strlen($this->b); } function stream_stat() { return ["size" => strlen($this->b)]; } function stream_set_option($o, $a, $b) { return false; } function stream_close() {} } stream_wrapper_register("w", "W"); W::$f["w://a.php"] = "x"; var_dump(@file_get_contents("w://a.php"), @include "w://a.php");"##, r##"bool(false)
bool(false)"##, 0);
}

#[test]
fn auto_prepend_file_runs_before_a_script_and_not_before_r_code() {
    let dir = std::env::temp_dir();
    let tag = std::process::id();
    let (pre, main) = (dir.join(format!("phpr-lot47-pre-{tag}.inc")), dir.join(format!("phpr-lot47-main-{tag}.php")));
    std::fs::write(&pre, "<?php echo \"pre|\";").unwrap();
    std::fs::write(&main, "<?php echo \"main|\", count(get_included_files()), \"|\", ini_get(\"auto_prepend_file\") === $argv[1] ? \"same\" : \"other\";").unwrap();
    let run = |args: &[&std::ffi::OsStr]| {
        let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-d").arg(format!("auto_prepend_file={}", pre.display())).args(args).output().expect("run phpr");
        (String::from_utf8_lossy(&out.stdout).into_owned(), out.status.code())
    };
    let script = run(&[main.as_os_str(), pre.as_os_str()]);
    let code = run(&["-r".as_ref(), "echo \"main\";".as_ref()]);
    std::fs::write(&pre, "<?php exit(\"Exiting...\\n\");").unwrap();
    let exits = run(&[main.as_os_str(), pre.as_os_str()]);
    let _ = (std::fs::remove_file(&pre), std::fs::remove_file(&main));
    assert_eq!(script, ("pre|main|2|same".to_string(), Some(0)));
    assert_eq!(code, ("main".to_string(), Some(0)));
    assert_eq!(exits, ("Exiting...\n".to_string(), Some(0)));
}
