<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
enum Z:int{case A=0;case B=1; static function viaSelf(...$a){return self::from(...$a);} static function viaStatic(...$a){return static::tryFrom(...$a);} const X=self::B;}
enum S:string{case A='a';case B='b';}
enum U{case P;case Q;}
t(fn()=>Z::from(...['value'=>1],...[5]));
t(fn()=>Z::tryFrom(...['value'=>1],...[5]));
t(fn()=>Z::from(...[1],...['value'=>1]));
t(fn()=>Z::from(...[1,2]));
t(fn()=>Z::from(1,2));
t(fn()=>Z::tryFrom(1,2,3));
t(fn()=>Z::from());
t(fn()=>Z::tryFrom());
t(fn()=>Z::from(...[]));
t(fn()=>Z::from(...['value'=>1,'value2'=>2]));
t(fn()=>Z::from(...['x'=>1],...['value'=>2]));
t(fn()=>Z::from(...['value'=>1],...['value'=>1]));
t(fn()=>Z::from(...['value'=>1],...['x'=>1]));
t(fn()=>Z::from(...['value'=>1],...[5],...['x'=>1]));
t(fn()=>Z::from(...['value'=>1],...[5],...[6]));
t(fn()=>Z::from(...[],...['value'=>1],...[]));
t(fn()=>Z::from(value: 1));
t(fn()=>Z::tryFrom(value: 7));
t(fn()=>Z::from(valu: 1));
t(fn()=>Z::from(1, value: 1));
t(fn()=>Z::from(...[1], value: 1));
t(fn()=>Z::from(...['value'=>1], value: 1));
t(fn()=>Z::from(...[], value: 1));
t(fn()=>call_user_func_array([Z::class,'from'],['value'=>1]));
t(fn()=>call_user_func_array([Z::class,'from'],[1,'value'=>1]));
t(fn()=>call_user_func_array('Z::from',['x'=>1]));
t(fn()=>call_user_func_array('Z::tryFrom',['value'=>9]));
t(fn()=>call_user_func_array(Z::from(...),['value'=>1]));
t(fn()=>call_user_func_array(Z::from(...),['v'=>1]));
t(function(){$f=Z::from(...);return $f(...['value'=>1]);});
t(function(){$f=Z::tryFrom(...);return $f(...['value'=>1],...[3]);});
t(function(){$f='Z::from';return $f(...['value'=>1,3]);});
t(function(){$f=[Z::class,'from'];return $f(...['q'=>1,3]);});
t(fn()=>Z::viaSelf(...['value'=>1]));
t(fn()=>Z::viaSelf(...['value'=>1,2]));
t(fn()=>Z::viaStatic(...['value'=>1],...[2]));
t(fn()=>Z::viaStatic(...[1,'value'=>2]));
t(fn()=>S::from(...['value'=>'a']));
t(fn()=>S::from(...['value'=>1]));
t(fn()=>S::tryFrom(...['value'=>'zz'],...['zz']));
t(fn()=>U::from(...['value'=>1]));
t(fn()=>U::cases(...['value'=>1]));
t(fn()=>U::cases(...[1]));
t(fn()=>Z::cases(...['a'=>1,2]));
t(fn()=>Z::cases(x: 1));
t(fn()=>d(array_map(Z::from(...),[0,1])));
t(fn()=>d(array_map('Z::tryFrom',[0,5])));
t(fn()=>(new ReflectionMethod('Z','from'))->invoke(null,1));
t(fn()=>(new ReflectionMethod('Z','from'))->invokeArgs(null,['value'=>1]));
t(function(){$z=Z::A;return $z::from(...['value'=>1],...[2]);});
t(function(){$m='from';return Z::$m(...['value'=>1],...['value'=>2]);});
t(function(){$v=1;return Z::from(...['value'=>&$v]);});
t(fn()=>Z::from(...new ArrayIterator(['value'=>1])));
t(fn()=>Z::from(...new ArrayIterator(['value'=>1,5])));
t(fn()=>Z::from(...(function(){yield 'value'=>1; yield 'value'=>0;})()));
t(fn()=>Z::from(...['value'=>'1']));
t(fn()=>Z::from(...['value'=>'x']));
t(fn()=>Z::from(...['value'=>1.0]));
t(fn()=>Z::from(...['value'=>null]));

