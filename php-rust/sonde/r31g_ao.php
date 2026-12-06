<?php
function t($l,callable $f){echo "#$l ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
set_error_handler(function($n,$s){echo "[E$n:$s]";return true;});

class MyAO extends ArrayObject { public $tag='t'; }
class MyAO2 extends ArrayObject { function __construct($x){ parent::__construct($x, ArrayObject::ARRAY_AS_PROPS, 'ArrayIterator'); } }
class MyIt extends ArrayIterator {}
t(1, fn()=>count(new MyAO([1,2,3])));
t(2, fn()=>(new MyAO2(['a'=>1]))->a);
t(3, fn()=>(new MyAO([1], 0, 'MyIt'))->getFlags());
t(4, fn()=>get_class((new MyAO([1], 0, 'MyIt'))->getIterator()));
t(5, fn()=>new ArrayObject(flags: 1, array: [1]) instanceof ArrayObject);
t(6, fn()=>(new ArrayObject(iteratorClass: 'MyIt'))->count());
t(7, fn()=>new ArrayObject(...['array'=>[1],'flags'=>2]) instanceof Countable);
t(8, fn()=>(new ArrayObject(new ArrayObject([1,2])))->count());
t(9, fn()=>(new ArrayObject(new ArrayIterator([1,2,3])))->getArrayCopy());
t(10, fn()=>unserialize(serialize(new MyAO([1,2])))->count());
t(11, fn()=>(clone new MyAO2([5]))->getArrayCopy());
t(12, fn()=>(new ReflectionClass('MyAO'))->newInstanceArgs([[1,2],0])->count());
t(13, fn()=>(new ReflectionClass('MyAO'))->newInstanceWithoutConstructor()->count());
t(14, function(){ $a=new ArrayObject([1]); $a->exchangeArray([4,5]); return $a->getArrayCopy(); });
t(15, fn()=>new ArrayObject([], 1.0) instanceof ArrayObject);
t(16, fn()=>new ArrayObject([], '2') instanceof ArrayObject);
t(17, fn()=>new ArrayObject([], true) instanceof ArrayObject);
t(18, fn()=>new ArrayObject([], NAN));
t(19, fn()=>new ArrayObject([], 1e100));
t(20, fn()=>new ArrayObject(5));
t(21, fn()=>new ArrayObject([], 0, 'stdClass'));
t(22, fn()=>new ArrayObject([], 0, 'arrayiterator') instanceof ArrayObject);
t(23, fn()=>new ArrayObject([], 0, '\\MyIt') instanceof ArrayObject);
t(24, fn()=>new ArrayObject([], 0, 'Iterator'));
t(25, fn()=>(new ArrayIterator([1,2], 1))->getFlags());
t(26, fn()=>new ArrayIterator(array: [1], flags: 0) instanceof Iterator);
t(27, fn()=>iterator_to_array(new ArrayObject(['x'=>1], ArrayObject::STD_PROP_LIST)));
t(28, fn()=>(new ArrayObject((object)['p'=>1]))->count());
t(29, fn()=>(new ArrayObject(E1::A))->count());
t(30, fn()=>var_export(new MyAO([1]), true) !== '');
enum E1 { case A; }
