<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('~ in /\S+ on line \d+~','',$e->getMessage()),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function j($v){return json_encode($v);}
function ia($g){return j(iterator_to_array($g,false));}

set_error_handler(function($n,$s){echo "[W:$s]";return true;});
function f1(&$a,$b,&...$r){$a='A';foreach($r as &$x)$x='R';return j([$a,$b,$r]);}
function f2($a,&$b=null,&$c=null){$b='B';$c='C';return j([$a,$b,$c]);}
function f3(&...$r){foreach($r as $k=>&$x)$x=$k;return j($r);}
function f4(array &$a,?int &$n=null){$a[]=1;$n=7;return count($a);}
class K{ function m(&$a,&...$r){$a='A';foreach($r as &$x)$x='R';return j([$a,$r]);} static function s($v,&$a){$a=$v;return $v;} function __invoke(&$a,$b=1){$a='I';return $b;}
 function __call($n,$args){return j($args);} }
t(function(){$x=1;$y=2;$z=3;$r=call_user_func_array('f1',[&$x,$y,&$z]);return [$r,$x,$y,$z];});
t(function(){$x=1;$y=2;$z=3;$r=call_user_func_array('f1',[$x,$y,$z]);return [$r,$x,$y,$z];});
t(function(){$x=1;$y=2;$z=3;$r=call_user_func_array('f1',['a'=>&$x,'b'=>$y,'k'=>&$z]);return [$r,$x,$y,$z];});
t(function(){$x=1;$y=2;$z=3;$r=call_user_func_array('f1',['a'=>$x,'b'=>$y,'k'=>$z]);return [$r,$x,$y,$z];});
t(function(){$x=1;$y=2;$z=3;$r=call_user_func_array('f1',['b'=>$y,'a'=>&$x,'k'=>$z,'l'=>&$z]);return [$r,$x,$y,$z];});
t(function(){$x=1;$y=2;$z=3;$r=call_user_func_array('f1',[&$x,'b'=>$y,'k'=>&$z]);return [$r,$x,$y,$z];});
t(function(){$x=1;$y=2;$z=3;$r=call_user_func_array('f1',[&$x,$y,$z,'k'=>&$z]);return [$r,$x,$y,$z];});
t(function(){$x=1;$y=2;$z=3;$r=call_user_func_array('f1',[$x,$y,&$z,'k'=>$z]);return [$r,$x,$y,$z];});
t(function(){$x=1;$y=2;$z=3;$r=call_user_func_array('f2',['c'=>&$z,'a'=>$x]);return [$r,$x,$y,$z];});
t(function(){$x=1;$y=2;$z=3;$r=call_user_func_array('f2',['c'=>$z,'a'=>$x]);return [$r,$x,$y,$z];});
t(function(){$x=1;$y=2;$z=3;$r=call_user_func_array('f2',[$x,'c'=>$z]);return [$r,$x,$y,$z];});
t(function(){$x=1;$y=2;$z=3;$r=call_user_func_array('f2',[$x,'c'=>&$z,'b'=>&$y]);return [$r,$x,$y,$z];});
t(function(){$x=1;$y=2;$r=call_user_func_array('f3',['p'=>&$x,'q'=>$y]);return [$r,$x,$y];});
t(function(){$x=1;$y=2;$r=call_user_func_array('f3',[&$x,'q'=>&$y]);return [$r,$x,$y];});
t(function(){$x=1;$y=2;$r=call_user_func_array('f3',[$x,'q'=>&$y]);return [$r,$x,$y];});
t(function(){$a=[];$n=1;$r=call_user_func_array('f4',['n'=>&$n,'a'=>&$a]);return [$r,$a,$n];});
t(function(){$a=[];$n=1;$r=call_user_func_array('f4',['a'=>&$a]);return [$r,$a,$n];});
t(function(){$a=[];$n=1;$r=call_user_func_array('f4',['a'=>$a,'n'=>$n]);return [$r,$a,$n];});
t(function(){$a='s';$n=1;$r=call_user_func_array('f4',['a'=>&$a,'n'=>&$n]);return [$r,$a,$n];});
t(function(){$x=1;$z=3;$r=call_user_func_array([new K,'m'],['a'=>&$x,'k'=>&$z]);return [$r,$x,$z];});
t(function(){$x=1;$z=3;$r=call_user_func_array([new K,'m'],['a'=>$x,'k'=>$z]);return [$r,$x,$z];});
t(function(){$x=1;$z=3;$r=call_user_func_array([new K,'m'],['k'=>$z,'a'=>&$x]);return [$r,$x,$z];});
t(function(){$x=1;$r=call_user_func_array('K::s',['a'=>&$x,'v'=>9]);return [$r,$x];});
t(function(){$x=1;$r=call_user_func_array('K::s',['a'=>$x,'v'=>9]);return [$r,$x];});
t(function(){$x=1;$r=call_user_func_array(['K','s'],['v'=>9,'a'=>$x]);return [$r,$x];});
t(function(){$x=1;$r=call_user_func_array(new K,['b'=>9,'a'=>&$x]);return [$r,$x];});
t(function(){$x=1;$r=call_user_func_array(new K,['b'=>9,'a'=>$x]);return [$r,$x];});
t(function(){$x=1;$r=call_user_func_array([new K,'und'],['b'=>9,'a'=>&$x]);return [$r,$x];});
t(function(){$x=1;$r=call_user_func_array([new K,'und'],[$x,'a'=>$x]);return [$r,$x];});
t(function(){$x=1;$c=function(&$a,&...$r){$a=5;foreach($r as &$v)$v=6;};call_user_func_array($c,['a'=>$x,'z'=>$x]);return $x;});
t(function(){$x=1;$y=2;$c=function(&$a,&...$r){$a=5;foreach($r as &$v)$v=6;};call_user_func_array($c,['a'=>&$x,'z'=>&$y]);return [$x,$y];});
t(function(){$x=1;$y=2;$c=function(&$a,&...$r){$a=5;foreach($r as &$v)$v=6;};$c(...['a'=>&$x,'z'=>&$y]);return [$x,$y];});
t(function(){$x=1;$y=2;$c=function($a,...$r){$a=5;foreach($r as &$v)$v=6;};$c(...['a'=>&$x,'z'=>&$y]);return [$x,$y];});
t(function(){$x=1;$y=2;$args=['a'=>&$x,'z'=>&$y];f1(...$args);return [$x,$y];});
t(function(){$x=1;$y=2;$args=['a'=>$x,'b'=>0,'z'=>$y];f1(...$args);return [$x,$y,$args];});
t(function(){$x=1;$y=2;$args=[$x,0,$y];f1(...$args);return [$x,$y,$args];});
t(function(){$x=[3,1,2];call_user_func_array('sort',['array'=>&$x]);return $x;});
t(function(){$x=[3,1,2];call_user_func_array('sort',['array'=>$x]);return $x;});
t(function(){$x=[3,1,2];call_user_func_array('sort',[&$x,'flags'=>SORT_STRING]);return $x;});
t(function(){$m=[];call_user_func_array('preg_match',['pattern'=>'/a/','subject'=>'a','matches'=>&$m]);return $m;});
t(function(){$m=[];call_user_func_array('preg_match',['/a/','a','matches'=>&$m]);return $m;});
t(function(){$x=[1,2];$r=call_user_func_array('array_push',[&$x,3,4]);return [$r,$x];});
t(function(){$x=[1,2];$r=call_user_func_array('array_shift',['array'=>&$x]);return [$r,$x];});
t(function(){$x='abc';$r=call_user_func_array('settype',['var'=>&$x,'type'=>'array']);return [$r,$x];});
