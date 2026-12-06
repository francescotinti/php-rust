<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='snap'||$n==='u')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function snap($n,$a){$GLOBALS['B'][]=$n.json_encode(nz($a)).'<'.fr(debug_backtrace()).'>';}
function u($r){return $r instanceof Generator?['G',nz(iterator_to_array($r,false))]:nz($r);}
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']=[];$l='-';try{$r=u($f());$o="ok ".json_encode($r);}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=fr($e->getTrace());}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",implode(' ; ',$GLOBALS['B']),"\n";}

function f0(int|float ...$r){snap(func_num_args(),func_get_args());$fw=null;return [$r,$fw];}
function f1(int|string $a,...$r){snap(func_num_args(),func_get_args());$fw=u(f0(...$r,q:1));return [$a,$r,$fw];}
class C2{function __invoke($a='d',int ...$r){snap(func_num_args(),func_get_args());$fw=u(f1(...func_get_args()));return [$a,$r,$fw];}}
class C3{function m($a,...$r){snap(func_num_args(),func_get_args());$fw=null;return [$a,$r,$fw];}}
class C4{function m($a,...$r){snap(func_num_args(),func_get_args());$r['zz']=5;snap(func_num_args(),func_get_args());$fw=u(call_user_func_array(new C2,$r));return [$a,$r,$fw];}}
class C5{function __invoke(array $a,string|float ...$r){snap(func_num_args(),func_get_args());$r[]=7;snap(func_num_args(),func_get_args());$fw=u(f1(...$r,...['p'=>2]));if(true)throw new Exception('b5');return [$a,$r,$fw];}}
function f6(mixed $a,int|string $b,float ...$r){snap(func_num_args(),func_get_args());$r['zz']=5;snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(...['p'=>2],...$r);})(new C5));return [$a,$b,$r,$fw];}
class C7{function m(float $a=2.5){snap(func_num_args(),func_get_args());$fw=u(f6(1,p:2));return [$a,$fw];}}
function f8(...$r){snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(...$r);})([new C7,'m']));return [$r,$fw];}
t(function(){$w0=3.0;$r=(function($f)use(&$w0){return $f(...['a'=>&$w0]);})(new C2);return $r;});
t(function(){$v0=0;$w0=2.5;$r=(new C3)->m(...[&$v0,'a'=>&$w0]);return $r;});
t(function(){$v0=2.5;$v1=null;$v2=[1];$r=(new C7)->m(...[$v0,$v1,$v2],...[]);return $r;});
t(function(){$w0=null;$w1=2.5;$w2=7;$r=(function($f)use(&$w0,&$w1,&$w2){return $f(...['y'=>$w0,'z'=>$w1,'a'=>$w2]);})([new C3,'m']);return $r;});
t(function(){$v0='5';$v1=2.5;$w0=0;$r=f6(...[$v0,$v1],...['b'=>$w0]);return $r;});
t(function(){$v0=0;$w0=3.0;$r=call_user_func_array(new C2,[$v0,new ArrayObject([1]),'z'=>$w0]);return $r;});
t(function(){$w0=1;$w1='5';$w2='5';$r=call_user_func_array(new C2,['x'=>$w0,'a'=>$w1,'k'=>$w2]);return $r;});
t(function(){$v0=0;$w0=7;$w1='1.5';$r=call_user_func_array([new C7,'m'],[$v0,'y'=>$w0,'z'=>$w1]);return $r;});
t(function(){$v0=3.0;$w0=[1];$r=(function($f)use(&$v0,&$w0){return $f(...[$v0],...['x'=>$w0]);})('f8');return $r;});
t(function(){$r=(new C4)->m();return $r;});
t(function(){$w0='1.5';$r=f8(...['x'=>&$w0]);return $r;});
t(function(){$w0=3.0;$r=(function($f)use(&$w0){return $f(...[],...['a'=>$w0]);})([new C7,'m']);return $r;});
t(function(){$r=(function($f){return $f(...[],...[]);})('f8');return $r;});
t(function(){$r=(function($f){return $f(...[]);})('f8');return $r;});
t(function(){$v0='1.5';$v1=[1];$r=(function($f)use(&$v0,&$v1){return $f(...[$v0,$v1],...[]);})([new C7,'m']);return $r;});
t(function(){$v0=3.0;$v1=7;$w0=2.5;$r=f8($v0,$v1,y:$w0);return $r;});
t(function(){$w0=0;$r=(new C4)->m(...['k'=>&$w0]);return $r;});
t(function(){$v0=null;$v1=[1];$w0=2.5;$r=f6($v0,$v1,y:$w0);return $r;});
t(function(){$w0=[1];$w1=1;$w2=0;$r=(new C4)->m(...[],...['a'=>$w0,'y'=>$w1,'k'=>$w2]);return $r;});
t(function(){$v0=1;$w0=1;$w1='1.5';$r=(function($f)use(&$v0,&$w0,&$w1){return $f(...[$v0],...['y'=>$w0,'a'=>$w1]);})([new C3,'m']);return $r;});
t(function(){$v0=7;$r=(function($f)use(&$v0){return $f(...[&$v0],...['a'=>new ArrayObject([1])]);})(new C5);return $r;});
t(function(){$w0=true;$w1=null;$w2='5 apples';$w3=2.5;$r=(new C4)->m(...['z'=>$w0,'a'=>$w1,'k'=>$w2,'x'=>$w3]);return $r;});
t(function(){$w0=0;$w1=1;$r=(function($f)use(&$w0,&$w1){return $f(...['x'=>$w0,'y'=>$w1]);})(new C5);return $r;});
t(function(){$v0='5';$r=(new C4)->m(...[$v0],...[]);return $r;});
t(function(){$w0=2.5;$r=(new C7)->m(...[],...['z'=>$w0]);return $r;});
t(function(){$r=(new C3)->m();return $r;});
t(function(){$v0=3.0;$w1=2.5;$w2='5';$w3='1.5';$r=(new C4)->m(...[$v0],...['z'=>new ArrayObject([1]),'k'=>$w1,'x'=>$w2,'a'=>$w3]);return $r;});
t(function(){$v0=3.0;$v1=7;$v2=true;$w0=[1];$w1='5 apples';$r=f6(...[$v0,$v1,$v2,'a'=>$w0,'b'=>$w1]);return $r;});
t(function(){$w0='1.5';$w1=[1];$r=(function($f)use(&$w0,&$w1){return $f(...['k'=>&$w0,'x'=>&$w1]);})('f8');return $r;});
t(function(){$v0=1;$r=call_user_func_array([new C4,'m'],[&$v0]);return $r;});
t(function(){$v0='5 apples';$w0='5';$r=(function($f)use(&$v0,&$w0){return $f(...[$v0],...['z'=>$w0]);})([new C7,'m']);return $r;});
t(function(){$r=call_user_func_array('f8',[]);return $r;});
t(function(){$v0=0;$r=call_user_func_array(new C2,[&$v0]);return $r;});
t(function(){$v0=3.0;$r=call_user_func_array([new C4,'m'],[&$v0]);return $r;});
t(function(){$r=f8();return $r;});
t(function(){$v0='5';$v1='5';$w0=[1];$r=call_user_func_array('f8',[&$v0,&$v1,'x'=>&$w0]);return $r;});
t(function(){$r=call_user_func_array([new C4,'m'],[]);return $r;});
t(function(){$v0='5 apples';$w0=7;$r=(function($f)use(&$v0,&$w0){return $f(...[$v0],...['a'=>$w0]);})([new C4,'m']);return $r;});
t(function(){$v0=0;$v1='5 apples';$r=(new C7)->m(...[$v0,$v1],...[]);return $r;});
t(function(){$r=f8(...[]);return $r;});
