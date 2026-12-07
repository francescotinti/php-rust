<?php
function t($l,$f){ echo "#$l "; try{ $r=$f(); echo json_encode($r instanceof Traversable ? iterator_to_array($r) : $r),"\n"; }catch(\Throwable $e){ echo get_class($e),': ',$e->getMessage(),' @',$e->getLine(),' tr=',json_encode(array_map(fn($f)=>($f['class']??'').($f['type']??'').$f['function'].'/'.count($f['args']??[]), array_slice($e->getTrace(),0,3))),"\n"; } }

set_error_handler(function($n,$s,$f,$l){ echo "[E$n:",substr($s,0,50),"@$l args=",json_encode(array_map(fn($f)=>$f['function'], array_slice(debug_backtrace(),1,3))),"]"; return true; });
spl_autoload_register(function($c){ echo "[AL:$c]"; });
#[\Deprecated('old')] function dep($a, $b = 2) { return [$a,$b, func_get_args()]; }
#[\Deprecated('oldg')] function depg($a, $b) { yield $a; }
function refp(&$r, $b) { $r = 9; return $b; }
function tc(int $a, Nope $b = null, $c = 1) { return [$a, $c]; }
function tn(Nope $a, $b) { return 1; }
function df($a, $b = UNDEF_C, $c = 3) { return [$a,$b,$c]; }
function dg($a, $b = UNDEF_C) { yield $a; }
function vr($a, int ...$r) { return [$a, $r, func_get_args()]; }
function vg($a, int ...$r) { yield $a; yield from $r; }
function noreq($a = 1, $b = 2) { return func_get_args(); }
t(1, fn()=> dep(b: 3));
t(2, fn()=> dep());
t(3, fn()=> depg(1));
t(4, fn()=> depg(b: 1));
t(5, function(){ $x = 1; return refp(b: 2); });
t(6, function(){ $x = 1; return [refp($x), $x]; });
t(7, fn()=> tc(c: 5));
t(8, fn()=> tc(b: 5));
t(9, fn()=> tn(b: 5));
t(10, fn()=> tn(5));
t(11, fn()=> df(c: 5));
t(12, fn()=> df(b: 5));
t(13, fn()=> dg());
t(14, fn()=> dg(b: 4));
t(15, fn()=> vr(...['x' => 'a']));
t(16, fn()=> vr(r: 'a'));
t(17, fn()=> vg(...['x' => 'a']));
t(18, fn()=> vg(x: 'a'));
t(19, fn()=> vg());
t(20, fn()=> noreq(b: 5));
t(21, fn()=> noreq(...['b'=>5, 'a'=>4]));
t(22, fn()=> call_user_func_array('dep', ['b'=>3]));
t(23, fn()=> call_user_func_array('depg', ['b'=>3]));
t(24, fn()=> call_user_func_array('tc', ['c'=>'x']));
t(25, fn()=> call_user_func_array('vg', ['x'=>'q']));
t(26, fn()=> "5 apples" + f_undefined_hole(b: 1));
t(27, fn()=> [$u1, dep(b: 3)]);
t(28, fn()=> [$u1, depg(b: 3)]);
t(29, fn()=> [$u1, tc(c: $u2)]);
t(30, function(){ $f = 'dep'; return $f(...['b'=>3]); });
t(31, function(){ $f = dep(...); return $f(...['b'=>3]); });
t(32, function(){ $f = depg(...); return $f(1); });
t(33, fn()=> array_map('depg', [1]));
t(34, fn()=> (new ReflectionFunction('dep'))->invoke());
t(35, fn()=> (new ReflectionFunction('depg'))->invoke(1));
