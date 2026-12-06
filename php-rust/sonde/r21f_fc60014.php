<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='snap'||$n==='u')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function snap($n,$a){$GLOBALS['B'][]=$n.json_encode(nz($a)).'<'.fr(debug_backtrace()).'>';}
function u($r){return $r instanceof Generator?['G',nz(iterator_to_array($r,false))]:nz($r);}
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']=[];$l='-';try{$r=u($f());$o="ok ".json_encode($r);}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=fr($e->getTrace());}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",implode(' ; ',$GLOBALS['B']),"\n";}

class C0{static function m(string ...$r){snap(func_num_args(),func_get_args());$fw=null;if(count(func_get_args())%2)throw new Exception('b0');return [$r,$fw];}}
function f1(float $a,$b,?int ...$r){snap(func_num_args(),func_get_args());$fw=null;if(func_num_args()>1)throw new Exception('b1');return [$a,$b,$r,$fw];}
function f2($a='d',string ...$r){snap(func_num_args(),func_get_args());$fw=null;yield [$a,$r,$fw];}
function f3(?int $a=null,...$r){snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(...func_get_args());})(['C0','m']));return [$a,$r,$fw];}
class C4{static function m(string ...$r){snap(func_num_args(),func_get_args());$fw=null;return [$r,$fw];}}
class C5{static function m(int $a=3,?int $b=null,int ...$r){snap(func_num_args(),func_get_args());$fw=null;return [$a,$b,$r,$fw];}}
class C6{static function m(){snap(func_num_args(),func_get_args());$fw=null;return [$fw];}}
function f7($a,string|float ...$r){snap(func_num_args(),func_get_args());$fw=null;return [$a,$r,$fw];}
class C8{function __invoke(string|float ...$r){snap(func_num_args(),func_get_args());ksort($r);snap(func_num_args(),func_get_args());$fw=u(C0::m(...$r,...['p'=>2]));return [$r,$fw];}}
t(function(){$r=C4::m(...[],...[]);return $r;});
t(function(){$v0=[1];$r=f2(...[&$v0]);return $r;});
t(function(){$w0=1;$r=C6::m(...[],...['k'=>&$w0]);return $r;});
t(function(){$v0=true;$v1=1;$w0=2.5;$r=call_user_func_array('f2',[$v0,$v1,new ArrayObject([1]),'z'=>$w0]);return $r;});
t(function(){$w0='1.5';$r=f2(...['a'=>&$w0]);return $r;});
t(function(){$w0=null;$r=call_user_func_array(['C4','m'],['k'=>&$w0]);return $r;});
t(function(){$v0=0;$r=C6::m($v0);return $r;});
t(function(){$w0='1.5';$w1='5 apples';$r=call_user_func_array(['C4','m'],['y'=>$w0,'z'=>$w1]);return $r;});
t(function(){$r=call_user_func_array(new C8,[]);return $r;});
t(function(){$v0=7;$w0='5 apples';$r=f3($v0,a:$w0);return $r;});
t(function(){$v0='5';$w0='x';$r=f7($v0,k:$w0);return $r;});
t(function(){$w0='5 apples';$r=(function($f)use(&$w0){return $f(...[],...['y'=>$w0]);})(['C4','m']);return $r;});
t(function(){$v0='5 apples';$r=C6::m($v0);return $r;});
t(function(){$v0='5';$r=f2(...[&$v0]);return $r;});
t(function(){$v0=null;$r=(function($f)use(&$v0){return $f(...[$v0],...[]);})(new C8);return $r;});
t(function(){$w0='5';$r=call_user_func_array(['C6','m'],['z'=>$w0]);return $r;});
t(function(){$v0=7;$v1=null;$w0='x';$r=f7(...[$v0,$v1],...['a'=>$w0]);return $r;});
t(function(){$r=C4::m();return $r;});
t(function(){$v0=1;$w0=1;$r=f3($v0,z:$w0);return $r;});
t(function(){$r=(function($f){return $f(...[]);})(['C4','m']);return $r;});
t(function(){$v0='5';$r=C4::m(...[$v0]);return $r;});
t(function(){$v0=3.0;$v1=7;$w0='x';$w1='1.5';$w2=7;$w3='5';$r=call_user_func_array('C5::m',[&$v0,&$v1,'z'=>&$w0,'a'=>&$w1,'b'=>&$w2,'y'=>&$w3]);return $r;});
t(function(){$w0=0;$w2=null;$r=C5::m(b:$w0,z:new ArrayObject([1]),a:$w2);return $r;});
t(function(){$v0=3.0;$v1=true;$w0='5 apples';$w1='5 apples';$r=(function($f)use(&$v0,&$v1,&$w0,&$w1){return $f(...[$v0,$v1,'x'=>$w0,'k'=>$w1]);})('f2');return $r;});
t(function(){$r=f3();return $r;});
t(function(){$w0='1.5';$r=f3(...[],...['a'=>&$w0]);return $r;});
t(function(){$v0='5';$w0='x';$r=f2(...[$v0],...['y'=>$w0]);return $r;});
t(function(){$v0='x';$w0=[1];$w1=null;$w2=3.0;$r=f7(...[$v0,'y'=>$w0,'z'=>$w1,'k'=>$w2]);return $r;});
t(function(){$w0=1;$w1=true;$w2=2.5;$w3=null;$r=f7(...['k'=>$w0,'x'=>$w1,'a'=>$w2,'y'=>$w3]);return $r;});
t(function(){$v0=[1];$v1='1.5';$r=C4::m(...[$v0,$v1]);return $r;});
t(function(){$r=f3(...[]);return $r;});
t(function(){$w1=1;$r=C4::m(z:new ArrayObject([1]),k:$w1);return $r;});
t(function(){$v0='5';$r=(function($f)use(&$v0){return $f(...[&$v0]);})('f2');return $r;});
t(function(){$r=C6::m(...[],...[]);return $r;});
t(function(){$v0=null;$w0='5 apples';$w1='5 apples';$r=call_user_func_array('f2',[$v0,new ArrayObject([1]),'k'=>$w0,'a'=>$w1]);return $r;});
t(function(){$v0=2.5;$w0=7;$w1=[1];$w2=1;$r=call_user_func_array('f2',[$v0,'z'=>$w0,'a'=>$w1,'k'=>$w2]);return $r;});
t(function(){$w0='5';$w1=7;$r=C4::m(...['k'=>$w0,'y'=>$w1]);return $r;});
t(function(){$v0=0;$w0=1;$w1='1.5';$w2='5 apples';$r=call_user_func_array(['C4','m'],[$v0,'x'=>$w0,'z'=>$w1,'y'=>$w2]);return $r;});
t(function(){$v0=true;$v1=0;$v2=1;$w0=0;$w1=[1];$w2=true;$r=C5::m($v0,$v1,$v2,b:$w0,y:$w1,a:$w2);return $r;});
t(function(){$w0=7;$r=f7(...['x'=>&$w0]);return $r;});
