<?php 
function t(callable $f){static $n=0;$n++;echo "#$n ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function tl(callable $f){static $n=500;$n++;try{$r=$f();echo "#$n ok ",json_encode($r),"\n";}catch(\Throwable $e){echo "#$n ",get_class($e),": ",$e->getMessage(),"\n#{$n}L ",$e->getLine(),"\n#{$n}F ",basename($e->getFile()),"\n#{$n}T ",count($e->getTrace()),"\n#{$n}s ",str_replace("\n"," | ",preg_replace('~/\S*/~','',$e->getTraceAsString())),"\n";}}

class Dt{function __construct(public $n){} function __destruct(){echo "[d{$this->n}]";}}
function f($a,$b,$c=3){return [$a,$b,$c];}
function ft(int $a,int $b,int $c=3){return [$a,$b,$c];}
function fv(int $a,int $b,int ...$r){return [$a,$b,$r];}
function fd($a,$b,$c=[1,2]){return 1;}
function ffin($a,$b,$c=3){try{return 1;}finally{echo "[fin]";}}
function fst($a,$b,$c=3){static $n=0;$n++;return $n;}
class K{function m($a,$b,$c=3){return 1;} static function s($a,$b,$c=3){return 1;} function __construct(public $x=0,public $y=0){} }
class C2{function __construct(public int $a,public int $b,public int $c=3){echo "[ctor]";} function __destruct(){echo "[dC2]";}}
abstract class AB{abstract function am($a,$b,$c=3); static function mk(){return new class extends AB{function am($a,$b,$c=3){return 1;}};}}
interface I{static function im($a,$b,$c=3);}
class II implements I{static function im($a,$b,$c=3){return 1;}}
set_error_handler(function($no,$s,$f,$l){echo "[eh:$s]";return true;});
tl(fn()=>f(c:1,a:2));
tl(fn()=>f(c:new Dt(1),a:new Dt(2)));
tl(function(){try{return f(c:1,a:2);}finally{echo "[outer-fin]";}});
tl(fn()=>ffin(c:1,a:2));
tl(fn()=>fst(c:1,a:2));
tl(fn()=>fst(1,2));
tl(fn()=>ft(c:"x",a:"y"));
tl(fn()=>ft(c:$undef,a:2));
tl(fn()=>fv(1,x:5,b:"q",y:"z")); 
tl(fn()=>fv(b:1,x:"q"));
tl(fn()=>(new K)->m(c:1,a:2));
tl(fn()=>K::s(c:1,a:2));
tl(fn()=>new C2(c:1,a:2));
tl(fn()=>new C2(c:1,b:2));
tl(fn()=>new C2(b:"x",c:[]));
tl(fn()=>AB::mk()->am(c:1,a:1));
tl(fn()=>II::im(c:1,a:1));
tl(fn()=>I::im(c:1,a:1));
tl(fn()=>AB::am(c:1,a:1));
tl(fn()=>f(...['c'=>1,'a'=>2]));
tl(fn()=>f(1,...['c'=>1]));
tl(fn()=>f(c:1,b:2));
tl(function(){$x=[1];return f(c:$x[5],a:2);});
tl(function(){return f(c:1,a:f(c:1,b:1));});
tl(function(){return f(c:f(1,2),a:f(c:1,a:9));});
tl(function(){try{f(c:1,a:2);}catch(Error $e){} return f(1,2);});
tl(function(){try{f(c:1,a:2);}catch(Error $e){return [$e->getTrace()[0]['function'],$e->getTrace()[0]['args']??'noargs',$e->getTrace()[0]['line']??'noline'];}});
tl(function(){try{(new K)->m(c:1,a:2);}catch(Error $e){$t=$e->getTrace()[0];return [$t['function'],$t['class']??'',$t['type']??'',$t['args']??'noargs'];}});
tl(function(){try{K::s(c:1,a:2);}catch(Error $e){$t=$e->getTrace()[0];return [$t['function'],$t['class']??'',$t['type']??'',$t['args']??'noargs'];}});
tl(function(){try{f(c:1,a:2);}catch(Error $e){return get_class($e->getPrevious()??$e).$e->getCode();}});
tl(function(){$r=[];for($i=0;$i<3;$i++){try{f(c:$i,a:2);}catch(Error $e){$r[]=$e->getLine();}}return $r;});
tl(function(){function inner($p,$q,$r=1){return debug_backtrace();} return count(inner(r:1,p:2));});

