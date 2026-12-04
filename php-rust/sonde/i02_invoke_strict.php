<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage()," @",$e->getLine(),"\n";}}
$c=function(int $a,float $b=2){return $a+$b;}; t(fn()=>$c->__invoke("3"));t(fn()=>$c->__invoke(3,4));t(fn()=>call_user_func([$c,'__invoke'],"3"));t(fn()=>array_map([$c,'__invoke'],["3"]));
$d=function(string ...$s):int{return "5";}; t(fn()=>$d->__invoke(1));t(fn()=>$d->__invoke("a"));
