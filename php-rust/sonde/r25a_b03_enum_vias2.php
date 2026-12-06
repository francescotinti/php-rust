<?php declare(strict_types=1);
namespace N1{ interface HasV{const K=1; public static function from(int|string $value):static;} enum Z:int implements HasV{case A=1;case B=2; static function mk(...$a){return self::from(...$a);} static function mk2(...$a){return static::tryFrom(...$a);} } enum Y:string{case P='p';case Q='5';} enum U{case X;} }
namespace { use N1\Z; use N1\Y; use N1\U;
function e($v){return $v instanceof \UnitEnum?$v->name:$v;}
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
t(fn()=>e(call_user_func_array([Z::class,"from"],['zz'=>2])));
t(fn()=>e(call_user_func_array([Z::class,"from"],[2,'value'=>1])));
t(fn()=>e(call_user_func_array("N1\\Z::tryFrom",['value'=>1,5])));
t(fn()=>e(call_user_func_array("N1\\Z::tryFrom",['value'=>2])));
t(fn()=>e(call_user_func_array("N1\\Z::tryFrom",['zz'=>2])));
t(fn()=>e(call_user_func_array("N1\\Z::tryFrom",[2,'value'=>1])));
t(fn()=>e((function(){$f=Z::from(...);return $f(...['value'=>1],...[5]);})()));
t(fn()=>e((function(){$f=Z::from(...);return $f(...['value'=>2]);})()));
t(fn()=>e((function(){$f=Z::from(...);return $f(...['zz'=>2]);})()));
t(fn()=>e((function(){$f=Z::from(...);return $f(...[2],...['value'=>1]);})()));
t(fn()=>e((function(){$f=[Z::class,"tryFrom"];return $f(...['value'=>1],...[5]);})()));
t(fn()=>e((function(){$f=[Z::class,"tryFrom"];return $f(...['value'=>2]);})()));
t(fn()=>e((function(){$f=[Z::class,"tryFrom"];return $f(...['zz'=>2]);})()));
t(fn()=>e((function(){$f=[Z::class,"tryFrom"];return $f(...[2],...['value'=>1]);})()));
t(fn()=>e((function(){$f="N1\\Y::from";return $f(...['value'=>1],...[5]);})()));
t(fn()=>e((function(){$f="N1\\Y::from";return $f(...['value'=>2]);})()));
t(fn()=>e((function(){$f="N1\\Y::from";return $f(...['zz'=>2]);})()));
t(fn()=>e((function(){$f="N1\\Y::from";return $f(...[2],...['value'=>1]);})()));
t(fn()=>e((function(){$f=\Closure::fromCallable([Y::class,"tryFrom"]);return $f(...['value'=>1],...[5]);})()));
t(fn()=>e((function(){$f=\Closure::fromCallable([Y::class,"tryFrom"]);return $f(...['value'=>2]);})()));
t(fn()=>e((function(){$f=\Closure::fromCallable([Y::class,"tryFrom"]);return $f(...['zz'=>2]);})()));
t(fn()=>e((function(){$f=\Closure::fromCallable([Y::class,"tryFrom"]);return $f(...[2],...['value'=>1]);})()));
t(fn()=>e(U::from(...['value'=>1],...[5])));
t(fn()=>e(U::from(...['value'=>2])));
t(fn()=>e(U::from(...['zz'=>2])));
t(fn()=>e(U::from(...[2],...['value'=>1])));
t(fn()=>e(U::cases(...['value'=>1],...[5])));
t(fn()=>e(U::cases(...['value'=>2])));
t(fn()=>e(U::cases(...['zz'=>2])));
t(fn()=>e(U::cases(...[2],...['value'=>1])));
t(fn()=>e(Z::from(...['value'=>'1'])));
t(fn()=>e(Z::from(...['value'=>'1'],...[2])));
t(fn()=>e(Y::from(...['value'=>5])));
t(fn()=>e(Y::tryFrom(...['value'=>5],...[2])));
t(fn()=>array_map(fn($v)=>e(Z::from(...$v)),[['value'=>1],['value'=>2,3]]));
t(fn()=>e((new ReflectionMethod(Z::class,'from'))->invoke(null,...['value'=>1])));
t(fn()=>e((new ReflectionMethod(Z::class,'from'))->invokeArgs(null,['value'=>1,5])));
t(function(){$a=1;$r=[&$a];return e(Z::from(...['value'=>1],...$r));});
t(function(){$a=1;return e(Z::from(...['value'=>&$a]));});

}
