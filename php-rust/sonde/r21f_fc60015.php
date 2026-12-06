<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='snap'||$n==='u')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function snap($n,$a){$GLOBALS['B'][]=$n.json_encode(nz($a)).'<'.fr(debug_backtrace()).'>';}
function u($r){return $r instanceof Generator?['G',nz(iterator_to_array($r,false))]:nz($r);}
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']=[];$l='-';try{$r=u($f());$o="ok ".json_encode($r);}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=fr($e->getTrace());}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",implode(' ; ',$GLOBALS['B']),"\n";}

class C0{static function m(string|float ...$r){snap(func_num_args(),func_get_args());$fw=null;return [$r,$fw];}}
function f1(?int $a,...$r){snap(func_num_args(),func_get_args());$fw=u(C0::m(1,...$r));return [$a,$r,$fw];}
function f2($a,?int $b=null,string ...$r){snap(func_num_args(),func_get_args());$fw=null;if(func_num_args()>1)throw new Exception('b2');return [$a,$b,$r,$fw];}
class C3{static function m(...$r){snap(func_num_args(),func_get_args());$fw=null;return [$r,$fw];}}
class C4{function m($a,mixed $b,?int ...$r){snap(func_num_args(),func_get_args());$fw=null;if(count(func_get_args())%2)throw new Exception('b4');return [$a,$b,$r,$fw];}}
function f5(?int $a=null,array ...$r){snap(func_num_args(),func_get_args());$fw=u(f2(1,...$r));return [$a,$r,$fw];}
class C6{function __invoke(int $a=3,...$r){snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(1,...$r);})('f2'));return [$a,$r,$fw];}}
function f7(?int $a,string ...$r){snap(func_num_args(),func_get_args());ksort($r);snap(func_num_args(),func_get_args());$fw=u(f2(...func_get_args()));yield [$a,$r,$fw];}
function f8(int $a,string $b='s',int|float ...$r){snap(func_num_args(),func_get_args());$fw=null;if(count(func_get_args())%2)throw new Exception('b8');return [$a,$b,$r,$fw];}
t(function(){$v0='5';$w0=0;$r=call_user_func_array('f8',[&$v0,'b'=>&$w0]);return $r;});
t(function(){$v0='x';$v2='5';$w0=[1];$w1=null;$r=(function($f)use(&$v0,&$v2,&$w0,&$w1){return $f(...[$v0,new ArrayObject([1]),$v2],...['x'=>$w0,'a'=>$w1]);})(f5(...));return $r;});
t(function(){$r=(function($f){return $f(...[],...[]);})(new C6);return $r;});
t(function(){$w0=true;$w1='5 apples';$r=f2(a:$w0,x:$w1);return $r;});
t(function(){$r=(function($f){return $f(...[],...[]);})(f5(...));return $r;});
t(function(){$v0=7;$w0=0;$w1=2.5;$r=(function($f)use(&$v0,&$w0,&$w1){return $f(...[$v0],...['k'=>$w0,'b'=>$w1]);})([new C4,'m']);return $r;});
t(function(){$v0='5 apples';$v1='1.5';$w0='5';$w1=1;$w2='x';$w3=true;$r=(function($f)use(&$v0,&$v1,&$w0,&$w1,&$w2,&$w3){return $f(...[$v0,$v1,'x'=>$w0,'a'=>$w1,'z'=>$w2,'b'=>$w3]);})('f8');return $r;});
t(function(){$v0='5 apples';$v1='5 apples';$w0=7;$w1=true;$r=f7($v0,$v1,x:$w0,k:$w1);return $r;});
t(function(){$r=call_user_func_array(new C6,[]);return $r;});
t(function(){$v0=2.5;$r=call_user_func_array(new C6,[$v0]);return $r;});
t(function(){$r=C3::m();return $r;});
t(function(){$v0='1.5';$v1=0;$w1=7;$w2=true;$r=(function($f)use(&$v0,&$v1,&$w1,&$w2){return $f(...[$v0,$v1],...['y'=>new ArrayObject([1]),'x'=>$w1,'a'=>$w2]);})('f7');return $r;});
t(function(){$v0=true;$v1='1.5';$w0=7;$r=(function($f)use(&$v0,&$v1,&$w0){return $f(...[$v0,$v1,'a'=>$w0]);})(new C6);return $r;});
t(function(){$w1=1;$r=(function($f)use(&$w1){return $f(...['x'=>new ArrayObject([1]),'z'=>&$w1]);})('C3::m');return $r;});
t(function(){$v0='x';$v1=3.0;$w0='5';$r=(function($f)use(&$v0,&$v1,&$w0){return $f(...[$v0,$v1],...['k'=>$w0]);})('f2');return $r;});
t(function(){$w0=3.0;$r=f2(y:$w0);return $r;});
t(function(){$w0='1.5';$r=(function($f)use(&$w0){return $f(...[new ArrayObject([1])],...['x'=>$w0]);})(new C6);return $r;});
t(function(){$w0=0;$r=call_user_func_array(f5(...),['a'=>$w0]);return $r;});
t(function(){$r=(function($f){return $f(...[]);})('C3::m');return $r;});
t(function(){$v0=true;$v1=7;$v2='1.5';$r=call_user_func_array('f2',[$v0,$v1,$v2]);return $r;});
t(function(){$v0=0;$w0=1;$w1='1.5';$w2=null;$r=call_user_func_array(new C6,[&$v0,'a'=>&$w0,'x'=>&$w1,'k'=>&$w2]);return $r;});
t(function(){$r=f8(...[],...[]);return $r;});
t(function(){$v0=7;$w0=7;$r=call_user_func_array([new C4,'m'],[$v0,'y'=>$w0]);return $r;});
t(function(){$w0=1;$r=C3::m(...[],...['z'=>$w0]);return $r;});
t(function(){$w0='x';$r=f7(...['a'=>$w0]);return $r;});
t(function(){$v0='1.5';$v1='5';$v2=2.5;$w0=1;$w1=3.0;$w3=2.5;$r=call_user_func_array('f2',[$v0,$v1,$v2,'b'=>$w0,'y'=>$w1,'x'=>new ArrayObject([1]),'a'=>$w3]);return $r;});
t(function(){$w0='x';$w2='5 apples';$r=f2(a:$w0,k:new ArrayObject([1]),b:$w2);return $r;});
t(function(){$v0=null;$v1=3.0;$w0='x';$r=f7(...[$v0,$v1,'y'=>$w0]);return $r;});
t(function(){$v0='x';$w0='x';$r=(function($f)use(&$v0,&$w0){return $f(...[&$v0],...['a'=>&$w0]);})([new C4,'m']);return $r;});
t(function(){$r=call_user_func_array('C3::m',[]);return $r;});
t(function(){$v0='1.5';$r=C3::m(...[$v0],...[]);return $r;});
t(function(){$v0=1;$v1='5 apples';$w0=[1];$w1=null;$r=call_user_func_array(new C6,[$v0,$v1,'z'=>$w0,'a'=>$w1]);return $r;});
t(function(){$w0=2.5;$w1=true;$r=(function($f)use(&$w0,&$w1){return $f(...[new ArrayObject([1])],...['y'=>$w0,'x'=>$w1]);})(new C6);return $r;});
t(function(){$v0=1;$v1=2.5;$w0=null;$w1=null;$r=(new C4)->m(...[&$v0,&$v1,'a'=>&$w0,'x'=>&$w1]);return $r;});
t(function(){$v0='x';$w0=2.5;$r=f2($v0,x:$w0);return $r;});
t(function(){$v0=3.0;$v1='5 apples';$r=call_user_func_array('f2',[$v0,$v1]);return $r;});
t(function(){$v0=7;$v1=null;$w0=7;$r=C3::m($v0,$v1,k:$w0);return $r;});
t(function(){$v0=7;$w0=7;$w1=null;$w2=3.0;$r=call_user_func_array(new C6,[$v0,'z'=>$w0,'k'=>$w1,'a'=>$w2]);return $r;});
t(function(){$v1='1.5';$v2='5';$w0=null;$r=f7(new ArrayObject([1]),$v1,$v2,z:$w0);return $r;});
t(function(){$v0='1.5';$r=f2(...[&$v0]);return $r;});
