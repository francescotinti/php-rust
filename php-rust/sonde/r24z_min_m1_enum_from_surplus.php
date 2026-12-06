<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
enum Z:int{case A=0;case B=1;}
t(fn()=>Z::from(...['value'=>1],...[5]));
t(fn()=>Z::from(...['value'=>1],...[5],...[6]));
t(function(){$z=Z::A;return $z::from(...['value'=>1],...[2]);});
t(function(){$m='from';return Z::$m(...['value'=>1],...[2]);});
t(function(){$f='Z::from';return $f(...['value'=>1],...[2]);});
t(function(){$f=[Z::class,'from'];return $f(...['value'=>1],...[2]);});
