<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}

class B{ static function m($a=1){return [static::class,__METHOD__,func_get_args()];}
 static function viaM(array $args){$f=static::m(...);return $f(...$args);}
 static function viaP($x){$f=static::m(...);return $f($x);}
 static function viaS(array $args){return static::m(...$args);}
 static function viaC(array $args){return call_user_func_array([static::class,'m'],$args);}
 static function viaF(array $args){$f=Closure::fromCallable([static::class,'m']);return $f(...$args);}
 static function viaF2(array $args){$f=Closure::fromCallable('static::m');return $f(...$args);}
 static function viaN(array $args){$f=(new static)->i(...);return $f(...$args);}
 function i($a=1){return [static::class,__METHOD__,func_get_args()];}
 function viaT(array $args){$f=$this->i(...);return $f(...$args);}
 function viaT2(array $args){$f=static::i(...);return $f(...$args);}
 function viaT3(array $args){$f=self::i(...);return $f(...$args);}
}
class D extends B{ static function m($x=1,$y=2){return [static::class,__METHOD__,func_get_args()];} function i($x=1,$y=2){return [static::class,__METHOD__,func_get_args()];} 
}
class E extends D{ function i($p=1,$q=2,$y=3){return [static::class,__METHOD__,func_get_args()];} }
t(function(){return json_encode(D::viaM([5]));});
t(function(){return json_encode(D::viaM(['y'=>5]));});
t(function(){return json_encode(D::viaP(5));});
t(function(){return json_encode(D::viaS(['y'=>5]));});
t(function(){return json_encode(D::viaC(['y'=>5]));});
t(function(){return json_encode(D::viaF(['y'=>5]));});
t(function(){return json_encode(@D::viaF2(['y'=>5]));});
t(function(){return json_encode(D::viaN(['y'=>5]));});
t(function(){return json_encode((new D)->viaT(['y'=>5]));});
t(function(){return json_encode((new D)->viaT2(['y'=>5]));});
t(function(){return json_encode((new D)->viaT3(['y'=>5]));});
t(function(){return json_encode((new D)->viaT3(['a'=>5]));});
t(function(){return json_encode((new E)->viaT3(['a'=>5]));});
t(function(){return json_encode((new E)->viaT3(['q'=>5]));});
