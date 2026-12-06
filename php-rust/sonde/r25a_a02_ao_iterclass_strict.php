<?php declare(strict_types=1);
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
t(fn()=>count(new ArrayObject([1,2],0,new S)));
t(fn()=>count(new ArrayObject([1,2],0,new S2)));
t(fn()=>count(new ArrayObject([1,2],0,new S3)));
t(fn()=>count(new ArrayObject([1,2],0,'\\ArrayIterator')));
t(fn()=>count(new ArrayObject([1,2],0,'ARRAYITERATOR')));
t(fn()=>count(new ArrayObject([1,2],0,'MyIt')));
t(fn()=>count(new ArrayObject([1,2],0,'\\MyIt')));
t(fn()=>count(new ArrayObject([1,2],0,'AbsIt')));
t(fn()=>count(new ArrayObject([1,2],0,'II')));
t(fn()=>count(new ArrayObject([1,2],0,'EE')));
t(fn()=>count(new ArrayObject([1,2],0,'Iterator')));
t(fn()=>count(new ArrayObject([1,2],0,'RecursiveArrayIterator')));
t(fn()=>count(new ArrayObject([1,2],0,'ArrayObject')));
t(fn()=>count(new ArrayObject([1,2],0,true)));
t(fn()=>count(new ArrayObject([1,2],0,1.5)));
t(fn()=>count(new ArrayObject([1,2],0,' ArrayIterator')));
t(fn()=>count(new ArrayObject(new ArrayObject([1,2,3]),0,'MyIt')));
t(fn()=>count(new ArrayObject((object)['a'=>1],1,ArrayIterator::class)));
t(fn()=>iterator_to_array(new ArrayObject(['a'=>1,'b'=>2],0,'MyIt')));
t(fn()=>(function(){$o=new ArrayObject([3,1,2],0,new S);$o[]=9;return $o->getArrayCopy();})());
t(fn()=>count(new ArrayObject(...[[1,2],0,new S])));
t(fn()=>count(new ArrayObject(...['array'=>[1,2],'iteratorClass'=>new S])));
t(fn()=>count(new ArrayObject(iteratorClass:new S,array:[1])));
t(fn()=>count(call_user_func_array([new ReflectionClass('ArrayObject'),'newInstance'],[[1],0,new S])));
t(fn()=>count((new ReflectionClass('ArrayObject'))->newInstanceArgs([[1,2,3],0,new S2])));
t(fn()=>(function(){$c='ArrayObject';return count(new $c([1],0,new S));})());
t(fn()=>(function(){$o=(new ReflectionClass('ArrayObject'))->newInstanceWithoutConstructor();$o->__construct([1,2],0,new S);return count($o);})());
t(fn()=>count(new ArrayIterator([1,2],0)));
t(fn()=>count(new ArrayIterator([1,2],0,new S)));
t(fn()=>count(new ArrayIterator(...['flags'=>0],...[[1]])));
t(fn()=>count(new ArrayIterator(...['array'=>[1,2]],...[0])));
t(fn()=>count(new ArrayIterator(...['array'=>[1,2]],...[0,1])));
t(fn()=>count(new RecursiveArrayIterator(...['array'=>[1,2]],...[0,1])));
t(fn()=>count(new RecursiveArrayIterator([1,[2]],4)));
t(fn()=>count(new ArrayObject(...['array'=>[1,2]],...[0,new S])));
t(fn()=>count(new ArrayObject(...['flags'=>0],...[new S])));
