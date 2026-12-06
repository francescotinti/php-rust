<?php
function t($l,callable $f){echo "#$l ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
set_error_handler(function($n,$s){echo "[E$n:$s]";return true;});

class Inv { function __invoke($a=1){return "inv$a";} }
class NoInv { }
class CallOnly { function __call($n,$a){return "call:$n";} static function __callStatic($n,$a){return "cs:$n";} }
class PrivInv { function __invoke(){return 'pinv';} function mk(){ return $this(...); } function mk2(){ return Closure::fromCallable($this);} }
t(1, fn()=>(new Inv)(...)(2));
t(2, fn()=>(new NoInv)(...));
t(3, fn()=>(new CallOnly)(...)());
t(4, fn()=>Closure::fromCallable(new Inv)(3));
t(5, fn()=>Closure::fromCallable(new NoInv));
t(6, fn()=>Closure::fromCallable(new CallOnly)());
t(7, fn()=>(new PrivInv)(...)());
t(8, fn()=>(new PrivInv)->mk()());
t(9, fn()=>(new PrivInv)->mk2()());
t(10, fn()=>Closure::fromCallable(new PrivInv)());
t(11, fn()=>is_callable(new NoInv));
t(12, fn()=>is_callable(new CallOnly));
t(13, fn()=>is_callable(new PrivInv));
t(14, fn()=>(new CallOnly)->zz(...)());
t(15, fn()=>CallOnly::zz(...)());
t(16, fn()=>[new CallOnly,'zz'](...)());
t(17, fn()=>['CallOnly','zz'](...)());
t(18, fn()=>'CallOnly::zz'(...)());
t(19, fn()=>[new NoInv,'zz'](...));
t(20, fn()=>['NoInv','zz'](...));
t(21, fn()=>'NoInv::zz'(...));
t(22, fn()=>'Nope::zz'(...));
t(23, fn()=>['Nope','zz'](...));
t(24, fn()=>Closure::fromCallable('Nope::zz'));
t(25, fn()=>Closure::fromCallable(['Nope','zz']));
t(26, fn()=>Closure::fromCallable([new NoInv,'zz']));
t(27, fn()=>Closure::fromCallable('NoInv::zz'));
t(28, fn()=>Closure::fromCallable('nofunc'));
t(29, fn()=>'nofunc'(...));
t(30, fn()=>Closure::fromCallable([1,2]));
t(31, fn()=>Closure::fromCallable(['Inv']));
t(32, fn()=>Closure::fromCallable(['Inv','__invoke','x']));
t(33, fn()=>Closure::fromCallable(5));
t(34, fn()=>Closure::fromCallable(null));
t(35, fn()=>[new Inv, '__invoke'](...)(4));
t(36, fn()=>['Inv', '__invoke'](...));
t(37, fn()=>'Inv::__invoke'(...));
t(38, fn()=>(new Inv)->__invoke(...)(5));
t(39, fn()=>Inv::__invoke(...));
t(40, fn()=>[new Inv, 'nope'](...));
t(41, fn()=>(new Inv)->nope(...));
t(42, fn()=>Inv::nope(...));
t(43, fn()=>array_map((new Inv)(...), [1,2]));
t(44, fn()=>(function(){ return $this(...)(9); })->call(new Inv));
