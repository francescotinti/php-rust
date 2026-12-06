<?php
$GLOBALS['W']=[];
set_error_handler(function($n,$s,$f,$l){$m=([2=>'Warning',8=>'Notice',8192=>'Deprecated',16384=>'Deprecated',512=>'Warning',1024=>'Notice'][$n]??$n).': '.$s.'@'.$l;$GLOBALS['W'][]=$m;return true;});
function x($v){return is_float($v)?'f('.var_export($v,true).')':(is_object($v)?get_class($v):(is_array($v)?'['.implode(',',array_map(fn($k,$e)=>(is_string($k)?$k.'=>':'').x($e),array_keys($v),$v)).']':var_export($v,true)));}
function t($f){static $n=0;$n++;$GLOBALS['W']=[];try{$r=x($f());}catch(Throwable $e){$r=get_class($e).': '.$e->getMessage().' L'.$e->getLine();}echo "#$n ",$r,$GLOBALS['W']?' | '.implode(' ; ',$GLOBALS['W']):'',"\n";}
class K{public int $pi=3; public ?string $ps='s'; public float $pf=1.5; public array $pa=['1','2'];}
t(function(){$a=['5','9'];array_walk($a,function(int|string &$x,$k){});return $a;});
t(function(){$a=['5','5'];usort($a,function(int|string &$p,int|string &$q){return 0;});return $a;});
t(function(){$r=array_reduce([1],function(int|string &$c,$i){return $c;},'5');return $r;});
t(function(){$a=['k'=>'5'];array_walk($a,function(&$x,$k,int|string &$u){},'5');return $a;});
t(function(){$o=new K;$f=function(int|string &...$x){return $x;};$r=$f($o->pi,$o->ps,$o->pf);return [$r,$o->pi,$o->ps,$o->pf];});
t(function(){$a='5';$b='2';$c=[];$f=function(int|string &...$x){return count($x);};try{$r=$f($b,$c,$a);}catch(Throwable $e){$r=get_class($e);}return [$r,$a,$b,$c];});
t(function(){$a=['1.5'];$r=array_map(function(int|string &$x){return $x;},$a);return [$r,$a];});
t(function(){$a=['1.5'];$r=array_filter($a,function(int|string &$x){return true;});return [$r,$a];});
t(function(){$v='1.5';$r=call_user_func(function(int|string &$x){return $x;},$v);return [$r,$v];});
t(function(){$o=new K;$r=call_user_func_array(function(int|string &$x){$x='1.5';return $x;},[&$o->pi]);return [$r,$o->pi];});
t(function(){$a=['1.5','2','1.5'];$f=function(int|string &...$x){return $x;};try{$r=$f(...$a);}catch(Throwable $e){$r=get_class($e);}return [$r,$a];});
t(function(){$a=['abc','9'];array_walk($a,function(int|string &$x,$k){});return $a;});
t(function(){$a=['abc','abc'];usort($a,function(int|string &$p,int|string &$q){return 0;});return $a;});
t(function(){$r=array_reduce([1],function(int|string &$c,$i){return $c;},'abc');return $r;});
t(function(){$a=['k'=>'abc'];array_walk($a,function(&$x,$k,int|string &$u){},'abc');return $a;});
t(function(){$o=new K;$f=function(int|string &...$x){return $x;};$r=$f($o->pi,$o->ps,$o->pf);return [$r,$o->pi,$o->ps,$o->pf];});
t(function(){$a='abc';$b='2';$c=[];$f=function(int|string &...$x){return count($x);};try{$r=$f($b,$c,$a);}catch(Throwable $e){$r=get_class($e);}return [$r,$a,$b,$c];});
t(function(){$a=[5];$r=array_map(function(int|string &$x){return $x;},$a);return [$r,$a];});
t(function(){$a=[5];$r=array_filter($a,function(int|string &$x){return true;});return [$r,$a];});
t(function(){$v=5;$r=call_user_func(function(int|string &$x){return $x;},$v);return [$r,$v];});
t(function(){$o=new K;$r=call_user_func_array(function(int|string &$x){$x=5;return $x;},[&$o->pi]);return [$r,$o->pi];});
t(function(){$a=[5,'2',5];$f=function(int|string &...$x){return $x;};try{$r=$f(...$a);}catch(Throwable $e){$r=get_class($e);}return [$r,$a];});
t(function(){$a=[1.5,'9'];array_walk($a,function(int|string &$x,$k){});return $a;});
t(function(){$a=[1.5,1.5];usort($a,function(int|string &$p,int|string &$q){return 0;});return $a;});
t(function(){$r=array_reduce([1],function(int|string &$c,$i){return $c;},1.5);return $r;});
t(function(){$a=['k'=>1.5];array_walk($a,function(&$x,$k,int|string &$u){},1.5);return $a;});
t(function(){$o=new K;$f=function(int|string &...$x){return $x;};$r=$f($o->pi,$o->ps,$o->pf);return [$r,$o->pi,$o->ps,$o->pf];});
t(function(){$a=1.5;$b='2';$c=[];$f=function(int|string &...$x){return count($x);};try{$r=$f($b,$c,$a);}catch(Throwable $e){$r=get_class($e);}return [$r,$a,$b,$c];});
t(function(){$a=[true];$r=array_map(function(int|string &$x){return $x;},$a);return [$r,$a];});
t(function(){$a=[true];$r=array_filter($a,function(int|string &$x){return true;});return [$r,$a];});
t(function(){$v=true;$r=call_user_func(function(int|string &$x){return $x;},$v);return [$r,$v];});
t(function(){$o=new K;$r=call_user_func_array(function(int|string &$x){$x=true;return $x;},[&$o->pi]);return [$r,$o->pi];});
t(function(){$a=[true,'2',true];$f=function(int|string &...$x){return $x;};try{$r=$f(...$a);}catch(Throwable $e){$r=get_class($e);}return [$r,$a];});
t(function(){$a=[null,'9'];array_walk($a,function(int|string &$x,$k){});return $a;});
t(function(){$a=[null,null];usort($a,function(int|string &$p,int|string &$q){return 0;});return $a;});
t(function(){$r=array_reduce([1],function(int|string &$c,$i){return $c;},null);return $r;});
t(function(){$a=['k'=>null];array_walk($a,function(&$x,$k,int|string &$u){},null);return $a;});
t(function(){$o=new K;$f=function(int|string &...$x){return $x;};$r=$f($o->pi,$o->ps,$o->pf);return [$r,$o->pi,$o->ps,$o->pf];});
t(function(){$a=null;$b='2';$c=[];$f=function(int|string &...$x){return count($x);};try{$r=$f($b,$c,$a);}catch(Throwable $e){$r=get_class($e);}return [$r,$a,$b,$c];});
t(function(){$a=[' 7'];$r=array_map(function(int|string &$x){return $x;},$a);return [$r,$a];});
