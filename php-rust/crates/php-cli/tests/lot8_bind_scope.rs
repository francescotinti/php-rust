//! S-195, lot 8: Closure::bind/bindTo judge $newScope — unknown class warns and yields null, an array is a TypeError.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn lot8bd_bd_a() {
    check(r##"$c = function(){ return 1; }; var_dump($c->bindTo(new stdClass, "AAAABBBB")); var_dump(Closure::bind($c, null, "Nope"));"##, r##"Warning: Class "AAAABBBB" not found in Command line code on line 1
NULL

Warning: Class "Nope" not found in Command line code on line 1
NULL"##, 0);
}

#[test]
fn lot8bd_bd_b() {
    check(r##"$c = function(){}; $a = new stdClass; try { $c->bindTo($a, array()); } catch (TypeError $e) { echo $e->getMessage(), "\n"; } try { Closure::bind($c, $a, []); } catch (TypeError $e) { echo $e->getMessage(), "\n"; }"##, r##"Closure::bindTo(): Argument #2 ($newScope) must be of type object|string|null, array given
Closure::bind(): Argument #3 ($newScope) must be of type object|string|null, array given"##, 0);
}

#[test]
fn lot8bd_bd_c() {
    check(r##"$c = function(){ return 1; }; foreach ([5, 1.5, true] as $s) var_dump($c->bindTo(null, $s)); class Z { private $p = 4; } $g = function() { return $this->p; }; var_dump($g->bindTo(new Z, "Z")(), $g->bindTo(new Z, new Z)(), Closure::bind($g, new Z, "\\Z")(), get_class($c->bindTo(null, "static")), get_class($c->bindTo(null, null)));"##, r##"Warning: Class "5" not found in Command line code on line 1
NULL

Warning: Class "1.5" not found in Command line code on line 1
NULL

Warning: Class "1" not found in Command line code on line 1
NULL
int(4)
int(4)
int(4)
string(7) "Closure"
string(7) "Closure""##, 0);
}

#[test]
fn lot8bd_bd_d() {
    check(r##"spl_autoload_register(function($n) { echo "load $n\n"; if ($n === "Lz") { eval("class Lz { private \$p = 8; }"); } }); $g = function() { return $this->p; }; var_dump((new ReflectionFunction($g->bindTo(null, "Lz") ?? $g))->getClosureScopeClass()?->name); var_dump($g->bindTo(null, "Missing"));"##, r##"load Lz
string(2) "Lz"
load Missing

Warning: Class "Missing" not found in Command line code on line 1
NULL"##, 0);
}

#[test]
fn lot8bd_bd_e() {
    check(r##"trait TX { private $tx = 1; } class W { use TX; } $g = fn() => $this->tx; try { var_dump(Closure::bind($g, new W, "TX")()); } catch (Error $e) { echo $e->getMessage(), "\n"; } var_dump(Closure::bind($g, new W, "W")()); $c = function() {}; var_dump($c->bindTo(null, "STATIC"), get_class($c->bindTo(null, "static")));"##, r##"Cannot access private property W::$tx
int(1)

Warning: Class "STATIC" not found in Command line code on line 1
NULL
string(7) "Closure""##, 0);
}
