//! S-195 p.71 — named arguments on a dynamic call; `[$a] = <scalar>`; `${ expr }` in strings (a bare name is a
//! constant; the deprecation is dated at the start of the text before it; none inside `assert()`); the strict
//! int-to-float widening of a union through a reference to the caller's own variable. Expected output = PHP 8.5.7
//! on the same script. Generato con assistenza AI (Claude Fable 5.2).
use std::process::Command;

#[test]
fn named_args_on_dynamic_calls() {
    let script = r##"set_error_handler(function($n,$s,$f,$l){ echo "[$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(); } echo "\n"; }
function f($a = 1, $b = 2, ...$r) { return [$a, $b, $r]; }
function g(&$x, $y = 0) { $x += 10 + $y; return $x; }
class P { function m($a = 1, $b = 2, ...$r){ return [$a,$b,$r]; } function __invoke($a = 1, $b = 2) { return [$a,$b]; } function __call($n, $a) { return [$n, $a]; } static function __callStatic($n, $a) { return [$n, $a]; } }
t(1, function(){ $f = 'f'; return $f(b: 3); });
t(2, function(){ $f = 'f'; return $f(1, b: 3, c: 4); });
t(3, function(){ $f = fn($a, $b = 5) => [$a, $b]; return [$f(b: 1, a: 2), $f(a: 9)]; });
t(4, function(){ $p = new P; return [$p(b: 7), $p(1, b: 2)]; });
t(5, function(){ $f = 'f'; return $f(zz: 1, a: 2); });
t(6, function(){ $f = fn($a) => $a; return $f(b: 1); });
t(7, function(){ $f = fn($a) => $a; return $f(1, a: 2); });
t(8, function(){ $f = 'strlen'; return $f(string: 'abcd'); });
t(9, function(){ $f = 'str_replace'; return $f(subject: 'aXb', search: 'X', replace: '-'); });
t(10, function(){ $c = [new P, 'm']; return $c(b: 5); });
t(11, function(){ $c = 'P::zzz'; return $c(k: 5); });
t(12, function(){ return (new P)->m(...)(b: 9); });
t(14, function(){ $f = 'f'; $i = 0; return $f(b: $i++, a: $i++); });
t(15, function(){ return (new P)->m(...[1], b: 3); });
t(16, function(){ return (new P)->m(1, ...['b' => 2], c: 3); });
t(17, function(){ return (new P)->zz(...[7], b: 3); });
t(18, function(){ return (new P)->m(...[1, 2], a: 3); });
t(19, function(){ return (new P)?->m(...['b' => 1], a: 3); });
t(20, function(){ $c = (new P)->m(...); return $c(...[1], b: 3); });
t(21, function(){ $f = function(int ...$n) { return $n; }; return $f(a: 1, b: 2); });
t(22, function(){ $f = function($a) { return func_get_args(); }; return $f(a: 1); });
t(23, function(){ $n = 'P'; return (new $n)(b: 4); });
t(24, function(){ $f = 'f'; return $f(...['b' => 1], a: 2); });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#1 [1,3,[]]
#2 [1,3,{"c":4}]
#3 [[2,1],[9,5]]
#4 [[1,7],[1,2]]
#5 [2,2,{"zz":1}]
#6 Error:Unknown named parameter $b
#7 Error:Named parameter $a overwrites previous argument
#8 4
#9 "a-b"
#10 [1,5,[]]
#11 ["zzz",{"k":5}]
#12 [1,9,[]]
#14 [1,0,[]]
#15 [1,3,[]]
#16 [1,2,{"c":3}]
#17 ["zz",{"0":7,"b":3}]
#18 Error:Named parameter $a overwrites previous argument
#19 [3,1,[]]
#20 [1,3,[]]
#21 {"a":1,"b":2}
#22 [1]
#23 [1,4]
#24 [2,1,[]]"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn named_args_on_dynamic_calls_values() {
    let script = r##"set_error_handler(function($n,$s,$f,$l){ echo "[$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(); } echo "\n"; }
function f($a = 1, $b = 2) { return [$a, $b]; }
function h(array $a, &$b) { $a[] = 1; $b = 'set'; return count($a); }
t(1, function(){ $f = 'f'; return $f(a: $undef); });
t(2, function(){ $f = 'f'; $x = [1]; $r = $f(b: $x); $x[] = 2; return [$r, $x]; });
t(4, function(){ $f = 'f'; $o = new stdClass; $o->p = 1; return $f(a: $o->p, b: $o); });
t(5, function(){ $f = fn(int $a) => $a; $s = '5'; $r = $f(a: $s); return [$r, $s]; });
t(6, function(){ $f = function($a) { $a = 9; return $a; }; $v = 1; return [$f(a: $v), $v]; });
t(7, function(){ $f = 'f'; return $f(a: 1, a: 2); });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#1 [Undefined variable $undef@5][null,2]
#2 [[1,[1]],[1,2]]
#4 [1,{"p":1}]
#5 [5,"5"]
#6 [9,1]
#7 Error:Named parameter $a overwrites previous argument"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn list_from_a_scalar() {
    let script = r##"set_error_handler(function($n,$s,$f,$l){ echo "[$n:$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(); } echo "\n"; }
t(1, function(){ [$a, $b] = 'xy'; return [$a,$b]; });
t(2, function(){ [$a] = 5; return $a; });
t(3, function(){ [$a] = 1.5; return $a; });
t(4, function(){ [$a] = true; return $a; });
t(5, function(){ [$a] = false; return $a; });
t(6, function(){ [$a] = null; return $a; });
t(7, function(){ ['k' => $a] = 'str'; return $a; });
t(8, function(){ [[$a, $b]] = ['xy']; return [$a,$b]; });
t(9, function(){ [$a, [$b]] = [1, 7]; return [$a,$b]; });
t(10, function(){ list($a, , $c) = 'xyz'; return [$a,$c]; });
t(11, function(){ foreach (['ab', 5, null] as [$x, $y]) { $r[] = [$x,$y]; } return $r; });
t(12, function(){ [$a] = new stdClass; return $a; });
t(13, function(){ [$a] = fopen('php://memory','r'); return $a; });
t(14, function(){ $s = 'xy'; [$a, $b] = $s; [, $c] = [$s][0]; return [$a,$b,$c]; });
t(15, function(){ [$a, $b] = [1]; return [$a,$b]; });
t(16, function(){ $u = 3; [$a] = $u; [$b] = (string)$u; return [$a, $b]; });
t(17, function(){ [0 => $a, 1 => $b] = "q"; return [$a,$b]; });
t(18, function(){ $x = ''; [$a] = $x; return $a; });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#1 [2:Cannot use string as array@3][2:Cannot use string as array@3][null,null]
#2 [2:Cannot use int as array@4]null
#3 [2:Cannot use float as array@5]null
#4 [2:Cannot use bool as array@6]null
#5 [2:Cannot use bool as array@7]null
#6 null
#7 [2:Cannot use string as array@9]null
#8 [2:Cannot use string as array@10][2:Cannot use string as array@10][null,null]
#9 [2:Cannot use int as array@11][1,null]
#10 [2:Cannot use string as array@12][2:Cannot use string as array@12][null,null]
#11 [2:Cannot use string as array@13][2:Cannot use string as array@13][2:Cannot use int as array@13][2:Cannot use int as array@13][[null,null],[null,null],[null,null]]
#12 Error:Cannot use object of type stdClass as array
#13 [2:Cannot use resource as array@15]null
#14 [2:Cannot use string as array@16][2:Cannot use string as array@16][2:Cannot use string as array@16][null,null,null]
#15 [2:Undefined array key 1@17][1,null]
#16 [2:Cannot use int as array@18][2:Cannot use string as array@18][null,null]
#17 [2:Cannot use string as array@19][2:Cannot use string as array@19][null,null]
#18 [2:Cannot use string as array@20]null"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn dollar_brace_expr_lines_and_assert() {
    let script = r##"$FOO="v"; define("FOO","FOO");
$b = <<<X
T
T
${
FOO
}
U ${FOO} ${ FOO }
X;
echo $b,"\n";
echo "${
 FOO
}|${FOO}|${ FOO }\n";
assert(1 || "${var}");
echo "end\n";
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"
Deprecated: Using ${expr} (variable variables) in strings is deprecated, use {${expr}} instead in Command line code on line 3

