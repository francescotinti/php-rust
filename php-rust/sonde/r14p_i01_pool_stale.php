<?php 
function t(callable $f){static $n=0;$n++;echo "#$n ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function tl(callable $f){static $n=500;$n++;try{$r=$f();echo "#$n ok ",json_encode($r),"\n";}catch(\Throwable $e){echo "#$n ",get_class($e),": ",$e->getMessage(),"\n#{$n}L ",$e->getLine(),"\n#{$n}F ",basename($e->getFile()),"\n#{$n}T ",count($e->getTrace()),"\n#{$n}s ",str_replace("\n"," | ",preg_replace('~/\S*/~','',$e->getTraceAsString())),"\n";}}

function f($a,$b=2){return [func_num_args(),func_get_args()];}
function fx($a,$b=2,$thr=true){if($b===99)throw new Exception("x");return [func_num_args(),func_get_args()];}
function fh($a,$b,$c=3){return [func_num_args(),func_get_args()];}
function fg($a,$b=2){yield func_get_args();}
class K{function m($a,$b=2){return [func_num_args(),func_get_args()];} function mh($a,$b,$c=3){return func_get_args();} static function s($a,$b=2){return func_get_args();}}
function tryc($f){try{return $f();}catch(Throwable $e){return get_class($e);}}
t(function(){$r=[];$r[]=tryc(fn()=>fx(...[1,99,3,4,5]));$r[]=fx(1);$r[]=fx(1,2);return $r;});
t(function(){$r=[];$r[]=tryc(fn()=>fx(...['a'=>1],...[99,7,8,9]));$r[]=fx(1);$r[]=fx(1,2);$r[]=fx(1,2,3);return $r;});
t(function(){$r=[];$g='fx';$r[]=tryc(fn()=>$g(...['a'=>1],...[99,7,8,9]));$r[]=fx(1);$r[]=$g(1,2);$r[]=fx(1,2,3);return $r;});
t(function(){$r=[];$r[]=tryc(fn()=>fh(...['c'=>1],...[7,8,9]));$r[]=fh(1,2);$r[]=fh(1,2,3);return $r;});
t(function(){$r=[];$g='fh';$r[]=tryc(fn()=>$g(...['c'=>1,'a'=>1]));$r[]=fh(1,2);$r[]=$g(1,2,3);$r[]=tryc(fn()=>fh(1));return $r;});
t(function(){$r=[];for($i=0;$i<4;$i++){$r[]=tryc(fn()=>fh(c:$i,a:1));$r[]=fh($i,$i);$r[]=tryc(fn()=>fh($i));}return $r;});
t(function(){$r=[];for($i=0;$i<4;$i++){$r[]=tryc(fn()=>(new K)->mh(c:$i,a:1));$r[]=(new K)->mh($i,$i);$r[]=tryc(fn()=>(new K)->mh($i));$r[]=(new K)->m($i);}return $r;});
t(function(){$r=[];for($i=0;$i<3;$i++){$r[]=f(...[1,2,3,4]);$r[]=f(1);$r[]=f(b:5,a:1);$r[]=f(1,2);}return $r;});
t(function(){$r=[];for($i=0;$i<3;$i++){$r[]=K::s(...['a'=>1],...[5,6,7]);$r[]=K::s(1);$r[]=K::s(1,2);}return $r;});
t(function(){$r=[];for($i=0;$i<3;$i++){$r[]=iterator_to_array(fg(...[1,2,3]));$r[]=iterator_to_array(fg(1));$r[]=tryc(fn()=>fg());$r[]=iterator_to_array(fg(b:1,a:2));$r[]=tryc(fn()=>fg(b:1));$r[]=iterator_to_array(fg(7));}return $r;});
t(function(){$rec=function($n) use(&$rec){ if($n==0) return tryc(fn()=>fh(c:1,a:1)); $x=$rec($n-1); return [$x,fh($n,$n)]; };return $rec(3);});
t(function(){$r=[];$r[]=tryc(fn()=>fh(c:1,a:tryc(fn()=>fh(c:2,b:2))));$r[]=fh(1,tryc(fn()=>fh(c:1,a:1)));return $r;});
t(function(){$r=[];try{fh(c:1,a:1);}catch(Error $e){$r[]=fh(5,6);$r[]=$e->getTrace()[0]['args'];} $r[]=$e->getTrace()[0]['args'];return $r;});
t(function(){$e1=null;try{fh(c:1,a:1);}catch(Error $e){$e1=$e;} $e2=null;try{fh(c:2,b:2);}catch(Error $e){$e2=$e;} return [$e1->getMessage(),$e1->getTrace()[0]['args'],$e2->getMessage(),$e2->getTrace()[0]['args']];});
t(function(){$r=[];foreach([['c'=>1,'a'=>1],[1,2],['a'=>1],['b'=>1,'a'=>2],[1],[],['c'=>1],[1,2,3,4]] as $args){$r[]=tryc(fn()=>fh(...$args));}return $r;});
t(function(){$r=[];$g='fh';foreach([['c'=>1,'a'=>1],[1,2],['a'=>1],['b'=>1,'a'=>2],[1],[],['c'=>1],[1,2,3,4]] as $args){$r[]=tryc(fn()=>$g(...$args));}return $r;});
t(function(){$r=[];foreach([['c'=>1,'a'=>1],[1,2],['a'=>1],['b'=>1,'a'=>2],[1],[],['c'=>1],[1,2,3,4]] as $args){$r[]=tryc(fn()=>call_user_func_array('fh',$args));}return $r;});
t(function(){$r=[];foreach([['c'=>1,'a'=>1],[1,2],['a'=>1],['b'=>1,'a'=>2],[1],[],['c'=>1],[1,2,3,4]] as $args){$r[]=tryc(fn()=>(new K)->mh(...$args));}return $r;});
t(function(){$r=[];foreach([['c'=>1,'a'=>1],[1,2],['a'=>1],['b'=>1,'a'=>2],[1],[],['c'=>1],[1,2,3,4]] as $args){$r[]=tryc(fn()=>iterator_to_array(fg(...$args)));}return $r;});

