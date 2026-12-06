<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}

class S{function __construct(public $s='ArrayIterator'){} function __toString():string{return $this->s;}}
class S2{public $n=0; function __toString(){ $this->n++; return 'ArrayIterator';}}
trait TS{function __toString():string{return 'MyIt';}}
class S3{use TS;}
class S4 extends S{}
class SThrow{function __toString():string{throw new RuntimeException('boom');}}
class NoStr{}
class MyIt extends ArrayIterator{}
class MyIt2 extends MyIt{}
abstract class AbsIt extends ArrayIterator{}
interface IFace{}
class NotIt implements IteratorAggregate{function getIterator():Iterator{return new ArrayIterator([]);}}
class_alias('ArrayIterator','AliasIt'); class_alias('MyIt','AliasMy');
enum E:string{case A='ArrayIterator';}
function mk(...$a){$o=new ArrayObject(...$a);return count($o).':'.implode(',',$o->getArrayCopy());}

spl_autoload_register(function($c){echo "[load $c]";if($c==='LazyIt'){eval('class LazyIt extends ArrayIterator{}');}if($c==='LazyBad'){eval('class LazyBad{}');}if($c==='LazyThrow'){throw new LogicException('al');}});
t(fn()=>mk([1],0,'LazyIt'));
t(fn()=>mk([1],0,'LazyIt'));
t(fn()=>mk([1],0,'LazyBad'));
t(fn()=>mk([1],0,'LazyNone'));
t(fn()=>mk([1],0,'LazyThrow'));
t(fn()=>mk([1],0,new S('LazyNone2')));
t(function(){$s=new S2;new ArrayObject([],0,$s);return $s->n;});
t(function(){$s=new S2;try{new ArrayObject([],'x',$s);}catch(Throwable $e){echo get_class($e);}return $s->n;});
t(function(){$o=new ArrayObject([1,2,3]);$c=clone $o;$c[]=4;return count($o).count($c);});
t(function(){$o=new ArrayObject(['a'=>1],0,'MyIt');$u=unserialize(serialize($o));return get_class($u).count($u);});
t(function(){$o=new ArrayObject(['a'=>1]);return d($o);});
t(function(){$o=new ArrayObject(['a'=>1],ArrayObject::ARRAY_AS_PROPS);return $o['a'];});
t(function(){$o=new ArrayObject(['a'=>1],ArrayObject::STD_PROP_LIST);return count($o);});
t(function(){$o=new ArrayObject(new ArrayObject([1,2]));return count($o);});
t(function(){$o=new ArrayObject((object)['x'=>1]);return count($o);});
t(function(){$o=new ArrayObject();return count($o);});
t(function(){$o=new ArrayObject([1,2],0);$s=0;foreach($o as $v)$s+=$v;return $s;});
t(function(){$o=new ArrayObject([1,2],0,'MyIt');$s=0;foreach($o as $v)$s+=$v;return $s;});
t(function(){$o=new ArrayObject([1,2],0,new S);return iterator_to_array($o);});
t(fn()=>array_map(fn($p)=>$p->getName().($p->isOptional()?'?':''),(new ReflectionMethod('ArrayObject','__construct'))->getParameters()));
t(fn()=>(new ReflectionMethod('ArrayObject','__construct'))->getNumberOfParameters());
t(fn()=>array_map(fn($p)=>$p->getName(),(new ReflectionMethod('ArrayIterator','__construct'))->getParameters()));
t(fn()=>count(new ArrayIterator()));
t(fn()=>count(new ArrayIterator([1])));
t(fn()=>count(new ArrayIterator([1],0)));
t(fn()=>count(new ArrayIterator(array:[1],flags:0)));
t(fn()=>count(new ArrayIterator(...['flags'=>0,'array'=>[1,2]])));
t(fn()=>count(new ArrayIterator(...['flags'=>0],...[[1,2]])));
t(fn()=>count(new MyIt([1,2],0)));
t(fn()=>count(new RecursiveArrayIterator([1,[2]],0)));
t(fn()=>count(new ArrayObject(...[[1],0,'ArrayIterator'])));
t(fn()=>count(new ArrayObject(...[[1],0],...['iteratorClass'=>new S])));
t(fn()=>count(new ArrayObject(...['iteratorClass'=>new S],...[[1]])));
t(fn()=>count(call_user_func_array([new ReflectionClass('ArrayObject'),'newInstance'],[[1],0,new S])));
t(fn()=>var_export(new ArrayObject([1]),true)===null);
t(function(){$a=[1,2];$o=new ArrayObject($a,0,'ArrayIterator');$o[]=3;return count($a).count($o);});
t(function(){$x='ArrayIterator';$r=&$x;$o=new ArrayObject([1],0,$r);return count($o).$x;});
t(function(){$s=new S;$o=new ArrayObject([1],0,$s);return get_class($s).$s->s;});
