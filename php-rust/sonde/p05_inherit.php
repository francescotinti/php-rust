<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage()," @",$e->getLine(),"\n";}}
class P{function eq(self $o){return static::class;} static function s(self $o){return static::class;} public ?self $link=null;}
class C1 extends P{} class C2 extends P{function eq(P $o){return parent::eq($o);}} class U{}
t(fn()=>(new C1)->eq(new C2));t(fn()=>(new C1)->eq(new P));t(fn()=>(new C1)->eq(new U));t(fn()=>C1::s(new P));t(fn()=>(new C2)->eq(new U));
t(function(){$c=new C1;$c->link=new P;return $c->link;});t(function(){$c=new C1;$c->link=new U;});
class Q extends P{function eq2(self $o){return 1;} public ?self $l2=null;}
t(fn()=>(new Q)->eq2(new P));t(fn()=>(new Q)->eq2(new C1));t(function(){$c=new Q;$c->l2=new P;});
t(fn()=>call_user_func([new C1,'eq'],new U));t(fn()=>call_user_func_array('C1::s',[1]));t(fn()=>array_map([new P,'eq'],[new U]));t(fn()=>(new ReflectionMethod('P','eq'))->invoke(new P,new U));
$m='eq';t(fn()=>(new P)->$m(new U));t(fn()=>(new P)->eq(...)(new U));t(fn()=>Closure::fromCallable([new P,'eq'])(new U));