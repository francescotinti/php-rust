<?php declare(strict_types=1);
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
t(fn()=>mk([1,2],0,'ArrayIterator'));
t(fn()=>mk([1,2],0,'arrayiterator'));
t(fn()=>mk([1,2],0,'ARRAYITERATOR'));
t(fn()=>mk([1,2],0,'\\ArrayIterator'));
t(fn()=>mk([1,2],0,'MyIt'));
t(fn()=>mk([1,2],0,'myit'));
t(fn()=>mk([1,2],0,'\\MyIt'));
t(fn()=>mk([1,2],0,'MyIt2'));
t(fn()=>mk([1,2],0,'AbsIt'));
t(fn()=>mk([1,2],0,'IFace'));
t(fn()=>mk([1,2],0,'NotIt'));
t(fn()=>mk([1,2],0,'AliasIt'));
t(fn()=>mk([1,2],0,'AliasMy'));
t(fn()=>mk([1,2],0,'RecursiveArrayIterator'));
t(fn()=>mk([1,2],0,'Iterator'));
t(fn()=>mk([1,2],0,'ArrayObject'));
t(fn()=>mk([1,2],0,'stdClass'));
t(fn()=>mk([1,2],0,'Nope'));
t(fn()=>mk([1,2],0,''));
t(fn()=>mk([1,2],0,' ArrayIterator'));
t(fn()=>mk([1,2],0,"ArrayIterator\0x"));
t(fn()=>mk([1,2],0,null));
t(fn()=>mk([1,2],0,true));
t(fn()=>mk([1,2],0,false));
t(fn()=>mk([1,2],0,0));
t(fn()=>mk([1,2],0,5));
t(fn()=>mk([1,2],0,1.5));
t(fn()=>mk([1,2],0,1.0));
t(fn()=>mk([1,2],0,[]));
t(fn()=>mk([1,2],0,['ArrayIterator']));
t(fn()=>mk([1,2],0,new S));
t(fn()=>mk([1,2],0,new S('MyIt')));
t(fn()=>mk([1,2],0,new S('Nope')));
t(fn()=>mk([1,2],0,new S('')));
t(fn()=>mk([1,2],0,new S3));
t(fn()=>mk([1,2],0,new S4));
t(fn()=>mk([1,2],0,new SThrow));
t(fn()=>mk([1,2],0,new NoStr));
t(fn()=>mk([1,2],0,new MyIt));
t(fn()=>mk([1,2],0,new ArrayIterator([])));
t(fn()=>mk([1,2],0,new ArrayObject));
t(fn()=>mk([1,2],0,fn()=>1));
t(fn()=>mk([1,2],0,E::A));
t(fn()=>mk([1,2],0,E::A->value));
t(fn()=>mk([1,2],0,MyIt::class));
t(fn()=>mk([1,2],0,new class{function __toString(){return 'MyIt2';}}));
t(fn()=>mk([1,2],0,new Exception('ArrayIterator')));
t(fn()=>mk([1,2],0,STDIN));
t(fn()=>mk([1,2],0,PHP_INT_MAX));
t(fn()=>mk([1,2],0,-0.0));
t(fn()=>mk([1,2],0,NAN));
