<?php declare(strict_types=1);
namespace {
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n";}}
$GLOBALS['E']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['E'][]="[$no:$s]";return true;});
function e(){$r=implode('',$GLOBALS['E']);$GLOBALS['E']=[];return $r;}
}
namespace NS1 { #[Deprecated] function nsf(){return "nsf";} class Deprecated{} #[\Attribute] class Other{function __construct(public $v=null){}} #[Other(1)] function oth($a,$b=2){return "oth:$a:$b";} #[\Deprecated("ns")] function nsd(){return "nsd";} }
namespace NS2 { use Deprecated; use Deprecated as Old; #[Deprecated("u")] function uf(){return "uf";} #[Old(since:"9")] function uo(){return "uo";} #[\deprecated] function lc(){return "lc";} }
namespace {
#[\Deprecated("m","1.0")] function df($a=1,$b=2){return "df:$a:$b";}
#[\Deprecated] function dg($n){for($i=0;$i<$n;$i++){$x=yield $i;} return "r";}
#[\Deprecated] function &dref(array &$a){return $a[0];}
#[\Deprecated] function dv(...$r){return count($r);}
#[\Deprecated] function dt(int $a){return $a;}
#[\Deprecated] function dstat(){static $n=0;return ++$n;}
abstract class AB{ #[\Deprecated] abstract function am(); #[\Deprecated("p")] function pm(){return "pm";} #[\Deprecated] static function ps(){return static::class;} }
interface IF1{ #[\Deprecated] function im(); }
trait TR{ #[\Deprecated("t")] function tm(){return "tm";} #[\Deprecated] static function ts(){return "ts";} }
class DC extends AB implements IF1{ use TR; public $v;
 function am(){return "am";} function im(){return "im";}
 #[\Deprecated("ctor")] function __construct($v=0){$this->v=$v;}
 #[\Deprecated] function __invoke($a=1){return "inv$a";}
 #[\Deprecated] private function pv(){return "pv";} function callPv(){return $this->pv();}
 #[\Deprecated] function fl(){return $this;} function ok(){return "ok";}
 function sc(){return self::ps();} function pc(){return parent::pm();} }
class DC2 extends DC{ function __construct(){parent::__construct(5);} function pm(){return "pm2";} }
enum DE{case A; #[\Deprecated] function lab(){return $this->name;} #[\Deprecated] static function mk(){return self::A;} }
t(fn()=>[\NS1\nsf(),\NS1\oth(1),\NS1\oth(b:5,a:1),\NS1\nsd(),e()]);
t(fn()=>[\NS2\uf(),\NS2\uo(),\NS2\lc(),e()]);
t(fn()=>[df(),df(b:5),df(...[1]),df(...['b'=>7]),e()]);
t(function(){$g=dg(2);$a=e();$r=[];foreach($g as $v){$r[]=$v;}return [$a,$r,$g->getReturn(),e()];});
t(function(){$a=[1];$r=&dref($a);$r=5;return [$a,e()];});
t(fn()=>[dv(1,2,3),dv(...[1,2]),dv(x:1),e()]);
t(fn()=>[dt(5),e()]);
t(fn()=>[dt("5"),e()]);
t(fn()=>e());
t(fn()=>[dstat(),dstat(),e()]);
t(function(){$o=new DC(3);return [$o->v,e()];});
t(function(){$o=new DC2;return [$o->v,e()];});
t(function(){$c='DC';$o=new $c(4);return [$o->v,e()];});
t(function(){$o=(new ReflectionClass('DC'))->newInstance(6);return [$o->v,e()];});
t(function(){$o=(new ReflectionClass('DC'))->newInstanceWithoutConstructor();return [$o->v,e()];});
t(function(){$o=new DC;e();return [$o->pm(),$o->tm(),DC::ts(),DC::ps(),$o->sc(),$o->pc(),e()];});
t(function(){$o=new DC2;e();return [$o->pm(),$o->pc(),e()];});
t(function(){$o=new DC;e();return [$o(),$o(2),call_user_func($o,3),array_map($o,[4]),e()];});
t(function(){$o=new DC;e();return [$o->callPv(),$o->fl()->ok(),$o->am(),$o->im(),e()];});
t(function(){$o=new DC;e();$m='pm';$f=[$o,'tm'];$s='DC::ts';return [$o->$m(),$f(),$s(),call_user_func_array([$o,'pm'],[]),call_user_func('DC::ps'),e()];});
t(function(){$o=new DC;e();$f=$o->pm(...);$a=e();$g=DC::ts(...);$h=Closure::fromCallable([$o,'tm']);return [$a,$f(),$g(),$h(),e()];});
t(fn()=>[DE::A->lab(),DE::mk()->name,e()]);
t(function(){$f=df(...);$a=e();return [$a,$f(5),$f(...['b'=>1]),e()];});
t(function(){$f='df';return [$f(),$f(...['a'=>3]),e()];});
t(fn()=>[call_user_func('df',1),call_user_func_array('df',['b'=>4]),e()]);
t(fn()=>[array_map('df',[1,2]),e()]);
t(function(){$a=[2,1];usort($a,#[\Deprecated] fn($x,$y)=>$x<=>$y);return [$a];});
t(fn()=>[(new ReflectionFunction('df'))->invoke(7),(new ReflectionFunction('df'))->invokeArgs([8]),e()]);
t(fn()=>[(new ReflectionMethod('DC','pm'))->invoke(new DC2),e()]);
t(fn()=>[(new ReflectionFunction('df'))->isDeprecated(),(new ReflectionFunction('NS1\\oth'))->isDeprecated(),count((new ReflectionFunction('df'))->getAttributes()),(new ReflectionFunction('df'))->getAttributes()[0]->getName(),(new ReflectionFunction('df'))->getAttributes()[0]->getArguments(),e()]);
t(fn()=>[(new ReflectionFunction('NS1\\nsf'))->getAttributes()[0]->getName(),(new ReflectionFunction('NS2\\uo'))->getAttributes()[0]->getName(),(new ReflectionFunction('NS1\\oth'))->getAttributes()[0]->newInstance()->v,e()]);
t(fn()=>[@df(),e()]);
t(function(){$r=[];for($i=0;$i<3;$i++){$r[]=df($i);}return [$r,e()];});
t(function(){$f=#[\Deprecated("cl")] function($a=1){return "cl$a";};$r=[$f(),$f(2),call_user_func($f),e()];return str_replace(__FILE__,'F',json_encode($r));});
t(function(){$f=#[\Deprecated] static function(){return "scl";};$r=[$f(),e()];return str_replace(__FILE__,'F',json_encode($r));});
t(function(){eval('#[\\Deprecated("ev")] function evf(){return "evf";}');return [evf(),e()];});
t(function(){if(!function_exists('condf')){ #[\Deprecated("cond")] function condf(){return "condf";} } return [condf(),e()];});
t(fn()=>[is_callable('df'),function_exists('df'),e()]);
t(fn()=>[df(df(),df()),e()]);
t(fn()=>[df(a:df(1,1)),e()]);
}
