<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s@$l";return true;});
function tr($e){return implode(",",array_map(fn($f)=>($f['class']??'').($f['type']??'').$f['function'].':'.($f['line']??'?').'('.count($f['args']??[]).')',$e->getTrace()));}
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';$tr='-';try{$r=$f();$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".$e->getMessage();$l=$e->getLine();$tr=tr($e);}
echo "#$n r $o\n#$n l $l\n#$n t $tr\n#$n e ",implode("|",$GLOBALS['L']),"\n";}
class V{function m($a,&...$r){return count($r);} static function s(&$a,$b=1){return 1;} function f(&$a,$b){return 2;}
 function viaSelf(){return call_user_func_array('self::s',['a'=>1]);} function viaStatic(){return call_user_func_array([$this,'self::f'],['a'=>1,'b'=>2]);}
 function __invoke(&$z){return 3;}}
class V2 extends V{function viaParent(){return call_user_func_array('parent::s',['a'=>1]);} function viaParentArr(){return call_user_func_array([$this,'parent::f'],['b'=>1,'a'=>2]);}}
function FnUp(&$a,$b=1){return 4;} function fv(&...$r){return count($r);}
t(fn()=>call_user_func_array([new V,'M'],['a'=>1,'x'=>1]));
t(fn()=>call_user_func_array([new V,'m'],['a'=>1,'x'=>1]));
t(fn()=>call_user_func_array([new V,'M'],[1,2]));
t(fn()=>call_user_func_array('V::S',['a'=>1]));
t(fn()=>call_user_func_array('v::s',['a'=>1]));
t(fn()=>call_user_func_array(['v','S'],['a'=>1]));
t(fn()=>call_user_func_array(['\\V','s'],['a'=>1]));
t(fn()=>call_user_func_array('\\V::s',['a'=>1]));
t(fn()=>call_user_func_array([new V,'F'],['b'=>1,'a'=>2]));
t(fn()=>call_user_func_array([new V,'F'],['a'=>2]));
t(fn()=>(new V)->viaSelf());
t(fn()=>(new V)->viaStatic());
t(fn()=>(new V2)->viaParent());
t(fn()=>(new V2)->viaParentArr());
t(fn()=>call_user_func_array('FNUP',['a'=>1]));
t(fn()=>call_user_func_array('fnup',['b'=>1,'a'=>1]));
t(fn()=>call_user_func_array('\\FnUp',['a'=>1]));
t(fn()=>call_user_func_array('FV',['x'=>1,'y'=>2]));
t(fn()=>call_user_func_array('fv',[1,'y'=>2]));
t(fn()=>call_user_func_array(new V,['z'=>1]));
t(fn()=>call_user_func_array([new V,'__INVOKE'],['z'=>1]));
t(fn()=>call_user_func_array((new V)->F(...),['a'=>1,'b'=>1]));
t(fn()=>call_user_func_array(V::S(...),['a'=>1]));
t(fn()=>call_user_func_array(Closure::fromCallable('FNUP'),['a'=>1]));
t(fn()=>call_user_func_array(Closure::fromCallable([new V,'M']),['a'=>1,'q'=>2]));
t(fn()=>call_user_func_array([new V,'m'](...),['a'=>1,'q'=>2]));
t(function(){$f='FV';return $f(...['x'=>1]);});
t(function(){$f=[new V,'M'];return $f(...['a'=>1,'x'=>1]);});
t(function(){$x=5;$r=call_user_func_array('FNUP',['a'=>&$x]);return [$r,$x];});
t(function(){$x=5;$y=6;$r=call_user_func_array([new V,'M'],['a'=>1,'x'=>&$x,'y'=>$y]);return [$r,$x];});
t(fn()=>call_user_func_array('array_push',['array'=>[1],'values'=>2]));
t(fn()=>call_user_func_array('sort',['array'=>[2,1]]));
t(fn()=>call_user_func_array('preg_match',['pattern'=>'/a/','subject'=>'a','matches'=>[]]));
t(fn()=>call_user_func_array('SORT',[[2,1]]));
