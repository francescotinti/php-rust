//! S-195, lot 5: a by-reference function returning a call — whether the call gave a reference is judged at run
//! time (functions, closures, methods, nullsafe); the reference goes on, a value is noticed.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn lot5rr_rr_a() {
    check(r##"function &foo() { static $var = "ok"; return $var; } function &bar() { return foo(); } $a =& bar(); echo "$a\n"; $a = "changed"; echo foo(), "\n";"##, r##"ok
changed"##, 0);
}

#[test]
fn lot5rr_rr_b() {
    check(r##"function val() { return 5; } function &bar() { return val(); } $a =& bar(); var_dump($a); $b = bar(); var_dump($b);"##, r##"Notice: Only variable references should be returned by reference in Command line code on line 1
int(5)

Notice: Only variable references should be returned by reference in Command line code on line 1
int(5)"##, 0);
}

#[test]
fn lot5rr_rr_c() {
    check(r##"class C { public $p = 1; function &get() { return $this->p; } function &via() { return $this->get(); } function &arg($x) { return $this->get(); } function val() { return 3; } function &bad() { return $this->val(); } static $s = 2; static function &sg() { return self::$s; } static function &sv() { return self::sg(); } } $o = new C; $r =& $o->via(); $r = 9; var_dump($o->p); $t =& $o->arg(1); $t = 10; var_dump($o->p); var_dump($o->bad());"##, r##"int(9)
int(10)

Notice: Only variable references should be returned by reference in Command line code on line 1
int(3)"##, 0);
}

#[test]
fn lot5rr_rr_d() {
    check(r##"$l = function &(&$x) { return $x = $x * $x; }; $y = 3; var_dump($l($y)); function &dyn() { $f = "strlen"; return $f("abc"); } var_dump(dyn()); function &clo() { $c = function &() { static $v = 1; return $v; }; return $c(); } $k =& clo(); var_dump($k);"##, r##"Notice: Only variable references should be returned by reference in Command line code on line 1
int(9)

Notice: Only variable references should be returned by reference in Command line code on line 1
int(3)
int(1)"##, 0);
}

#[test]
fn lot5rr_rr_e() {
    check(r##"function &g1() { return strlen("ab"); } function &g2() { return max(1, 2); } function &g3() { return 1 + 2; } function &g4() { return new stdClass; } function &g5() { return (function () { return 1; })(); } var_dump(g1(), g2(), g3(), g5()); var_dump(get_class(g4()));"##, r##"Notice: Only variable references should be returned by reference in Command line code on line 1

Notice: Only variable references should be returned by reference in Command line code on line 1

Notice: Only variable references should be returned by reference in Command line code on line 1

Notice: Only variable references should be returned by reference in Command line code on line 1
int(2)
int(2)
int(3)
int(1)

Notice: Only variable references should be returned by reference in Command line code on line 1
string(8) "stdClass""##, 0);
}

#[test]
fn lot5rr_rr_f() {
    check(r##"function &src() { static $a = [1, 2]; return $a; } function &mid() { return src(); } $r =& mid(); $r[] = 3; var_dump(src()); function &nul() { return undefined_fn_guard(); } function undefined_fn_guard() { return null; } var_dump(nul());"##, r##"array(3) {
  [0]=>
  int(1)
  [1]=>
  int(2)
  [2]=>
  int(3)
}

Notice: Only variable references should be returned by reference in Command line code on line 1
NULL"##, 0);
}

#[test]
fn lot5rr_rr_g() {
    check(r##"class A { private $d = ["k" => 1]; function &ref() { return $this->d; } } class B { function &pass(A $a) { return $a->ref(); } function &opt(?A $a) { return $a?->ref(); } } $a = new A; $b = new B; $x =& $b->pass($a); $x["k"] = 2; var_dump($a->ref()); var_dump($b->opt(null)); $y =& $b->opt($a); $y["k"] = 3; var_dump($a->ref());"##, r##"array(1) {
  ["k"]=>
  int(2)
}

Notice: Only variable references should be returned by reference in Command line code on line 1
NULL
array(1) {
  ["k"]=>
  int(3)
}"##, 0);
}

#[test]
fn lot5rr_rr_h() {
    check(r##"function &f() { static $v = 1; return $v; } function &g() { try { return f(); } finally { echo "fin\n"; } } $r =& g(); $r = 5; var_dump(f()); function &h($c) { if ($c) { return f(); } return f(); } $s =& h(true); $s = 6; var_dump(f());"##, r##"fin
int(5)
int(6)"##, 0);
}
