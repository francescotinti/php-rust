<?php
set_error_handler(function($no,$s){echo "[E$no:$s]";return true;});
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",x($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function x($v){ if($v instanceof Closure) return 'Closure'; if($v instanceof UnitEnum) return 'enum:'.$v->name; if(is_object($v)) return 'obj:'.get_class($v); if(is_array($v)) return '['.implode(',',array_map(fn($k,$w)=>(is_int($k)?'':$k.'=>').x($w),array_keys($v),$v)).']'; return var_export($v,true);}
function nm($c){ $n=null; is_callable($c,false,$n); $r=new ReflectionFunction($c); $t=$r->getClosureThis(); $s=$r->getClosureScopeClass(); $cc=$r->getClosureCalledClass(); return [$n,$r->getName(),$t?get_class($t):null,$s?$s->name:null,$cc?$cc->name:null,$r->isStatic()];}

class S1 extends ArrayObject{}
class S2 extends ArrayObject{ public $z; function __construct($a=[],$z=0){ $this->z=$z; parent::__construct($a,ArrayObject::ARRAY_AS_PROPS,'ArrayIterator'); } }
class S3 extends ArrayObject{ function __construct(){ } }
class S4 extends ArrayObject{ function __construct(...$a){ parent::__construct(...$a); } }
class MyIt extends ArrayIterator{}
enum En{case A;}
function gen(){yield 1;}
function ao($o){return [get_class($o),count($o),$o->getArrayCopy(),iterator_to_array($o)];}
t(fn()=>ao(new S1([1,2])));
t(fn()=>ao(new S1([1,2],1)));
t(fn()=>ao(new S1([1,2],2,'MyIt')));
t(fn()=>ao(new S1(['a'=>1],ArrayObject::ARRAY_AS_PROPS))); 
t(function(){$o=new S1(['a'=>1],ArrayObject::ARRAY_AS_PROPS);return [$o->a,isset($o->a),isset($o->b)];});
t(fn()=>ao(new S2(['q'=>1],5)));
t(function(){$o=new S2(['q'=>1],5);return [$o->q,$o->z];});
t(fn()=>count(new S3));
t(fn()=>ao(new S4([3],0,'MyIt')));
t(fn()=>ao(new S4('x')));
t(fn()=>ao(new S4([],'x')));
t(fn()=>ao(new S4([],0,'stdClass')));
t(fn()=>ao(new S4(...['array'=>[1],'flags'=>1])));
t(fn()=>ao(new S4(...['flags'=>1,'array'=>[1]])));
t(fn()=>ao(new ArrayObject(flags:1,array:[4])));
t(fn()=>ao(new ArrayObject(iteratorClass:'MyIt')));
t(fn()=>ao(new ArrayObject(iteratorClass:'MyIt',array:[1,2],flags:2)));
t(fn()=>ao(new ArrayObject(...['iteratorClass'=>'MyIt','array'=>[1]])));
t(fn()=>ao(new ArrayObject([1],iteratorClass:'Nope')));
t(fn()=>ao(new ArrayObject(array:5)));
t(fn()=>ao(new ArrayObject(flags:[])));
t(fn()=>ao(new ArrayObject(new ArrayObject([1,2]))));
t(fn()=>ao(new ArrayObject(new ArrayIterator([1,2]))));
t(fn()=>ao(new ArrayObject((object)['a'=>1])));
t(fn()=>ao(new ArrayObject(fn()=>1)));
t(fn()=>ao(new ArrayObject(En::A)));
t(fn()=>ao(new ArrayObject(gen())));
t(fn()=>ao(new ArrayObject([1],NAN)));
t(fn()=>ao(new ArrayObject([1],INF)));
t(fn()=>ao(new ArrayObject([1],1e100)));
t(fn()=>ao(new ArrayObject([1],1.0)));
t(fn()=>ao(new ArrayObject([1],true)));
t(fn()=>ao(new ArrayObject([1],'1')));
t(fn()=>ao(new ArrayObject([1],STDIN)));
t(fn()=>ao(unserialize(serialize(new ArrayObject([1,2],1)))));
t(fn()=>ao(unserialize(serialize(new S2(['k'=>1],3)))));
t(fn()=>ao(clone new ArrayObject([1,2],2)));
t(fn()=>ao(clone new S2([1,2],2)));
t(fn()=>ao((new ReflectionClass('ArrayObject'))->newInstanceArgs([[1,2],1])));
t(fn()=>ao((new ReflectionClass('ArrayObject'))->newInstance([1,2],1,'MyIt')));
t(fn()=>ao((new ReflectionClass('ArrayObject'))->newInstanceArgs([[1,2],'zz'])));
t(fn()=>ao((new ReflectionClass('S1'))->newInstanceWithoutConstructor()));
t(fn()=>ao((new ReflectionClass('S2'))->newInstanceArgs([[1],7])));
t(function(){$o=new ArrayObject([1,2],1);$old=$o->exchangeArray(['x'=>5]);return [$old,ao($o),$o->x];});
t(function(){$o=new ArrayObject([1,2]);$o->exchangeArray(5);return ao($o);});
t(function(){$o=new ArrayObject([1,2]);$o->exchangeArray(new ArrayObject([9]));return ao($o);});
t(function(){$o=new ArrayObject([3,1,2]);$o->asort();$o[]=7;unset($o[0]);return [ao($o),isset($o[1]),$o[1]??null,$o->offsetExists(9)];});
t(function(){$o=new ArrayObject([1],0,'MyIt');return get_class($o->getIterator());});
t(function(){$o=new S1([1]);$o->setFlags(2);return [ao($o)];});
t(fn()=>var_export(new ArrayObject([1]),true));
t(fn()=>array_map(fn($p)=>$p->name.($p->isOptional()?'?':''),(new ReflectionMethod('ArrayObject','__construct'))->getParameters()));
t(fn()=>ao(new ArrayIterator([1,2],1)));
t(fn()=>ao(new ArrayIterator(flags:1,array:[1])));
t(fn()=>ao(new ArrayIterator([1],0,'x')));
t(fn()=>ao(new MyIt(...['array'=>[1]])));
t(fn()=>ao(new ArrayIterator('x')));
t(fn()=>ao(call_user_func_array([new ReflectionClass('ArrayObject'),'newInstance'],[[1],0])));
