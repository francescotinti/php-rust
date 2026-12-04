<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
interface I{ function f(float|string $x); } abstract class P implements I{ function g(float|self $x){return $x;} abstract function h(float|bool $x); static function s(float|self $x):float|static{return $x;} }
class C extends P{ function f(float|string|int $x){return $x;} function h(float|bool|string $x){return $x;} function k(parent|float $x){return $x;} }
class D extends P{ function f(float|string $x){return $x;} function h(float|bool $x){return $x;} function g(float|P|string $x){return $x;} }
trait T{ function tf(float|self $x){return $x;} static function ts(float|string $x){return $x;} } class U{use T;}
t(fn()=>(new C)->f(5)); t(fn()=>(new D)->f(5)); t(fn()=>(new C)->g(5)); t(fn()=>(new D)->g(5)); t(fn()=>(new C)->h(5)); t(fn()=>(new D)->h(5)); t(fn()=>(new C)->k(5));
t(fn()=>C::s(5)); t(fn()=>D::s(new C)); t(fn()=>C::s(new C)); t(fn()=>(new U)->tf(5)); t(fn()=>U::ts(5)); t(fn()=>(new U)->tf(new U)); t(fn()=>(new U)->tf("x"));
t(fn()=>(new C)->k(new D)); t(fn()=>(new C)->k("x")); t(fn()=>(new D)->g(true)); t(fn()=>(new C)->g(new D)); t(fn()=>D::s(1.5)); t(fn()=>D::s(null));
