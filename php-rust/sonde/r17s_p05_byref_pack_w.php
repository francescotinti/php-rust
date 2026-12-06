<?php
$GLOBALS['W']=[];
set_error_handler(function($n,$s){$GLOBALS['W'][]=$n.':'.$s;return true;});
function x($v){return is_float($v)?'f('.var_export($v,true).')':(is_object($v)?get_class($v):(is_array($v)?'['.implode(',',array_map('x',$v)).']':var_export($v,true)));}
function t($f){static $n=0;$n++;$GLOBALS['W']=[];try{$r=x($f());}catch(Throwable $e){$r=get_class($e).': '.$e->getMessage().' L'.$e->getLine();}echo "#$n ",$r,$GLOBALS['W']?' | '.implode(' ; ',$GLOBALS['W']):'',"\n";}
class K{public int $pi=0; public string $ps=''; public ?float $pf=null; public $pu; public static $su; public static int $si=0; function m(int|float|null &...$a){$r=$a;return $r;} static function s(int|float|null &...$a){return $a;} function __invoke(int|float|null &...$a){return $a;}}
function b12(int|float|null &...$a){return $a;}
$cl=function(int|float|null &...$a){return $a;};
t(function(){$v='5';$r=b12($v);return [$r,$v];});
t(function(){$v='5';$f='b12';$r=$f(...[&$v]);return [$r,$v];});
t(function(){$o=new K;$r=call_user_func_array([$o,'m'],[&$o->pf]);return [$r,$o->pf];});
t(function(){$v='5';$r=(new K)->m(...['a'=>$v]);return [$r,$v];});
t(function(){$v='1.5';$r=call_user_func_array('b12',['a'=>&$v]);return [$r,$v];});
t(function(){$o=new K;$r=b12($o->pi);return [$r,$o->pi];});
t(function(){global $cl;$v='1.5';$r=call_user_func_array($cl,[$v]);return [$r,$v];});
t(function(){$v='abc';$r=call_user_func_array('b12',[&$v]);return [$r,$v];});
t(function(){$v='abc';$f='b12';$r=$f(...['a'=>$v]);return [$r,$v];});
t(function(){K::$su='abc';$r=K::s(K::$su);return [$r,K::$su];});
t(function(){$v='abc';$r=K::s(...[$v]);return [$r,$v];});
t(function(){$v=5;$r=call_user_func_array('b12',['a'=>$v]);return [$r,$v];});
t(function(){$o=new K;$r=call_user_func_array('b12',[&$o->ps]);return [$r,$o->ps];});
t(function(){global $cl;$v=5;$w=&$v;$r=$cl(...[&$w]);return [$r,$v];});
t(function(){$v=1.5;$r=call_user_func_array('b12',[$v]);return [$r,$v];});
t(function(){$o=new K;$o->pu=1.5;$r=b12($o->pu);return [$r,$o->pu];});
t(function(){$a=['k'=>1.5];$r=call_user_func_array(new K,[&$a['k']]);return [$r,$a];});
t(function(){$v=null;$r=b12($v);return [$r,$v];});
t(function(){$v=null;$f='b12';$r=$f(...[&$v]);return [$r,$v];});
t(function(){$o=new K;$r=call_user_func_array([$o,'m'],[&$o->pf]);return [$r,$o->pf];});
t(function(){$v=null;$r=(new K)->m(...['a'=>$v]);return [$r,$v];});
t(function(){$v=true;$r=call_user_func_array('b12',['a'=>&$v]);return [$r,$v];});
t(function(){$o=new K;$r=b12($o->pi);return [$r,$o->pi];});
t(function(){global $cl;$v=true;$r=call_user_func_array($cl,[$v]);return [$r,$v];});
t(function(){$v=[];$r=call_user_func_array('b12',[&$v]);return [$r,$v];});
t(function(){$v=[];$f='b12';$r=$f(...['a'=>$v]);return [$r,$v];});
t(function(){K::$su=[];$r=K::s(K::$su);return [$r,K::$su];});
t(function(){$v=[];$r=K::s(...[$v]);return [$r,$v];});
t(function(){$v=new K;$r=call_user_func_array('b12',['a'=>$v]);return [$r,$v];});
t(function(){$o=new K;$r=call_user_func_array('b12',[&$o->ps]);return [$r,$o->ps];});
t(function(){global $cl;$v=new K;$w=&$v;$r=$cl(...[&$w]);return [$r,$v];});
t(function(){$v='1e2';$r=call_user_func_array('b12',[$v]);return [$r,$v];});
t(function(){$o=new K;$o->pu='1e2';$r=b12($o->pu);return [$r,$o->pu];});
t(function(){$a=['k'=>'1e2'];$r=call_user_func_array(new K,[&$a['k']]);return [$r,$a];});
t(function(){$v=' 7';$r=b12($v);return [$r,$v];});
t(function(){$v=' 7';$f='b12';$r=$f(...[&$v]);return [$r,$v];});
t(function(){$o=new K;$r=call_user_func_array([$o,'m'],[&$o->pf]);return [$r,$o->pf];});
t(function(){$v=' 7';$r=(new K)->m(...['a'=>$v]);return [$r,$v];});
t(function(){$v=2.0;$r=call_user_func_array('b12',['a'=>&$v]);return [$r,$v];});
t(function(){$o=new K;$r=b12($o->pi);return [$r,$o->pi];});
