<?php declare(strict_types=1);
namespace { function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/,? called in.*| in \/.*/','',$e->getMessage()),"\n";}}
set_error_handler(function($no,$s){echo "[E$no ",preg_replace('/,? called in.*| in \/.*/','',$s),"]";return true;});
}
namespace App { 
 #[\Attribute] class Deprecated{function __construct(public $m=''){}}
 #[Deprecated("local")] function nd0(){return "nd0";}
 #[\Deprecated("glob")] function nd1(){return "nd1";}
 #[\App\Deprecated] function nd2(){return "nd2";}
 class U{ #[Deprecated] function m(){return "U::m";} #[\Deprecated] static function s(){return "U::s";} }
}
namespace Imp { use Deprecated; use App\Deprecated as Dep;
 #[Deprecated("imp")] function i0(){return "i0";}
 #[Dep("alias")] function i1(){return "i1";}
}
namespace {
interface I{ #[\Deprecated] function im(); }
abstract class A implements I{ #[\Deprecated("abs")] abstract function am(); function im(){return "A::im";} #[\Deprecated("inh")] function inh(){return static::class."::inh";} #[\Deprecated] protected function prot(){return "prot";} function callProt(){return $this->prot();}}
trait T{ #[\Deprecated("trait")] function tm(){return self::class."::tm";} #[\Deprecated] static function ts(){return static::class;} }
class B extends A{ use T; function am(){return "B::am";}
 #[\Deprecated("ctor")] function __construct(public int $v=1){}
 #[\Deprecated] function __toString(){return "B!";}
 #[\Deprecated] function __invoke($x){return "inv:$x";}
 #[\Deprecated] function __get($n){return "get:$n";}
 #[\Deprecated] function __call($n,$a){return "call:$n";}
 #[\Deprecated] static function __callStatic($n,$a){return "cs:$n";}
 #[\Deprecated("s")] static function st(){return "st";}
 #[\Deprecated] function gen(){yield $this->v;}
 #[\Deprecated] final public function fin(){return "fin";}
 public $h { #[\Deprecated] get => 5; }
}
class Cc extends B{ function inh(){return "Cc::inh>".parent::inh();} function __construct(){ } }
enum En{ case X; #[\Deprecated("enum")] function em(){return $this->name;} #[\Deprecated] static function es(){return "es";} #[\Deprecated] const OLD=1; }
function h($f){ set_error_handler(function($n,$s,$file,$line){echo "[H$n $s @".basename($file).":$line]";return true;}); try{return $f();}finally{restore_error_handler();} }
t(fn()=>\App\nd0());
t(fn()=>\App\nd1());
t(fn()=>\App\nd2());
t(fn()=>(new \App\U)->m());
t(fn()=>\App\U::s());
t(fn()=>\Imp\i0());
t(fn()=>\Imp\i1());
t(fn()=>(new B)->v);
t(fn()=>(new B(3))->am());
t(fn()=>(new Cc)->im());
t(fn()=>(new Cc)->inh());
t(fn()=>(new Cc)->callProt());
t(fn()=>(new Cc)->tm());
t(fn()=>Cc::ts());
t(fn()=>B::ts());
t(fn()=>(string)(new Cc));
t(fn()=>(new Cc)(4));
t(fn()=>(new Cc)->zz);
t(fn()=>(new Cc)->nomethod(1));
t(fn()=>Cc::nostatic(1));
t(fn()=>Cc::st());
t(fn()=>iterator_to_array((new Cc)->gen()));
t(fn()=>(new Cc)->fin());
t(fn()=>(new Cc)->h);
t(fn()=>En::X->em());
t(fn()=>En::es());
t(fn()=>En::OLD);
t(fn()=>h(fn()=>(new Cc)->inh()));
t(fn()=>h(fn()=>Cc::st()));
t(function(){$c=#[\Deprecated("clo")] function($a){return "c:$a";};return $c(1);});
t(function(){$c=#[\Deprecated] fn($a)=>"a:$a";return $c(2);});
t(function(){$c=#[\Deprecated] static fn($a)=>"sa:$a";return array_map($c,[1,2]);});
t(fn()=>call_user_func_array([new Cc,'inh'],[]));
t(fn()=>call_user_func('Cc::st'));
t(fn()=>(new ReflectionMethod('B','st'))->isDeprecated());
t(fn()=>(new ReflectionMethod('B','st'))->getAttributes()[0]->getArguments());
t(fn()=>(new ReflectionMethod('B','st'))->invoke(null));
t(fn()=>method_exists('B','st'));
t(fn()=>(new ReflectionMethod('A','am'))->isAbstract());
t(fn()=>(new ReflectionClass('App\\Deprecated'))->getName());
}
