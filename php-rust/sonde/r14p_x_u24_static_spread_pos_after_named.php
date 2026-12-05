<?php
class K{static function s($a,$b=2){return func_get_args();} function m($a,$b=2){return func_get_args();}}
function t($f){static $n=0;$n++;try{echo "#$n ",json_encode($f()),"\n";}catch(Throwable $e){echo "#$n ",get_class($e),": ",$e->getMessage(),"\n";}}
t(fn()=>K::s(...['a'=>1],...[5,6,7]));
t(fn()=>(new K)->m(...['a'=>1],...[5,6,7]));
t(fn()=>K::s(...['b'=>1],...[5]));
t(fn()=>(new K)->m(...['b'=>1],...[5]));
t(fn()=>new ArrayObject(...['flags'=>0],...[[1]]));
