<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
class B{} class A{ public float|string $a=1.5; public B|float $b=2.5; public ?float $c=null; public float|bool $d=false;
 public static float|string $s=1.5; public readonly float|string $ro; public float|array $arr=[]; public float $f=0.0; public int|float $n=0;
 function __construct(public float|string $p=1){ } function setRo($v){$this->ro=$v;return $this->ro;} }
t(function(){$o=new A;$o->a=5;return $o->a;}); t(function(){$o=new A;$o->b=5;return $o->b;}); t(function(){$o=new A;$o->c=5;return $o->c;});
t(function(){$o=new A;$o->d=5;return $o->d;}); t(function(){A::$s=5;return A::$s;}); t(function(){$o=new A;return $o->setRo(5);});
t(function(){$o=new A;$o->arr=5;return $o->arr;}); t(function(){$o=new A;$o->f=5;return $o->f;}); t(function(){$o=new A;$o->n=5;return $o->n;});
t(function(){$o=new A;return $o->p;}); t(function(){$o=new A(7);return $o->p;}); t(function(){$o=new A;$o->a=true;return $o->a;});
t(function(){$o=new A;$o->a+=1;return $o->a;}); t(function(){$o=new A;$o->a=1;$o->a++;return $o->a;}); t(function(){$o=new A;$o->a="x";$o->a.=1;return $o->a;});
t(function(){$o=new A;$o->b=new B;$o->b=3;return $o->b;}); t(function(){$o=new A;$r=&$o->a;$r=5;return $o->a;}); t(function(){$o=new A;$r=&$o->b;$r=5;return $o->b;});
t(function(){$o=new A;$o->d=PHP_INT_MAX;return $o->d;}); t(function(){$o=new A;$o->c="5";return $o->c;}); t(function(){$o=new A;$o->a=null;return $o->a;});
t(function(){$o=new A;$o->a=5;return gettype($o->a);}); t(function(){$o=new A;[$o->a,$o->b]=[1,2];return [$o->a,$o->b];});
t(function(){$o=new A;foreach([9] as $o->a){}return $o->a;});
