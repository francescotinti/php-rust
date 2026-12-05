<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):preg_replace('/\s+/',' ',var_export($r,true)),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function L(...$a){global $LOG;$LOG[]=implode(",",array_map(fn($x)=>is_scalar($x)||$x===null?var_export($x,true):gettype($x),$a));return $a[0]??null;}
function lg(){global $LOG;$r=implode("|",$LOG??[]);$LOG=[];return $r;}

function ru($a,$b=2,$c=3){return func_get_args();}
function rv($a,...$r){return [func_num_args(),$r];}
function rh(int $a,float $b,$c=0){return [$a,$b,$c];}
function rg($a,$b){yield $a;yield $b;}
class RU{function m($a,$b=2){return func_get_args();} static function s($a,$b){return [$a,$b];}}
function k($f){try{return $f();}catch(Throwable $e){return get_class($e);}}
t(function(){$o=[];for($i=0;$i<4;$i++){$o[]=k(fn()=>ru(c:1));$o[]=k(fn()=>ru($i));$o[]=k(fn()=>ru(...['a'=>1],...[7,8,9]));$o[]=k(fn()=>ru($i,$i));}return json_encode($o);});
t(function(){$o=[];for($i=0;$i<4;$i++){$o[]=k(fn()=>rv(z:1));$o[]=k(fn()=>rv($i));$o[]=k(fn()=>rv(1,2,z:3));$o[]=k(fn()=>rv(...[1,2],...['q'=>1]));}return json_encode($o);});
t(function(){$o=[];for($i=0;$i<4;$i++){$o[]=k(fn()=>rh(b:"1"));$o[]=k(fn()=>rh("$i","2"));$o[]=k(fn()=>rh(c:1,b:2));$o[]=k(fn()=>rh(b:"x",a:1));$o[]=k(fn()=>rh(...['b'=>3,'a'=>4]));}return json_encode($o);});
t(function(){$o=[];for($i=0;$i<3;$i++){$o[]=k(fn()=>iterator_to_array(rg(b:1)));$o[]=k(fn()=>iterator_to_array(rg(b:1,a:2)));$o[]=k(fn()=>iterator_to_array(rg(1)));$o[]=k(fn()=>iterator_to_array(rg(1,2)));$o[]=k(fn()=>iterator_to_array(call_user_func_array('rg',['b'=>3])));$o[]=k(fn()=>iterator_to_array(call_user_func_array('rg',['b'=>3,'a'=>4])));}return json_encode($o);});
t(function(){$o=[];$r=new RU;for($i=0;$i<4;$i++){$o[]=k(fn()=>$r->m(b:1));$o[]=k(fn()=>$r->m($i));$o[]=k(fn()=>RU::s(b:1));$o[]=k(fn()=>RU::s($i,$i));$o[]=k(fn()=>call_user_func_array([$r,'m'],['b'=>5]));$o[]=k(fn()=>call_user_func_array([$r,'m'],['b'=>5,'a'=>6]));}return json_encode($o);});
t(function(){$f=function($n)use(&$f){if($n==0)return ru(c:1);try{return $f($n-1);}catch(Error $e){return $n==3?get_class($e).count($e->getTrace()):throw $e;}};return $f(6);});
t(function(){$f=function($n)use(&$f){return $n==0?k(fn()=>ru(b:1)):[$n,$f($n-1),ru($n)];};return json_encode($f(3));});
t(function(){try{ru(b:1);}catch(Error $e){$a=$e->getTrace()[0]['args']??'none';$fn=$e->getTrace()[0]['function'];}return json_encode([$fn,$a]);});
t(function(){try{call_user_func_array('ru',['c'=>1]);}catch(Error $e){$a=$e->getTrace()[0]['args']??'none';$fn=$e->getTrace()[0]['function'];}return json_encode([$fn,$a]);});
t(function(){try{RU::s(b:[1]);}catch(Error $e){$t=$e->getTrace()[0];}return json_encode([$t['function'],$t['class']??'',$t['type']??'',$t['args']??'none']);});
t(function(){try{rh(b:1,a:"x");}catch(Error $e){$t=$e->getTrace()[0];}return json_encode([$t['function'],$t['args']??'none']);});
t(function(){try{ru(b:1);}catch(Error $e){return preg_replace('/\/\S+\//','',$e->getTraceAsString());}});
t(function(){try{(new RU)->m(b:1);}catch(Error $e){return preg_replace('/\/\S+\//','',$e->getTraceAsString());}});
t(function(){try{call_user_func_array('ru',['b'=>1]);}catch(Error $e){return preg_replace('/\/\S+\//','',$e->getTraceAsString());}});
t(function(){try{$f='ru';$f(...['b'=>1]);}catch(Error $e){return preg_replace('/\/\S+\//','',$e->getTraceAsString());}});
t(function(){try{ru(b:1);}catch(Error $e){return [$e->getLine()===(new ReflectionFunction('ru'))->getStartLine(),basename($e->getFile())];}});
t(function(){try{call_user_func_array('ru',['b'=>1]);}catch(Error $e){return [$e->getLine()===(new ReflectionFunction('ru'))->getStartLine(),basename($e->getFile())];}});
