<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function tl(callable $f){static $n=500;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e)," L",$e->getLine()," T",count($e->getTrace())," ",implode(">",array_map(fn($x)=>($x['class']??'').($x['type']??'').$x['function'].'@'.($x['line']??'-'),$e->getTrace())),"\n";}}
set_error_handler(function($n,$s,$f,$l){echo "[h$n:$s@$l]";return true;});

function f($a,$b,$c=0){return 1;}
abstract class A{abstract function am($a,$b,$c=0); static function st($a,$b,$c=0){return 1;} function __call($n,$a){return [$n,$a];} static function __callStatic($n,$a){return [$n,$a];}
 private function pm($a,$b,$c=0){return 1;} function viaPm(){return $this->pm(c:1,a:2);} function viaPm2(){return $this->pm(b:2);}
 protected static function ps($a,$b,$c=0){return 1;} static function viaPs(){return static::ps(c:1,a:2);} static function viaSelf(){return self::ps(b:1);}}
class B extends A{function am($a,$b,$c=0){return 1;} function __construct($a=0,$b=0,$c=0){} function par(){return parent::st(c:1,a:2);} function __invoke($a,$b,$c=0){return 1;}}
class Ct{function __construct($a,$b,$c=0){}}
class Ct2 extends Ct{}
interface I{function im($a,$b,$c=0);}
class Im implements I{function im($a,$b,$c=0){return 1;}}
trait T{function tm($a,$b,$c=0){return 1;} static function ts($a,$b,$c=0){return 1;}}
class UT{use T;}
enum E{case X; function em($a,$b,$c=0){return 1;} static function es($a,$b,$c=0){return 1;}}
foreach(['t','tl'] as $t){
$t(fn()=>f(c:1,a:2));
$t(fn()=>f(b:1));
$t(fn()=>(new B)->am(c:1,a:2));
$t(fn()=>(new B)->am(b:2));
$t(fn()=>B::st(c:1,a:2));
$t(fn()=>A::st(b:2));
$t(fn()=>(new B)->viaPm());
$t(fn()=>(new B)->viaPm2());
$t(fn()=>B::viaPs());
$t(fn()=>B::viaSelf());
$t(fn()=>(new B)->par());
$t(fn()=>new Ct(c:1,a:2));
$t(fn()=>new Ct(b:2));
$t(fn()=>new Ct2(c:1,a:2));
$t(fn()=>(new Im)->im(c:1,a:2));
$t(fn()=>(new UT)->tm(b:1));
$t(fn()=>UT::ts(c:1,a:2));
$t(fn()=>E::X->em(c:1,a:2));
$t(fn()=>E::es(b:2));
$t(fn()=>(new B)->nope(c:1,a:2));
$t(fn()=>B::nope(b:2));
$t(fn()=>(new B)->__invoke(c:1,a:2));
$t(fn()=>(function($a,$b,$c=0){return 1;})->__invoke(c:1,a:2));
$t(fn()=>(static function($a,$b,$c=0){return 1;})->__invoke(b:2));
$t(fn()=>(fn($a,$b,$c=0)=>1)->__invoke(c:1,a:2));
$t(fn()=>(new B)->am(...)->__invoke(c:1,a:2));
$t(fn()=>f(...)->__invoke(b:1));
$t(fn()=>B::st(...)->__invoke(c:1,a:2));
$t(fn()=>(new ReflectionClass('Ct'))->newInstance(c:1,a:2));
$t(fn()=>array_map(fn($x)=>f(c:$x,a:1),[1,2]));
}
