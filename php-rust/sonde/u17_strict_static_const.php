<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
class A{ public static float|string $s=1.5; public static ?float $n=null; public static float|A $o=0.5; const float|string K=2.5; public static float|bool $b=false;
 static function set($v){static::$s=$v;return self::$s;} }
function st(){ static $x=5; return $x; } function lf(float|string $x){ $x=5; return $x; }
t(fn()=>A::set(5)); t(function(){A::$n=5;return A::$n;}); t(function(){A::$o=5;return A::$o;}); t(function(){A::$b=5;return A::$b;}); t(function(){A::$s=true;return A::$s;});
t(function(){A::$s=1.5;A::$s++;return A::$s;}); t(function(){A::$s=1.5;A::$s+=1;return A::$s;}); t(function(){$r=&A::$s;$r=5;return A::$s;}); t(function(){A::$o=new A;return A::$o;});
t(function(){A::$o="x";return A::$o;}); t(fn()=>st()); t(fn()=>lf(1)); t(fn()=>A::K); t(function(){$c='A';$c::$s=6;return $c::$s;}); t(function(){$p='n';A::$$p=7;return A::$n;});
