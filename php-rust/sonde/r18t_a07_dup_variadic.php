<?php
function x($v){return is_float($v)?'f('.var_export($v,true).')':(is_object($v)?get_class($v):(is_array($v)?'['.implode(',',array_map(fn($k,$e)=>(is_int($k)?'':$k.'=>').x($e),array_keys($v),$v)).']':var_export($v,true)));}
function tr($e){return implode(' < ',array_map(fn($f)=>(isset($f['class'])?$f['class'].$f['type']:'').$f['function'].'@'.($f['line']??'-').'('.(isset($f['args'])?implode(',',array_map('x',$f['args'])):'').')',array_slice($e->getTrace(),0,-2)));}
function t($f){static $n=0;$n++;echo "#$n ";try{$r=x($f());}catch(Throwable $e){$r=get_class($e).': '.$e->getMessage().' L'.$e->getLine().' '.basename($e->getFile()).' T['.tr($e).']';}echo $r,"\n";}

function v(...$r){return $r;}
function v2($a,...$r){return [$a,$r];}
function vr(&...$r){foreach($r as &$e){$e++;}return $r;}
function vt(int ...$r){return $r;}
class C{function m(...$r){return $r;} static function s($a=1,...$r){return [$a,$r];} function __construct(...$r){$this->r=$r;} public $r;}
t(fn()=>v(...['a'=>1],...['a'=>2]));
t(fn()=>v(...['a'=>1],...['b'=>2]));
t(fn()=>v(...['a'=>1,'b'=>2],...['c'=>2,'a'=>5]));
t(fn()=>v(1,2,...['a'=>2],...['a'=>3]));
t(fn()=>v2(...['a'=>1],...['a'=>2]));
t(fn()=>v2(1,...['a'=>2]));
t(fn()=>v2(1,...['b'=>2],...['b'=>3]));
t(fn()=>(new C)->m(...['a'=>1],...['a'=>2]));
t(fn()=>(new C(...['z'=>1],...['z'=>2]))->r);
t(fn()=>(new C(...['z'=>1],...['y'=>2]))->r);
t(fn()=>call_user_func_array('v',['a'=>1,'b'=>2]));
t(fn()=>call_user_func_array('v',[1,'5'=>2,'a'=>3]));
t(fn()=>call_user_func_array('v',['05'=>2,'5 '=>3,'-0'=>4,''=>5]));
t(fn()=>v(...['05'=>2,'5 '=>3,'-0'=>4,''=>5]));
t(fn()=>v(...['05'=>2],...['05'=>3]));
t(fn()=>v(...[''=>2],...[''=>3]));
t(fn()=>v(...['A'=>2],...['a'=>3]));
t(function(){$f='v';return $f(...['a'=>1],...['a'=>2]);});
t(function(){$f=v(...);return $f(...['a'=>1],...['a'=>2]);});
t(function(){$f=fn(...$r)=>$r;return $f(...['a'=>1],...['a'=>2]);});
t(function(){$p=1;$q=2;try{vr(...['a'=>&$p],...['a'=>&$q]);}catch(Error $e){return [$e->getMessage(),$p,$q];}});
t(function(){$p=1;$q=2;$r=vr(a:$p,b:$q);return [$r,$p,$q];});
t(function(){$p=1;$r=vr(a:$p);return [$r,$p];});
t(fn()=>vt(...['a'=>'1'],...['a'=>'x']));
t(fn()=>vt(...['a'=>'x'],...['a'=>'1']));
t(fn()=>vt(a:'1',b:'2'));
t(function(){$g=(function(){yield 'a'=>1;yield 'a'=>2;})();return v(...$g);});
t(function(){$g=(function(){yield 'a'=>1;yield 'b'=>2;})();return v(...$g);});
t(function(){$g=new ArrayIterator(['a'=>1]);return v(...$g,...$g);});
t(function(){$g=new ArrayIterator(['a'=>1]);return (new C)->m(...$g,...$g);});
t(function(){$g=new ArrayIterator(['a'=>1]);$f='v';return $f(...$g,...$g);});
t(fn()=>call_user_func_array('v2',['a'=>1,'r'=>2]));
t(fn()=>v2(r:2,a:1));
t(fn()=>v2(a:1,r:[2]));
