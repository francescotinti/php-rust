<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='snap'||$n==='u')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function snap($n,$a){$GLOBALS['B'][]=$n.json_encode(nz($a)).'<'.fr(debug_backtrace()).'>';}
function u($r){return $r instanceof Generator?['G',nz(iterator_to_array($r,false))]:nz($r);}
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']=[];$l='-';try{$r=u($f());$o="ok ".json_encode($r);}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=fr($e->getTrace());}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",implode(' ; ',$GLOBALS['B']),"\n";}

function f0($a,array $b=[9],string|float ...$r){snap(func_num_args(),func_get_args());$fw=null;yield [$a,$b,$r,$fw];}
function f1($a,int|float ...$r){snap(func_num_args(),func_get_args());$fw=null;if(true)throw new Exception('b1');return [$a,$r,$fw];}
class C2{function __invoke(string $a='s',int ...$r){snap(func_num_args(),func_get_args());$fw=null;if(count(func_get_args())%2)throw new Exception('b2');return [$a,$r,$fw];}}
function f3($a='d',string|float ...$r){snap(func_num_args(),func_get_args());$r=array_reverse($r,true);snap(func_num_args(),func_get_args());$fw=u(f0(...['p'=>2],...$r));return [$a,$r,$fw];}
class C4{static function m(string ...$r){snap(func_num_args(),func_get_args());$fw=null;return [$r,$fw];}}
function f5(){snap(func_num_args(),func_get_args());$fw=null;return [$fw];}
class C6{function m(){snap(func_num_args(),func_get_args());$fw=null;if(true)throw new Exception('b6');return [$fw];}}
class C7{function m(){snap(func_num_args(),func_get_args());$fw=u((function($f){return $f(...['p'=>2,'q'=>3]);})('f0'));return [$fw];}}
function f8(){snap(func_num_args(),func_get_args());$fw=null;return [$fw];}
t(function(){$r=(function($f){return $f(...[],...[]);})([new C6,'m']);return $r;});
t(function(){$r=C4::m();return $r;});
t(function(){$v0=2.5;$r=f8($v0);return $r;});
t(function(){$w0='x';$r=(function($f)use(&$w0){return $f(...['y'=>$w0]);})([new C7,'m']);return $r;});
t(function(){$v0='5';$r=f3(...[&$v0],...[]);return $r;});
t(function(){$w0=[1];$w1=1;$w2='x';$r=call_user_func_array(new C2,['y'=>&$w0,'z'=>&$w1,'x'=>&$w2]);return $r;});
t(function(){$w0=true;$r=f3(x:$w0);return $r;});
t(function(){$v0='x';$w0=7;$r=f3($v0,z:$w0);return $r;});
t(function(){$r=(new C7)->m();return $r;});
t(function(){$r=call_user_func_array([new C6,'m'],[]);return $r;});
t(function(){$v0=true;$w0=2.5;$r=call_user_func_array(new C2,[$v0,'a'=>$w0]);return $r;});
t(function(){$w0='1.5';$w1='1.5';$r=f8(...['z'=>&$w0,'k'=>&$w1]);return $r;});
t(function(){$r=call_user_func_array(['C4','m'],[]);return $r;});
t(function(){$w0='x';$w1='5 apples';$r=(function($f)use(&$w0,&$w1){return $f(...['z'=>&$w0,'x'=>&$w1]);})([new C7,'m']);return $r;});
t(function(){$v0='x';$r=(new C6)->m(...[$v0]);return $r;});
t(function(){$r=call_user_func_array(f5(...),[]);return $r;});
t(function(){$r=(function($f){return $f(...[],...[]);})('f3');return $r;});
t(function(){$r=call_user_func_array([new C6,'m'],[]);return $r;});
t(function(){$w0=null;$w1=true;$w2=2.5;$r=(function($f)use(&$w0,&$w1,&$w2){return $f(...['k'=>$w0,'z'=>$w1,'x'=>$w2]);})([new C7,'m']);return $r;});
t(function(){$r=f5();return $r;});
t(function(){$r=call_user_func_array(f5(...),[]);return $r;});
t(function(){$r=(new C7)->m(...[],...[]);return $r;});
t(function(){$v1='1.5';$w0='1.5';$w1=3.0;$r=f5(...[new ArrayObject([1]),$v1],...['x'=>$w0,'z'=>$w1]);return $r;});
t(function(){$w0='x';$r=(function($f)use(&$w0){return $f(...['x'=>$w0,'a'=>new ArrayObject([1])]);})(new C2);return $r;});
t(function(){$w0=0;$r=call_user_func_array(f5(...),['y'=>$w0,'x'=>new ArrayObject([1])]);return $r;});
t(function(){$v0=2.5;$w0=[1];$r=(new C6)->m($v0,y:$w0);return $r;});
t(function(){$r=f3();return $r;});
t(function(){$v0='5';$r=C4::m($v0);return $r;});
t(function(){$w0=7;$r=(new C7)->m(x:$w0);return $r;});
t(function(){$w0='5';$r=(new C7)->m(x:$w0);return $r;});
t(function(){$v0=0;$w0=2.5;$w1='5 apples';$r=call_user_func_array(new C2,[$v0,'k'=>$w0,'y'=>$w1]);return $r;});
t(function(){$w0=0;$r=C4::m(z:$w0);return $r;});
t(function(){$r=f5();return $r;});
t(function(){$w0='1.5';$w1=2.5;$r=call_user_func_array('f8',['x'=>$w0,'z'=>$w1]);return $r;});
t(function(){$w0=7;$r=(new C6)->m(...[],...['z'=>$w0]);return $r;});
t(function(){$v0=0;$v1=3.0;$v2=7;$w0=[1];$w1=0;$w2=null;$r=(function($f)use(&$v0,&$v1,&$v2,&$w0,&$w1,&$w2){return $f(...[$v0,$v1,$v2],...['k'=>$w0,'z'=>$w1,'a'=>$w2]);})(new C2);return $r;});
t(function(){$r=(function($f){return $f(...[]);})(f5(...));return $r;});
t(function(){$r=call_user_func_array(new C2,[]);return $r;});
t(function(){$v0='1.5';$w0=3.0;$w1=1;$r=call_user_func_array(new C2,[&$v0,'z'=>&$w0,'k'=>&$w1,'a'=>new ArrayObject([1])]);return $r;});
t(function(){$w1='5 apples';$r=(function($f)use(&$w1){return $f(...[],...['k'=>new ArrayObject([1]),'y'=>$w1]);})(f5(...));return $r;});
