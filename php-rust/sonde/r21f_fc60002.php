<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='snap'||$n==='u')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function snap($n,$a){$GLOBALS['B'][]=$n.json_encode(nz($a)).'<'.fr(debug_backtrace()).'>';}
function u($r){return $r instanceof Generator?['G',nz(iterator_to_array($r,false))]:nz($r);}
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']=[];$l='-';try{$r=u($f());$o="ok ".json_encode($r);}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=fr($e->getTrace());}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",implode(' ; ',$GLOBALS['B']),"\n";}

function f0(array ...$r){snap(func_num_args(),func_get_args());$fw=null;yield [$r,$fw];}
class C1{function m(int $a=3){snap(func_num_args(),func_get_args());$fw=u(f0(q:1));return [$a,$fw];}}
function f2(string $a,$b){snap(func_num_args(),func_get_args());$fw=u((new C1)->m(...func_get_args()));return [$a,$b,$fw];}
function f3(...$r){snap(func_num_args(),func_get_args());$fw=u((new C1)->m(...func_get_args()));return [$r,$fw];}
class C4{function __invoke(int|string $a){snap(func_num_args(),func_get_args());$fw=null;return [$a,$fw];}}
class C5{function m(int|string $a=4,string ...$r){snap(func_num_args(),func_get_args());$fw=u(call_user_func_array('f0',$r));return [$a,$r,$fw];}}
class C6{function m(...$r){snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(...$r,...['p'=>2]);})(new C4));return [$r,$fw];}}
class C7{function m(int|string $a,mixed $b,string|float ...$r){snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(1,...$r);})([new C5,'m']));return [$a,$b,$r,$fw];}}
$GLOBALS['f8']=function(string $a,$b='d',...$r){snap(func_num_args(),func_get_args());$fw=null;return [$a,$b,$r,$fw];};
t(function(){$v0=0;$v1='5';$v2=2.5;$w0='5';$r=(function($f)use(&$v0,&$v1,&$v2,&$w0){return $f(...[&$v0,&$v1,&$v2],...['x'=>&$w0]);})([new C7,'m']);return $r;});
t(function(){$w0='5 apples';$w1=[1];$w2=0;$r=call_user_func_array(new C4,['y'=>&$w0,'a'=>&$w1,'x'=>&$w2]);return $r;});
t(function(){$w0=0;$r=(new C6)->m(...['y'=>$w0]);return $r;});
t(function(){$v0=[1];$r=call_user_func_array([new C5,'m'],[&$v0]);return $r;});
t(function(){$v0=0;$w0=7;$r=(new C5)->m($v0,k:$w0);return $r;});
t(function(){$v0=true;$v1=7;$v2=1;$w0='1.5';$w1='x';$w2='5';$r=call_user_func_array([new C7,'m'],[$v0,$v1,$v2,'b'=>$w0,'k'=>$w1,'y'=>$w2]);return $r;});
t(function(){$v0=true;$w0=0;$r=call_user_func_array([new C7,'m'],[$v0,'b'=>$w0]);return $r;});
t(function(){$v0=[1];$v1=1;$w0=true;$w1='1.5';$r=(function($f)use(&$v0,&$v1,&$w0,&$w1){return $f(...[&$v0,&$v1,'y'=>&$w0,'a'=>&$w1]);})(new C4);return $r;});
t(function(){$v0=3.0;$v1=true;$v2=0;$w0=2.5;$w1=[1];$r=(function($f)use(&$v0,&$v1,&$v2,&$w0,&$w1){return $f(...[$v0,$v1,$v2,'a'=>$w0,'b'=>$w1]);})($GLOBALS['f8']);return $r;});
t(function(){$v0=1;$w0='1.5';$w2=true;$r=(new C7)->m(...[$v0],...['y'=>$w0,'a'=>new ArrayObject([1]),'b'=>$w2]);return $r;});
t(function(){$w0=0;$w1='x';$r=(function($f)use(&$w0,&$w1){return $f(...['x'=>&$w0,'z'=>&$w1]);})('f3');return $r;});
t(function(){$v0='x';$w0=[1];$w1=3.0;$r=(function($f)use(&$v0,&$w0,&$w1){return $f(...[$v0,'y'=>$w0,'z'=>$w1]);})([new C6,'m']);return $r;});
t(function(){$w1=true;$r=(function($f)use(&$w1){return $f(...['a'=>new ArrayObject([1]),'b'=>$w1]);})($GLOBALS['f8']);return $r;});
t(function(){$w0='x';$w1='1.5';$r=(function($f)use(&$w0,&$w1){return $f(...[],...['k'=>&$w0,'a'=>&$w1]);})(new C4);return $r;});
t(function(){$v0=7;$v1=1;$v2=null;$r=f2($v0,$v1,$v2);return $r;});
t(function(){$r=(new C6)->m();return $r;});
t(function(){$w0=2.5;$w1=true;$w2=true;$r=(new C7)->m(...[new ArrayObject([1])],...['y'=>&$w0,'a'=>&$w1,'b'=>&$w2]);return $r;});
t(function(){$w1=1;$r=call_user_func_array([new C5,'m'],['y'=>new ArrayObject([1]),'a'=>&$w1]);return $r;});
t(function(){$v0=null;$w0=2.5;$r=(function($f)use(&$v0,&$w0){return $f(...[$v0,'y'=>$w0]);})([new C5,'m']);return $r;});
t(function(){$w0=0;$w1='5 apples';$r=(function($f)use(&$w0,&$w1){return $f(...[],...['y'=>&$w0,'z'=>&$w1]);})('f3');return $r;});
t(function(){$v0=true;$v1=[1];$w0=2.5;$w1=2.5;$r=(function($f)use(&$v0,&$v1,&$w0,&$w1){return $f(...[$v0,$v1],...['b'=>$w0,'a'=>$w1]);})([new C7,'m']);return $r;});
t(function(){$v0=0;$w0='1.5';$w1=true;$r=call_user_func_array(new C4,[$v0,'a'=>$w0,'y'=>$w1]);return $r;});
t(function(){$w0='5 apples';$r=(new C5)->m(a:$w0);return $r;});
t(function(){$w0=true;$r=(function($f)use(&$w0){return $f(...[],...['y'=>$w0]);})('f3');return $r;});
t(function(){$r=call_user_func_array(new C4,[]);return $r;});
t(function(){$v0='5';$w0=null;$w1=2.5;$r=call_user_func_array(new C4,[$v0,'a'=>$w0,'y'=>$w1]);return $r;});
t(function(){$w0=null;$r=(new C6)->m(y:$w0,k:new ArrayObject([1]));return $r;});
t(function(){$r=(new C6)->m(...[]);return $r;});
t(function(){$v0=3.0;$r=call_user_func_array([new C5,'m'],[$v0]);return $r;});
t(function(){$v0='5';$w0=true;$r=f3($v0,y:$w0);return $r;});
t(function(){$v0=true;$r=(new C7)->m($v0);return $r;});
t(function(){$v0=1;$v1=2.5;$w0=0;$w1=0;$r=call_user_func_array('f2',[$v0,$v1,new ArrayObject([1]),'z'=>$w0,'b'=>$w1]);return $r;});
t(function(){$v0=1;$w0=null;$r=call_user_func_array([new C5,'m'],[$v0,'a'=>$w0]);return $r;});
t(function(){$v0=3.0;$w0=null;$r=call_user_func_array('f2',[$v0,'b'=>$w0]);return $r;});
t(function(){$r=(new C6)->m(...[],...[]);return $r;});
t(function(){$r=f2();return $r;});
t(function(){$r=call_user_func_array(new C4,[]);return $r;});
t(function(){$v0=2.5;$w0='1.5';$w1=0;$r=(function($f)use(&$v0,&$w0,&$w1){return $f(...[$v0],...['x'=>$w0,'a'=>$w1]);})($GLOBALS['f8']);return $r;});
t(function(){$v0=7;$w0=0;$w1='5';$w2=0;$r=f2($v0,a:$w0,k:$w1,z:$w2);return $r;});
t(function(){$v0=0;$v1='1.5';$w0='x';$w1='1.5';$r=call_user_func_array($GLOBALS['f8'],[$v0,$v1,'a'=>$w0,'b'=>$w1]);return $r;});
