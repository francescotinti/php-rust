<?php
namespace N1{ interface HasV{const K=1; public static function from(int|string $value):static;} enum Z:int implements HasV{case A=1;case B=2; static function mk(...$a){return self::from(...$a);} static function mk2(...$a){return static::tryFrom(...$a);} } enum Y:string{case P='p';case Q='5';} enum U{case X;} }
namespace { use N1\Z; use N1\Y; use N1\U;
function e($v){return $v instanceof \UnitEnum?$v->name:$v;}
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
t(fn()=>e(Z::from(...['value'=>1],...[5])));
t(fn()=>e(Z::from(...['value'=>2])));
t(fn()=>e(Z::from(...['zz'=>2])));
t(fn()=>e(Z::from(...[2],...['value'=>1])));
t(fn()=>e(Y::tryFrom(...['value'=>1],...[5])));
t(fn()=>e(Y::tryFrom(...['value'=>2])));
t(fn()=>e(Y::tryFrom(...['zz'=>2])));
t(fn()=>e(Y::tryFrom(...[2],...['value'=>1])));
t(fn()=>e((function(){$z=Z::A;return $z::from(...['value'=>1],...[5]);})()));
t(fn()=>e((function(){$z=Z::A;return $z::from(...['value'=>2]);})()));
t(fn()=>e((function(){$z=Z::A;return $z::from(...['zz'=>2]);})()));
t(fn()=>e((function(){$z=Z::A;return $z::from(...[2],...['value'=>1]);})()));
t(fn()=>e((function(){$m="from";return Z::$m(...['value'=>1],...[5]);})()));
t(fn()=>e((function(){$m="from";return Z::$m(...['value'=>2]);})()));
t(fn()=>e((function(){$m="from";return Z::$m(...['zz'=>2]);})()));
t(fn()=>e((function(){$m="from";return Z::$m(...[2],...['value'=>1]);})()));
t(fn()=>e((function(){$c="N1\\Z";return $c::tryFrom(...['value'=>1],...[5]);})()));
t(fn()=>e((function(){$c="N1\\Z";return $c::tryFrom(...['value'=>2]);})()));
t(fn()=>e((function(){$c="N1\\Z";return $c::tryFrom(...['zz'=>2]);})()));
t(fn()=>e((function(){$c="N1\\Z";return $c::tryFrom(...[2],...['value'=>1]);})()));
t(fn()=>e(Z::mk(...['value'=>1],...[5])));
t(fn()=>e(Z::mk(...['value'=>2])));
t(fn()=>e(Z::mk(...['zz'=>2])));
t(fn()=>e(Z::mk(...[2],...['value'=>1])));
t(fn()=>e(Z::mk2(...['value'=>1],...[5])));
t(fn()=>e(Z::mk2(...['value'=>2])));
t(fn()=>e(Z::mk2(...['zz'=>2])));
t(fn()=>e(Z::mk2(...[2],...['value'=>1])));
t(fn()=>e(call_user_func_array([Z::class,"from"],['value'=>1,5])));
t(fn()=>e(call_user_func_array([Z::class,"from"],['value'=>2])));
}
