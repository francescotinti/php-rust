<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
class S{function __toString(){return 'ArrayIterator';}}
class A1 extends ArrayObject{}
t(fn()=>count(new ArrayObject([1,2],0,new S)));
t(fn()=>count(new A1([1,2],0,new S)));
t(fn()=>count((new ReflectionClass('ArrayObject'))->newInstanceArgs([[1,2,3],0,new S])));
