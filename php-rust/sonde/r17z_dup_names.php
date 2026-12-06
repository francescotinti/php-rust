<?php function t($f){static $n=0;$n++;try{echo "#$n ",json_encode($f()),"\n";}catch(Throwable $e){echo "#$n ",get_class($e),": ",$e->getMessage()," L",$e->getLine(),"\n";}}
class C{public $v; function __construct($a=1,$b=2,...$r){$this->v=[$a,$b,$r];} static function s($a=1,$b=2){return [$a,$b];} function m($a=1,$b=2,...$r){return [$a,$b,$r];} function __call($n,$x){return [$n,$x];}}
function f($a=1,$b=2,...$r){return [$a,$b,$r];}
t(fn()=>C::s(a:1,a:2));
t(fn()=>C::s(1,2,b:3,a:4,a:5));
t(fn()=>(new C(a:1,a:2))->v);
t(fn()=>(new C)->m(a:1,a:2));
t(fn()=>(new C)->m(z:1,z:2));
t(fn()=>(new C)->m(a:1,z:1,y:2));
t(fn()=>f(z:1,z:2));
t(fn()=>f(a:1,a:2));
t(fn()=>(new C)->nope(a:1,a:2));
t(function(){$c='C';return $c::s(a:1,a:2);});
t(function(){$c='C';return (new $c(b:1,b:2,a:3))->v;});
t(fn()=>C::s(b:1,a:2));
