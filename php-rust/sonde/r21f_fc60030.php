<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='snap'||$n==='u')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function snap($n,$a){$GLOBALS['B'][]=$n.json_encode(nz($a)).'<'.fr(debug_backtrace()).'>';}
function u($r){return $r instanceof Generator?['G',nz(iterator_to_array($r,false))]:nz($r);}
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']=[];$l='-';try{$r=u($f());$o="ok ".json_encode($r);}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=fr($e->getTrace());}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",implode(' ; ',$GLOBALS['B']),"\n";}

function f0(){snap(func_num_args(),func_get_args());$fw=null;yield [$fw];}
class C1{function m(string $a,$b,...$r){snap(func_num_args(),func_get_args());$fw=u(f0(...$r));return [$a,$b,$r,$fw];}}
$GLOBALS['f2']=function($a,$b,int|float ...$r){snap(func_num_args(),func_get_args());$fw=u(f0(...['p'=>2],...$r));return [$a,$b,$r,$fw];};
class C3{function m(...$r){snap(func_num_args(),func_get_args());$fw=u(call_user_func_array('f0',$r));return [$r,$fw];}}
function f4(array $a){snap(func_num_args(),func_get_args());$fw=u((new C1)->m(q:1));if(count(func_get_args())%2)throw new Exception('b4');yield [$a,$fw];}
function f5(string $a='s'){snap(func_num_args(),func_get_args());$fw=null;return [$a,$fw];}
class C6{function __invoke(array ...$r){snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(...$r,...['p'=>2]);})('f5'));return [$r,$fw];}}
function f7(?int $a){snap(func_num_args(),func_get_args());$fw=u((function($f){return $f(1,...['p'=>2]);})($GLOBALS['f2']));return [$a,$fw];}
function f8(mixed $a,...$r){snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(1,...$r);})(new C6));return [$a,$r,$fw];}
t(function(){$v0='1.5';$r=call_user_func_array(f8(...),[&$v0]);return $r;});
t(function(){$r=call_user_func_array('f4',[]);return $r;});
t(function(){$r=call_user_func_array(new C6,[]);return $r;});
t(function(){$r=f4(...[],...[]);return $r;});
t(function(){$w0=0;$r=call_user_func_array('f4',['a'=>&$w0]);return $r;});
t(function(){$v0=7;$v1=1;$w0=1;$r=(function($f)use(&$v0,&$v1,&$w0){return $f(...[$v0,$v1],...['a'=>$w0]);})($GLOBALS['f2']);return $r;});
t(function(){$v0=3.0;$r=f4(...[$v0],...['k'=>new ArrayObject([1])]);return $r;});
t(function(){$v0=2.5;$r=(new C3)->m($v0);return $r;});
t(function(){$r=(function($f){return $f(...[new ArrayObject([1])]);})([new C3,'m']);return $r;});
t(function(){$r=f7(...[],...[]);return $r;});
t(function(){$w0=null;$w1=0;$w2='5';$w3=[1];$r=f5(...['z'=>&$w0,'y'=>&$w1,'x'=>&$w2,'a'=>&$w3]);return $r;});
t(function(){$v0='x';$v1=7;$v2='5 apples';$r=(function($f)use(&$v0,&$v1,&$v2){return $f(...[$v0,$v1,$v2]);})($GLOBALS['f2']);return $r;});
t(function(){$v0=3.0;$w0='5 apples';$w1='5 apples';$r=(function($f)use(&$v0,&$w0,&$w1){return $f(...[&$v0],...['a'=>&$w0,'y'=>&$w1]);})('f4');return $r;});
t(function(){$v0=3.0;$w0=true;$r=call_user_func_array(f8(...),[$v0,'a'=>$w0]);return $r;});
t(function(){$v0=2.5;$v1='x';$v2='5';$w0=true;$w1='5';$w2='1.5';$w3=null;$r=call_user_func_array($GLOBALS['f2'],[$v0,$v1,$v2,'k'=>$w0,'b'=>$w1,'x'=>$w2,'a'=>$w3]);return $r;});
t(function(){$v0=3.0;$r=(function($f)use(&$v0){return $f(...[$v0]);})('f4');return $r;});
t(function(){$w0=7;$r=(function($f)use(&$w0){return $f(...['x'=>$w0]);})(f8(...));return $r;});
t(function(){$v0='5 apples';$r=(function($f)use(&$v0){return $f(...[&$v0]);})('f7');return $r;});
t(function(){$v0=true;$w0=0;$r=(function($f)use(&$v0,&$w0){return $f(...[&$v0],...['a'=>&$w0]);})('f4');return $r;});
t(function(){$v0='5 apples';$w0='5 apples';$r=(function($f)use(&$v0,&$w0){return $f(...[$v0],...['a'=>$w0]);})('f7');return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f2'],[]);return $r;});
t(function(){$w0='5';$w1='x';$r=f5(a:$w0,z:$w1);return $r;});
t(function(){$w0=null;$r=(function($f)use(&$w0){return $f(...[],...['a'=>$w0]);})('f5');return $r;});
t(function(){$v0='5 apples';$r=call_user_func_array($GLOBALS['f2'],[&$v0]);return $r;});
t(function(){$v0=1;$w0=7;$w1=1;$r=(function($f)use(&$v0,&$w0,&$w1){return $f(...[$v0,'a'=>$w0,'z'=>$w1]);})($GLOBALS['f2']);return $r;});
t(function(){$v1=7;$r=call_user_func_array($GLOBALS['f2'],[new ArrayObject([1]),&$v1]);return $r;});
t(function(){$r=(new C3)->m(...[new ArrayObject([1])],...[]);return $r;});
t(function(){$w0=2.5;$w1=0;$r=call_user_func_array(f8(...),['x'=>$w0,'k'=>$w1]);return $r;});
t(function(){$w0=true;$r=(function($f)use(&$w0){return $f(...['y'=>$w0]);})(new C6);return $r;});
t(function(){$w0=1;$r=(new C3)->m(x:$w0);return $r;});
t(function(){$r=call_user_func_array(new C6,[]);return $r;});
t(function(){$v0='5 apples';$r=f8(...[$v0],...[]);return $r;});
t(function(){$r=f8(new ArrayObject([1]));return $r;});
t(function(){$v0=null;$v1=true;$r=(function($f)use(&$v0,&$v1){return $f(...[$v0,$v1],...[]);})($GLOBALS['f2']);return $r;});
t(function(){$w0=3.0;$r=call_user_func_array('f5',['a'=>$w0]);return $r;});
t(function(){$r=(function($f){return $f(...[],...[]);})(f8(...));return $r;});
t(function(){$v0=7;$w0=7;$w1=null;$w2='x';$r=(function($f)use(&$v0,&$w0,&$w1,&$w2){return $f(...[$v0,'y'=>$w0,'a'=>$w1,'x'=>$w2]);})($GLOBALS['f2']);return $r;});
t(function(){$r=f7();return $r;});
t(function(){$v0='1.5';$r=(function($f)use(&$v0){return $f(...[$v0],...[]);})('f7');return $r;});
t(function(){$w0='1.5';$w1=7;$w2=0;$r=(new C3)->m(y:$w0,k:$w1,z:$w2);return $r;});
