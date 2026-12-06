<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}

function tr($f){try{$r=$f();return is_object($r)?get_class($r):$r;}catch(Throwable $e){return get_class($e).':'.$e->getMessage();}}
class UE extends Exception{}
class UE2 extends Exception{function __construct($m='',public $extra=null,...$rest){parent::__construct($m);$this->rest=$rest??null;} public $rest;}
class UA extends ArrayObject{ function offsetSet($k,$v):void{parent::offsetSet($k,$v);} function mine($a=1,$b=2){return func_get_args();}}
class UI extends ArrayIterator{ function __construct($a=[]){parent::__construct($a);} }
class UF extends SplFixedArray{}
class UD extends DateTime{ function setDate($y,$m,$d,$x=0):static{return parent::setDate($y,$m,$d);} }
class US extends SplObjectStorage{}
class UQ extends SplQueue{ function push($v,$w=null):void{parent::push($v);} }
t(fn()=>tr(fn()=>(new UE(...['message'=>'m'],...[5]))->getCode()));
t(fn()=>tr(fn()=>(new UE(...['message'=>'m'],...[5,null,7]))->getCode()));
t(fn()=>tr(fn()=>(new UE2(...['m'=>'m'],...[5,6,7]))->rest));
t(fn()=>tr(fn()=>(new UE2(...['m'=>'m'],...[5]))->extra));
t(fn()=>tr(fn()=>(new Exception(...['message'=>'m'],...[5]))->getCode()));
t(fn()=>tr(fn()=>(new Exception(...['message'=>'m'],...[5,null]))->getCode()));
t(fn()=>tr(fn()=>(new Exception(...['message'=>'m'],...[5,null,1]))->getCode()));
t(fn()=>tr(fn()=>(new UA)->mine(...['a'=>1],...[2,3,4])));
t(fn()=>tr(function(){$o=new UA;$o->offsetSet(...['key'=>'a'],...[1,2,3]);return count($o);}));
t(fn()=>tr(function(){$o=new UA;$o->offsetSet(...['k'=>'a'],...[1,2,3]);return count($o);}));
t(fn()=>tr(function(){$o=new ArrayObject;$o->offsetSet(...['key'=>'a'],...[1]);return count($o);}));
t(fn()=>tr(function(){$o=new ArrayObject;$o->offsetSet(...['key'=>'a'],...[1,2]);return count($o);}));
t(fn()=>tr(function(){$o=new UA;$o->append(...['value'=>'a'],...[1]);return count($o);}));
t(fn()=>tr(fn()=>count(new UI(...['a'=>[1]],...[2,3]))));
t(fn()=>tr(fn()=>count(new UA(...['array'=>[1]],...[0]))));
t(fn()=>tr(fn()=>count(new UA(...['array'=>[1]],...[0,'ArrayIterator']))));
t(fn()=>tr(fn()=>count(new UA(...['array'=>[1]],...[0,'ArrayIterator',9]))));
t(fn()=>tr(fn()=>(new UF(...['size'=>3]))->getSize()));
t(fn()=>tr(fn()=>(new UF(...['size'=>3],...[1]))->getSize()));
t(fn()=>tr(fn()=>(new UD('2020-01-01'))->setDate(...['y'=>2021],...[2,3,4])->format('Y-m-d')));
t(fn()=>tr(fn()=>(new UD('2020-01-01'))->setDate(...['y'=>2021,'m'=>2,'d'=>3],...[4,5])->format('Y-m-d')));
t(fn()=>tr(fn()=>(new DateTime('2020-01-01'))->setDate(...['year'=>2021],...[2,3])->format('Y-m-d')));
t(fn()=>tr(fn()=>(new DateTime('2020-01-01'))->setDate(...['year'=>2021],...[2,3,4])->format('Y-m-d')));
t(fn()=>tr(function(){$q=new UQ;$q->push(...['v'=>1],...[2,3]);return count($q);}));
t(fn()=>tr(function(){$q=new SplQueue;$q->push(...['value'=>1],...[2]);return count($q);}));
t(fn()=>tr(function(){$f=Closure::bind(function(...$a){return count($a);},new ArrayObject,ArrayObject::class);return $f(...['x'=>1],...[2,3]);}));
t(fn()=>tr(function(){$f=(new ArrayObject([1]))->count(...);return $f(...['x'=>1]);}));
t(fn()=>tr(function(){$f=(new ArrayObject([1]))->offsetExists(...);return $f(...['key'=>0],...[1]);}));
t(fn()=>tr(function(){$f=(new ArrayObject([1]))->offsetExists(...);return $f(...['key'=>0]);}));
t(fn()=>tr(fn()=>call_user_func_array([new ArrayObject([1]),'offsetGet'],['key'=>0])));
t(fn()=>tr(fn()=>call_user_func_array([new ArrayObject([1]),'offsetGet'],['key'=>0,5])));
t(fn()=>tr(fn()=>call_user_func_array([new UA([1]),'offsetGet'],['key'=>0])));
t(fn()=>tr(fn()=>iterator_count(new ArrayIterator(...['array'=>[1,2]],...[0]))));
t(fn()=>tr(fn()=>iterator_count(new ArrayIterator(...['array'=>[1,2]],...[0,1]))));
t(fn()=>tr(fn()=>iterator_count(new LimitIterator(...['iterator'=>new ArrayIterator([1,2,3])],...[1]))));
t(fn()=>tr(fn()=>iterator_count(new LimitIterator(...['iterator'=>new ArrayIterator([1,2,3])],...[1,1]))));
t(fn()=>tr(fn()=>iterator_count(new LimitIterator(...['iterator'=>new ArrayIterator([1,2,3])],...[1,1,1]))));
