<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='snap'||$n==='u')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function snap($n,$a){$GLOBALS['B'][]=$n.json_encode(nz($a)).'<'.fr(debug_backtrace()).'>';}
function u($r){return $r instanceof Generator?['G',nz(iterator_to_array($r,false))]:nz($r);}
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']=[];$l='-';try{$r=u($f());$o="ok ".json_encode($r);}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=fr($e->getTrace());}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",implode(' ; ',$GLOBALS['B']),"\n";}

function f0($a,int|float ...$r){snap(func_num_args(),func_get_args());$fw=null;return [$a,$r,$fw];}
function f1(int ...$r){snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(1,...$r);})(f0(...)));if(count(func_get_args())%2)throw new Exception('b1');return [$r,$fw];}
$GLOBALS['f2']=function(&...$r){snap(func_num_args(),func_get_args());$r=array_reverse($r,true);snap(func_num_args(),func_get_args());$fw=u(f0(...['p'=>2],...$r));return [$r,$fw];};
function f3($a,string|float ...$r){snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(...$r);})('f1'));if(func_num_args()>1)throw new Exception('b3');return [$a,$r,$fw];}
function f4($a,$b,...$r){snap(func_num_args(),func_get_args());$fw=null;return [$a,$b,$r,$fw];}
function f5(mixed $a=null,string|float &...$r){snap(func_num_args(),func_get_args());$fw=null;if(func_num_args()>1)throw new Exception('b5');return [$a,$r,$fw];}
class C6{function __invoke($a='d',int|string $b=4,?int ...$r){snap(func_num_args(),func_get_args());$fw=u(f4(...$r));return [$a,$b,$r,$fw];}}
$GLOBALS['f7']=function(){snap(func_num_args(),func_get_args());$fw=u((function($f){return $f(1,...['p'=>2]);})('f5'));return [$fw];};
function f8(int|float ...$r){snap(func_num_args(),func_get_args());$fw=null;return [$r,$fw];}
t(function(){$w0='5 apples';$w1=2.5;$r=f4(y:$w0,k:$w1);return $r;});
t(function(){$v1='5 apples';$v2=[1];$v3=3.0;$w0=[1];$w1=1;$r=call_user_func_array(new C6,[new ArrayObject([1]),$v1,$v2,$v3,'a'=>$w0,'b'=>$w1]);return $r;});
t(function(){$v0=2.5;$v1=2.5;$r=call_user_func_array('f4',[$v0,$v1]);return $r;});
t(function(){$w0=7;$w1=2.5;$r=(function($f)use(&$w0,&$w1){return $f(...[],...['b'=>$w0,'a'=>$w1]);})(new C6);return $r;});
t(function(){$v0=true;$v1='5 apples';$v2=3.0;$r=call_user_func_array(new C6,[$v0,$v1,$v2]);return $r;});
t(function(){$w0=true;$w1=0;$r=(function($f)use(&$w0,&$w1){return $f(...[],...['a'=>$w0,'x'=>$w1]);})('f3');return $r;});
t(function(){$v0=1;$w0=null;$r=(function($f)use(&$v0,&$w0){return $f(...[$v0],...['b'=>$w0]);})('f4');return $r;});
t(function(){$v0=null;$w0='x';$r=f4($v0,b:$w0);return $r;});
t(function(){$v0='5 apples';$w0=3.0;$w1=2.5;$r=(function($f)use(&$v0,&$w0,&$w1){return $f(...[$v0,'a'=>$w0,'y'=>$w1]);})('f5');return $r;});
t(function(){$v0=7;$w0=2.5;$r=f3($v0,a:$w0);return $r;});
t(function(){$w0=[1];$r=(function($f)use(&$w0){return $f(...['z'=>$w0]);})($GLOBALS['f7']);return $r;});
t(function(){$v1='5';$v2=[1];$w0='1.5';$w2='5';$r=(function($f)use(&$v1,&$v2,&$w0,&$w2){return $f(...[new ArrayObject([1]),$v1,$v2],...['z'=>$w0,'a'=>new ArrayObject([1]),'b'=>$w2]);})(new C6);return $r;});
t(function(){$r=(function($f){return $f(...[],...[]);})($GLOBALS['f7']);return $r;});
t(function(){$w0=2.5;$r=(function($f)use(&$w0){return $f(...['z'=>$w0]);})('f8');return $r;});
t(function(){$v0=1;$w0='5 apples';$w1=3.0;$r=(function($f)use(&$v0,&$w0,&$w1){return $f(...[$v0],...['z'=>$w0,'x'=>$w1]);})('f8');return $r;});
t(function(){$r=f8();return $r;});
t(function(){$v0=null;$v1='5';$w0=true;$w1=7;$w2=3.0;$r=call_user_func_array(new C6,[$v0,$v1,'b'=>$w0,'y'=>$w1,'a'=>$w2]);return $r;});
t(function(){$v0=null;$v1=3.0;$w0='x';$w2=3.0;$r=(function($f)use(&$v0,&$v1,&$w0,&$w2){return $f(...[$v0,$v1,'z'=>$w0,'x'=>new ArrayObject([1]),'a'=>$w2]);})(new C6);return $r;});
t(function(){$v0=3.0;$w0=null;$r=f3(...[$v0,'a'=>$w0]);return $r;});
t(function(){$v0=0;$v1=2.5;$w0='1.5';$w1=3.0;$w2='5 apples';$w3=true;$r=(function($f)use(&$v0,&$v1,&$w0,&$w1,&$w2,&$w3){return $f(...[$v0,$v1,'y'=>$w0,'a'=>$w1,'b'=>$w2,'z'=>$w3]);})(new C6);return $r;});
t(function(){$w0=2.5;$w1='x';$w2=0;$r=f4(...['k'=>&$w0,'b'=>&$w1,'a'=>&$w2]);return $r;});
t(function(){$w0=7;$r=f8(...['z'=>$w0]);return $r;});
t(function(){$v0=0;$w0='x';$w1='5 apples';$r=(function($f)use(&$v0,&$w0,&$w1){return $f(...[&$v0,'y'=>&$w0,'k'=>&$w1,'z'=>new ArrayObject([1])]);})('f5');return $r;});
t(function(){$v0='5 apples';$w0=3.0;$w1=2.5;$w2=null;$w3=null;$r=f4(...[$v0,'a'=>$w0,'x'=>$w1,'b'=>$w2,'y'=>$w3]);return $r;});
t(function(){$v0=1;$r=(function($f)use(&$v0){return $f(...[$v0]);})('f5');return $r;});
t(function(){$r=(function($f){return $f(...[]);})('f8');return $r;});
t(function(){$w0=3.0;$w1=0;$r=call_user_func_array('f3',['k'=>$w0,'y'=>$w1,'z'=>new ArrayObject([1])]);return $r;});
t(function(){$v0='5';$v1='5 apples';$r=(function($f)use(&$v0,&$v1){return $f(...[&$v0,&$v1],...[]);})($GLOBALS['f7']);return $r;});
t(function(){$w0=0;$w1=3.0;$r=(function($f)use(&$w0,&$w1){return $f(...['x'=>$w0,'k'=>$w1]);})($GLOBALS['f2']);return $r;});
t(function(){$w0=1;$w1=1;$w2='1.5';$r=(function($f)use(&$w0,&$w1,&$w2){return $f(...[],...['k'=>&$w0,'z'=>&$w1,'x'=>&$w2]);})($GLOBALS['f7']);return $r;});
t(function(){$w0='5';$r=call_user_func_array('f5',['a'=>$w0]);return $r;});
t(function(){$w0=null;$r=call_user_func_array('f3',['x'=>$w0]);return $r;});
t(function(){$v0=true;$v1='5 apples';$r=call_user_func_array(new C6,[$v0,$v1]);return $r;});
t(function(){$v0=null;$w0=7;$r=f5(...[&$v0],...['a'=>&$w0]);return $r;});
t(function(){$v0=0;$v1='5';$w0=3.0;$r=call_user_func_array('f3',[&$v0,&$v1,'y'=>&$w0]);return $r;});
t(function(){$r=(function($f){return $f(...[],...[]);})($GLOBALS['f2']);return $r;});
t(function(){$v0=1;$w0=1;$w1=3.0;$r=f3(...[$v0],...['a'=>$w0,'k'=>$w1]);return $r;});
t(function(){$w0=7;$r=call_user_func_array($GLOBALS['f7'],['k'=>&$w0]);return $r;});
t(function(){$v0=0;$w0='x';$r=(function($f)use(&$v0,&$w0){return $f(...[$v0,'x'=>$w0]);})(new C6);return $r;});
t(function(){$v0=0;$r=call_user_func_array('f3',[$v0]);return $r;});
