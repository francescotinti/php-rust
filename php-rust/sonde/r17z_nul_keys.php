<?php function t($f){static $n=0;$n++;try{echo "#$n ",json_encode(array_map(fn($k)=>bin2hex((string)$k),array_keys($f()))),"\n";}catch(Throwable $e){echo "#$n ",get_class($e),": ",bin2hex($e->getMessage()),"\n";}}
class M{public $v; function __construct(...$r){$this->v=$r;} function m(...$r){return $r;} static function s(...$r){return $r;} function __call($n,$a){return $a;}}
t(fn()=>(new M)->m(...["a\0b"=>1]));
t(fn()=>(new M)->m(...["a\0b"=>1,"a"=>2]));
t(fn()=>M::s(...["a\x001"=>1,"a"=>2]));
t(fn()=>(new M(...["a\x001"=>1,"a"=>2]))->v);
t(fn()=>(new M)->zz(...["a\x001"=>1,"a"=>2]));
t(fn()=>M::s(...(array)new ArrayObject([1])));
