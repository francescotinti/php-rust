<?php
function t($l,callable $f){echo "$l: ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}

class S0 extends ArrayObject {}
class S1 extends ArrayObject { function __construct($a=[],$f=0,$c='ArrayIterator'){ parent::__construct($a,$f,$c); } }
class S2 extends ArrayObject { public $late=0; function __construct(...$a){ $this->late=count($a); } }
class S3 extends ArrayObject { function __construct($x){ parent::__construct(...$x); } }
class MyIt extends ArrayIterator {}
class Str { function __toString(){ return 'MyIt'; } }
enum EC { case A; }
function gen(){ yield 1; yield 2; }
$d=fn($o)=>[get_class($o),count($o),$o->getFlags(),$o->getArrayCopy()];
t('S0 plain', fn()=>$d(new S0([1,2])));
t('S0 flags', fn()=>$d(new S0([1,2],ArrayObject::ARRAY_AS_PROPS)));
t('S0 3', fn()=>$d(new S0([1,2],0,'MyIt')));
t('S0 bad arr', fn()=>$d(new S0(5)));
t('S0 bad flags', fn()=>$d(new S0([],'x')));
t('S0 bad cls', fn()=>$d(new S0([],0,'stdClass')));
t('S1 plain', fn()=>$d(new S1([1,2])));
t('S1 none', fn()=>$d(new S1));
t('S1 bad', fn()=>$d(new S1('s')));
t('S1 named', fn()=>$d(new S1(c:'MyIt',a:[3])));
t('S2', fn()=>(new S2(1,2,3))->late);
t('S2 count', fn()=>count(new S2(1,2,3)));
t('S2 append', function(){$o=new S2('x');$o[]=1;$o['k']=2;return [count($o),$o->getArrayCopy()];});
t('S3 spread', fn()=>$d(new S3([[1,2],1])));
t('S3 spread named', fn()=>$d(new S3(['flags'=>2,'array'=>[5]])));
t('S3 spread named cls', fn()=>$d(new S3(['iteratorClass'=>'MyIt','array'=>[5]])));
t('S3 spread bad name', fn()=>$d(new S3(['nope'=>'MyIt'])));
t('named all', fn()=>$d(new ArrayObject(iteratorClass:'MyIt',flags:1,array:[9])));
t('named flags only', fn()=>$d(new ArrayObject(flags:2)));
t('named cls only', fn()=>$d(new ArrayObject(iteratorClass:'ArrayIterator')));
t('named cls bad', fn()=>$d(new ArrayObject(iteratorClass:'Nope')));
t('named Str', fn()=>$d(new ArrayObject(iteratorClass:new Str)));
t('obj AO', fn()=>$d(new ArrayObject(new ArrayObject([1,2,3]))));
t('obj AI', fn()=>$d(new ArrayObject(new ArrayIterator([1,2,3]))));
t('obj std', fn()=>$d(new ArrayObject((object)['a'=>1])));
t('obj closure', fn()=>get_class(new ArrayObject(fn()=>1)));
t('obj gen', fn()=>get_class(new ArrayObject(gen())));
t('flags float', fn()=>$d(new ArrayObject([1],1.0)));
t('flags numstr', fn()=>$d(new ArrayObject([1],'2')));
t('flags bool', fn()=>$d(new ArrayObject([1],true)));
t('flags 1e100', fn()=>$d(new ArrayObject([1],1e100)));
t('flags "1e2"', fn()=>$d(new ArrayObject([1],'1e2')));
t('flags " 1"', fn()=>$d(new ArrayObject([1],' 1')));
t('flags "1 "', fn()=>$d(new ArrayObject([1],'1 ')));
t('flags "1x"', fn()=>$d(new ArrayObject([1],'1x')));
t('unser', fn()=>$d(unserialize(serialize(new ArrayObject([1,2],1)))));
t('unser S1', fn()=>$d(unserialize(serialize(new S1([1,2],1,'MyIt')))));
t('clone', fn()=>$d(clone new S1([1,2],2)));
t('refl new', fn()=>$d((new ReflectionClass('ArrayObject'))->newInstanceArgs([[1,2],1,'MyIt'])));
t('refl new bad', fn()=>$d((new ReflectionClass('S0'))->newInstanceArgs([[1,2],[],'MyIt'])));
t('refl noctor', fn()=>count((new ReflectionClass('ArrayObject'))->newInstanceWithoutConstructor()));
t('refl params', fn()=>array_map(fn($p)=>$p->getName().($p->isOptional()?'?':''),(new ReflectionMethod('ArrayObject','__construct'))->getParameters()));
t('foreach', function(){$o=new ArrayObject(['a'=>1,'b'=>2],0,'MyIt');$r=[];foreach($o as $k=>$v)$r[$k]=$v;return $r;});
t('iter class', fn()=>get_class((new ArrayObject([1],0,'MyIt'))->getIterator()));
t('AI 0', fn()=>count(new ArrayIterator));
t('AI 2', fn()=>(new ArrayIterator([1,2],1))->getFlags());
t('AI 3', fn()=>count(new ArrayIterator([1,2],1,'x')));
t('AI bad', fn()=>count(new ArrayIterator(5)));
t('AI named', fn()=>count(new ArrayIterator(flags:1,array:[1,2,3])));
t('MyIt', fn()=>count(new MyIt([1,2])));
t('props', function(){$o=new ArrayObject(['a'=>1],ArrayObject::ARRAY_AS_PROPS);return [$o->a??null,isset($o['a'])];});
t('var_export', fn()=>var_export(new ArrayObject([1],0),true));
t('ctor twice', function(){$o=new ArrayObject([1,2]);$o->__construct([3],0,'MyIt');return $o->getArrayCopy();});
t('ctor twice bad', function(){$o=new ArrayObject([1,2]);try{$o->__construct(7);}catch(TypeError $e){}return $o->getArrayCopy();});
