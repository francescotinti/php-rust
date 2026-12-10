//! S-195 p.93 — a Fiber suspends from any native depth (generator body, builtin callback, magic method,
//! destructor), on its own native stack (`php-fiber`), and resumes there from whatever depth the resumer is at.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn p93_fiber_native_0() {
    check(r##"function g() { $x = Fiber::suspend("in-gen"); yield $x; yield Fiber::suspend("again"); } $f = new Fiber(function () { foreach (g() as $v) { echo "got $v\n"; } return "done"; }); echo $f->start(), "\n"; echo $f->resume("A"), "\n"; $f->resume("B"); echo $f->getReturn(), "\n";"##, r##"in-gen
got A
again
got B
done"##, 0);
}

#[test]
fn p93_fiber_native_1() {
    check(r##"$f = new Fiber(function () { return array_map(function ($x) { return $x . Fiber::suspend($x); }, ["a", "b", "c"]); }); $v = $f->start(); while (!$f->isTerminated()) { echo "s:$v\n"; $v = $f->resume(strtoupper($v)); } echo implode(",", $f->getReturn()), "\n";"##, r##"s:a
s:b
s:c
aA,bB,cC"##, 0);
}

#[test]
fn p93_fiber_native_2() {
    check(r##"$f = new Fiber(function () { $a = [3, 1, 2]; usort($a, function ($x, $y) { Fiber::suspend("cmp"); return $x <=> $y; }); return $a; }); $n = 0; $f->start(); while (!$f->isTerminated()) { $n++; $f->resume(); } echo $n > 0 ? "suspended" : "none", " ", implode(",", $f->getReturn()), "\n";"##, r##"suspended 1,2,3"##, 0);
}

#[test]
fn p93_fiber_native_3() {
    check(r##"$f = new Fiber(function () { return call_user_func(function () { return call_user_func_array(function ($a) { return Fiber::suspend($a) + 1; }, [10]); }); }); echo $f->start(), "\n"; $f->resume(41); echo $f->getReturn(), "\n";"##, r##"10
42"##, 0);
}

#[test]
fn p93_fiber_native_4() {
    check(r##"class M { function __get($n) { return Fiber::suspend("get:$n"); } function __set($n, $v) { Fiber::suspend("set:$n"); } function __toString() { return (string) Fiber::suspend("str"); } function __call($n, $a) { return Fiber::suspend("call:$n"); } } $f = new Fiber(function () { $m = new M; $a = $m->x; $m->y = 1; $s = "<$m>"; $c = $m->foo(); return [$a, $s, $c]; }); $v = $f->start(); $i = 0; while (!$f->isTerminated()) { echo $v, "\n"; $v = $f->resume("r" . ++$i); } var_dump($f->getReturn());"##, r##"get:x
set:y
str
call:foo
array(3) {
  [0]=>
  string(2) "r1"
  [1]=>
  string(4) "<r3>"
  [2]=>
  string(2) "r4"
}"##, 0);
}

#[test]
fn p93_fiber_native_5() {
    check(r##"class D { function __destruct() { echo "dtor in\n"; Fiber::suspend("from-dtor"); echo "dtor out\n"; } } $f = new Fiber(function () { $d = new D; $d = null; echo "after\n"; return 1; }); echo $f->start(), "\n"; $f->resume(); echo $f->getReturn(), "\n";"##, r##"dtor in
from-dtor
dtor out
after
1"##, 0);
}

#[test]
fn p93_fiber_native_6() {
    check(r##"function deeper($f, $n) { return $n ? deeper($f, $n - 1) : $f->resume("deep"); } function st($f) { return $f->start(); } $f = new Fiber(function () { $r = array_map(fn($x) => Fiber::suspend($x), [1, 2, 3]); return $r; }); echo st($f), "\n"; echo deeper($f, 5), "\n"; echo $f->resume("top"), "\n"; deeper($f, 2); echo implode(",", $f->getReturn()), "\n";"##, r##"1
2
3
deep,top,deep"##, 0);
}

#[test]
fn p93_fiber_native_7() {
    check(r##"function a($f) { return b($f); } function b($f) { return c($f); } function c($f) { return $f->start(); } $f = new Fiber(function () { $o = []; foreach ((function () { yield Fiber::suspend(1); yield Fiber::suspend(2); })() as $v) { $o[] = $v; } return $o; }); echo a($f), "\n"; echo $f->resume("x"), "\n"; $f->resume("y"); echo implode(",", $f->getReturn()), "\n";"##, r##"1
2
x,y"##, 0);
}

#[test]
fn p93_fiber_native_8() {
    check(r##"$inner = new Fiber(function () { return array_map(fn($x) => Fiber::suspend("i$x"), [1, 2]); }); $outer = new Fiber(function () use ($inner) { $v = $inner->start(); while (!$inner->isTerminated()) { $v = $inner->resume(Fiber::suspend("o:$v")); } return $inner->getReturn(); }); $v = $outer->start(); while (!$outer->isTerminated()) { echo $v, "\n"; $v = $outer->resume(strtoupper($v)); } echo implode(",", $outer->getReturn()), "\n";"##, r##"o:i1
o:i2
O:I1,O:I2"##, 0);
}

#[test]
fn p93_fiber_native_9() {
    check(r##"$f = new Fiber(function () { try { array_map(function ($x) { Fiber::suspend($x); throw new RuntimeException("boom$x"); }, [1]); } catch (RuntimeException $e) { echo "caught ", $e->getMessage(), "\n"; } return "ok"; }); echo $f->start(), "\n"; $f->resume(); echo $f->getReturn(), "\n";"##, r##"1
caught boom1
ok"##, 0);
}

#[test]
fn p93_fiber_native_10() {
    check(r##"$f = new Fiber(function () { array_map(function ($x) { Fiber::suspend($x); throw new LogicException("out"); }, [1]); }); $f->start(); try { $f->resume(); } catch (LogicException $e) { echo "main caught ", $e->getMessage(), "\n"; } var_dump($f->isTerminated());"##, r##"main caught out
bool(true)"##, 0);
}

#[test]
fn p93_fiber_native_11() {
    check(r##"$fs = []; for ($i = 0; $i < 5; $i++) { $fs[$i] = new Fiber(function () use ($i) { $s = 0; foreach ((function () use ($i) { for ($k = 0; $k < 3; $k++) { yield Fiber::suspend("$i.$k"); } })() as $v) { $s += $v; } return $s; }); } $live = []; foreach ($fs as $i => $f) { echo $f->start(), " "; $live[$i] = $f; } $r = 0; while ($live) { foreach ($live as $i => $f) { $o = $f->resume(++$r); if ($f->isTerminated()) { echo "[$i=", $f->getReturn(), "] "; unset($live[$i]); } else { echo $o, " "; } } } echo "\n";"##, r##"0.0 1.0 2.0 3.0 4.0 0.1 1.1 2.1 3.1 4.1 0.2 1.2 2.2 3.2 4.2 [0=18] [1=21] [2=24] [3=27] [4=30]"##, 0);
}

#[test]
fn p93_fiber_native_12() {
    check(r##"function lvl($f, $n) { return $n ? lvl($f, $n - 1) : $f->resume($n); } $f = new Fiber(function () { $t = 0; for ($i = 0; $i < 4; $i++) { $t += Fiber::suspend($i); } return $t; }); $f->start(); lvl($f, 3); $f->resume(5); lvl($f, 1); $f->resume(7); echo $f->getReturn(), "\n"; echo (new Exception)->getTraceAsString(), "\n";"##, r##"12
#0 {main}"##, 0);
}

#[test]
fn p93_fiber_native_13() {
    check(r##"$f = new Fiber(function () { array_map(function ($x) { Fiber::suspend($x); echo count(debug_backtrace()) > 0 ? "bt\n" : "no\n"; }, [1]); }); function shallow($f) { $f->resume(); } $f->start(); shallow($f); echo "end\n";"##, r##"bt
end"##, 0);
}

#[test]
fn p93_fiber_native_14() {
    check(r##"declare(strict_types=1); class H implements ArrayAccess { public $d=[]; function offsetExists($k):bool{return isset($this->d[$k]);} function offsetGet($k):mixed{return $this->d[$k];} function offsetSet($k,$v):void{$this->d[$k]=$v;} function offsetUnset($k):void{} } class A { public float|string $fs="5"; public self|float|null $af=null; } $f=new Fiber(function(){ $h=new H; $m=new class { function __set($n,$v){ Fiber::suspend(1); } }; $h[0]=$m; $h[0]->zz=1; return 2; }); $f->start(); $b=new A; try { $b->af=6; $b->fs=5; echo "noerr\n"; } catch (TypeError $e) { echo $e->getMessage(), "\n"; } $f->resume(); var_dump($b->af, $b->fs, $f->getReturn());"##, r##"noerr
float(6)
float(5)
int(2)"##, 0);
}

#[test]
fn p93_fiber_native_15() {
    check(r##"declare(strict_types=1); function typed(int $x) { return $x; } $f=new Fiber(function(){ return array_map(function($v){ return Fiber::suspend($v); }, ["1"]); }); $f->start(); try { echo typed("5"), "\n"; } catch (TypeError $e) { echo "TypeError\n"; } $f->resume("r"); echo implode(",", $f->getReturn()), "\n";"##, r##"TypeError
r"##, 0);
}
