<?php
function x($v){return is_float($v)?'f('.var_export($v,true).')':(is_object($v)?get_class($v):(is_array($v)?'['.implode(',',array_map(fn($k,$e)=>(is_int($k)?'':$k.'=>').x($e),array_keys($v),$v)).']':var_export($v,true)));}
function tr($e){return implode(' < ',array_map(fn($f)=>(isset($f['class'])?$f['class'].$f['type']:'').$f['function'].'@'.($f['line']??'-').'('.(isset($f['args'])?implode(',',array_map('x',$f['args'])):'').')',array_slice($e->getTrace(),0,-2)));}
function t($f){static $n=0;$n++;echo "#$n ";try{$r=x($f());}catch(Throwable $e){$r=get_class($e).': '.$e->getMessage().' L'.$e->getLine().' '.basename($e->getFile()).' T['.tr($e).']';}echo $r,"\n";}

function bt(){$f=debug_backtrace()[1];return implode(',',array_map('x',$f['args'])).'|'.count($f['args']);}
function ex(){throw new Exception('e');}
function tv(int ...$r){return bt();}
function tv2($a,$b=2,...$r){return bt();}
function tvx(...$r){ex();}
function tvr(&...$r){return bt();}
function gv(...$r){yield bt();}
function nv($a,$b=2){return bt();}
class V{function __construct(...$r){$this->t=bt();} public $t; function m($a=1,...$r){return bt();} static function s(...$r){return bt();} function __call($n,$a){return bt();} function __invoke(...$r){return bt();}}
$cl=function(...$r){return bt();};
t(fn()=>tv(k:'1'));
t(fn()=>tv(1,k:'2'));
t(fn()=>tv2(k:1));
t(fn()=>tv2(1,k:1));
t(fn()=>tv2(1,2,k:1));
t(fn()=>tv2(1,2,3,k:1));
t(fn()=>tv2(b:5,k:1,a:0));
t(fn()=>tv2(a:0,k:1,j:2));
t(fn()=>tvx(k:1));
t(fn()=>tvx(1,k:1));
t(fn()=>tvx(...['k'=>1],...['j'=>2]));
t(function(){$v=1;return tvr(k:$v);});
t(function(){$v=1;return tvr($v,k:$v);});
t(fn()=>gv(k:1)->current());
t(fn()=>gv(1,k:1)->current());
t(fn()=>nv(b:1,a:2));
t(fn()=>nv(1,2,3));
t(fn()=>(new V(k:1))->t);
t(fn()=>(new V(1,k:1))->t);
t(fn()=>(new V(...['k'=>1]))->t);
t(fn()=>(new V)->m(k:1));
t(fn()=>(new V)->m(a:2,k:1));
t(fn()=>(new V)->m(2,k:1));
t(fn()=>V::s(k:1));
t(fn()=>V::s(...['k'=>1,'j'=>2]));
t(fn()=>(new V)->zz(k:1));
t(fn()=>(new V)->zz(1,k:1));
t(fn()=>call_user_func_array(new V,['k'=>1]));
t(fn()=>call_user_func_array(new V,[1,'k'=>1]));
t(function(){global $cl;return $cl(...['k'=>1]);});
t(function(){global $cl;return call_user_func_array($cl,['k'=>1,'j'=>2]);});
t(function(){$f=tv2(...);return $f(...['k'=>1,'a'=>3]);});
t(function(){$f='V::s';return $f(...['k'=>1]);});
t(fn()=>call_user_func_array('tv2',['a'=>1,'k'=>2]));
t(fn()=>call_user_func_array('tv2',[1,2,3,'k'=>2]));
t(fn()=>call_user_func_array([new V,'m'],['k'=>2]));
t(fn()=>call_user_func_array('V::s',['k'=>2]));
t(function(){try{tvx(k:1,j:'s');}catch(Exception $e){return explode("\n",$e->getTraceAsString())[1];}});
t(function(){try{tvx(k:1,j:'s');}catch(Exception $e){return count($e->getTrace()[1]['args']);}});
