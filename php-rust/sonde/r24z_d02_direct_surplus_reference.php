<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}

function r($x){return is_object($x)?get_class($x):(is_array($x)?json_encode($x):$x);}
t(fn()=>r(new SplFixedArray(3,1)));
t(fn()=>r(new DateTimeZone('UTC',1)));
t(fn()=>r(WeakReference::create(new stdClass,1)));
t(fn()=>r((new ArrayObject([1]))->offsetGet(0,1)));
t(fn()=>r((new DateTime('2020-01-01'))->format('Y','m')));
t(fn()=>r(new SplFixedArray(...[3,1])));
t(fn()=>r(new SplFixedArray(...[3],...[1])));
t(fn()=>r(new SplFixedArray(size: 3)));
t(fn()=>r(new SplFixedArray(...['size'=>3])));
t(fn()=>r(new SplFixedArray(...[],...['size'=>3])));
t(fn()=>r(call_user_func_array([new DateTime('2020-01-01'),'format'],['format'=>'Y'])));
t(fn()=>r(call_user_func_array([new DateTime('2020-01-01'),'format'],['Y','m'])));
t(fn()=>r(call_user_func_array('SplFixedArray::fromArray',['array'=>[1],'preserveKeys'=>false])));
t(fn()=>r(call_user_func_array('SplFixedArray::fromArray',['array'=>[1],'preserveKeys'=>false,'x'=>1])));
t(function(){$c='SplFixedArray';return r(new $c(...['size'=>3],...[1]));});
t(function(){$c='SplFixedArray';return r($c::fromArray(...['array'=>[3]],...[false],...[1]));});
t(function(){$m='format';return r((new DateTime('2020-01-01'))->$m(...['format'=>'Y'],...[1]));});
t(function(){$f=[new DateTime('2020-01-01'),'format'];return r($f(...['format'=>'Y'],...[1]));});
t(function(){$f=(new DateTime('2020-01-01'))->format(...);return r($f(...['format'=>'Y'],...[1]));});
t(function(){$f='SplFixedArray::fromArray';return r($f(...['array'=>[3]],...[false],...[1]));});
class MyFA extends SplFixedArray{} class MyDT extends DateTime{ }
t(fn()=>r(new MyFA(...['size'=>3],...[1])));
t(fn()=>r((new MyDT('2020-01-01'))->format(...['format'=>'Y'],...[1])));
t(fn()=>r(MyDT::createFromFormat(...['format'=>'Y'],...['2020'],...[null],...[1])));

