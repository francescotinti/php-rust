<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
class S{function __toString(){return 'ArrayIterator';}}
class S2{function __toString(){return 'MyIt';}}
class S3{function __toString(){return 'NotIt';}}
class MyIt extends ArrayIterator{}
class NotIt{}
abstract class AbsIt extends ArrayIterator{}
interface II{}
enum EE{case A;}

class A1 extends ArrayObject{}
class A2 extends ArrayObject{function __construct($a=[],$f=0,$ic='ArrayIterator'){parent::__construct($a,$f,$ic);}}
class A3 extends ArrayObject{function __construct(...$r){parent::__construct(...$r);}}
class A4 extends ArrayObject{function __construct(array $a){parent::__construct($a,ArrayObject::STD_PROP_LIST);}}
class A5 extends ArrayObject{function __construct($a,public $x=5){parent::__construct(array:$a,iteratorClass:new S);}}
class A6 extends ArrayObject{function __construct($a){parent::__construct($a,0,static::IC);} const IC='MyIt';}
class A7 extends A6{const IC='NotIt';}
class A8 extends A6{const IC=null;}
trait T1{function __construct($a=[]){parent::__construct($a,0,new S2);}}
class A9 extends ArrayObject{use T1;}
class I1 extends ArrayIterator{}
class I2 extends ArrayIterator{function __construct($a){parent::__construct($a,0,'zz');}}
class I3 extends ArrayIterator{function __construct(...$r){parent::__construct(...$r);}}
t(fn()=>count(new A1([1,2])));
t(fn()=>count(new A1([1,2],0,new S)));
t(fn()=>count(new A1([1,2],0,'MyIt')));
t(fn()=>count(new A1(...['array'=>[1]],...[0,new S])));
t(fn()=>count(new A1(...['array'=>[1]],...[0,'MyIt',4])));
t(fn()=>count(new A2([1,2])));
t(fn()=>count(new A2([1,2],0,new S)));
t(fn()=>count(new A2([1,2],0,'I1')));
t(fn()=>count(new A2([1,2],0,'A1')));
t(fn()=>count(new A2(ic:new S2)));
t(fn()=>count(new A3([1,2])));
t(fn()=>count(new A3([1,2],0,new S)));
t(fn()=>count(new A3(...['array'=>[1]],...[0])));
t(fn()=>count(new A3(array:[1],iteratorClass:new S)));
t(fn()=>count(new A3([1],0,'ArrayIterator',7)));
t(fn()=>count(new A3(...['array'=>[1],'flags'=>0,'iteratorClass'=>'MyIt'],...[7])));
t(fn()=>count(new A4([1,2])));
t(fn()=>count(new A5([1,2])));
t(fn()=>(new A5([1,2]))->x);
t(fn()=>count(new A6([1,2])));
t(fn()=>count(new A7([1,2])));
t(fn()=>count(new A8([1,2])));
t(fn()=>count(new A9([1,2])));
t(fn()=>count(new I1([1,2])));
t(fn()=>count(new I1([1,2],0,1)));
t(fn()=>count(new I1(...['array'=>[1]],...[0])));
t(fn()=>count(new I1(...['array'=>[1]],...[0,1])));
t(fn()=>count(new I2([1,2])));
t(fn()=>count(new I3([1,2],0)));
t(fn()=>count(new I3(...['array'=>[1]],...[0,1])));
t(fn()=>count(new I3(...['flags'=>1],...[[1]])));
t(fn()=>count(unserialize(serialize(new A2([1,2,3],0,'MyIt')))));
t(fn()=>count(clone new A5([1,2,3])));
t(fn()=>get_class((new A2([1],0,'MyIt'))->getIterator()));
t(fn()=>count((new ReflectionClass('A1'))->newInstanceArgs([[1],0,new S])));
t(fn()=>count(array_map(fn($a)=>new A1($a,0,new S),[[1]])));
t(fn()=>(new ReflectionClass('A1'))->getConstructor()->getNumberOfParameters());
t(fn()=>(new ReflectionClass('I1'))->getConstructor()->getNumberOfParameters());
