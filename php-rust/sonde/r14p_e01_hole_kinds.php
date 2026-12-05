<?php 

namespace NS { function nf($a,$b,$c=3){return [$a,$b,$c];} class NK{ static function s($a,$b,$c=3){return 1;} } }
namespace {
function t(callable $f){static $n=0;$n++;echo "#$n ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function tl(callable $f){static $n=500;$n++;try{$r=$f();echo "#$n ok ",json_encode($r),"\n";}catch(\Throwable $e){echo "#$n ",get_class($e),": ",$e->getMessage(),"\n#{$n}L ",$e->getLine(),"\n#{$n}F ",basename($e->getFile()),"\n#{$n}T ",count($e->getTrace()),"\n#{$n}s ",str_replace("\n"," | ",preg_replace('~/\S*/~','',$e->getTraceAsString())),"\n";}}
trait T{function tm($a,$b,$c=3){return 1;} static function ts($a,$b,$c=3){return 1;} abstract function ta($a,$b,$c=3);}
class UT{use T; function ta($a,$b,$c=3){return 2;}}
enum E:int{case A=1; function em($a,$b,$c=3){return 1;} static function es($a,$b,$c=3){return 1;} const F=1;}
if(true){function cf($a,$b,$c=3){return 1;}}
eval('function ef($a,$b,$c=3){return 1;} class EK{function m($a,$b,$c=3){return 1;}}');
function ob(?int $a=null,$b=5,$c=3){return [$a,$b,$c];}
function ob2($a=1,$b,$c=3){return [$a,$b,$c];}
function ob3(int $a=null,$b=0){return [$a,$b];}
#[Attr] function wa($a,$b,$c=3){return 1;}
#[\Deprecated("old")] function wd($a,$b,$c=3){return 1;}
#[\NoDiscard] function wn($a,$b,$c=3){return 1;}
function sp(#[\SensitiveParameter] $a,$b,$c=3){return 1;}
function nr($a,$b,$c=3):never{throw new \Exception("never");}
function vd($a,$b,$c=3):void{echo "[vd]";}
function &rr($a,$b,$c=3){static $s=1;return $s;}
function st($a,$b,$c=3){static $n=0;return ++$n;}
function rec($a,$b,$c=3){return $c>0?rec(c:$c-1,a:$a,b:$b):"bottom";}
function rec2($a,$b,$c=3){return $c>0?rec2(c:$c-1,a:$a):"bottom";}
class PK{function __construct(public $a,protected $b,private $c=3){} }
class PC extends PK{function __construct($x,$y,$z=1){parent::__construct(c:$z,a:$x);} }
class PD extends PK{}
class MG{function __call($n,$a){return [$n,$a];} static function __callStatic($n,$a){return [$n,$a];} function __get($n){return fn($a,$b,$c=3)=>1;} private function pv($a,$b,$c=3){return 1;} function viaPv(){return $this->pv(c:1,a:2);} }
$an=new class{function m($a,$b,$c=3){return 1;}};
tl(fn()=>\NS\nf(c:1,a:2));
tl(fn()=>NS\NK::s(c:1,a:2));
tl(fn()=>(new UT)->tm(c:1,a:2));
tl(fn()=>UT::ts(c:1,a:2));
tl(fn()=>(new UT)->ta(c:1,a:2));
tl(fn()=>E::A->em(c:1,a:2));
tl(fn()=>E::es(c:1,a:2));
tl(fn()=>E::from(...['value'=>1])->name);
tl(fn()=>E::tryFrom(value:7));
tl(fn()=>cf(c:1,a:2));
tl(fn()=>ef(c:1,a:2));
tl(fn()=>(new EK)->m(c:1,a:2));
tl(fn()=>ob(b:1));
tl(fn()=>ob(c:1));
tl(fn()=>@ob2(c:1,b:2));
tl(fn()=>@ob2(c:1));
tl(fn()=>@ob2(b:1));
tl(fn()=>@ob3(b:1));
tl(fn()=>wa(c:1,a:2));
tl(fn()=>wd(c:1,a:2));
tl(fn()=>wn(c:1,a:2));
tl(fn()=>sp(c:1,a:2));
tl(fn()=>nr(c:1,a:2));
tl(fn()=>vd(c:1,a:2));
tl(fn()=>rr(c:1,a:2));
tl(fn()=>st(c:1,a:2));
tl(fn()=>st(1,2));
tl(fn()=>rec(1,2));
tl(fn()=>rec2(1,2));
tl(fn()=>new PK(c:1,a:2));
tl(fn()=>new PC(1,2));
tl(fn()=>new PD(c:1,a:2));
tl(fn()=>(new MG)->zz(c:1,a:2));
tl(fn()=>MG::zz(c:1,a:2));
tl(fn()=>(new MG)->pv(c:1,a:2));
tl(fn()=>(new MG)->viaPv());
tl(fn()=>$an->m(c:1,a:2));
tl(fn()=>(function($a,$b,$c=3){return 1;})(...['c'=>1,'a'=>2]));
tl(fn()=>(fn($a,$b,$c=3)=>1)(...['c'=>1,'a'=>2]));
tl(fn()=>(static fn($a,$b,$c=3)=>1)(...['c'=>1,'a'=>2]));
tl(function(){$o=new MG;return ($o->prop)(...['c'=>1,'a'=>2]);});
tl(function(){$f=(new UT)->tm(...);return $f(...['c'=>1,'a'=>2]);});
tl(function(){$f=E::es(...);return $f(...['c'=>1,'a'=>2]);});
tl(function(){$f=Closure::fromCallable('cf');return $f(...['c'=>1,'a'=>2]);});
tl(function(){$f=Closure::fromCallable([new UT,'tm'])->bindTo(new UT);return $f(...['c'=>1,'a'=>2]);});
tl(fn()=>array_map(fn($x)=>cf(c:$x,a:1),[1]));
tl(fn()=>usort($GLOBALS['zz'],fn($p,$q)=>cf(c:1,a:1)));
tl(function(){$a=[2,1];usort($a,fn($p,$q)=>cf(c:1,a:1));return $a;});
tl(fn()=>(new ReflectionFunction('cf'))->invoke(...['c'=>1,'a'=>2]));
tl(fn()=>(new ReflectionClass('PK'))->newInstance(...['c'=>1,'a'=>2]));
}

