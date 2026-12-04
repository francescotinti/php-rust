<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage()," @",$e->getLine(),"\n";}}
class A{ public ?self $h=null { set(?self $v){ $this->h=$v; } } public self $g { set => $value; } function __set($n,$v){echo "set\n";} function __invoke(self $x){return 1;} function __call($n,$a){return 9;} static function __callStatic($n,$a){return 8;}
 private function priv(self $x){return 2;} }
class U{}
t(function(){$a=new A;$a->h=new U;});t(function(){$a=new A;$a->h=new A;return $a->h;});t(function(){$a=new A;$a->g=new U;});t(function(){$a=new A;$a->g=1;});
t(fn()=>(new A)(new U));t(fn()=>(new A)->__invoke(1));t(fn()=>array_map(new A,[new U]));t(fn()=>(new A)->priv(new U));t(fn()=>usort($x=[1,2],new A));
class W{ function __construct(self ...$r){} function cmp(self $a, self $b){return 0;} }
t(fn()=>new W(new W,new U));t(function(){$a=[1,2];usort($a,[new W,'cmp']);});t(fn()=>array_map([new W,'cmp'],[new W],["1"]));