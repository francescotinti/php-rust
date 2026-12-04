<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage()," @",$e->getLine(),"\n";}}
class A{public ?self $n=null; public self $m; function __clone(){ } function with(self $x){$c=clone $this;$c->n=$x;return $c;}}
class U{}
t(fn()=>unserialize('O:1:"A":1:{s:1:"n";O:1:"U":0:{}}'));t(fn()=>unserialize('O:1:"A":1:{s:1:"m";i:5;}'));t(fn()=>unserialize('O:1:"A":1:{s:1:"n";O:1:"A":0:{}}')->n);
t(fn()=>clone(new A,['n'=>new U]));t(fn()=>clone(new A,['n'=>new A]));
t(function(){$a=new A;$r=new ReflectionProperty('A','n');$r->setValue($a,new U);});
t(function(){$a=new A;foreach(['n'=>new U] as $k=>$v)$a->$k=$v;});
t(function(){$a=(new ReflectionClass('A'))->newInstanceWithoutConstructor();$a->m=new U;});
t(fn()=>A::__set_state(['n'=>1]));
t(function(){$o=json_decode('{}');$a=new A;$a->n=$o;});
t(function(){$a=new A; $f=function($v){$this->n=$v;}; $f->call($a,new U);});
t(function(){$a=new A; settype($a->n,'integer');});t(function(){$a=new A; $arr=[3];$a->n=&$arr[0];});
t(function(){$a=new A; array_walk($x=[1],function($v)use($a){$a->m=$v;});});
t(function(){$a=new A; $a->m??=new U;});t(function(){$a=new A; $a->n??=new U;});t(function(){$a=new A; unset($a->n);$a->n=new U;});