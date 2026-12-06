<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='snap'||$n==='u')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function snap($n,$a){$GLOBALS['B'][]=$n.json_encode(nz($a)).'<'.fr(debug_backtrace()).'>';}
function u($r){return $r instanceof Generator?['G',nz(iterator_to_array($r,false))]:nz($r);}
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']=[];$l='-';try{$r=u($f());$o="ok ".json_encode($r);}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=fr($e->getTrace());}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",implode(' ; ',$GLOBALS['B']),"\n";}

class C0{function __invoke(int $a,mixed $b,string ...$r){snap(func_num_args(),func_get_args());$fw=null;return [$a,$b,$r,$fw];}}
function f1(string $a,$b,string ...$r){snap(func_num_args(),func_get_args());$fw=u(call_user_func_array(new C0,$r));return [$a,$b,$r,$fw];}
function f2(?int $a,&...$r){snap(func_num_args(),func_get_args());$fw=null;return [$a,$r,$fw];}
class C3{function m(...$r){snap(func_num_args(),func_get_args());$fw=u(call_user_func_array('f1',$r));return [$r,$fw];}}
class C4{function __invoke(...$r){snap(func_num_args(),func_get_args());$fw=u(f2(...$r,...['p'=>2]));return [$r,$fw];}}
class C5{static function m(){snap(func_num_args(),func_get_args());$fw=u((function($f){return $f(...[]);})(new C0));return [$fw];}}
class C6{static function m(array $a,$b,float ...$r){snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(...$r,...['p'=>2]);})('f1'));return [$a,$b,$r,$fw];}}
class C7{function m(){snap(func_num_args(),func_get_args());$fw=u(f2(...['p'=>2,'q'=>3]));return [$fw];}}
class C8{function __invoke(string|float ...$r){snap(func_num_args(),func_get_args());$fw=u((new C7)->m(...func_get_args()));return [$r,$fw];}}
t(function(){$w0=null;$w1=null;$r=f2(a:$w0,k:$w1);return $r;});
t(function(){$v0=1;$r=f2(...[$v0],...[]);return $r;});
t(function(){$r=(function($f){return $f(...[]);})(new C8);return $r;});
t(function(){$w0='1.5';$w1=7;$w2=true;$r=call_user_func_array(new C8,['z'=>$w0,'x'=>$w1,'y'=>$w2]);return $r;});
t(function(){$w0=1;$r=call_user_func_array(new C8,['k'=>$w0]);return $r;});
t(function(){$v0='x';$r=C5::m(...[$v0]);return $r;});
t(function(){$v0=0;$r=(new C3)->m($v0);return $r;});
t(function(){$r=(new C7)->m(...[]);return $r;});
t(function(){$w0=true;$w1=[1];$w2=[1];$r=(function($f)use(&$w0,&$w1,&$w2){return $f(...['z'=>$w0,'a'=>$w1,'k'=>$w2]);})(f2(...));return $r;});
t(function(){$v0=[1];$v1=0;$w0=0;$w1='1.5';$r=f2(...[$v0,$v1,'x'=>$w0,'k'=>$w1]);return $r;});
t(function(){$w0=3.0;$w1='x';$w2=null;$r=C6::m(...[],...['x'=>$w0,'k'=>$w1,'z'=>$w2,'a'=>new ArrayObject([1])]);return $r;});
t(function(){$r=C5::m();return $r;});
t(function(){$w0=true;$r=C5::m(...[],...['x'=>$w0]);return $r;});
t(function(){$v0=null;$v1=0;$r=call_user_func_array(new C4,[&$v0,&$v1]);return $r;});
t(function(){$r=(function($f){return $f(...[],...[]);})('C5::m');return $r;});
t(function(){$r=(new C7)->m(...[],...[]);return $r;});
t(function(){$r=(new C7)->m();return $r;});
t(function(){$v0='1.5';$r=(function($f)use(&$v0){return $f(...[$v0],...[]);})(new C8);return $r;});
t(function(){$w0=null;$r=C6::m(z:$w0,y:new ArrayObject([1]));return $r;});
t(function(){$v0='5';$w0=7;$r=f2($v0,a:$w0);return $r;});
t(function(){$v0='x';$v1=[1];$v2=2.5;$v3='x';$w0=3.0;$r=C6::m(...[$v0,$v1,$v2,$v3],...['a'=>$w0]);return $r;});
t(function(){$w0='5';$w1=0;$r=call_user_func_array('C5::m',['k'=>$w0,'x'=>$w1]);return $r;});
t(function(){$w0=0;$r=C6::m(a:$w0);return $r;});
t(function(){$v0=0;$v1=0;$r=f2(...[$v0,$v1]);return $r;});
t(function(){$r=(function($f){return $f(...[],...[]);})(f2(...));return $r;});
t(function(){$v0=null;$v1=0;$v2=3.0;$v3=null;$r=C6::m($v0,$v1,$v2,$v3);return $r;});
t(function(){$w0=0;$r=(function($f)use(&$w0){return $f(...[],...['x'=>$w0]);})('C5::m');return $r;});
t(function(){$w0='1.5';$r=call_user_func_array('C5::m',['x'=>$w0]);return $r;});
t(function(){$r=(new C7)->m();return $r;});
t(function(){$r=(new C7)->m(...[]);return $r;});
t(function(){$v0=true;$v1=null;$v2=3.0;$w0=[1];$w2=1;$r=C6::m($v0,$v1,$v2,a:$w0,b:new ArrayObject([1]),y:$w2);return $r;});
t(function(){$w0='5 apples';$r=(function($f)use(&$w0){return $f(...['z'=>$w0]);})([new C3,'m']);return $r;});
t(function(){$v0=0;$w0='1.5';$w1=2.5;$r=call_user_func_array(new C8,[$v0,'y'=>$w0,'k'=>$w1]);return $r;});
t(function(){$v0=[1];$r=(function($f)use(&$v0){return $f(...[$v0]);})(f2(...));return $r;});
t(function(){$v0='5 apples';$w0='1.5';$w1=true;$r=call_user_func_array([new C7,'m'],[$v0,'y'=>$w0,'x'=>$w1]);return $r;});
t(function(){$v0=1;$w0='1.5';$r=(new C3)->m(...[&$v0],...['x'=>&$w0]);return $r;});
t(function(){$r=call_user_func_array(new C8,[]);return $r;});
t(function(){$w0=[1];$w1=2.5;$r=call_user_func_array(new C4,['k'=>$w0,'y'=>$w1]);return $r;});
t(function(){$v0=3.0;$v1='x';$r=call_user_func_array('C5::m',[$v0,$v1]);return $r;});
t(function(){$r=(function($f){return $f(...[],...[]);})([new C3,'m']);return $r;});
