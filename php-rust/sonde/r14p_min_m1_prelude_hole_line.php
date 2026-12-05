<?php
function t(callable $f){static $n=0;$n++;try{$f();echo "#$n ok\n";}catch(\Throwable $e){echo "#$n ",get_class($e),": ",$e->getMessage(),"\n#{$n}L ",$e->getLine(),"\n#{$n}F ",basename($e->getFile()),"\n";}}
t(fn()=>(new ArrayObject([1]))->offsetSet(value:5));
t(fn()=>(new SplObjectStorage)->attach(info:1));
t(fn()=>DateTime::createFromFormat(datetime:'2020-01-01'));
t(fn()=>(new DateTime('2020-01-01'))->setDate(month:2,day:3));
