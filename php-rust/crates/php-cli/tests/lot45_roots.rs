//! S-195, lot 45: float keys speak on quiet reads; a static method has no $this; a non-public __invoke called as a value; the called class of a callable naming a class; __callStatic keeps the called class.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn float_key_quiet_reads() {
    check(r##"$a = [9 => 'nine', 0 => 'z']; $f = 9.5; $big = 1e30; $n = NAN; echo $a[$f] ?? 'D', "\n"; var_dump(isset($a[$f]), empty($a[$f]), isset($a[9.0]), isset($a[$big]), isset($a[$n]), $a[$big] ?? 'D');"##, r##"Deprecated: Implicit conversion from float 9.5 to int loses precision in Command line code on line 1
nine

Deprecated: Implicit conversion from float 9.5 to int loses precision in Command line code on line 1

Deprecated: Implicit conversion from float 9.5 to int loses precision in Command line code on line 1

Warning: The float 1.0E+30 is not representable as an int, cast occurred in Command line code on line 1

Warning: The float NAN is not representable as an int, cast occurred in Command line code on line 1

Deprecated: Implicit conversion from float NAN to int loses precision in Command line code on line 1

Warning: The float 1.0E+30 is not representable as an int, cast occurred in Command line code on line 1
bool(true)
bool(false)
bool(true)
bool(false)
bool(true)
string(1) "D""##, 0);
}

