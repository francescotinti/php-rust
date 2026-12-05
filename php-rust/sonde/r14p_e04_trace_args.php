<?php 
function t(callable $f){static $n=0;$n++;echo "#$n ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function tl(callable $f){static $n=500;$n++;try{$r=$f();echo "#$n ok ",json_encode($r),"\n";}catch(\Throwable $e){echo "#$n ",get_class($e),": ",$e->getMessage(),"\n#{$n}L ",$e->getLine(),"\n#{$n}F ",basename($e->getFile()),"\n#{$n}T ",count($e->getTrace()),"\n#{$n}s ",str_replace("\n"," | ",preg_replace('~/\S*/~','',$e->getTraceAsString())),"\n";}}

ini_set('zend.exception_ignore_args','0');
function th(...$x){throw new Exception("e");}
function f($a,$b=2,$c=3){return [func_num_args(),func_get_args()];}
function fx($a,$b=2){throw new Exception("x");}
function fb($a,$b=2){return array_map(fn($f)=>[$f['function'],$f['args']??null],array_slice(debug_backtrace(),0,1));}
function fv($a,...$r){return [func_num_args(),func_get_args()];}
function fr(&$a,$b=2){$a=9;return func_get_args();}
class K{function m($a,$b=2){return [func_num_args(),func_get_args()];} static function s($a,$b=2){return fb(...func_get_args());} function __call($n,$a){return [$n,$a,func_get_args()];} function x($a,$b=2){throw new Exception("kx");}}
function tr(callable $f){try{$f();return 'no';}catch(Throwable $e){$t=$e->getTrace()[0];return [$t['function'],$t['args']??'noargs'];}}
t(fn()=>f(1,2,3,4,5));
t(fn()=>f(1,2,3,4,c2:5));
t(fn()=>f(...[1,2,3,4],...[5]));
t(fn()=>f(1,...['c'=>5]));
t(fn()=>f(c:5,a:1));
t(fn()=>f(...[1,2,3,4,5,6]));
t(function(){$g='f';return $g(...[1,2,3,4],...['zz'=>1]);});
t(function(){$g='f';return $g(1,2,3,4,5);});
t(function(){$g='f';return $g(...['a'=>1],...[7,8,9,10]);});
t(function(){$g='f';return $g(...['c'=>1,'a'=>0],...[7,8]);});
t(fn()=>call_user_func_array('f',[1,2,3,4,5]));
t(fn()=>call_user_func_array('f',[1,2,3,4,'b'=>5]));
t(fn()=>call_user_func_array('f',['a'=>1,'c'=>5]));
t(fn()=>fv(1,2,3,x:4));
t(fn()=>fv(a:1,x:4));
t(fn()=>fv(...[1,2],...['x'=>4],...[5]));
t(fn()=>(new K)->m(1,2,3,4));
t(fn()=>(new K)->m(b:1,a:2));
t(fn()=>(new K)->m(...[1,2,3],...[4]));
t(fn()=>(new K)->zz(1,2,x:3));
t(fn()=>K::s(1,2,3));
t(fn()=>fb(1,2,3));
t(fn()=>fb(b:1,a:2));
t(fn()=>fb(...[1,2,3,4]));
t(function(){$g='fb';return $g(...['b'=>1,'a'=>2]);});
t(function(){$g='fb';return $g(...['a'=>2],...[5,6,7]);});
t(fn()=>call_user_func_array('fb',['b'=>1,'a'=>2]));
t(fn()=>call_user_func_array('fb',[1,2,3,4]));
t(fn()=>tr(fn()=>fx(1,2,3,4)));
t(fn()=>tr(fn()=>fx(b:1,a:2)));
t(fn()=>tr(fn()=>fx(...[1,2,3])));
t(fn()=>tr(fn()=>fx(...['a'=>1])));
t(fn()=>tr(function(){$g='fx';return $g(...['b'=>1,'a'=>2]);}));
t(fn()=>tr(function(){$g='fx';return $g(...['a'=>2],...[5,6,7]);}));
t(fn()=>tr(fn()=>(new K)->x(b:1,a:2)));
t(fn()=>tr(fn()=>(new K)->x(1,2,3)));
t(fn()=>tr(fn()=>th(1,x:2)));
t(fn()=>tr(fn()=>th(...[1,2],...['q'=>3])));
t(function(){$x=1;$r=fr($x,5,6);return [$r,$x];});
t(function(){$x=1;$r=fr(b:5,a:$x);return [$r,$x];});
t(function(){$x=1;$g='fr';$r=$g(...[&$x,5,6]);return [$r,$x];});
t(function(){$r=[];for($i=0;$i<3;$i++){$r[]=f(...array_fill(0,$i+3,$i));$r[]=f($i);}return $r;});
t(function(){$r=[];$g='f';for($i=0;$i<3;$i++){$r[]=$g(...['a'=>1],...array_fill(0,$i+2,$i));$r[]=f($i);$r[]=f($i,2);}return $r;});

