<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
class B{} class A{ public float|string $a=1.5; public B|float $b=2.5; public int|string $c=0; public float|bool $d=false; public static float|B $s=1.5; public int|bool $e=0; public ?float $f=null;}
function r1():float|B{return 5;} function r2():float|string{return 5;} function r3():int|string{return 5.5;} function r4():float|bool{return "5";} function r5():int|bool{return "5";}
function r6():B|float{return "5";} function r7():?float{return "5";} function r8():float|B{return true;} function r9():int|B{return "5";}
t(function(){$o=new A;$o->a=5;return $o->a;}); t(function(){$o=new A;$o->b=5;return $o->b;}); t(function(){$o=new A;$o->c=5.5;return $o->c;}); t(function(){$o=new A;$o->d=5;return $o->d;});
t(function(){A::$s=5;return A::$s;}); t(function(){$o=new A;$o->e="5";return $o->e;}); t(function(){$o=new A;$o->f="5";return $o->f;}); t(function(){$o=new A;$o->b="5";return $o->b;});
t(function(){$o=new A;$o->b=true;return $o->b;}); t(function(){$o=new A;$o->b="x";return $o->b;}); t(function(){$o=new A;$o->d="x";return $o->d;}); t(function(){$o=new A;$o->c=true;return $o->c;});
t(fn()=>r1()); t(fn()=>r2()); t(fn()=>r3()); t(fn()=>r4()); t(fn()=>r5()); t(fn()=>r6()); t(fn()=>r7()); t(fn()=>r8()); t(fn()=>r9());
t(function(){$o=new A;$o->a=PHP_INT_MAX;return $o->a;}); t(function(){$o=new A;$o->b++;return $o->b;}); t(function(){$o=new A;$o->c=PHP_INT_MAX;$o->c++;return $o->c;});
