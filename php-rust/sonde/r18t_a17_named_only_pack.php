<?php
function x($v){return is_float($v)?'f('.var_export($v,true).')':(is_object($v)?get_class($v):(is_array($v)?'['.implode(',',array_map(fn($k,$e)=>(is_int($k)?'':$k.'=>').x($e),array_keys($v),$v)).']':var_export($v,true)));}
function tr($e){return implode(' < ',array_map(fn($f)=>(isset($f['class'])?$f['class'].$f['type']:'').$f['function'].'@'.($f['line']??'-').'('.(isset($f['args'])?implode(',',array_map('x',$f['args'])):'').')',array_slice($e->getTrace(),0,-2)));}
function t($f){static $n=0;$n++;echo "#$n ";try{$r=x($f());}catch(Throwable $e){$r=get_class($e).': '.$e->getMessage().' L'.$e->getLine().' '.basename($e->getFile()).' T['.tr($e).']';}echo $r,"\n";}

function tv(int ...$r){return $r;}
function tf(float|int ...$r){return $r;}
function tr2(int &...$r){foreach($r as &$e){$e++;}return $r;}
function tg(int ...$r){yield from $r;}
function tn($a=1,int ...$r){return [$a,$r,func_num_args()];}
function tq($a,int ...$r){return [$a,$r];}
class P{function __construct(public $a=0,int ...$r){$this->r=$r;} public $r; function m(string ...$r){return $r;} static function s(?int ...$r){return $r;}}
t(fn()=>tv(k:'1'));
t(fn()=>tv(k:'x'));
t(fn()=>tv(k:1.0,j:true));
t(fn()=>tv(k:null));
t(fn()=>tf(k:'1.5',j:'2'));
t(function(){$v='1';$r=tr2(k:$v);return [$r,$v];});
t(function(){$v='x';return tr2(k:$v);});
t(fn()=>iterator_to_array(tg(k:'1',j:'2')));
t(fn()=>iterator_to_array(tg(k:'x')));
t(fn()=>tn(k:'1'));
t(fn()=>tn(k:'x'));
t(fn()=>tn(a:2,k:'3'));
t(fn()=>tq(k:'3'));
t(fn()=>tq(k:'x'));
t(fn()=>tq(k:'3',a:1));
t(fn()=>(new P(k:'4'))->r);
t(fn()=>(new P(k:'x'))->r);
t(fn()=>(new P)->m(k:5,j:1.5));
t(fn()=>(new P)->m(k:[]));
t(fn()=>P::s(k:null,j:'6'));
t(fn()=>P::s(k:'z'));
t(fn()=>call_user_func_array('tv',['k'=>'1']));
t(fn()=>call_user_func_array('tv',['k'=>'x']));
t(fn()=>call_user_func_array('tq',['k'=>'1']));
t(fn()=>call_user_func_array([new P,'m'],['k'=>1]));
t(fn()=>call_user_func_array('P::s',['k'=>'x']));
t(function(){$f='tv';return $f(...['k'=>'1']);});
t(function(){$f='tv';return $f(...['k'=>'x']);});
t(function(){$f=tn(...);return $f(...['k'=>'1']);});
t(function(){$f=fn(int ...$r)=>$r;return $f(...['k'=>'1']);});
t(fn()=>tv(...['k'=>'1']));
t(fn()=>tv(...['k'=>'x']));
t(fn()=>array_map(fn(int ...$r)=>$r,['1'],['2']));
