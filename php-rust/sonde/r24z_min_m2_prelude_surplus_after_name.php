<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
t(fn()=>get_class(new SplFixedArray(...['size'=>3],...[1])));
t(fn()=>get_class(new DateTimeZone(...['timezone'=>'UTC'],...[1])));
t(fn()=>get_class(WeakReference::create(...['object'=>new stdClass],...[1])));
t(fn()=>(new ArrayObject([1]))->offsetGet(...['key'=>0],...[1]));
t(fn()=>(new DateTime('2020-01-01'))->format(...['format'=>'Y'],...['m']));
t(fn()=>get_class(new ReflectionClass(...['objectOrClass'=>'stdClass'],...[1])));
t(fn()=>get_class(new ArrayIterator(...['array'=>[1]],...[0],...[0])));
t(fn()=>(new SplStack)->push(...['value'=>1],...[2]));
