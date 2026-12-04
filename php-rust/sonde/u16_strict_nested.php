<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
class A{ public function __construct(public float|A|null $v=null, public float|string $w=0){} function with(float|A $v):static{$c=clone $this;$c->v=$v;return $c;} }
function rec(float|string $x, int $d=0):float|string{ return $d>2?$x:rec($x,$d+1); } function pass(float|A ...$xs):array{return $xs;}
function gen(float|string $x){ yield $x; yield from [$x]; } function nr():float|string{ try{return 5;}finally{} } function nr2():float|bool{ return match(1){1=>7}; }
t(fn()=>(new A(5))->v); t(fn()=>(new A(w:5))->w); t(fn()=>(new A)->w); t(fn()=>(new A)->with(5)->v); t(fn()=>(new A(new A(3)))->v->v); t(fn()=>rec(5)); t(fn()=>pass(1,new A,2.5));
t(fn()=>iterator_to_array(gen(5),false)); t(fn()=>nr()); t(fn()=>nr2()); t(fn()=>(clone new A(5))->v); t(fn()=>unserialize(serialize(new A(5)))->v);
t(fn()=>var_export(new A(1,2),true)); t(fn()=>json_encode(new A(1,2))); t(fn()=>(array)new A(1,2)); t(fn()=>get_object_vars(new A(4))); t(fn()=>(new A(5))->v===5.0);
t(fn()=>(new ReflectionClass('A'))->newInstance(5)->v); t(fn()=>(new ReflectionClass('A'))->newInstanceArgs([5,6])->w); t(fn()=>new A("x"));
t(function(){$a=new A; $a->v=$a->w=3; return [$a->v,$a->w];}); t(function(){$a=new A; $a->v??=4; return $a->v;});
