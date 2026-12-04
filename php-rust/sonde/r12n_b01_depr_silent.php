<?php  namespace {
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('~ in /\S+ on line \d+~','',$e->getMessage()),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function j($v){return json_encode($v);}
function ia($g){return j(iterator_to_array($g,false));}
}

namespace App { class Deprecated{function __construct(...$a){}} 
 #[Deprecated("no")] function notreal($a){return "nr$a";}
 class Z{ #[Deprecated] function m(){return 'zm';} #[\App\Deprecated] static function s(){return 'zs';} }
 function run(){return [notreal(1),(new Z)->m(),Z::s(),\call_user_func('App\notreal',2),\call_user_func_array([new Z,'m'],[])];}
}
namespace Other { use App\Deprecated; use App\Deprecated as Dep;
 #[Deprecated] function o1(){return 'o1';} #[Dep(since:"1")] function o2(){return 'o2';}
 function run(){return [o1(),o2(),\array_map('Other\o1',[1])];}
}
namespace {
$GLOBALS['seen']=[];
set_error_handler(function($n,$s){$GLOBALS['seen'][]=$n;return true;});
#[\Deprecated("m","1.0")] function dv($a,$b=2,...$r){return j([$a,$b,$r,func_num_args()]);}
#[\Deprecated] function dref(&$a,$b=1){$a.='x';return $b;}
#[\Deprecated] function &dretref(array &$a){return $a[0];}
#[\Deprecated] function dstatic(){static $n=0;return ++$n;}
#[\Deprecated] function drec($n){return $n<=0?0:$n+drec($n-1);}
#[\Deprecated] function dtyped(int $a,?string $b=null):string{return $a.$b;}
#[\Deprecated] function dgen($a,$b=1){yield $a;yield $b;return 9;}
#[\Deprecated] function dvoid():void{}
#[\Deprecated] function dnever():never{throw new LogicException('nv');}
class D{ public $v=1;
 #[\Deprecated] function __construct($v=1){$this->v=$v;}
 #[\Deprecated] function m($a=1){return $this->v+$a;}
 #[\Deprecated] static function s($a=1){return static::class.$a;}
 #[\Deprecated] function __invoke($a){return "inv$a";}
 #[\Deprecated] private function p(){return 'priv';} function callp(){return $this->p();}
 #[\Deprecated] function chain(){return $this;}
 #[\Deprecated] function gen(){yield $this->v;}
 #[\Deprecated] function cmp($x,$y){return $x<=>$y;}
}
class D2 extends D{ function m($a=1){return 'D2'.parent::m($a);} }
trait TD{ #[\Deprecated] function tm(){return static::class;} #[\Deprecated] static function ts(){return self::class;} }
class UT{use TD;}
enum ED{case A; #[\Deprecated] function em(){return $this->name;} #[\Deprecated] static function es(){return 'es';} }
t(fn()=>\App\run());
t(fn()=>\Other\run());
t(fn()=>count($GLOBALS['seen']));
t(fn()=>dv(1));
t(fn()=>dv(1,2,3,4));
t(fn()=>dv(b:5,a:1));
t(fn()=>dv(1,x:5));
t(fn()=>dv(...[1,2,3]));
t(fn()=>dv(...['b'=>1,'a'=>2]));
t(fn()=>call_user_func_array('dv',['b'=>1,'a'=>2,'k'=>3]));
t(function(){$s='a';$r=dref($s);return [$s,$r];});
t(function(){$s='a';$r=dref($s,b:5);return [$s,$r];});
t(function(){$s='a';$r=call_user_func_array('dref',[&$s]);return [$s,$r];});
t(function(){$a=[1,2];$r=&dretref($a);$r=9;return $a;});
t(fn()=>[dstatic(),dstatic(),dstatic()]);
t(fn()=>drec(5));
t(fn()=>dtyped("5","x"));
t(fn()=>dtyped("x"));
t(fn()=>dtyped());
t(function(){$g=dgen(1);$r=iterator_to_array($g);return [$r,$g->getReturn()];});
t(fn()=>dgen());
t(fn()=>dvoid());
t(fn()=>dnever());
t(fn()=>(new D(5))->v);
t(fn()=>(new D)->m(2));
t(fn()=>D::s());
t(fn()=>D2::s(3));
t(fn()=>(new D2(2))->m(1));
t(fn()=>(new D)(7));
t(fn()=>(new D)->callp());
t(fn()=>(new D)->chain()->chain()->m());
t(fn()=>ia((new D(4))->gen()));
t(function(){$a=[3,1,2];usort($a,[new D,'cmp']);return $a;});
t(fn()=>array_map([new D,'m'],[1,2]));
t(fn()=>array_map('D::s',[1,2]));
t(fn()=>array_filter([1,0,2],'dstatic'));
t(fn()=>(new UT)->tm());
t(fn()=>UT::ts());
t(fn()=>ED::A->em().ED::es());
t(function(){$f=dv(...);return $f(1);});
t(function(){$f=(new D)->m(...);return $f(1);});
t(function(){$f=Closure::fromCallable('D::s');return $f(1);});
t(function(){$f='dv';return $f(1);});
t(function(){$f=[new D,'m'];return $f(1);});
t(function(){$f='D::s';return $f(1);});
t(fn()=>(new ReflectionFunction('dv'))->invoke(1));
t(fn()=>(new ReflectionMethod('D','m'))->invoke(new D,1));
t(fn()=>(new ReflectionClass('D'))->newInstance(3)->v);
t(fn()=>@dv(1));
t(function(){$n=count($GLOBALS['seen']);dv(1);dv(2);(new D)->m();return count($GLOBALS['seen'])-$n;});
t(fn()=>array_unique($GLOBALS['seen']));
t(function(){$o=new D(2);return [$o->m(...)(),$o?->m(1),D::s(...)(2)];});
t(function(){$c=#[\Deprecated] function($a){return "c$a";};return $c(1);});
t(function(){$c=#[\Deprecated] static function($a){return "sc$a";};return array_map($c,[1,2]);});
t(function(){$r=[];for($i=0;$i<3;$i++)$r[]=dv($i);return $r;});
t(function(){return dv(dv(1),dv(2));});
t(function(){return (new D(dstatic()))->m(dstatic());});
}
