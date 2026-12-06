<?php
set_error_handler(function($no,$s){ echo "[E$no:$s] "; return true; });
$n=0;
function t(callable $f){global $n;$n++;echo "#$n ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function st($f){ $r=new ReflectionFunction($f); $o=$r->getClosureThis(); return [$r->isStatic(),$r->getClosureScopeClass()?->getName(),is_object($o)?get_class($o):null,$r->getName()]; }
function b($g){ return $g===null?'NULL':$g(2); }
class P{ function mk(){ return function(){ return static::pm(...); }; } function mk2(){ return function(){ return self::pm(...); }; } 
 static function __callStatic($n,$a){return ['P::callStatic',static::class,$n,$a];} }
class Q{ function mk(){ return function(){ return static::pm(...); }; } }
class X{ private function pm($a=0){return ['X::pm',get_class($this),$a];} }
t(fn()=>st(Closure::bind((new Q)->mk(),null,'X')()));
t(fn()=>Closure::bind((new Q)->mk(),null,'X')()->bindTo(new X)(2));
t(fn()=>st(Closure::bind((new P)->mk(),null,'X')()));
t(fn()=>st(Closure::bind((new P)->mk2(),null,'X')()));
t(fn()=>Closure::bind((new P)->mk2(),null,'X')()(1));
