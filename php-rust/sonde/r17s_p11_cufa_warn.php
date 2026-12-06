<?php
$GLOBALS['W']=[];
set_error_handler(function($n,$s,$f,$l){$m=([2=>'Warning',8=>'Notice',8192=>'Deprecated',16384=>'Deprecated',512=>'Warning',1024=>'Notice'][$n]??$n).': '.$s.'@'.$l;$GLOBALS['W'][]=$m;return true;});
function x($v){return is_float($v)?'f('.var_export($v,true).')':(is_object($v)?get_class($v):(is_array($v)?'['.implode(',',array_map(fn($k,$e)=>(is_string($k)?$k.'=>':'').x($e),array_keys($v),$v)).']':var_export($v,true)));}
function t($f){static $n=0;$n++;$GLOBALS['W']=[];try{$r=x($f());}catch(Throwable $e){$r=get_class($e).': '.$e->getMessage().' L'.$e->getLine();}echo "#$n ",$r,$GLOBALS['W']?' | '.implode(' ; ',$GLOBALS['W']):'',"\n";}
function r1(&$a,$b=2){$a.="!";return [$a,$b];}
function r2($a,&$b=2){$b.="!";return [$a,$b];}
function r3(&...$r){return $r;}
function r4($a,&...$r){return [$a,$r];}
function r5(&$a,&$b,$c=0){return [$a,$b,$c];}
function r6(int &$a,string &$b="s"){return [$a,$b];}
class M{function m(&$a,$b=2){return [$a,$b];} static function s($a,&$b=2){return [$a,$b];} function __invoke(&$a,&...$r){return [$a,$r];} function __call($n,$x){return [$n,$x];} static function __callStatic($n,$x){return [$n,$x];}}
t(function(){$v='v';$w='w';$r=call_user_func_array('r1',['a'=>1,'b'=>2]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$r=call_user_func_array('r1',[1,'b'=>2,'b2'=>3]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$r=call_user_func_array('r1',['pattern'=>'/a/','subject'=>'a','matches'=>1]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$r=call_user_func_array('r2',['z'=>1]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$r=call_user_func_array('r2',[$v,'a'=>&$w]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$r=call_user_func_array('r2',[1,'0'=>2,'b'=>3]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$r=call_user_func_array('r3',['b'=>2,'a'=>1]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$r=call_user_func_array('r3',[1,2,3,'a'=>4]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$r=call_user_func_array('r4',['b'=>2]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$r=call_user_func_array('r4',[&$v,'b'=>$w]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$r=call_user_func_array('r4',['c'=>1,'b'=>2]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$r=call_user_func_array('r5',[1,2,'z'=>3]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$r=call_user_func_array('r5',['a'=>[1],'b'=>'x','c'=>3]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$r=call_user_func_array('r6',[1,'a'=>2]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$r=call_user_func_array('r6',['a'=>&$v,'b'=>&$w]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$r=call_user_func_array('r6',['array'=>[3,1]]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$r=call_user_func_array([new M,'m'],['a'=>1,'z'=>2]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$r=call_user_func_array([new M,'m'],['r'=>1,'a'=>2]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$r=call_user_func_array('M::s',['a'=>1,'b'=>2]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$r=call_user_func_array('M::s',[1,'b'=>2,'b2'=>3]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$r=call_user_func_array('M::s',['pattern'=>'/a/','subject'=>'a','matches'=>1]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$r=call_user_func_array(new M,['z'=>1]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$r=call_user_func_array(new M,[$v,'a'=>&$w]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$r=call_user_func_array(new M,[1,'0'=>2,'b'=>3]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$r=call_user_func_array(function(&$a,$b=2){return [$a,$b];},['b'=>2,'a'=>1]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$r=call_user_func_array(function(&$a,$b=2){return [$a,$b];},[1,2,3,'a'=>4]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$r=call_user_func_array(r2(...),['b'=>2]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$r=call_user_func_array(r2(...),[&$v,'b'=>$w]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$r=call_user_func_array(r2(...),['c'=>1,'b'=>2]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$r=call_user_func_array((new M)->m(...),[1,2,'z'=>3]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$r=call_user_func_array((new M)->m(...),['a'=>[1],'b'=>'x','c'=>3]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$r=call_user_func_array([new M,'zz'],[1,'a'=>2]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$r=call_user_func_array([new M,'zz'],['a'=>&$v,'b'=>&$w]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$r=call_user_func_array([new M,'zz'],['array'=>[3,1]]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$r=call_user_func_array('preg_match',['a'=>1,'z'=>2]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$r=call_user_func_array('preg_match',['r'=>1,'a'=>2]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$r=call_user_func_array('sort',['a'=>1,'b'=>2]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$r=call_user_func_array('sort',[1,'b'=>2,'b2'=>3]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$r=call_user_func_array('sort',['pattern'=>'/a/','subject'=>'a','matches'=>1]);return [$r,$v,$w];});
t(function(){$v='v';$w='w';$r=call_user_func_array('array_push',['z'=>1]);return [$r,$v,$w];});
