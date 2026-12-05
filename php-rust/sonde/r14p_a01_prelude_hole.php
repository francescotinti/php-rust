<?php 
function t(callable $f){static $n=0;$n++;echo "#$n ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function tl(callable $f){static $n=500;$n++;try{$r=$f();echo "#$n ok ",json_encode($r),"\n";}catch(\Throwable $e){echo "#$n ",get_class($e),": ",$e->getMessage(),"\n#{$n}L ",$e->getLine(),"\n#{$n}F ",basename($e->getFile()),"\n#{$n}T ",count($e->getTrace()),"\n#{$n}s ",str_replace("\n"," | ",preg_replace('~/\S*/~','',$e->getTraceAsString())),"\n";}}

tl(fn()=>(new ArrayObject([1]))->offsetSet(value:5));
tl(fn()=>(new ArrayIterator([1]))->offsetSet(value:5));
tl(fn()=>(new SplObjectStorage)->offsetSet(info:5));
tl(fn()=>(new SplDoublyLinkedList)->add(value:5));
tl(fn()=>(new SplDoublyLinkedList)->offsetSet(value:5));
tl(fn()=>(new SplPriorityQueue)->insert(priority:5));
tl(fn()=>(new DateTime('2020-01-01'))->setDate(month:2,day:3));
tl(fn()=>(new DateTime('2020-01-01'))->setTime(minute:2));
tl(fn()=>(new DateTimeImmutable('2020-01-01'))->setDate(day:3,year:2021)->format('Y-m-d'));
tl(fn()=>new CallbackFilterIterator(callback:fn()=>1));
tl(fn()=>new ReflectionProperty(property:'x'));
tl(fn()=>(new SplObjectStorage)->attach(info:1));
tl(fn()=>DateTime::createFromFormat(datetime:'2020-01-01'));
tl(fn()=>(new ArrayObject([1]))->offsetSet(5));
tl(fn()=>(new SplObjectStorage)->attach());
tl(fn()=>DateTime::createFromFormat('Y'));
tl(fn()=>call_user_func_array([new ArrayObject([1]),'offsetSet'],['value'=>5]));
tl(fn()=>(new ArrayObject([1]))->offsetSet(...['value'=>5]));
tl(function(){$m=[new SplObjectStorage,'attach'];return $m(...['info'=>5]);});
tl(fn()=>(new ReflectionClass('ArrayObject'))->newInstance(...['iteratorClass'=>'ArrayIterator'])->count());
tl(fn()=>(new SplFixedArray(2))->offsetSet(1));
tl(fn()=>iterator_to_array(new ArrayIterator([2,1]))+[9]);
tl(fn()=>(new SplQueue)->enqueue());
tl(fn()=>new DateTimeZone());
tl(fn()=>(new ArrayObject([1]))->offsetGet(...['x'=>5]));

