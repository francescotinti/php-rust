<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n";}}
$GLOBALS['E']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['E'][]="[$no:$s]";return true;});
function e(){$r=implode('',$GLOBALS['E']);$GLOBALS['E']=[];return $r;}

function g2($a,$b){yield $a;yield $b;}
function g3($a,$b=5,...$r){yield [$a,$b,$r];}
function gd($a,$b=2,$c=3){yield func_get_args();}
function gt(int $a,string $b){yield 1;}
function &gr(array &$a,$k){yield $a[$k];}
class G{ function m($a,$b){yield "$a$b";} static function s($a,$b=1){yield "$a$b";} function __invoke($a,$b){yield 1;} private function p($a){yield $a;} function cp(){return call_user_func_array([$this,'p'],['a'=>1]);} function cp0(){return call_user_func_array([$this,'p'],[]);} }
function fst($g){return $g instanceof Generator?json_encode($g->current()):'nogen';}
t(fn()=>fst(g2(a:1,b:2)));
t(fn()=>fst(g2(b:2,a:1)));
t(fn()=>fst(g2(b:2)));
t(fn()=>fst(g2(1)));
t(fn()=>fst(call_user_func_array('g2',[1])));
t(fn()=>fst(call_user_func_array('g2',[])));
t(fn()=>fst(call_user_func_array('g2',['b'=>1])));
t(fn()=>fst(call_user_func_array('g2',[1,'b'=>2])));
t(fn()=>fst(call_user_func_array('g2',[1,'a'=>2])));
t(fn()=>fst(call_user_func_array('g2',[1,2,'c'=>2])));
t(fn()=>fst(call_user_func_array('g2',[1,2,3])));
t(fn()=>fst(g3(b:1)));
t(fn()=>fst(g3(a:1)));
t(fn()=>fst(g3(a:1,z:2)));
t(fn()=>fst(g3(1,2,3,z:2)));
t(fn()=>fst(call_user_func_array('g3',['z'=>1])));
t(fn()=>fst(call_user_func_array('g3',['z'=>1,'a'=>0])));
t(fn()=>fst(gd(c:1,a:0)));
t(fn()=>fst(gd(a:0)));
t(fn()=>fst(gd(b:0)));
t(fn()=>fst(gt(b:'x',a:1)));
t(fn()=>fst(gt(a:'x',b:'y')));
t(fn()=>fst(gt(a:1,b:2)));
t(fn()=>fst(call_user_func_array('gt',['b'=>'x'])));
t(function(){$a=['k'=>1];$g=gr(k:'k',a:$a);foreach($g as &$v){$v=9;}return $a;});
t(function(){$a=['k'=>1];$g=gr(k:'k');return 'no';});
t(fn()=>fst((new G)->m(b:1)));
t(fn()=>fst((new G)->m(a:1)));
t(fn()=>fst((new G)->m(b:1,a:2)));
t(fn()=>fst(G::s(b:1)));
t(fn()=>fst(G::s(a:1)));
t(fn()=>fst(call_user_func_array([new G,'m'],['a'=>1])));
t(fn()=>fst(call_user_func_array([new G,'m'],['b'=>1])));
t(fn()=>fst(call_user_func_array(new G,['a'=>1])));
t(fn()=>fst(call_user_func_array(new G,['b'=>1,'a'=>3])));
t(fn()=>fst(call_user_func_array('G::s',['b'=>1])));
t(fn()=>fst((new G)->cp()));
t(fn()=>fst((new G)->cp0()));
t(function(){$c=function($a,$b){yield $a+$b;};return [fst($c(...['b'=>1,'a'=>2])),fst(call_user_func_array($c,['a'=>2,'b'=>5]))];});
t(function(){$c=function($a,$b){yield $a+$b;};return fst($c(...['a'=>2]));});
t(function(){$c=function($a,$b){yield $a+$b;};return fst(call_user_func_array($c,['b'=>2]));});
t(function(){$c=static fn($a,$b=3)=>yield $a+$b;return fst(call_user_func_array($c,['b'=>2]));});
t(function(){$g=g2(...);return fst($g(...['a'=>2]));});
t(function(){$g=g2(...['a'=>2,'b'=>3]);$r=[];foreach($g as $v)$r[]=$v;return $r;});
t(function(){$g=g3(...[1],...['z'=>3]);return fst($g);});
t(fn()=>e());

