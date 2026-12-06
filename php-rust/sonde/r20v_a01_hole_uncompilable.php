<?php
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='bt')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function bt(){return fr(debug_backtrace());}
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();if($r instanceof Generator)$r=iterator_to_array($r,false);echo "ok ",json_encode(nz($r)),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage()," @",$e->getLine()," <",fr($e->getTrace()),">\n";}}
function f1($a,&...$r){return 1;}
function f2(&$x){return 1;}
function m1($a,$b){return f1(...['p'=>2],...[1]);}
function m2($a,$b=2,$c=3){$v=[1];return f2(...$v);}
function m3($a,...$r){return f1(...$r);}
function g1($a,$b){yield f1(...[1]);}
class K{function m($a,$b,...$r){return f1(...['p'=>2],...$r);} static function s($a,$b){return f1(...[1]);} function __construct($a=1,$b=2){if($a===9)f1(...[1]);} function __invoke($a,$b){return f1(...[1]);}}
$GLOBALS['c1']=function($a,$b){return f1(...[1]);};
t(fn()=>m1(b:1));
t(fn()=>m1(...['b'=>1]));
t(fn()=>m2(c:1));
t(fn()=>m2(b:1));
t(fn()=>m2(...['c'=>1]));
t(fn()=>(new K)->m(b:1));
t(fn()=>(new K)->m(...['b'=>1]));
t(fn()=>K::s(b:1));
t(fn()=>K::s(...['b'=>1]));
t(fn()=>call_user_func_array('m1',['b'=>1]));
t(fn()=>call_user_func_array([new K,'m'],['b'=>1]));
t(fn()=>call_user_func_array($GLOBALS['c1'],['b'=>1]));
t(fn()=>call_user_func_array(new K,['b'=>1]));
t(fn()=>m1(1));
t(fn()=>m1());
t(fn()=>m1(1,2));
t(fn()=>m1(b:1,a:2));
t(fn()=>m1(zz:1));
t(fn()=>m1(a:1,a:2));
t(fn()=>m1(1,a:2));
t(fn()=>m3(q:1));
t(fn()=>m3(1,q:1));
t(fn()=>g1(b:1));
t(fn()=>g1(1));
t(fn()=>new K(b:1));
t(fn()=>new K(9));
t(fn()=>K::s(b:1,zz:3));
t(fn()=>K::s());
