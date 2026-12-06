<?php
set_error_handler(function($no,$s){ echo "[E$no:$s] "; return true; });
$n=0;
function t(callable $f){global $n;$n++;echo "#$n ";try{$r=$f();echo json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function st($f){ $r=new ReflectionFunction($f); $o=$r->getClosureThis(); return [$r->isStatic(),$r->getClosureScopeClass()?->getName(),is_object($o)?get_class($o):null,$r->getName()]; }
function b($g){ return $g===null?'NULL':$g(2); }
function g($a,$b,$c=3){ yield [$a,$b,$c]; }
class M{ function gm($a,$b=2){ yield func_get_args(); } static function gs($a,...$r){ yield [$a,$r]; } function __call($n,$a){ return [$n,$a]; }
 function mk($k){ switch($k){ case 1: return $this->gm(...); case 2: return static::gs(...); case 3: return self::gm(...); case 4: return Closure::fromCallable([$this,'gm']); case 5: return self::zz(...);} } 
 function h($a,$b,$c=3){ return [$a,$b,$c]; } static function hs(int $a,$b){ return [$a,$b]; } }
function loc($f){ try{ $r=$f(); if($r instanceof Generator) $r=iterator_to_array($r); return $r; }catch(Throwable $e){ return [get_class($e),$e->getMessage(),basename($e->getFile()),$e->getLine()-__LINE__, array_map(fn($x)=>($x['class']??'').($x['function']??''),$e->getTrace())]; } }
t(fn()=>loc(fn()=>g(1)));
t(fn()=>loc(fn()=>g(b:1)));
t(fn()=>loc(fn()=>g(c:1,a:2)));
t(fn()=>loc(fn()=>g(...['b'=>1])));
t(fn()=>loc(fn()=>call_user_func_array('g',['b'=>1])));
t(fn()=>loc(fn()=>call_user_func_array('g',[1])));
foreach([1,2,3,4,5] as $k){
 t(fn()=>loc(fn()=>(new M)->mk($k)()));
 t(fn()=>loc(fn()=>(new M)->mk($k)(...['b'=>5])));
 t(fn()=>loc(fn()=>(new M)->mk($k)(...['a'=>5,'z'=>1])));
 t(fn()=>loc(fn()=>call_user_func_array((new M)->mk($k),['b'=>5])));
 t(fn()=>loc(fn()=>call_user_func_array((new M)->mk($k),[1,2,3])));
 t(fn()=>loc(fn()=>array_map((new M)->mk($k),[1])));
}
t(fn()=>loc(fn()=>(new M)->h(b:1)));
t(fn()=>loc(fn()=>(new M)->h(...)(...['b'=>1])));
t(fn()=>loc(fn()=>(new M)->h(...)(...['c'=>1,'a'=>2])));
t(fn()=>loc(fn()=>M::hs(...)(...['b'=>1])));
t(fn()=>loc(fn()=>M::hs(...)(...['b'=>1,'a'=>'x'])));
t(fn()=>loc(fn()=>call_user_func_array([new M,'h'],['c'=>1])));
t(fn()=>loc(fn()=>call_user_func_array(['M','hs'],['b'=>1])));
t(fn()=>loc(fn()=>iterator_to_array((function($a,$b){ yield $a; })(...['b'=>1]))));
t(fn()=>loc(fn()=>(new M)->h(...)->bindTo(new M)(...['b'=>1])));
t(fn()=>loc(fn()=>(new M)->h(...)->call(new M, ...['b'=>1])));
