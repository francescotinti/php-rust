<?php 
function t(callable $f){static $n=0;$n++;echo "#$n ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function tl(callable $f){static $n=500;$n++;try{$r=$f();echo "#$n ok ",json_encode($r),"\n";}catch(\Throwable $e){echo "#$n ",get_class($e),": ",$e->getMessage(),"\n#{$n}L ",$e->getLine(),"\n#{$n}F ",basename($e->getFile()),"\n#{$n}T ",count($e->getTrace()),"\n#{$n}s ",str_replace("\n"," | ",preg_replace('~/\S*/~','',$e->getTraceAsString())),"\n";}}

#[Attribute] class Attr{function __construct(public $v=0){echo "[attr-ctor]";}}
#[\Deprecated("m1",since:"1.0")] function d1($a=1,...$r){return [$a,$r,func_num_args()];}
#[\Deprecated] function d2(int $a,string $b="b"){return [$a,$b];}
#[\Deprecated("gen")] function dg($a,$b=2){yield $a;yield $b;}
#[Attr(5)] function oa($a,$b=2){return [$a,$b,func_get_args()];}
#[Attr(5)] function og($a,$b=2){yield $a;yield $b;}
#[Attr] function ot(int $a,float|string $b="b",int ...$r){return [$a,$b,$r];}
#[\NoDiscard("x")] function nd($a=1){return $a;}
function rt($a=1){return $a;}
#[\AllowDynamicProperties] class ADP{ #[\Override] function __toString():string{return "s";} #[Attr] function m($a,$b=2){return [$a,$b];} #[\Deprecated("dm")] function dm($a=1){return $a;} #[\Deprecated("ds")] static function ds($a=1){return $a;} #[Attr] static function os(int $a=1){return $a;} #[\Deprecated("ctor")] function __construct(public $z=0){} }
class DC{ #[\Deprecated("inv")] function __invoke($a=1){return $a;} #[Attr] function g(){yield 1;} #[\Deprecated("dget")] function __get($n){return 1;} #[\Deprecated("dcall")] function __call($n,$a){return $n;} }
$msgs=[];
set_error_handler(function($no,$s,$f,$l) use(&$msgs){echo "[E$no:$s@$l]";return true;});
t(fn()=>d1());
t(fn()=>d1(1,2,3));
t(fn()=>d1(x:5));
t(fn()=>d1(...[1,2]));
t(fn()=>d1(...['a'=>1,'k'=>2]));
t(fn()=>d2("5"));
t(fn()=>d2("x"));
t(fn()=>d2(b:"q",a:1));
t(fn()=>d2(b:"q"));
t(fn()=>d2());
t(fn()=>iterator_to_array(dg(1)));
t(fn()=>dg());
t(fn()=>dg(b:1));
t(fn()=>oa(1));
t(fn()=>oa(1,2,3));
t(fn()=>oa(b:5,a:6));
t(fn()=>oa(b:5));
t(fn()=>oa());
t(fn()=>iterator_to_array(og(1)));
t(fn()=>og());
t(fn()=>ot("5",5,"6"));
t(fn()=>ot(1,2,x:"7"));
t(fn()=>ot(b:1));
t(fn()=>ot());
t(fn()=>ot("x"));
t(function(){nd();return 1;});
t(fn()=>nd(5));
t(fn()=>rt(5));
t(fn()=>(new ADP)->m(1));
t(fn()=>(new ADP)->m(b:1));
t(fn()=>(new ADP)->dm());
t(fn()=>ADP::ds());
t(fn()=>ADP::os("7"));
t(fn()=>ADP::os("x"));
t(fn()=>(string)new ADP);
t(fn()=>(new DC)());
t(fn()=>(new DC)(5));
t(fn()=>iterator_to_array((new DC)->g()));
t(fn()=>(new DC)->nope);
t(fn()=>(new DC)->nope());
t(fn()=>array_map('d1',[1,2]));
t(fn()=>call_user_func('d1',5));
t(fn()=>call_user_func_array('d2',['b'=>'x','a'=>3]));
t(fn()=>call_user_func_array('d2',['b'=>'x']));
t(function(){$f=d1(...);return $f(9);});
t(function(){$f='d2';return $f(...['b'=>'x','a'=>3]);});
t(function(){$f='oa';return $f(...['b'=>'x']);});
t(function(){$f='d1';$r=[];for($i=0;$i<2;$i++)$r[]=$f($i);return $r;});
t(fn()=>count((new ReflectionFunction('oa'))->getAttributes()));
t(fn()=>(new ReflectionFunction('oa'))->getAttributes()[0]->newInstance()->v);
t(fn()=>(new ReflectionFunction('d1'))->getAttributes()[0]->getArguments());
t(fn()=>(new ReflectionFunction('d1'))->isDeprecated());
t(function(){restore_error_handler();set_error_handler(function($no,$s){throw new Exception("thrown:$s");});return d1();});
t(function(){return d2(b:"q");});
t(function(){return d2("x");});
t(function(){return iterator_to_array(dg(1));});
t(function(){return (new DC)();});
t(function(){return oa(b:1);});
t(function(){restore_error_handler();return @d1(4);});

