//! S-195, lot 42: by-reference parameters of builtin callbacks (warning, reference elements of array_map), #[NoDiscard] on __call/__callStatic, the computed name of -> in a constant expression is converted before the object is judged.
//! Expected output and exit code = PHP 8.5.7 on the same script.
//! Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

fn check(script: &str, expected: &str, code: i32) {
    let out = Command::new(env!("CARGO_BIN_EXE_phpr")).env_clear().arg("-r").arg(script).output().expect("run phpr");
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim(), expected.trim(), "script: {script}");
    assert_eq!(out.status.code(), Some(code), "script: {script}");
}

#[test]
fn callback_byref_warns() {
    check(r##"function ref(&$r){} class M { function m(&$r){} static function s(&$r){} } array_map('ref',[1]); $q=[1,2]; usort($q,function(&$a,$b){return 0;}); array_map([new M,'m'],[1]); array_map('M::s',[1]); array_filter([1], fn(&$x) => true); preg_replace_callback('/a/', function(&$m){ return 'b'; }, 'a'); echo "end";"##, r##"Warning: ref(): Argument #1 ($r) must be passed by reference, value given in Command line code on line 1

Warning: {closure:Command line code:1}(): Argument #1 ($a) must be passed by reference, value given in Command line code on line 1

Warning: M::m(): Argument #1 ($r) must be passed by reference, value given in Command line code on line 1

Warning: M::s(): Argument #1 ($r) must be passed by reference, value given in Command line code on line 1

Warning: {closure:Command line code:1}(): Argument #1 ($x) must be passed by reference, value given in Command line code on line 1

Warning: {closure:Command line code:1}(): Argument #1 ($m) must be passed by reference, value given in Command line code on line 1
end"##, 0);
}

#[test]
fn callback_byref_quiet() {
    check(r##"$arr=[1,2]; array_walk($arr, function(&$v, $k){ $v++; }); var_dump($arr); $q=[2,1]; usort($q, fn($a,$b)=>$a<=>$b); echo implode(',', $q), implode(',', array_map(fn($x)=>$x+1, [1])); function ref(&$r){} $z=1; call_user_func_array('ref', [&$z]); call_user_func('ref', 1); echo "end";"##, r##"array(2) {
  [0]=>
  int(2)
  [1]=>
  int(3)
}
1,22
Warning: ref(): Argument #1 ($r) must be passed by reference, value given in Command line code on line 1
end"##, 0);
}

#[test]
fn array_map_ref_element() {
    check(r##"function d($v){return gettype($v).":".json_encode($v);} function rfs(float|string &$a){return d($a);} function byv(int $a){ $a++; return $a; } $x=5;$a=[&$x];$r=array_map('rfs',$a); echo d($r), d($x), "\n"; $y=5;$b=[&$y, 7]; $r=array_map('byv',$b); echo d($r), d($y), d($b), "\n"; $w=1;$e=[&$w]; $r=array_map(function(&$q){ $q=9; return 1; }, $e); echo d($w), "\n"; $u=1;$f=[&$u]; $r=array_map(null,$f); $r[0]=5; echo d($u);"##, r##"array:["double:5"]double:5
array:[6,8]integer:5array:[5,7]
integer:9
integer:5"##, 0);
}

#[test]
fn nodiscard_magic_call() {
    check(r##"class Clazz { #[\NoDiscard] public function __call(string $name, array $args): int { echo "__call({$name})\n"; return 1; } #[\NoDiscard("why")] public static function __callStatic(string $name, array $args): int { echo "__callStatic({$name})\n"; return 2; } } $cls = new Clazz(); $cls->test(); Clazz::test(); $v = $cls->used(); (void)$cls->cast(); $w = Clazz::used2();"##, r##"Warning: The return value of method Clazz::test() should either be used or intentionally ignored by casting it as (void) in Command line code on line 1
__call(test)

Warning: The return value of method Clazz::test() should either be used or intentionally ignored by casting it as (void), why in Command line code on line 1
__callStatic(test)
__call(used)
__call(cast)
__callStatic(used2)"##, 0);
}

#[test]
fn const_expr_prop_name_string() {
    check(r##"class Ax {} class Bx {} class Sx { function __toString(){ return "name"; } } enum En { case C; } function g1($p = En::C->{new Sx}) { return $p; } var_dump(g1()); function g2($p = (new Ax)->{new Sx}) { return $p; } try { var_dump(g2()); } catch (Error $e) { echo $e->getMessage(), "\n"; } const A_prop = (new Ax)->{new Bx};"##, r##"string(1) "C"
Fetching properties on non-enums in constant expressions is not allowed

Fatal error: Uncaught Error: Object of class Bx could not be converted to string in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn const_expr_nullsafe_name() {
    check(r##"enum En { case C; } class Sx { function __toString(){ echo "ts\n"; return "name"; } } class Ax {} class Bx {} const NUL = null; function g1($p = En::C?->{new Sx}) { return $p; } var_dump(g1()); function g2($p = NUL?->{new Sx}) { return $p; } var_dump(g2()); function g3($p = (new Ax)?->{new Sx}) { return $p; } try { g3(); } catch (Error $e) { echo $e->getMessage(), "\n"; } const F = (new Ax)?->{new Bx};"##, r##"ts
string(1) "C"
NULL
ts
Fetching properties on non-enums in constant expressions is not allowed

Fatal error: Uncaught Error: Object of class Bx could not be converted to string in Command line code:1
Stack trace:
#0 {main}
  thrown in Command line code on line 1"##, 255);
}

#[test]
fn array_walk_method_byref() {
    check(r##"class W { function esc(&$d){ $d = "[$d]"; } static function s(&$d){ $d .= "!"; } function k(&$v, $k, $x){ $v .= $k.$x; } function v($x){ $x = 'no'; } function __invoke(&$v){ $v = "i$v"; } function run(){ $q=['a']; @array_walk($q, 'self::s'); @array_walk($q, ['static','s']); return $q; } } $w = new W; $a = ['a'=>'x','b'=>'y']; array_walk($a, [$w,'esc']); array_walk($a, 'W::s'); array_walk($a, ['W','s']); array_walk($a, [$w,'k'], 'z'); array_walk($a, $w->esc(...)); array_walk($a, $w); array_walk($a, [$w,'v']); echo implode(',', $a), "\n", implode(',', $w->run()), "\n"; $n = [[1,2],[3]]; array_walk_recursive($n, [$w,'esc']); echo json_encode($n);"##, r##"i[[x]!!az],i[[y]!!bz]
a!!
[["[1]","[2]"],["[3]"]]"##, 0);
}
