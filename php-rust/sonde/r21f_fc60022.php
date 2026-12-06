<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='snap'||$n==='u')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function snap($n,$a){$GLOBALS['B'][]=$n.json_encode(nz($a)).'<'.fr(debug_backtrace()).'>';}
function u($r){return $r instanceof Generator?['G',nz(iterator_to_array($r,false))]:nz($r);}
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']=[];$l='-';try{$r=u($f());$o="ok ".json_encode($r);}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=fr($e->getTrace());}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",implode(' ; ',$GLOBALS['B']),"\n";}

class C0{static function m(string|float ...$r){snap(func_num_args(),func_get_args());$fw=null;return [$r,$fw];}}
class C1{function __invoke(?int ...$r){snap(func_num_args(),func_get_args());$fw=u(call_user_func_array(['C0','m'],$r));return [$r,$fw];}}
class C2{static function m(mixed $a,int $b,int|float ...$r){snap(func_num_args(),func_get_args());ksort($r);snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(1,...$r);})(new C1));if(func_num_args()>1)throw new Exception('b2');return [$a,$b,$r,$fw];}}
function f3(int|float ...$r){snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(1,...$r);})(new C1));yield [$r,$fw];}
function f4($a='d',...$r){snap(func_num_args(),func_get_args());$fw=u(C2::m(...$r));if(true)throw new Exception('b4');return [$a,$r,$fw];}
class C5{function __invoke(){snap(func_num_args(),func_get_args());$fw=u(f3(...['p'=>2,'q'=>3]));return [$fw];}}
function f6($a,$b,string|float ...$r){snap(func_num_args(),func_get_args());$fw=null;return [$a,$b,$r,$fw];}
function f7(int|string $a,int|float ...$r){snap(func_num_args(),func_get_args());$fw=u(call_user_func_array(['C0','m'],$r));return [$a,$r,$fw];}
class C8{static function m($a='d',string|float ...$r){snap(func_num_args(),func_get_args());$fw=u(f6(1,...$r));return [$a,$r,$fw];}}
t(function(){$w0=1;$r=f4(...[],...['k'=>$w0]);return $r;});
t(function(){$r=C8::m(...[new ArrayObject([1])],...['k'=>new ArrayObject([1])]);return $r;});
t(function(){$v0=0;$r=call_user_func_array(['C8','m'],[$v0]);return $r;});
t(function(){$v0=true;$v1=[1];$w0=3.0;$w1=3.0;$r=call_user_func_array(['C8','m'],[&$v0,&$v1,'y'=>&$w0,'a'=>&$w1]);return $r;});
t(function(){$r=C2::m(...['b'=>new ArrayObject([1])]);return $r;});
t(function(){$r=f3(...[]);return $r;});
t(function(){$v0='5';$v1='5 apples';$v2=0;$r=call_user_func_array('f6',[$v0,$v1,$v2]);return $r;});
t(function(){$v1=3.0;$r=f4(new ArrayObject([1]),$v1);return $r;});
t(function(){$w0=3.0;$r=f3(x:$w0);return $r;});
t(function(){$v0=2.5;$v1=1;$v2='5 apples';$w0='1.5';$w1='x';$w2=[1];$r=call_user_func_array('f6',[&$v0,&$v1,&$v2,new ArrayObject([1]),'y'=>&$w0,'b'=>&$w1,'k'=>&$w2]);return $r;});
t(function(){$v0='1.5';$w0='5 apples';$r=f7($v0,a:$w0);return $r;});
t(function(){$w0='x';$w2=true;$w3=true;$r=f4(x:$w0,a:new ArrayObject([1]),k:$w2,z:$w3);return $r;});
t(function(){$w0='5 apples';$r=(function($f)use(&$w0){return $f(...['y'=>$w0]);})(new C5);return $r;});
t(function(){$v0='1.5';$w0='5 apples';$r=C8::m(...[$v0,'a'=>$w0]);return $r;});
t(function(){$w0='5 apples';$r=(function($f)use(&$w0){return $f(...['x'=>$w0]);})(['C8','m']);return $r;});
t(function(){$v0=1;$w0=7;$w1='5';$w2=[1];$r=call_user_func_array('f3',[$v0,'y'=>$w0,'x'=>$w1,'k'=>$w2]);return $r;});
t(function(){$r=call_user_func_array(new C5,[]);return $r;});
t(function(){$v0=3.0;$w0=7;$w1='5';$w2='x';$r=(function($f)use(&$v0,&$w0,&$w1,&$w2){return $f(...[&$v0,'x'=>&$w0,'z'=>&$w1,'b'=>&$w2]);})('f6');return $r;});
t(function(){$v0=1;$w0='x';$w1='5 apples';$r=C8::m($v0,y:$w0,a:$w1);return $r;});
t(function(){$r=(function($f){return $f(...[],...[]);})(['C2','m']);return $r;});
t(function(){$w0=true;$r=call_user_func_array('f4',['a'=>$w0]);return $r;});
t(function(){$v0=null;$w0=3.0;$w1='5 apples';$r=(function($f)use(&$v0,&$w0,&$w1){return $f(...[&$v0,'y'=>&$w0,'k'=>&$w1]);})('f4');return $r;});
t(function(){$v1='x';$w0='1.5';$w1=3.0;$w2=7;$w3='x';$w4='5';$r=(function($f)use(&$v1,&$w0,&$w1,&$w2,&$w3,&$w4){return $f(...[new ArrayObject([1]),$v1],...['y'=>$w0,'a'=>$w1,'k'=>$w2,'z'=>$w3,'b'=>$w4]);})(['C2','m']);return $r;});
t(function(){$v0='x';$v1='1.5';$w0='5 apples';$w1=7;$r=(function($f)use(&$v0,&$v1,&$w0,&$w1){return $f(...[$v0,$v1],...['k'=>$w0,'x'=>$w1]);})(['C2','m']);return $r;});
t(function(){$w0=null;$w1=2.5;$r=C2::m(...['k'=>$w0,'b'=>$w1]);return $r;});
t(function(){$w0=7;$r=call_user_func_array(new C5,['z'=>&$w0]);return $r;});
t(function(){$w0='1.5';$r=f7(...['a'=>&$w0]);return $r;});
t(function(){$w0=1;$w1='5';$w2=1;$r=f4(a:$w0,y:$w1,k:$w2);return $r;});
t(function(){$w0='5 apples';$w1=1;$r=f4(...['k'=>$w0,'y'=>$w1]);return $r;});
t(function(){$v0='5';$v1='5';$v2=7;$w0=1;$w1='5';$w2=0;$r=C8::m(...[&$v0,&$v1,&$v2,'y'=>&$w0,'k'=>&$w1,'a'=>&$w2]);return $r;});
t(function(){$v0=3.0;$v1=7;$r=call_user_func_array(f7(...),[$v0,$v1]);return $r;});
t(function(){$r=f3(...[]);return $r;});
t(function(){$w0=null;$r=C8::m(a:$w0);return $r;});
t(function(){$r=f3(...[]);return $r;});
t(function(){$v0='5';$r=C2::m($v0);return $r;});
t(function(){$w0=[1];$r=(function($f)use(&$w0){return $f(...['x'=>&$w0]);})('f3');return $r;});
t(function(){$v0=0;$w0='x';$r=call_user_func_array(f7(...),[$v0,'a'=>$w0]);return $r;});
t(function(){$v1=1;$w0='5';$r=C2::m(...[new ArrayObject([1]),$v1],...['z'=>$w0]);return $r;});
t(function(){$w0='5 apples';$r=C2::m(...['b'=>$w0]);return $r;});
t(function(){$w0='x';$w1='5 apples';$r=call_user_func_array(['C8','m'],['a'=>&$w0,'k'=>&$w1]);return $r;});
