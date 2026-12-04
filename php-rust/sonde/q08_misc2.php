<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage()," @",$e->getLine(),"\n";}}
abstract class M{ abstract protected function a(self $x); function call($x){return $this->a($x);} static function sdef(self $x = new N){return get_class($x);} function dflt(self|int $x=PHP_INT_SIZE){return $x;}}
class N extends M{ protected function a(M $x){return 1;} }
t(fn()=>(new N)->call(new N));t(fn()=>M::sdef());t(fn()=>(new N)->dflt());
class G{ public self $a; function __construct(){ $this->a=$this; } function __destruct(){} }
t(fn()=>(new G)->a);
function outer(){ return new class extends G { function f(self $x){return 1;} function g(parent $x){return 2;} }; }
t(fn()=>outer()->f(outer()));t(fn()=>outer()->g(new G));
class H{ function f(self $a, self $b=null, self ...$c){ return func_num_args(); } }
t(fn()=>(new H)->f(...[new H,null,new H]));t(fn()=>(new H)->f(...['a'=>new H,'b'=>new G]));t(fn()=>(new H)->f(new H,c:new H));
$f='H::f'; t(fn()=>(new ReflectionMethod($f))->invokeArgs(new H,[1]));
t(fn()=>(new H)->f(new class extends H{}));
