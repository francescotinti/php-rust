<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='snap'||$n==='u')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function snap($n,$a){$GLOBALS['B'][]=$n.json_encode(nz($a)).'<'.fr(debug_backtrace()).'>';}
function u($r){return $r instanceof Generator?['G',nz(iterator_to_array($r,false))]:nz($r);}
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']=[];$l='-';try{$r=u($f());$o="ok ".json_encode($r);}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=fr($e->getTrace());}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",implode(' ; ',$GLOBALS['B']),"\n";}

function f0(){snap(func_num_args(),func_get_args());$fw=null;return [$fw];}
function f1(array $a=[9],string|float ...$r){snap(func_num_args(),func_get_args());$r[]=7;snap(func_num_args(),func_get_args());$fw=u(f0(...['p'=>2],...$r));if(count(func_get_args())%2)throw new Exception('b1');return [$a,$r,$fw];}
function f2($a='d',string $b='s',array ...$r){snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(...$r,...['p'=>2]);})('f0'));if(count(func_get_args())%2)throw new Exception('b2');return [$a,$b,$r,$fw];}
function f3(mixed $a=null,$b='d',string|float ...$r){snap(func_num_args(),func_get_args());$fw=u(call_user_func_array('f2',$r));return [$a,$b,$r,$fw];}
function f4(string $a='s',int ...$r){snap(func_num_args(),func_get_args());$fw=u(f1(...$r));return [$a,$r,$fw];}
function f5(int ...$r){snap(func_num_args(),func_get_args());$fw=u(f1(...$r));return [$r,$fw];}
function f6(...$r){snap(func_num_args(),func_get_args());$fw=null;if(true)throw new Exception('b6');return [$r,$fw];}
$GLOBALS['f7']=function(float $a,string|float ...$r){snap(func_num_args(),func_get_args());$r=array_reverse($r,true);snap(func_num_args(),func_get_args());$fw=null;return [$a,$r,$fw];};
class C8{static function m(int|float ...$r){snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(...['p'=>2],...$r);})($GLOBALS['f7']));if(true)throw new Exception('b8');return [$r,$fw];}}
t(function(){$r=(function($f){return $f(...['y'=>new ArrayObject([1])]);})(['C8','m']);return $r;});
t(function(){$r=(function($f){return $f(...[]);})(['C8','m']);return $r;});
t(function(){$r=f6();return $r;});
t(function(){$v0=7;$v1=0;$v2='1.5';$v3=0;$w0=1;$w1=[1];$w2='x';$w3=0;$r=(function($f)use(&$v0,&$v1,&$v2,&$v3,&$w0,&$w1,&$w2,&$w3){return $f(...[$v0,$v1,$v2,$v3],...['k'=>$w0,'y'=>$w1,'a'=>$w2,'b'=>$w3]);})('f2');return $r;});
t(function(){$v0='5 apples';$w0='x';$w1=null;$w2=[1];$r=(function($f)use(&$v0,&$w0,&$w1,&$w2){return $f(...[&$v0,'y'=>&$w0,'x'=>&$w1,'a'=>&$w2]);})(f4(...));return $r;});
t(function(){$w0='5';$r=(function($f)use(&$w0){return $f(...['y'=>$w0]);})($GLOBALS['f7']);return $r;});
t(function(){$v1=7;$w0=2.5;$w1='5';$r=call_user_func_array('f3',[new ArrayObject([1]),$v1,'b'=>$w0,'a'=>$w1]);return $r;});
t(function(){$r=call_user_func_array(f4(...),['y'=>new ArrayObject([1])]);return $r;});
t(function(){$w0=[1];$w1=2.5;$w2=null;$w3=[1];$r=f3(new ArrayObject([1]),y:$w0,x:$w1,z:$w2,a:$w3);return $r;});
t(function(){$w0='5 apples';$w1=[1];$r=f5(...[],...['k'=>$w0,'y'=>$w1]);return $r;});
t(function(){$w0=true;$w1=3.0;$r=call_user_func_array('f3',['a'=>&$w0,'b'=>&$w1]);return $r;});
t(function(){$v0=[1];$v1=1;$w0=[1];$r=(function($f)use(&$v0,&$v1,&$w0){return $f(...[&$v0,&$v1,'a'=>&$w0]);})($GLOBALS['f7']);return $r;});
t(function(){$r=f2(...[],...[]);return $r;});
t(function(){$v0=[1];$w0='x';$w1='1.5';$w2=true;$r=(function($f)use(&$v0,&$w0,&$w1,&$w2){return $f(...[&$v0,'k'=>&$w0,'b'=>&$w1,'a'=>&$w2]);})('f2');return $r;});
t(function(){$r=(function($f){return $f(...[new ArrayObject([1])]);})('f6');return $r;});
t(function(){$v0=2.5;$v1='5';$w0='5 apples';$r=f6($v0,$v1,z:$w0,x:new ArrayObject([1]));return $r;});
t(function(){$w0='5 apples';$r=(function($f)use(&$w0){return $f(...[],...['k'=>$w0]);})(['C8','m']);return $r;});
t(function(){$v0='5 apples';$w1=[1];$w2='x';$r=f3($v0,x:new ArrayObject([1]),b:$w1,a:$w2);return $r;});
t(function(){$w0=2.5;$r=call_user_func_array('f6',['z'=>$w0]);return $r;});
t(function(){$v0='x';$v1=[1];$w0=null;$r=f4($v0,$v1,a:$w0);return $r;});
t(function(){$r=call_user_func_array(f4(...),[]);return $r;});
t(function(){$r=(function($f){return $f(...[],...[]);})($GLOBALS['f7']);return $r;});
t(function(){$v0='1.5';$v1='5';$w0=[1];$w1=1;$w2=1;$r=call_user_func_array('f2',[&$v0,&$v1,'a'=>&$w0,'b'=>&$w1,'z'=>&$w2]);return $r;});
t(function(){$v0=2.5;$v1='1.5';$w1='5';$r=f2($v0,$v1,a:new ArrayObject([1]),b:$w1);return $r;});
t(function(){$r=f5();return $r;});
t(function(){$v0=[1];$v1=true;$v2=7;$w0=7;$r=call_user_func_array('f2',[$v0,$v1,$v2,'z'=>$w0]);return $r;});
t(function(){$w0=0;$w1=null;$r=(function($f)use(&$w0,&$w1){return $f(...[],...['a'=>$w0,'x'=>$w1]);})(f4(...));return $r;});
t(function(){$r=f6();return $r;});
t(function(){$v0='5 apples';$r=(function($f)use(&$v0){return $f(...[&$v0]);})($GLOBALS['f7']);return $r;});
t(function(){$v0=0;$r=call_user_func_array('f5',[&$v0]);return $r;});
t(function(){$w0=null;$r=f5(...[],...['x'=>$w0]);return $r;});
t(function(){$v0=0;$w0=1;$w1='1.5';$r=call_user_func_array('f2',[&$v0,'b'=>&$w0,'a'=>&$w1]);return $r;});
t(function(){$v0=1;$v1=3.0;$w0=0;$r=call_user_func_array(f4(...),[&$v0,&$v1,'y'=>&$w0,'a'=>new ArrayObject([1])]);return $r;});
t(function(){$w0=7;$r=(function($f)use(&$w0){return $f(...[],...['k'=>$w0]);})('f6');return $r;});
t(function(){$r=call_user_func_array('f5',[]);return $r;});
t(function(){$v0=7;$w0='5';$w1=null;$w2='1.5';$r=call_user_func_array('f3',[$v0,'z'=>$w0,'a'=>$w1,'b'=>$w2]);return $r;});
t(function(){$w0='5';$w1='5 apples';$r=f6(x:$w0,y:$w1);return $r;});
t(function(){$v0=3.0;$r=f6(...[$v0],...[]);return $r;});
t(function(){$v0='5 apples';$r=f2(...[$v0,'a'=>new ArrayObject([1])]);return $r;});
t(function(){$v0='1.5';$r=C8::m(...[$v0]);return $r;});
