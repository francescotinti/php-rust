<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
class A{ public float|string $p="5"; public float|bool $q=1.5; public A|float|null $o=null; public float|array $r=[]; }
t(function(){$o=new A;$o->p++;return $o->p;}); t(function(){$o=new A;$o->p--;return $o->p;}); t(function(){$o=new A;$o->p="9";$o->p+=1;return $o->p;}); t(function(){$o=new A;$o->p=1.5;$o->p=(int)$o->p;return $o->p;});
t(function(){$o=new A;$o->q=1.5;$o->q%=2;return $o->q;}); t(function(){$o=new A;$o->q=1.5;$o->q<<=1;return $o->q;}); t(function(){$o=new A;$o->q=2.0;$o->q**=2;return $o->q;}); t(function(){$o=new A;$o->q|=1;return $o->q;});
t(function(){$o=new A;$o->o=1.0;$o->o=intdiv(5,2);return $o->o;}); t(function(){$o=new A;$o->o??=3;return $o->o;}); t(function(){$o=new A;$o->p="a";$o->p++;return $o->p;}); t(function(){$o=new A;$o->p="5";$o->p*=2;return $o->p;});
t(function(){$o=new A;$o->r=5;return $o->r;}); t(function(){$o=new A;$o->r[]=5;return $o->r;}); t(function(){$o=new A;$o->q=!5;return $o->q;}); t(function(){$o=new A;$o->p=5 . "";return $o->p;});
t(function(){$o=new A;$o->q=PHP_INT_MAX;$o->q++;return $o->q;}); t(function(){$o=new A;$o->p=-0;return $o->p;}); t(function(){$o=new A;return ++$o->p;}); t(function(){$o=new A;return $o->p++;});
t(function(){$o=new A;return $o->q=7;}); t(function(){$o=new A;return $o->p="x".($o->q=3);});
