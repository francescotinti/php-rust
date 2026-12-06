<?php
namespace N1{ interface HasV{const K=1; public static function from(int|string $value):static;} enum Z:int implements HasV{case A=1;case B=2; static function mk(...$a){return self::from(...$a);} static function mk2(...$a){return static::tryFrom(...$a);} } enum Y:string{case P='p';case Q='5';} enum U{case X;} }
namespace { use N1\Z; use N1\Y; use N1\U;
function e($v){return $v instanceof \UnitEnum?$v->name:$v;}
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
t(fn()=>e(Z::from(...['value'=>1])));
t(fn()=>e(Z::tryFrom(...['value'=>1])));
t(fn()=>e(Z::from(...['value'=>1],...[5])));
t(fn()=>e(Z::tryFrom(...['value'=>1],...[5])));
t(fn()=>e(Z::from(...['value'=>1],...[5,6])));
t(fn()=>e(Z::tryFrom(...['value'=>1],...[5,6])));
t(fn()=>e(Z::from(...[1],...['value'=>2])));
t(fn()=>e(Z::tryFrom(...[1],...['value'=>2])));
t(fn()=>e(Z::from(...['k'=>1],...[5])));
t(fn()=>e(Z::tryFrom(...['k'=>1],...[5])));
t(fn()=>e(Z::from(...['value'=>1],...[5],...['k'=>1])));
t(fn()=>e(Z::tryFrom(...['value'=>1],...[5],...['k'=>1])));
t(fn()=>e(Z::from(...['value'=>1],...[5],...['value'=>2])));
t(fn()=>e(Z::tryFrom(...['value'=>1],...[5],...['value'=>2])));
t(fn()=>e(Z::from(...['value'=>1,5])));
t(fn()=>e(Z::tryFrom(...['value'=>1,5])));
t(fn()=>e(Z::from(...['value'=>9],...[1])));
t(fn()=>e(Z::tryFrom(...['value'=>9],...[1])));
t(fn()=>e(Z::from(...[],...['value'=>2],...[])));
t(fn()=>e(Z::tryFrom(...[],...['value'=>2],...[])));
t(fn()=>e(Z::from(...[1,2],...['value'=>2])));
t(fn()=>e(Z::tryFrom(...[1,2],...['value'=>2])));
t(fn()=>e(Z::from(...[9,2],...['k'=>2])));
t(fn()=>e(Z::tryFrom(...[9,2],...['k'=>2])));
t(fn()=>e(Z::from(...['value'=>'1'])));
t(fn()=>e(Z::tryFrom(...['value'=>'1'])));
t(fn()=>e(Z::from(...['value'=>1.0])));
t(fn()=>e(Z::tryFrom(...['value'=>1.0])));
t(fn()=>e(Z::from(...['value'=>null],...[1])));
t(fn()=>e(Z::tryFrom(...['value'=>null],...[1])));
t(fn()=>e(Z::from(...['value'=>1],...[...[],'value'=>3])));
t(fn()=>e(Z::tryFrom(...['value'=>1],...[...[],'value'=>3])));
t(fn()=>e(Z::from(1,...['value'=>2])));
t(fn()=>e(Z::tryFrom(1,...['value'=>2])));
t(fn()=>e(Z::from(...['value'=>1],value:2)));
t(fn()=>e(Z::tryFrom(...['value'=>1],value:2)));
t(fn()=>e(Z::from(...[1],value:2)));
t(fn()=>e(Z::tryFrom(...[1],value:2)));
t(fn()=>e(Z::from(...['x'=>1],value:2)));
t(fn()=>e(Z::tryFrom(...['x'=>1],value:2)));
t(fn()=>e(Z::from(value:2)));
t(fn()=>e(Z::tryFrom(value:2)));
}
