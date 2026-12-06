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
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>'ArrayIterator']));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>'arrayiterator']));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>'ARRAYITERATOR']));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>'\\ArrayIterator']));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>'MyIt']));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>'myit']));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>'\\MyIt']));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>'MyIt2']));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>'AbsIt']));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>'IFace']));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>'NotIt']));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>'AliasIt']));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>'AliasMy']));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>'RecursiveArrayIterator']));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>'Iterator']));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>'ArrayObject']));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>'stdClass']));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>'Nope']));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>'']));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>' ArrayIterator']));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>"ArrayIterator\0x"]));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>null]));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>true]));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>false]));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>0]));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>5]));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>1.5]));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>1.0]));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>[]]));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>['ArrayIterator']]));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>new S]));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>new S('MyIt')]));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>new S('Nope')]));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>new S('')]));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>new S3]));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>new S4]));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>new SThrow]));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>new NoStr]));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>new MyIt]));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>new ArrayIterator([])]));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>new ArrayObject]));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>fn()=>1]));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>E::A]));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>E::A->value]));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>MyIt::class]));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>new class{function __toString(){return 'MyIt2';}}]));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>new Exception('ArrayIterator')]));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>STDIN]));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>PHP_INT_MAX]));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>-0.0]));
t(fn()=>mk(...['array'=>[3],'iteratorClass'=>NAN]));
