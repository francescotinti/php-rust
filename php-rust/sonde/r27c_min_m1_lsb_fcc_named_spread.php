<?php
// static::m(...) loses late static binding (declared debt, same on s192): the first-class callable is B::m, not D::m.
// s192 handed a named unpacking to it BY POSITION (no error; a constant result even equals the oracle's);
// the candidate binds the names on the wrong callee and raises an error the oracle does not raise.
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
class B{
 static function m($a=1){return 1;}
 static function w($a=1){return [static::class,__FUNCTION__,func_get_args()];}
 static function v($a=1,int ...$r){return 1;}
 function i($a=1){return 1;}
 static function viaM(array $args){$f=static::m(...);return $f(...$args);}
 static function viaW(array $args){$f=static::w(...);return $f(...$args);}
 static function viaV(array $args){$f=static::v(...);return $f(...$args);}
 static function cufaM(array $args){return call_user_func_array(static::m(...),$args);}
 function viaI(array $args){$f=static::i(...);return $f(...$args);}
}
class D extends B{
 static function m($x=1,$y=2){return 1;}
 static function w($x=1,$y=2){return [static::class,__FUNCTION__,func_get_args()];}
 static function v($x=1,$y=2,...$r){return 1;}
 function i($x=1,$y=2){return 1;}
}
t(fn()=>D::viaM(['y'=>5]));
t(fn()=>D::viaM(['x'=>5]));
t(fn()=>D::viaV(['y'=>'s']));
t(fn()=>D::cufaM(['y'=>5]));
t(fn()=>(new D)->viaI(['y'=>5]));
t(fn()=>D::viaW(['y'=>5]));
