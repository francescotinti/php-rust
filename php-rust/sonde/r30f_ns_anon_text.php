<?php
namespace A\B;
set_error_handler(function($no,$s){ echo "[E$no:", str_replace("\0","~",preg_replace('/php:\d+\$\w+/','php:N$x',str_replace(__DIR__,'DIR',$s))),"] "; return true; });
$n=0;
function t(callable $f){global $n;$n++;echo "#$n ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",str_replace("\0","~",preg_replace('/php:\d+\$\w+/','php:N$x',str_replace(__DIR__,'DIR',$e->getMessage()))),"\n";}}
function b($g){ return $g===null?'NULL':$g(2); }
class P{ private function pm($a=0){return ['pm',$a];} public function um($a=0){return ['um',\get_class($this)===self::class,$a];} public static function us($a=0){return ['us',$a];} function i(){ return self::um(...); } function j(){ return \Closure::fromCallable([self::class,'um']); } function tr(){ return static::nope(...);} function __call($n,$a){return ['call',$n,$a];} }
class K extends P{}
class X{}
$an=new class extends P{}; $an2=new class { function um($a=0){return ['anon um',$a];} function g(){ return $this->um(...);} function h(){ return self::um(...);} };
t(fn()=>b((new P)->um(...)->bindTo(new X)));
t(fn()=>b((new P)->um(...)->bindTo($an2)));
t(fn()=>b((new P)->um(...)->bindTo($an)));
t(fn()=>b((new P)->i()->bindTo(new X)));
t(fn()=>b((new P)->i()->bindTo(new K)));
t(fn()=>b((new P)->j()->bindTo(new X)));
t(fn()=>b((new P)->tr()->bindTo(new X)));
t(fn()=>b((new P)->tr()->bindTo(new K)));
t(fn()=>b((new P)->um(...)->bindTo(null)));
t(fn()=>b((new P)->um(...)->bindTo(new P,X::class)));
t(fn()=>b((new P)->um(...)->bindTo(new P,'A\\B\\K')));
t(fn()=>b((new P)->um(...)->bindTo(new P,'\\A\\B\\P')));
t(fn()=>b((new P)->um(...)->bindTo(new P,'a\\b\\p')));
t(fn()=>b((new P)->um(...)->bindTo(new P,new P)));
t(fn()=>b((new P)->um(...)->bindTo(new P,new K)));
t(fn()=>b((new P)->um(...)->bindTo(new P,'static')));
t(fn()=>b((new P)->um(...)->bindTo(new P,'Nope')));
t(fn()=>b($an2->g()->bindTo(new X)));
t(fn()=>b($an2->g()->bindTo($an2)));
t(fn()=>b($an2->g()->bindTo(clone $an2)));
t(fn()=>b($an2->h()->bindTo(new X)));
t(fn()=>b($an2->g()->bindTo(null)));
t(fn()=>b($an->i()->bindTo(new X)));
t(fn()=>b($an->um(...)->bindTo(new P)));
t(fn()=>b(P::us(...)->bindTo(new P)));
t(fn()=>b(P::us(...)->bindTo(null,X::class)));
t(fn()=>b(\Closure::bind(P::us(...),null,K::class)));
t(fn()=>(new P)->um(...)->call(new X,1));
t(fn()=>(new P)->um(...)->call($an,1));
t(fn()=>$an2->g()->call(new X,1));
