<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/ passed in .* on line \d+/','',$e->getMessage()),"\n";}}
// The line number of "passed in" is cut by t(): s192 raised the right text lazily (at the first resume), the candidate raises at the call with another text.
function g2($a,$b){yield $a;}
class G{ function m($a,$b){yield 1;} function __invoke($a,$b){yield 1;} }
t(fn()=>call_user_func_array('g2',['a'=>1])->current());
t(fn()=>call_user_func_array([new G,'m'],['a'=>1])->current());
t(fn()=>call_user_func_array(new G,['a'=>1])->current());
t(function(){$c=function($a,$b){yield 1;};return $c(...['a'=>2])->current();});
t(function(){$c=g2(...);return $c(...['a'=>2])->current();});