Deprecated: Using ${var} in strings is deprecated, use {$var} instead in Command line code on line 7

Deprecated: Using ${expr} (variable variables) in strings is deprecated, use {${expr}} instead in Command line code on line 8

Deprecated: Using ${expr} (variable variables) in strings is deprecated, use {${expr}} instead in Command line code on line 12

Deprecated: Using ${var} in strings is deprecated, use {$var} instead in Command line code on line 13

Deprecated: Using ${expr} (variable variables) in strings is deprecated, use {${expr}} instead in Command line code on line 13
T
T
v
U v v
v|v|v
end"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}

#[test]
fn strict_union_widening_through_own_reference() {
    let script = r##"declare(strict_types=1);
function t($l,$f){ echo "#$l "; try { var_dump($f()); } catch(Throwable $e){ echo get_class($e),':',preg_replace('/, called.*/','',$e->getMessage()),"\n"; } }
t(1, function(){ $f=function(float|string $x){ return $x; }; return $f(5); });
t(2, function(){ $f=function(float|string &$x){}; $v=5; $f($v); return $v; });
t(3, function(){ $f=function(float &$x){}; $v=5; $f($v); return $v; });
t(4, function(){ $f=function(float $x){ return $x; }; return $f(5); });
t(5, function(){ $f=function(?float $x){ return $x; }; return $f(5); });
t(6, function(){ $f=function(float|bool $x){ return $x; }; return $f(5); });
t(7, function(){ $f=function(float|array|null $x){ return $x; }; return $f(5); });
t(8, function(){ $f=function(int|float $x){ return $x; }; return $f(5); });
t(9, function(){ $f=function(float|string $x): float|string { return 5; }; return $f(1.0); });
t(10, function(){ $f=function(float|string ...$x){ return $x; }; return $f(5, 6); });
t(11, function(){ $f=function(float|string &...$xs){ $xs[0] = 5; }; $v = 'a'; $f($v); return $v; });
t(12, function(){ $c=new class { public float|string $p = 's'; }; $c->p = 5; return $c->p; });
t(13, function(){ $c=new class { function m(float|string &$x){} }; $v = 5; $c->m($v); return $v; });
"##;
    let out = Command::new(env!("CARGO_BIN_EXE_phpr"))
        .env_clear()
        .arg("-r")
        .arg(script)
        .output()
        .expect("run phpr");
    let expected = r##"#1 float(5)
#2 float(5)
#3 float(5)
#4 float(5)
#5 float(5)
#6 float(5)
#7 float(5)
#8 int(5)
#9 float(5)
#10 array(2) {
  [0]=>
  float(5)
  [1]=>
  float(6)
}
#11 int(5)
#12 float(5)
#13 float(5)"##;
    assert_eq!(String::from_utf8_lossy(&out.stdout).trim_end(), expected);
}
