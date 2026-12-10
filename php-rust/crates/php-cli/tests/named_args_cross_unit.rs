//! S-195 p.84 — named arguments to a function of another unit (eval, include, conditional declaration); a
//! by-reference parameter reached by name on a call bound at run time; a reference taken inside a scalar.
//! Expected output = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

#[test]
fn p84_x_unit_1() {
    let script = r##"function bar($a = 1, $b = 2) { return "$a-$b"; }
echo eval('return bar(b: 5);'), "\n"; eval('echo bar(b: 6, a: 0), "\n"; echo \\bar(b: 7), "\n"; $f = "bar"; echo $f(b: 8), "\n";'); echo "after\n";"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"1-5
0-6
1-7
1-8
after"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p84_x_unit_2() {
    let script = r##"eval('function late($a = 1, $b = 2) { return "$a-$b"; }'); echo late(b: 5), "\n"; if (true) { function cond($x = 1, $y = 2) { return "$x/$y"; } } echo cond(y: 9), "\n"; try { echo nofn(a: 1); } catch (Error $e) { echo $e->getMessage(), "\n"; }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"1-5
1/9
Call to undefined function nofn()"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p84_x_unit_ns() {
    let script = r##"file_put_contents(sys_get_temp_dir().'/p84inc.php', '<?php namespace N; function f(int $a, $b = "d", ...$rest) { return \\json_encode([$a, $b, $rest]); }'); include sys_get_temp_dir().'/p84inc.php'; echo \N\f(b: 1, a: 2), "\n"; echo \N\f(1, x: 5, y: 6), "\n"; try { echo \N\f(b: 1); } catch (Error $e) { echo get_class($e), ': ', $e->getMessage(), "\n"; } try { echo \N\f(1, zz: 3, a: 2); } catch (Error $e) { echo $e->getMessage(), "\n"; } try { echo \N\f(a: 'x'); } catch (Error $e) { echo get_class($e), "\n"; }"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"[2,1,[]]
[1,"d",{"x":5,"y":6}]
ArgumentCountError: N\f(): Argument #1 ($a) not passed
Named parameter $a overwrites previous argument
TypeError"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p84_x_unit_ns2() {
    let script = r##"namespace M; eval('namespace M; function g($p = 1, $q = 2) { return "$p:$q"; }'); echo g(q: 7), "\n"; echo \M\g(q: 8, p: 0), "\n"; try { echo undefined_here(q: 1); } catch (\Error $e) { echo $e->getMessage(), "\n"; } echo strlen(string: 'abc'), "\n";"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"1:7
0:8
Call to undefined function M\undefined_here()
3"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p84_x_unit_ref() {
    let script = r##"eval('function r(&$x, $inc = 1) { $x += $inc; }'); $v = 1; r(inc: 5, x: $v); echo $v, "\n"; r($v, inc: 2); echo $v, "\n"; $arr = ['k' => 1]; r(x: $arr['k']); echo $arr['k'], "\n";"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"6
8
2"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p84_x_unit_order() {
    let script = r##"eval('function s($a, $b = "B") { echo "$a$b\n"; }'); function side($t) { echo "[$t]"; return $t; } s(b: side('2'), a: side('1')); s(...['b' => 'y', 'a' => 'x']); s(side('p'), b: side('q'));"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"[2][1]12
xy
[p][q]pq"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p84_ref_dyn() {
    let script = r##"function r(&$x, $inc = 1) { $x += $inc; } $v = 1; r(inc: 5, x: $v); echo $v, "\n"; $f = 'r'; $f(inc: 2, x: $v); echo $v, "\n"; $c = function(&$q, $z = 0) { $q = 'set'; }; $c(z: 1, q: $w); var_dump($w);"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"6
8
string(3) "set""##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p84_ref_methods() {
    let script = r##"class K { function m(&$a, $b = 0) { $a = "m$b"; } static function s(&$a, $b = 0) { $a = "s$b"; } function __construct(&$z = null, $y = 0) { $z = "c$y"; } } $k = new K; $k->m(b: 1, a: $v1); $n = 'm'; $k->$n(b: 2, a: $v2); K::s(b: 3, a: $v3); $cn = 'K'; $cn::s(b: 4, a: $v4); new K(y: 5, z: $v5); new $cn(y: 6, z: $v6); call_user_func_array([$k, 'm'], ['b' => 7, 'a' => &$v7]); var_dump($v1, $v2, $v3, $v4, $v5, $v6, $v7);"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"string(2) "m1"
string(2) "m2"
string(2) "s3"
string(2) "s4"
string(2) "c5"
string(2) "c6"
string(2) "m7""##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p84_ref_spread_named() {
    let script = r##"function r(&$x, $inc = 1) { $x += $inc; } $v = 1; $f = 'r'; $c = function(&$x, $inc = 1) { $x += $inc; }; $f($v, ...['inc' => 4]); echo $v, "\n"; $c($v, ...['inc' => 4]); echo $v, "\n";"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"5
9"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p84_ref_named() {
    let script = r##"function r(&$x, $inc = 1) { $x += $inc; } $v = 1; $f = 'r'; $c = function(&$x, $inc = 1) { $x += $inc; }; $f(x: $v); echo $v, "\n"; $c(x: $v); echo $v, "\n";"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"2
3"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p84_byval_kept() {
    let script = r##"function byv($a, ...$rest) { $a[] = 1; $rest[0] = 'changed'; return count($a); } $x = [0]; $y = 'keep'; $f = 'byv'; var_dump($f($x, $y, ...[])); var_dump($x, $y); $z = $x; $w = fn($p, ...$q) => $p; $r = $w($z, ...[]); $r[] = 5; var_dump(count($z));"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"int(2)
array(1) {
  [0]=>
  int(0)
}
string(4) "keep"
int(1)"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p84_ref_place() {
    let script = r##"function tw(array $a, $k = 0) { $a[] = 1; return count($a); } $arr = [1]; $f = 'tw'; $f(a: $arr); $f(k: 1, a: $arr); var_dump(count($arr)); $cp = $arr; $h = function(&$a) { $a[] = 'x'; }; $h(a: $arr); var_dump(count($arr), count($cp)); class Q { public $p = [1]; function go() { $f = function(&$z) { $z = 2; }; $f(z: $this->p); return $this->p; } } var_dump((new Q)->go());"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"int(1)
int(2)
int(1)
int(2)"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p84_ref_method_mix() {
    let script = r##"class K { function m(&$a, $b = 0) { $a = "m$b"; } function bv($a, $b = 0) { $a[] = 1; return count($a); } static function s(&$a, $b = 0) { $a = "s$b"; } function __construct(&$z = null, $y = 0) { $z = "c$y"; } function self1() { $this->m($q, b: 8); self::s($r, b: 9); static::s(b: 10, a: $t); return [$q, $r, $t]; } } $k = new K; $k->m($p1, b: 1); K::s($p2, b: 2); new K($p3, y: 3); $arr = [1]; var_dump($k->bv($arr, b: 1), $k->bv(b: 1, a: $arr), count($arr)); var_dump($p1, $p2, $p3, $k->self1()); $k?->m(b: 4, a: $p4); var_dump($p4);"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"int(2)
int(2)
int(1)
string(2) "m1"
string(2) "s2"
string(2) "c3"
array(3) {
  [0]=>
  string(2) "m8"
  [1]=>
  string(2) "s9"
  [2]=>
  string(3) "s10"
}
string(2) "m4""##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p84_scalar_ref() {
    let script = r##"function rr(&$a){ $a = 5; }
function t($f){try{$r=$f();echo "ok ",json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
t(function(){$x=1; rr($x[0]); return $x;});
t(function(){$x='str'; rr($x[0]); return $x;});
t(function(){$x=''; rr($x[0]); return $x;});
t(function(){$x=null; rr($x[0]); return $x;});
t(function(){$x=true; rr($x[0]); return $x;});
t(function(){$x=1.5; rr($x['k']['j']); return $x;});
t(function(){$x=[1]; rr($x[0][1]); return $x;});
t(function(){$x=['a'=>'s']; rr($x['a'][0]); return $x;});
t(function(){$x=1; rr($x[]); return $x;});
t(function(){$x='s'; rr($x[]); return $x;});
t(function(){$x=1; $r=&$x[0]; return $x;});
t(function(){$x='ab'; $r=&$x[1]; return $x;});
t(function(){$x=5; foreach ($x[0] as &$v) {} return $x;});
t(function(){$x=2; $y=[&$x['k']]; return $x;});
t(function(){$o=new stdClass; $o->p=3; rr($o->p[0]); return $o->p;});
t(function(){$x=1; $f=function() use (&$x) { rr($x[2]); }; $f(); return $x;});
t(function(){$x=new ArrayObject([1]); rr($x[0]); return count($x);});
t(function(){$x=7; preg_match('/a/', 'a', $x[0]); return $x;});
t(function(){$x=7; $c='rr'; $c($x[1]); return $x;});
t(function(){static $s=4; rr($s[0]); return $s;});
t(function(){$x=1; $x[0][1] = &$x; return 1;});
t(function(){$x=1; global $gq; $gq=9; rr($gq[0]); return $gq;});"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"Error: Cannot use a scalar value as an array
Error: Cannot create references to/from string offsets
Error: Cannot create references to/from string offsets
ok [5]
Error: Cannot use a scalar value as an array
Error: Cannot use a scalar value as an array
Error: Cannot use a scalar value as an array
Error: Cannot create references to/from string offsets
Error: Cannot use a scalar value as an array
Error: [] operator not supported for strings
Error: Cannot use a scalar value as an array
Error: Cannot create references to/from string offsets
Error: Cannot use a scalar value as an array
Error: Cannot use a scalar value as an array
Error: Cannot use a scalar value as an array
Error: Cannot use a scalar value as an array
ok 1
Error: Cannot use a scalar value as an array
Error: Cannot use a scalar value as an array
Error: Cannot use a scalar value as an array
Error: Cannot use a scalar value as an array
Error: Cannot use a scalar value as an array"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn p84_warn_kept() {
    let script = r##"set_error_handler(function($n, $s) { echo "[$s]"; return true; }); function bv($a, $b = 0) { return 1; } class N { function m($a, $b = 0) { return 2; } } $f = 'bv'; $f(b: $u1, a: 1); $f(a: $u3); (new N)->m(b: $u4, a: 1); function side() { echo "<side>"; return 1; } (new N)->m(a: $u5['k'], b: side()); $v = 1; var_dump($f(a: $v, b: $v = 9), $v);"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"[Undefined variable $u1][Undefined variable $u3][Undefined variable $u4][Undefined variable $u5][Trying to access array offset on null]<side>int(1)
int(9)"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}
