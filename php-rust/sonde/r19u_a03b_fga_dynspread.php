<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function j($x){return json_encode($x);}
function tr($e){$o=[];foreach($e->getTrace() as $f){if($f['function']==='c'||$f['function']==='t'||$f['function']==='tb'||str_contains($f['function'],'{closure'))break;$o[]=($f['class']??'').($f['type']??'').$f['function'].'@'.($f['line']??'-').'('.j(array_values($f['args']??[])).')';}return get_class($e).':'.$e->getMessage().'@'.$e->getLine().' '.implode(' ',$o);}
function bt(){$o=[];foreach(array_slice(debug_backtrace(),1) as $f){if($f['function']==='t'||str_contains($f['function'],'{closure'))break;$o[]=$f['function'].'('.j(array_values($f['args']??[])).')';}return implode(' ',$o);}
function c($f){try{return $f();}catch(\Throwable $e){return tr($e);}}
function w1(...$r){$g=[];for($i=0;$i<func_num_args()+1;$i++){try{$g[]=func_get_arg($i);}catch(\Throwable $e){$g[]='E';}}return j([func_num_args(),func_get_args(),$g,$r]).' '.bt();}
function w2($a,...$r){$g=[];for($i=0;$i<func_num_args()+1;$i++){try{$g[]=func_get_arg($i);}catch(\Throwable $e){$g[]='E';}}return j([func_num_args(),func_get_args(),$g,$r]).' '.bt();}
function w3($a=7,...$r){$g=[];for($i=0;$i<func_num_args()+1;$i++){try{$g[]=func_get_arg($i);}catch(\Throwable $e){$g[]='E';}}return j([func_num_args(),func_get_args(),$g,$r]).' '.bt();}
function w4($a,$b=8,...$r){$g=[];for($i=0;$i<func_num_args()+1;$i++){try{$g[]=func_get_arg($i);}catch(\Throwable $e){$g[]='E';}}return j([func_num_args(),func_get_args(),$g,$r]).' '.bt();}
function w5(int $a=0,int ...$r){$g=[];for($i=0;$i<func_num_args()+1;$i++){try{$g[]=func_get_arg($i);}catch(\Throwable $e){$g[]='E';}}return j([func_num_args(),func_get_args(),$g,$r]).' '.bt();}
function w6($a=1,$b=2,...$r){$g=[];for($i=0;$i<func_num_args()+1;$i++){try{$g[]=func_get_arg($i);}catch(\Throwable $e){$g[]='E';}}return j([func_num_args(),func_get_args(),$g,$r]).' '.bt();}
t(fn()=>c(function(){$f='w1';return $f(...[]);}));
t(fn()=>c(function(){$f='w1';return $f(...[1]);}));
t(fn()=>c(function(){$f='w1';return $f(...[1,2,3]);}));
t(fn()=>c(function(){$f='w1';return $f(...['k'=>5]);}));
t(fn()=>c(function(){$f='w1';return $f(...[1,'k'=>5]);}));
t(fn()=>c(function(){$f='w1';return $f(...['a'=>1]);}));
t(fn()=>c(function(){$f='w1';return $f(...['a'=>1,'k'=>5]);}));
t(fn()=>c(function(){$f='w1';return $f(...['b'=>3]);}));
t(fn()=>c(function(){$f='w1';return $f(...[1,2,'k'=>5,'m'=>6]);}));
t(fn()=>c(function(){$f='w2';return $f(...[]);}));
t(fn()=>c(function(){$f='w2';return $f(...[1]);}));
t(fn()=>c(function(){$f='w2';return $f(...[1,2,3]);}));
t(fn()=>c(function(){$f='w2';return $f(...['k'=>5]);}));
t(fn()=>c(function(){$f='w2';return $f(...[1,'k'=>5]);}));
t(fn()=>c(function(){$f='w2';return $f(...['a'=>1]);}));
t(fn()=>c(function(){$f='w2';return $f(...['a'=>1,'k'=>5]);}));
t(fn()=>c(function(){$f='w2';return $f(...['b'=>3]);}));
t(fn()=>c(function(){$f='w2';return $f(...[1,2,'k'=>5,'m'=>6]);}));
t(fn()=>c(function(){$f='w3';return $f(...[]);}));
t(fn()=>c(function(){$f='w3';return $f(...[1]);}));
t(fn()=>c(function(){$f='w3';return $f(...[1,2,3]);}));
t(fn()=>c(function(){$f='w3';return $f(...['k'=>5]);}));
t(fn()=>c(function(){$f='w3';return $f(...[1,'k'=>5]);}));
t(fn()=>c(function(){$f='w3';return $f(...['a'=>1]);}));
t(fn()=>c(function(){$f='w3';return $f(...['a'=>1,'k'=>5]);}));
t(fn()=>c(function(){$f='w3';return $f(...['b'=>3]);}));
t(fn()=>c(function(){$f='w3';return $f(...[1,2,'k'=>5,'m'=>6]);}));
t(fn()=>c(function(){$f='w4';return $f(...[]);}));
t(fn()=>c(function(){$f='w4';return $f(...[1]);}));
t(fn()=>c(function(){$f='w4';return $f(...[1,2,3]);}));
t(fn()=>c(function(){$f='w4';return $f(...['k'=>5]);}));
t(fn()=>c(function(){$f='w4';return $f(...[1,'k'=>5]);}));
t(fn()=>c(function(){$f='w4';return $f(...['a'=>1]);}));
t(fn()=>c(function(){$f='w4';return $f(...['a'=>1,'k'=>5]);}));
t(fn()=>c(function(){$f='w4';return $f(...['b'=>3]);}));
t(fn()=>c(function(){$f='w4';return $f(...[1,2,'k'=>5,'m'=>6]);}));
t(fn()=>c(function(){$f='w5';return $f(...[]);}));
t(fn()=>c(function(){$f='w5';return $f(...[1]);}));
t(fn()=>c(function(){$f='w5';return $f(...[1,2,3]);}));
t(fn()=>c(function(){$f='w5';return $f(...['k'=>5]);}));
t(fn()=>c(function(){$f='w5';return $f(...[1,'k'=>5]);}));
t(fn()=>c(function(){$f='w5';return $f(...['a'=>1]);}));
t(fn()=>c(function(){$f='w5';return $f(...['a'=>1,'k'=>5]);}));
t(fn()=>c(function(){$f='w5';return $f(...['b'=>3]);}));
t(fn()=>c(function(){$f='w5';return $f(...[1,2,'k'=>5,'m'=>6]);}));
t(fn()=>c(function(){$f='w6';return $f(...[]);}));
t(fn()=>c(function(){$f='w6';return $f(...[1]);}));
t(fn()=>c(function(){$f='w6';return $f(...[1,2,3]);}));
t(fn()=>c(function(){$f='w6';return $f(...['k'=>5]);}));
t(fn()=>c(function(){$f='w6';return $f(...[1,'k'=>5]);}));
t(fn()=>c(function(){$f='w6';return $f(...['a'=>1]);}));
t(fn()=>c(function(){$f='w6';return $f(...['a'=>1,'k'=>5]);}));
t(fn()=>c(function(){$f='w6';return $f(...['b'=>3]);}));
t(fn()=>c(function(){$f='w6';return $f(...[1,2,'k'=>5,'m'=>6]);}));

