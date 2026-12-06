<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
// A __call trampoline made on an object of a SUBCLASS: its scope is the class declaring __call (Zend), so binding
// with that scope is legal; the candidate keeps the object's class as scope and refuses ("Cannot rebind scope").
class S{ public $id=1; public function __call($n,$a){return ['call',$this->id,$n,$a];} function mk(){return $this->nope(...);} }
class S2 extends S{ public $id=2; }
$o=new S2;
t(fn()=>(Closure::bind($o->mk(),new S,S::class))(1));
t(fn()=>(Closure::bind($o->mk(),new S2,S::class))(2));
t(fn()=>($o->mk()->bindTo(new S2,S::class))(3));
t(fn()=>($o->mk()->bindTo(new S2,'S'))(4));
t(fn()=>($o->mk()->bindTo(new S2,new S))(5));
t(fn()=>(Closure::bind($o->nope(...),new S2,S::class))(6));
t(fn()=>(Closure::bind(Closure::fromCallable([$o,'nope']),new S2,S::class))(7));
