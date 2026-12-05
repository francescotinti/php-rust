<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):preg_replace('/\s+/',' ',var_export($r,true)),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function L(...$a){global $LOG;$LOG[]=implode(",",array_map(fn($x)=>is_scalar($x)||$x===null?var_export($x,true):gettype($x),$a));return $a[0]??null;}
function lg(){global $LOG;$r=implode("|",$LOG??[]);$LOG=[];return $r;}

function o1($a=1,$b){return [$a,$b];}
function o2(?int $a=null,$b){return [$a,$b];}
function o3($a,$b=2,$c){return [$a,$b,$c];}
function o4($a=1,$b=2,$c,$d=4){return [$a,$b,$c,$d];}
function o5(int $a=1,string ...$r){return [$a,$r];}
function o6($a=1,&$b){$b=1;return [$a,$b];}
class O{function __construct(public $a=1,public $b){} function m($a=1,$b){return [$a,$b];} static function s($a,$b=2,$c){return [$a,$b,$c];}}
function q($f){set_error_handler(fn()=>true);try{return $f();}finally{restore_error_handler();}}
t(fn()=>q(fn()=>o1(a:5)));
t(fn()=>q(fn()=>o1(b:5)));
t(fn()=>q(fn()=>o1(5)));
t(fn()=>q(fn()=>o1()));
t(fn()=>q(fn()=>o2(a:5)));
t(fn()=>q(fn()=>o2(b:5)));
t(fn()=>q(fn()=>o3(a:5)));
t(fn()=>q(fn()=>o3(a:5,b:1)));
t(fn()=>q(fn()=>o3(a:5,c:1)));
t(fn()=>q(fn()=>o3(c:1)));
t(fn()=>q(fn()=>o3(b:1)));
t(fn()=>q(fn()=>o3(1,2)));
t(fn()=>q(fn()=>o4(a:1)));
t(fn()=>q(fn()=>o4(b:1)));
t(fn()=>q(fn()=>o4(c:1)));
t(fn()=>q(fn()=>o4(d:1)));
t(fn()=>q(fn()=>o4(1,2)));
t(fn()=>q(fn()=>o4(d:1,c:3)));
t(fn()=>q(fn()=>call_user_func_array('o1',['a'=>5])));
t(fn()=>q(fn()=>call_user_func_array('o1',['b'=>5])));
t(fn()=>q(fn()=>call_user_func_array('o3',['a'=>5,'b'=>1])));
t(fn()=>q(fn()=>call_user_func_array('o3',['a'=>5])));
t(fn()=>q(fn()=>call_user_func_array('o4',['b'=>5])));
t(fn()=>q(fn()=>call_user_func_array('o4',['d'=>5])));
t(fn()=>q(function(){$f='o3';return $f(...['a'=>5,'b'=>1]);}));
t(fn()=>q(function(){$f='o4';return $f(...['a'=>5]);}));
t(fn()=>q(fn()=>o3(...['a'=>5,'b'=>1])));
t(fn()=>q(fn()=>new O(a:1)));
t(fn()=>q(fn()=>(array)new O(b:1)));
t(fn()=>q(fn()=>(new O(1,2))->m(a:1)));
t(fn()=>q(fn()=>(new O(1,2))->m(b:1)));
t(fn()=>q(fn()=>O::s(a:1)));
t(fn()=>q(fn()=>O::s(a:1,b:5)));
t(fn()=>q(fn()=>O::s(b:5)));
t(fn()=>q(fn()=>O::s(c:5)));
t(fn()=>q(fn()=>call_user_func_array('O::s',['a'=>1,'b'=>5])));
t(fn()=>q(fn()=>call_user_func_array([new O(1,2),'m'],['a'=>1])));
t(fn()=>q(fn()=>o5(r:1)));
t(fn()=>q(fn()=>o5(...['x'=>1,'a'=>'2'])));
t(fn()=>q(fn()=>o5(...['x'=>[],'a'=>'q'])));
t(fn()=>q(fn()=>o6(a:5)));
t(fn()=>q(function(){$x=0;return o6(b:$x);}));
t(fn()=>q(fn()=>call_user_func_array('o6',['a'=>5])));
t(fn()=>q(fn()=>call_user_func_array('o6',['b'=>5])));
t(fn()=>q(function(){$f=function($a=1,$b){return [$a,$b];};return $f(...['a'=>1]);}));
t(fn()=>q(function(){$f=function($a,$b=1,$c){return [$a,$b,$c];};return $f(...['a'=>1,'b'=>2]);}));
t(fn()=>q(function(){$f=function($a,$b=1,$c){yield [$a,$b,$c];};return iterator_to_array($f(...['a'=>1,'b'=>2]));}));
t(fn()=>q(function(){$f=function($a,$b=1,$c){yield [$a,$b,$c];};return iterator_to_array($f(...['c'=>1,'b'=>2]));}));
