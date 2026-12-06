<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}

function tr($f){try{return $f();}catch(Throwable $e){return get_class($e).':'.$e->getMessage();}}
class SL{public $a;public $b;public $c=[1]; function __sleep(){return ['a','b'];}}
class SS{public $a;public $b; function __serialize():array{return ['a'=>&$this->a,'b'=>&$this->a,'o'=>$this->b];} function __unserialize(array $d):void{$this->a=$d;}}
class SP{private $p;protected $q;public $r; function __construct(){$this->p=[1];$this->q=&$this->p;$this->r=&$this->p;} function __sleep(){return ['p','q','r'];}}
class SN{public $o; public $o2; function __sleep(){return ['o','o2'];}}
t(fn()=>tr(function(){$o=new SL;$x=[1,2];$o->a=&$x;$o->b=&$x;return serialize($o);}));
t(fn()=>tr(function(){$o=new SL;$o->a=1;$o->b=&$o->a;$u=unserialize(serialize($o));$u->a=9;return $u->b;}));
t(fn()=>tr(function(){$o=new SL;$o->a=new stdClass;$o->b=$o->a;return serialize($o);}));
t(fn()=>tr(function(){$o=new SL;$o->a=$o;$o->b=&$o->a;return serialize($o);}));
t(fn()=>tr(function(){$o=new SS;$o->a=5;$o->b=$o;return serialize($o);}));
t(fn()=>tr(function(){$o=new SS;$o->a=[1];return serialize([$o,$o]);}));
t(fn()=>tr(fn()=>serialize(new SP)));
t(fn()=>tr(function(){$u=unserialize(serialize(new SP));return d($u);}));
t(fn()=>tr(function(){$o=new SN;$o->o=new SL;$o->o->a=&$o->o2;$o->o2=3;return serialize($o);}));
t(fn()=>tr(function(){$o=new SL;$a=[&$o->a,&$o->a];$o->b=$a;return serialize($o);}));
t(fn()=>tr(function(){$o=new SL;$o->a='s';$o->b=&$o->a;return serialize([$o,&$o->a]);}));
t(fn()=>tr(function(){$o=new SL;$o->a=1.0;$o->b=&$o->a;$c=clone $o;return serialize($c);}));
t(fn()=>tr(function(){$a=[1];$a[1]=&$a[0];return serialize($a);}));
t(fn()=>tr(function(){$o=new stdClass;$o->x=1;$o->y=&$o->x;return serialize($o);}));
t(fn()=>tr(function(){$o=new ArrayObject([1,2]);return serialize($o);}));
t(fn()=>tr(function(){$o=new ArrayObject([1,2],0,'ArrayIterator');return serialize($o)===serialize(new ArrayObject([1,2]));}));
t(fn()=>tr(function(){$u=unserialize('O:11:"ArrayObject":4:{i:0;i:0;i:1;a:1:{i:0;i:7;}i:2;a:0:{}i:3;N;}');return count($u).$u[0];}));
t(fn()=>tr(function(){$u=unserialize('C:11:"ArrayObject":33:{x:i:0;a:1:{i:0;i:7;};m:a:0:{}}');return count($u);}));
t(fn()=>tr(function(){$u=unserialize(serialize(new ArrayIterator(['a'=>1])));return get_class($u).count($u);}));
t(fn()=>tr(function(){$o=new ArrayObject(['b'=>1]);$u=unserialize(serialize([$o,$o]));return $u[0]===$u[1];}));
t(fn()=>tr(function(){$o=new ArrayObject(['b'=>1]);return json_encode($o).var_export(iterator_to_array($o),true);}));
t(fn()=>tr(function(){$o=new ArrayObject(['b'=>1]);return (array)$o;}));
t(fn()=>tr(function(){$o=new ArrayObject(['b'=>1]);$o2=new ArrayObject($o);return $o2->getArrayCopy();}));
t(fn()=>tr(function(){$o=new ArrayObject(['b'=>1]);return $o==new ArrayObject(['b'=>1],0,'ArrayIterator');}));
t(fn()=>tr(function(){class_exists('ArrayObject');$r=new ReflectionClass('ArrayObject');return $r->newInstanceWithoutConstructor()->count();}));
t(fn()=>tr(function(){$o=new ArrayObject([3,1,2]);return [isset($o[1]),empty($o[5]),$o[0]];}));
