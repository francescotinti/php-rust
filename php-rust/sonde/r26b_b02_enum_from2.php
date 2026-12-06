<?php
namespace N; interface HasV{const V=1;}
enum Z:int implements HasV{case A=1;case B=2; static function f(...$a){return self::from(...$a);} static function tf(...$a){return static::tryFrom(...$a);}}
enum Zs:string{case A='a';}
enum P{case X;}
function tr($f){try{$r=$f();return $r instanceof \UnitEnum?$r->name:$r;}catch(\Throwable $e){return get_class($e).':'.$e->getMessage();}}

function t(callable $f){static $n=0;echo "#",++$n," ";echo var_export(tr($f),true),"\n";}
t(fn()=>Z::from(value:1));
t(fn()=>Z::from(...['value'=>2]));
t(fn()=>Z::from(...['value'=>2],...[1]));
t(fn()=>Z::from(...['x'=>2],...[1]));
t(fn()=>Z::from(...['value'=>2,'value2'=>1]));
t(fn()=>Z::from(...[1],...['value'=>1]));
t(fn()=>Z::from(...[1,'value'=>1]));
t(fn()=>Z::from(...['value'=>1,3]));
t(fn()=>Z::tryFrom(...['value'=>9]));
t(fn()=>Z::tryFrom(...['value'=>9],...[1],...[2]));
t(fn()=>Z::tryFrom(...[],...['value'=>'1']));
t(fn()=>Z::tryFrom(...['value'=>'1x']));
t(fn()=>Z::tryFrom(...['value'=>1.5]));
t(fn()=>Z::tryFrom(...['value'=>null]));
t(fn()=>Zs::from(...['value'=>5]));
t(fn()=>Zs::tryFrom(...['value'=>new class{function __toString(){return 'a';}}]));
t(fn()=>Z::f(value:1));
t(fn()=>Z::f(1));
t(fn()=>Z::f(...['value'=>1],...[]));
t(fn()=>Z::tf(value:3));
t(fn()=>Z::tf(v:3));
t(fn()=>\call_user_func_array([Z::class,'from'],['value'=>1]));
t(fn()=>\call_user_func_array('N\Z::tryFrom',['value'=>1,'x'=>2]));
t(fn()=>\call_user_func_array([Z::A,'from'],['value'=>2]));
t(fn()=>\array_map([Z::class,'from'],[1,2])[1]);
t(fn()=>\array_map(Z::tryFrom(...),[1,7])[1]);
t(fn()=>(Z::from(...))(...['value'=>2]));
t(fn()=>(Z::from(...))(...['value'=>2],...[3]));
t(function(){$c=Z::class;return $c::from(...['value'=>1]);});
t(function(){$m='tryFrom';return Z::$m(...['value'=>1]);});
t(function(){$z=Z::B;return $z::from(...['value'=>1],...[]);});
t(fn()=>P::from(...['value'=>1]));
t(fn()=>P::cases(...['x'=>1]));
t(fn()=>Z::cases(...[1]));
t(fn()=>\count(Z::cases()));
t(fn()=>(new \ReflectionMethod(Z::class,'from'))->invoke(null,1));
t(fn()=>Z::from(HasV::V));
t(fn()=>Z::from(Z::V+1));
