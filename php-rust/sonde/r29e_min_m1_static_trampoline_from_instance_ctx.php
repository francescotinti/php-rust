<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
// A trampoline made from a class-name target inside an instance method: s192 gave a bindable closure (as the oracle),
// the candidate marks it static and bindTo/bind/call with an object warn and return null.
class S{ public $id=1;
 public function __call($n,$a){return ['call',$this->id,$n,$a];}
 public static function __callStatic($n,$a){return ['cs',$n,$a];}
 function a(){return static::nope(...);} function b(){return self::nope(...);} function c(){return S::nope(...);} function d(){return Closure::fromCallable(['S','nope']);} }
class S2 extends S{ public $id=2; }
$s=new S;
foreach(['a','b','c','d'] as $w){
 t(fn()=>(new ReflectionFunction($s->$w()))->isStatic());
 t(fn()=>($s->$w()->bindTo(new S2))(6));
 t(fn()=>(Closure::bind($s->$w(),new S2,S::class))(6));
 t(fn()=>get_class($s->$w()->bindTo(new S2,'static')));
}
