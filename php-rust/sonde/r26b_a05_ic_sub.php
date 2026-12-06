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

class Sub extends ArrayObject{}
class SubC extends ArrayObject{function __construct($a=[],$ic='ArrayIterator'){parent::__construct($a,ArrayObject::ARRAY_AS_PROPS,$ic);}}
class SubN extends ArrayObject{function __construct(...$a){parent::__construct(...$a);}}
class SubNo extends ArrayObject{function __construct(){}}
function c($o){return get_class($o).':'.count($o);}

t(fn()=>c(new Sub([1],0,'ArrayIterator')));
t(fn()=>c(new SubC([1],'ArrayIterator')));
t(fn()=>c(new SubN([1],0,'ArrayIterator')));
t(fn()=>c(new SubN(iteratorClass: 'ArrayIterator')));
t(function(){$c='ArrayObject';return c(new $c([1,2,3],0,'ArrayIterator'));});
t(fn()=>c((new ReflectionClass('ArrayObject'))->newInstance([1],0,'ArrayIterator')));
t(fn()=>c((new ReflectionClass('Sub'))->newInstanceArgs([[1],0,'ArrayIterator'])));
t(function(){$o=new ArrayObject([9]);$o->__construct([1,2],0,'ArrayIterator');return c($o);});
t(function(){$o=new SubNo;$o->__construct();return c($o);});
t(fn()=>c(new Sub([1],0,'MyIt')));
t(fn()=>c(new SubC([1],'MyIt')));
t(fn()=>c(new SubN([1],0,'MyIt')));
t(fn()=>c(new SubN(iteratorClass: 'MyIt')));
t(function(){$c='ArrayObject';return c(new $c([1,2,3],0,'MyIt'));});
t(fn()=>c((new ReflectionClass('ArrayObject'))->newInstance([1],0,'MyIt')));
t(fn()=>c((new ReflectionClass('Sub'))->newInstanceArgs([[1],0,'MyIt'])));
t(function(){$o=new ArrayObject([9]);$o->__construct([1,2],0,'MyIt');return c($o);});
t(function(){$o=new SubNo;$o->__construct();return c($o);});
t(fn()=>c(new Sub([1],0,new S)));
t(fn()=>c(new SubC([1],new S)));
t(fn()=>c(new SubN([1],0,new S)));
t(fn()=>c(new SubN(iteratorClass: new S)));
t(function(){$c='ArrayObject';return c(new $c([1,2,3],0,new S));});
t(fn()=>c((new ReflectionClass('ArrayObject'))->newInstance([1],0,new S)));
t(fn()=>c((new ReflectionClass('Sub'))->newInstanceArgs([[1],0,new S])));
t(function(){$o=new ArrayObject([9]);$o->__construct([1,2],0,new S);return c($o);});
t(function(){$o=new SubNo;$o->__construct();return c($o);});
t(fn()=>c(new Sub([1],0,new S('NotIt'))));
t(fn()=>c(new SubC([1],new S('NotIt'))));
t(fn()=>c(new SubN([1],0,new S('NotIt'))));
t(fn()=>c(new SubN(iteratorClass: new S('NotIt'))));
t(function(){$c='ArrayObject';return c(new $c([1,2,3],0,new S('NotIt')));});
t(fn()=>c((new ReflectionClass('ArrayObject'))->newInstance([1],0,new S('NotIt'))));
t(fn()=>c((new ReflectionClass('Sub'))->newInstanceArgs([[1],0,new S('NotIt')])));
t(function(){$o=new ArrayObject([9]);$o->__construct([1,2],0,new S('NotIt'));return c($o);});
t(function(){$o=new SubNo;$o->__construct();return c($o);});
t(fn()=>c(new Sub([1],0,null)));
t(fn()=>c(new SubC([1],null)));
t(fn()=>c(new SubN([1],0,null)));
t(fn()=>c(new SubN(iteratorClass: null)));
t(function(){$c='ArrayObject';return c(new $c([1,2,3],0,null));});
t(fn()=>c((new ReflectionClass('ArrayObject'))->newInstance([1],0,null)));
t(fn()=>c((new ReflectionClass('Sub'))->newInstanceArgs([[1],0,null])));
t(function(){$o=new ArrayObject([9]);$o->__construct([1,2],0,null);return c($o);});
t(function(){$o=new SubNo;$o->__construct();return c($o);});
t(fn()=>c(new Sub([1],0,new NoStr)));
t(fn()=>c(new SubC([1],new NoStr)));
t(fn()=>c(new SubN([1],0,new NoStr)));
t(fn()=>c(new SubN(iteratorClass: new NoStr)));
t(function(){$c='ArrayObject';return c(new $c([1,2,3],0,new NoStr));});
t(fn()=>c((new ReflectionClass('ArrayObject'))->newInstance([1],0,new NoStr)));
t(fn()=>c((new ReflectionClass('Sub'))->newInstanceArgs([[1],0,new NoStr])));
t(function(){$o=new ArrayObject([9]);$o->__construct([1,2],0,new NoStr);return c($o);});
t(function(){$o=new SubNo;$o->__construct();return c($o);});
t(fn()=>c(new Sub([1],0,1)));
t(fn()=>c(new SubC([1],1)));
t(fn()=>c(new SubN([1],0,1)));
t(fn()=>c(new SubN(iteratorClass: 1)));
t(function(){$c='ArrayObject';return c(new $c([1,2,3],0,1));});
t(fn()=>c((new ReflectionClass('ArrayObject'))->newInstance([1],0,1)));
t(fn()=>c((new ReflectionClass('Sub'))->newInstanceArgs([[1],0,1])));
t(function(){$o=new ArrayObject([9]);$o->__construct([1,2],0,1);return c($o);});
t(function(){$o=new SubNo;$o->__construct();return c($o);});
t(fn()=>c(new Sub([1],0,'AliasMy')));
t(fn()=>c(new SubC([1],'AliasMy')));
t(fn()=>c(new SubN([1],0,'AliasMy')));
t(fn()=>c(new SubN(iteratorClass: 'AliasMy')));
t(function(){$c='ArrayObject';return c(new $c([1,2,3],0,'AliasMy'));});
t(fn()=>c((new ReflectionClass('ArrayObject'))->newInstance([1],0,'AliasMy')));
t(fn()=>c((new ReflectionClass('Sub'))->newInstanceArgs([[1],0,'AliasMy'])));
t(function(){$o=new ArrayObject([9]);$o->__construct([1,2],0,'AliasMy');return c($o);});
t(function(){$o=new SubNo;$o->__construct();return c($o);});
t(fn()=>c(new Sub([1],0,new S3)));
t(fn()=>c(new SubC([1],new S3)));
t(fn()=>c(new SubN([1],0,new S3)));
t(fn()=>c(new SubN(iteratorClass: new S3)));
t(function(){$c='ArrayObject';return c(new $c([1,2,3],0,new S3));});
t(fn()=>c((new ReflectionClass('ArrayObject'))->newInstance([1],0,new S3)));
t(fn()=>c((new ReflectionClass('Sub'))->newInstanceArgs([[1],0,new S3])));
t(function(){$o=new ArrayObject([9]);$o->__construct([1,2],0,new S3);return c($o);});
t(function(){$o=new SubNo;$o->__construct();return c($o);});