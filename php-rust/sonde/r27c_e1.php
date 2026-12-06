<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}

class S{public $n=0;function __toString(){$this->n++;return 'ArrayIterator';}}
class Sub extends ArrayObject{}
class Sub2 extends ArrayObject{function __construct($a,$f=0){parent::__construct($a,$f);}}
class Sub3 extends ArrayObject{public $z=1;function __construct(){}}
class It2 extends ArrayIterator{}
enum E{case A;}
function g(){yield 1;}
t(function(){return count(new ArrayObject([1,2],"5abc"));});
t(function(){return count(new ArrayObject([1,2]," 5"));});
t(function(){return count(new ArrayObject([1,2],"5 "));});
t(function(){return count(new ArrayObject([1,2],"1e2"));});
t(function(){return count(new ArrayObject([1,2],"1.5"));});
t(function(){return count(new ArrayObject([1,2],"0x1A"));});
t(function(){return count(new ArrayObject([1,2],""));});
t(function(){return count(new ArrayObject([1,2],NAN));});
t(function(){return count(new ArrayObject([1,2],INF));});
t(function(){return count(new ArrayObject([1,2],1e100));});
t(function(){return count(new ArrayObject([1,2],STDIN));});
t(function(){return count(new ArrayObject([1,2],null));});
t(function(){return count(new ArrayObject(null));});
t(function(){return count(new ArrayObject(new ArrayObject([1,2,3])));});
t(function(){return count(new ArrayObject(new ArrayIterator([1,2,3])));});
t(function(){return count(new ArrayObject(new stdClass));});
t(function(){return count(new ArrayObject(function(){}));});
t(function(){return count(new ArrayObject(E::A));});
t(function(){return count(new ArrayObject(g()));});
t(function(){return count(new Sub([1],0,'It2'));});
t(function(){return count(new Sub("x"));});
t(function(){return count(new Sub2("x"));});
t(function(){return count(new Sub2([1],"abc"));});
t(function(){return count(new Sub3());});
t(function(){$o=new Sub3();$o[]=1;return count($o);});
t(function(){return count(unserialize(serialize(new ArrayObject([1,2]))));});
t(function(){$o=new ArrayObject([1,2]);$c=clone $o;$c[]=3;return [count($o),count($c)];});
t(function(){return count((new ReflectionClass('ArrayObject'))->newInstanceArgs([[1,2],0,'It2']));});
t(function(){return count((new ReflectionClass('ArrayObject'))->newInstanceWithoutConstructor());});
t(function(){return count((new ReflectionClass('ArrayObject'))->newInstance([1],0,'stdClass'));});
t(function(){$o=new ArrayObject([1]);return d($o->exchangeArray([4,5]),count($o));});
t(function(){return count(new ArrayObject(iteratorClass:'It2',array:[1]));});
t(function(){return count(new ArrayObject(flags:'x',iteratorClass:new S));});
t(function(){return count(new ArrayObject(...['flags'=>1,'array'=>[1,2]]));});
t(function(){return count(new ArrayObject(...[[1],'flags'=>[]]));});
t(function(){return d((new ArrayObject([1,2],ArrayObject::ARRAY_AS_PROPS))->getFlags());});
t(function(){return d(iterator_to_array(new ArrayObject(['a'=>1],1,'It2')));});
t(function(){return count(new ArrayIterator("x"));});
t(function(){return count(new ArrayIterator([1],"x"));});
t(function(){return count(new ArrayIterator([1],0,5));});
t(function(){return count(new It2(5));});
t(function(){return count(new ArrayObject(1.5));});
t(function(){return count(new ArrayObject(true));});
t(function(){return count(new ArrayObject([], true));});
t(function(){return count(new ArrayObject([], 1.0));});
t(function(){return count(new ArrayObject([], "1", "arrayiterator"));});
t(function(){return count(new ArrayObject([], false, "\\ArrayIterator"));});
