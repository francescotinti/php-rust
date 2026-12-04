<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage()," @",$e->getLine(),"\n";}}
class A{public self $a; public ?self $b=null; public self|int $c=0; public static ?self $s=null; public static self $t; public readonly self $r;
 function __construct(public ?self $p=null, protected self|array $q=[]){} function setR($v){$this->r=$v;}}
class B extends A{} class C{}
t(function(){$a=new A;$a->a=new B;return $a->a;});t(function(){$a=new A;$a->a=new C;});t(function(){$a=new A;$a->a=1;});t(function(){$a=new A;$a->a=null;});
t(function(){$a=new A;$a->b=new C;});t(function(){$a=new A;$a->b="x";});t(function(){$a=new A;$a->c="12";return $a->c;});t(function(){$a=new A;$a->c="zz";});t(function(){$a=new A;$a->c=new C;});
t(function(){A::$s=new C;});t(function(){A::$s=new B;return A::$s;});t(function(){A::$t=3;});t(function(){B::$t=new C;});t(function(){return A::$t;});
t(function(){$a=new A;$a->setR(new C);});t(function(){$a=new A;$a->setR(new A);$a->setR(new A);});
t(fn()=>new A(new C));t(fn()=>new A(1));t(fn()=>new A(null,new C));t(fn()=>new A(null,"s"));t(fn()=>new B(new B,new A));
t(function(){$b=new B;$b->a=new A;return $b->a;});t(function(){$a=new A;$r=&$a->b;$r=new C;});t(function(){$a=new A;$r=&$a->c;$r="abc";});
t(function(){$a=new A;$a->c=5;$a->c.="x";});t(function(){$a=new A;$a->b=new A;$a->b->b=new C;});
t(function(){$a=new A;foreach([new C] as $a->b){}});t(function(){$a=new A;[$a->a]=[new C];});t(function(){$a=new A;$a->c++;return $a->c;});t(function(){$a=new A; $a->c=PHP_INT_MAX;$a->c++;return $a->c;});