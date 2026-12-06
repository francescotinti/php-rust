<?php
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='bt')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function bt(){return fr(debug_backtrace());}
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();if($r instanceof Generator)$r=iterator_to_array($r,false);echo "ok ",json_encode(nz($r)),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage()," @",$e->getLine()," <",fr($e->getTrace()),">\n";}}
class C0{public $v;function __construct(float $a,string|float ...$r){$this->v=[$a,$r];}}
function v1($a,...$r){return [$a,$r];}
function v2($a,$b=1,...$r){return [$a,$b,$r];}
function v3($a,$b,int ...$r){return [$a,$b,$r];}
function gv($a,...$r){yield [$a,$r];}
class V{function m($a,...$r){return 1;} static function s($a,$b,...$r){return 1;} function __invoke($a,...$r){return 1;}}
$GLOBALS['cv']=function($a,...$r){return 1;};
$GLOBALS['av']=fn($a,...$r)=>1;
t(fn()=>new C0(...['p'=>2]));
t(fn()=>new C0(p:2));
t(fn()=>new C0());
t(fn()=>new C0(...[]));
t(fn()=>v1());
t(fn()=>v1(p:1));
t(fn()=>v1(...['p'=>1]));
t(fn()=>call_user_func_array('v1',['p'=>1]));
t(fn()=>call_user_func_array('v1',[]));
t(fn()=>call_user_func('v1'));
t(fn()=>v2());
t(fn()=>v2(b:2));
t(fn()=>v2(p:2));
t(fn()=>v3(1));
t(fn()=>v3(1,p:2));
t(fn()=>v3(b:1,p:2));
t(fn()=>v3(...[1],...['p'=>2]));
t(fn()=>gv());
t(fn()=>gv(p:1));
t(fn()=>(new V)->m());
t(fn()=>(new V)->m(p:1));
t(fn()=>(new V)->m(...['p'=>1]));
t(fn()=>V::s(1));
t(fn()=>V::s(1,p:1));
t(fn()=>V::s(...[1,'p'=>1]));
t(fn()=>call_user_func_array('V::s',[1,'p'=>1]));
t(fn()=>call_user_func_array(new V,['p'=>1]));
t(fn()=>call_user_func_array($GLOBALS['cv'],['p'=>1]));
t(fn()=>call_user_func_array($GLOBALS['av'],['p'=>1]));
t(function(){$f=$GLOBALS['cv'];return $f(...['p'=>1]);});
t(function(){$f=new V;return $f(...['p'=>1]);});
t(function(){$f='v1';return $f(...['p'=>1]);});
t(function(){$f=v1(...);return $f(...['p'=>1]);});
t(fn()=>array_map('v1',[]));
t(fn()=>(new ReflectionFunction('v1'))->getNumberOfRequiredParameters());