#[test]
fn float_key_string_offset() {
    check(r##"$s = "hello"; $f = 1.5; $big = 1e30; var_dump(isset($s[$f]), isset($s[1.0]), $s[$f] ?? 'D', isset($s[$big]));"##, r##"Deprecated: Implicit conversion from float 1.5 to int loses precision in Command line code on line 1

Warning: The float 1.0E+30 is not representable as an int, cast occurred in Command line code on line 1

Deprecated: Implicit conversion from float 1.0E+30 to int loses precision in Command line code on line 1
bool(true)
bool(true)
string(1) "e"
bool(false)"##, 0);
}

#[test]
fn float_key_exists_and_unset() {
    check(r##"$a = [9 => 'nine']; $f = 9.5; $big = 1e30; var_dump(array_key_exists($f, $a), array_key_exists(9.0, $a), array_key_exists($big, $a)); unset($a[$f]); var_dump($a); $b = [[1 => 1]]; $g = 1.7; unset($b[0][$g]); var_dump($b, isset($b[0][$g]));"##, r##"Deprecated: Implicit conversion from float 9.5 to int loses precision in Command line code on line 1

Warning: The float 1.0E+30 is not representable as an int, cast occurred in Command line code on line 1
bool(true)
bool(true)
bool(false)

Deprecated: Implicit conversion from float 9.5 to int loses precision in Command line code on line 1
array(0) {
}

Deprecated: Implicit conversion from float 1.7 to int loses precision in Command line code on line 1

Deprecated: Implicit conversion from float 1.7 to int loses precision in Command line code on line 1
array(1) {
  [0]=>
  array(0) {
  }
}
bool(false)"##, 0);
}

#[test]
fn static_method_has_no_this() {
    check(r##"class A { public $v = 1; static function s() { var_dump(isset($this), static::class, get_called_class()); } static function u() { try { return $this->v; } catch (Error $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } } function i() { self::s(); static::s(); $this->s(); $this::s(); self::u(); } } class B extends A { function j() { parent::s(); parent::i(); } } $a = new A; $a->s(); $a->u(); $a->i(); (new B)->j(); $m = 's'; $a->$m(); call_user_func([new B, 's']); $c = (new B)->s(...); $c();"##, r##"bool(false)
string(1) "A"
string(1) "A"
Error: Using $this when not in object context
bool(false)
string(1) "A"
string(1) "A"
bool(false)
string(1) "A"
string(1) "A"
bool(false)
string(1) "A"
string(1) "A"
bool(false)
string(1) "A"
string(1) "A"
Error: Using $this when not in object context
bool(false)
string(1) "B"
string(1) "B"
bool(false)
string(1) "B"
string(1) "B"
bool(false)
string(1) "B"
string(1) "B"
bool(false)
string(1) "B"
string(1) "B"
bool(false)
string(1) "B"
string(1) "B"
Error: Using $this when not in object context
bool(false)
string(1) "A"
string(1) "A"
bool(false)
string(1) "B"
string(1) "B"
bool(false)
string(1) "B"
string(1) "B""##, 0);
}

#[test]
fn static_method_closure_and_calls() {
    check(r##"class A { public $v = 1; static function cl() { return function() { return isset($this); }; } static function ns() { try { self::inst(); } catch (Error $e) { echo $e->getMessage(), "\n"; } } function inst() { echo "inst\n"; } static function gen() { yield isset($this); } static function bt() { $t = debug_backtrace()[0]; echo $t['class'], $t['type'], $t['function'], isset($t['object']) ? ' obj' : ' noobj', "\n"; } function i() { var_dump((self::cl())()); self::ns(); foreach (self::gen() as $g) var_dump($g); $this->bt(); self::bt(); } } (new A)->i(); var_dump(((new A)->cl())());"##, r##"bool(false)
Non-static method A::inst() cannot be called statically
bool(false)
A::bt noobj
A::bt noobj
bool(false)"##, 0);
}

#[test]
fn static_method_entry_diag_line() {
    check(r##"set_error_handler(function($n, $s, $f, $l) { echo "[$n:$s@$l]"; return true; });
class D { static function s(int ...$r) { return count($r); }
  static function t(int ...$r) {
    return count($r);
  } function i($f) { return $this->s($f) + self::t($f) + D::s($f); } }
$f = 1.0; $g = "5"; var_dump((new D)->i($f), D::s(k: $g));"##, r##"int(3)
int(1)"##, 0);
}

#[test]
fn static_method_trait_enum() {
    check(r##"trait T { static function ts() { var_dump(isset($this)); } } class U { use T; function k() { $this->ts(); self::ts(); } } (new U)->k(); enum E { case X; static function es() { var_dump(isset($this)); } function k() { $this->es(); self::es(); } } E::X->k();"##, r##"bool(false)
bool(false)
bool(false)
bool(false)"##, 0);
}

#[test]
fn nonpublic_invoke_as_value() {
    check(r##"class P { private function __invoke($x = 1) { echo "inv $x\n"; } } class Q { protected function __invoke() { echo "prot\n"; } } class R extends P {} $p = @new P; $p(5); $q = new Q; $q(); var_dump(is_callable($p)); call_user_func($p, 7); array_map($p, [1]); $f = $p(...); $f(9); $g = Closure::fromCallable($p); $g(3); $r = new R; $r(4); try { $p->__invoke(2); } catch (Error $e) { echo $e->getMessage(), "\n"; }"##, r##"Warning: The magic method P::__invoke() must have public visibility in Command line code on line 1

Warning: The magic method Q::__invoke() must have public visibility in Command line code on line 1
inv 5
prot
bool(true)
inv 7
inv 1
inv 9
inv 3
inv 4
Call to private method P::__invoke() from global scope"##, 0);
}

#[test]
fn callable_naming_class_adopts_object() {
    check(r##"class P { static function sm($x = 0) { return static::class; } function via() { $r = []; $r[] = call_user_func("P::sm"); $r[] = call_user_func(['P', 'sm']); $f = "P::sm"; $r[] = $f(); $f = ['P', 'sm']; $r[] = $f(); $r[] = array_map("P::sm", [1])[0]; $r[] = array_map(['P', 'sm'], [1])[0]; $r[] = P::sm(); $c = 'P'; $r[] = $c::sm(); $r[] = 'P::sm'(...)(); $r[] = Closure::fromCallable('P::sm')(); $r[] = call_user_func_array("P::sm", []); $r[] = call_user_func([$this, 'sm']); return implode(',', $r); } static function sv() { return call_user_func("P::sm") . call_user_func(['P', 'sm']); } } class K extends P {} class Z { function via() { return call_user_func("P::sm") . call_user_func([new P, 'sm']); } } echo (new K)->via(), "\n", (new P)->via(), "\n", K::sv(), (new K)->sv(), (new Z)->via(), "\n";"##, r##"K,K,P,P,K,K,P,P,P,K,K,K
P,P,P,P,P,P,P,P,P,P,P,P
PPPPPP"##, 0);
}

#[test]
fn callstatic_keeps_called_class() {
    check(r##"class P { static function __callStatic($n, $a) { return "cs:$n:" . static::class; } static function s5() { return (fn() => self::zz())(); } static function s6() { return (function() { return static::zz(); })(); } static function s7() { return self::zz() . '|' . static::zz() . '|' . P::zz(); } function v() { return self::s5() . '|' . static::s6() . '|' . $this->s7(); } } class K extends P {} echo K::s5(), "\n", K::s6(), "\n", K::s7(), "\n", (new K)->v(), "\n", P::s5(), "\n";"##, r##"cs:zz:K
cs:zz:K
cs:zz:K|cs:zz:K|cs:zz:P
cs:zz:K|cs:zz:K|cs:zz:K|cs:zz:K|cs:zz:P
cs:zz:P"##, 0);
}
