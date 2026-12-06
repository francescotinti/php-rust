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
t(fn()=>mk(iteratorClass: 'ArrayIterator'));
t(fn()=>mk(iteratorClass: 'arrayiterator'));
t(fn()=>mk(iteratorClass: 'ARRAYITERATOR'));
t(fn()=>mk(iteratorClass: '\\ArrayIterator'));
t(fn()=>mk(iteratorClass: 'MyIt'));
t(fn()=>mk(iteratorClass: 'myit'));
t(fn()=>mk(iteratorClass: '\\MyIt'));
t(fn()=>mk(iteratorClass: 'MyIt2'));
t(fn()=>mk(iteratorClass: 'AbsIt'));
t(fn()=>mk(iteratorClass: 'IFace'));
t(fn()=>mk(iteratorClass: 'NotIt'));
t(fn()=>mk(iteratorClass: 'AliasIt'));
t(fn()=>mk(iteratorClass: 'AliasMy'));
t(fn()=>mk(iteratorClass: 'RecursiveArrayIterator'));
t(fn()=>mk(iteratorClass: 'Iterator'));
t(fn()=>mk(iteratorClass: 'ArrayObject'));
t(fn()=>mk(iteratorClass: 'stdClass'));
t(fn()=>mk(iteratorClass: 'Nope'));
t(fn()=>mk(iteratorClass: ''));
t(fn()=>mk(iteratorClass: ' ArrayIterator'));
t(fn()=>mk(iteratorClass: "ArrayIterator\0x"));
t(fn()=>mk(iteratorClass: null));
t(fn()=>mk(iteratorClass: true));
t(fn()=>mk(iteratorClass: false));
t(fn()=>mk(iteratorClass: 0));
t(fn()=>mk(iteratorClass: 5));
t(fn()=>mk(iteratorClass: 1.5));
t(fn()=>mk(iteratorClass: 1.0));
t(fn()=>mk(iteratorClass: []));
t(fn()=>mk(iteratorClass: ['ArrayIterator']));
t(fn()=>mk(iteratorClass: new S));
t(fn()=>mk(iteratorClass: new S('MyIt')));
t(fn()=>mk(iteratorClass: new S('Nope')));
t(fn()=>mk(iteratorClass: new S('')));
t(fn()=>mk(iteratorClass: new S3));
t(fn()=>mk(iteratorClass: new S4));
t(fn()=>mk(iteratorClass: new SThrow));
t(fn()=>mk(iteratorClass: new NoStr));
t(fn()=>mk(iteratorClass: new MyIt));
t(fn()=>mk(iteratorClass: new ArrayIterator([])));
t(fn()=>mk(iteratorClass: new ArrayObject));
t(fn()=>mk(iteratorClass: fn()=>1));
t(fn()=>mk(iteratorClass: E::A));
t(fn()=>mk(iteratorClass: E::A->value));
t(fn()=>mk(iteratorClass: MyIt::class));
t(fn()=>mk(iteratorClass: new class{function __toString(){return 'MyIt2';}}));
t(fn()=>mk(iteratorClass: new Exception('ArrayIterator')));
t(fn()=>mk(iteratorClass: STDIN));
t(fn()=>mk(iteratorClass: PHP_INT_MAX));
t(fn()=>mk(iteratorClass: -0.0));
t(fn()=>mk(iteratorClass: NAN));
