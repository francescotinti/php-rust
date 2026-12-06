<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='snap'||$n==='u')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function snap($n,$a){$GLOBALS['B'][]=$n.json_encode(nz($a)).'<'.fr(debug_backtrace()).'>';}
function u($r){return $r instanceof Generator?['G',nz(iterator_to_array($r,false))]:nz($r);}
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']=[];$l='-';try{$r=u($f());$o="ok ".json_encode($r);}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=fr($e->getTrace());}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",implode(' ; ',$GLOBALS['B']),"\n";}

function f0($a,int $b=3){snap(func_num_args(),func_get_args());$fw=null;if(count(func_get_args())%2)throw new Exception('b0');return [$a,$b,$fw];}
class C1{function __invoke($a,int|string $b,string ...$r){snap(func_num_args(),func_get_args());$fw=null;return [$a,$b,$r,$fw];}}
$GLOBALS['f2']=function(mixed $a,int $b){snap(func_num_args(),func_get_args());$fw=u(f0(...func_get_args()));return [$a,$b,$fw];};
function f3(...$r){snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(...$r,...['p'=>2]);})($GLOBALS['f2']));yield [$r,$fw];}
class C4{function m(?int $a,array ...$r){snap(func_num_args(),func_get_args());$fw=null;return [$a,$r,$fw];}}
class C5{public $v;function __construct(array $a,int|float ...$r){snap(func_num_args(),func_get_args());$fw=u(f3(...func_get_args()));$this->v=[$a,$r,$fw];}}
function f6(mixed $a,$b,float ...$r){snap(func_num_args(),func_get_args());$fw=u(call_user_func_array(new C1,$r));yield [$a,$b,$r,$fw];}
function f7(...$r){snap(func_num_args(),func_get_args());$fw=null;return [$r,$fw];}
class C8{function __invoke(...$r){snap(func_num_args(),func_get_args());$fw=u(call_user_func_array(f0(...),$r));if(count(func_get_args())%2)throw new Exception('b8');return [$r,$fw];}}
t(function(){$v0='1.5';$w0='x';$r=call_user_func_array($GLOBALS['f2'],[$v0,'a'=>$w0]);return $r;});
t(function(){$v0='5 apples';$v1='1.5';$w0=2.5;$w1=3.0;$r=f6($v0,$v1,a:$w0,b:$w1);return $r;});
t(function(){$v0=[1];$v1=[1];$v2=[1];$w0='5 apples';$w1='1.5';$r=call_user_func_array([new C4,'m'],[$v0,$v1,$v2,'a'=>$w0,'y'=>$w1]);return $r;});
t(function(){$v0=3.0;$w0=7;$w1='5';$r=(function($f)use(&$v0,&$w0,&$w1){return $f(...[$v0,'k'=>$w0,'x'=>$w1]);})(new C8);return $r;});
t(function(){$v0='5';$w0='5 apples';$r=(function($f)use(&$v0,&$w0){return $f(...[&$v0,'y'=>&$w0]);})('f3');return $r;});
t(function(){$v0='5';$w0='x';$w1=3.0;$w2=2.5;$w3=[1];$r=call_user_func_array('f6',[$v0,'k'=>$w0,'a'=>$w1,'b'=>$w2,'y'=>$w3]);return $r;});
t(function(){$v0=1;$v1='1.5';$w0='5';$w1=2.5;$r=call_user_func_array($GLOBALS['f2'],[$v0,$v1,'b'=>$w0,'a'=>$w1,'k'=>new ArrayObject([1]),'y'=>new ArrayObject([1])]);return $r;});
t(function(){$v0='x';$r=(function($f)use(&$v0){return $f(...[&$v0],...[]);})(new C8);return $r;});
t(function(){$r=call_user_func_array(new C8,[]);return $r;});
t(function(){$v0=0;$r=f3(...[$v0]);return $r;});
t(function(){$v0='x';$w0=null;$w1=2.5;$w2='5';$w3='5';$r=(new C5($v0,z:$w0,a:$w1,k:$w2,x:$w3))->v;return $r;});
t(function(){$w0='5 apples';$r=call_user_func_array($GLOBALS['f2'],['y'=>$w0]);return $r;});
t(function(){$w0='5';$r=(function($f)use(&$w0){return $f(...[],...['y'=>$w0]);})(new C8);return $r;});
t(function(){$w0='1.5';$r=(new C5(a:$w0))->v;return $r;});
t(function(){$r=(new C4)->m();return $r;});
t(function(){$v0=[1];$w0=7;$w1='5';$w2='x';$r=(function($f)use(&$v0,&$w0,&$w1,&$w2){return $f(...[&$v0,'b'=>&$w0,'z'=>&$w1,'a'=>&$w2]);})($GLOBALS['f2']);return $r;});
t(function(){$w0='5';$r=f3(...[],...['y'=>$w0]);return $r;});
t(function(){$r=call_user_func_array(f7(...),[]);return $r;});
t(function(){$v0=true;$v1=[1];$r=(new C5($v0,$v1))->v;return $r;});
t(function(){$r=f7(...[]);return $r;});
t(function(){$w0=[1];$w1=0;$w2=7;$r=(new C5(...['a'=>&$w0,'k'=>&$w1,'z'=>&$w2]))->v;return $r;});
t(function(){$w0='5';$r=(new C5(new ArrayObject([1]),a:$w0))->v;return $r;});
t(function(){$r=(function($f){return $f(...[],...[]);})(new C8);return $r;});
t(function(){$v0=[1];$v1=null;$w0=3.0;$w1='5 apples';$r=(new C5(...[$v0,$v1],...['z'=>$w0,'k'=>$w1]))->v;return $r;});
t(function(){$v0=0;$v1=true;$r=(new C5($v0,$v1))->v;return $r;});
t(function(){$v0=3.0;$v1=1;$v2='5 apples';$w0=3.0;$w1='5 apples';$w2=1;$w3=true;$r=(new C5(...[&$v0,&$v1,&$v2],...['y'=>&$w0,'x'=>&$w1,'a'=>&$w2,'k'=>&$w3]))->v;return $r;});
t(function(){$v0=[1];$v1='x';$r=(function($f)use(&$v0,&$v1){return $f(...[&$v0,&$v1],...[]);})(f7(...));return $r;});
t(function(){$v0=0;$r=(new C5(...[&$v0]))->v;return $r;});
t(function(){$r=call_user_func_array(new C8,[]);return $r;});
t(function(){$v0=2.5;$w0=3.0;$r=(function($f)use(&$v0,&$w0){return $f(...[$v0,'b'=>$w0]);})($GLOBALS['f2']);return $r;});
t(function(){$v0='5 apples';$v1=0;$w0=2.5;$w1=1;$w2=null;$r=(function($f)use(&$v0,&$v1,&$w0,&$w1,&$w2){return $f(...[&$v0,&$v1],...['b'=>&$w0,'k'=>&$w1,'a'=>&$w2]);})($GLOBALS['f2']);return $r;});
t(function(){$r=call_user_func_array(new C8,[]);return $r;});
t(function(){$v0=true;$r=(new C5($v0))->v;return $r;});
t(function(){$v0='5 apples';$w0=2.5;$r=(function($f)use(&$v0,&$w0){return $f(...[$v0,'k'=>$w0]);})(f7(...));return $r;});
t(function(){$w0=0;$r=(new C4)->m(...[],...['a'=>$w0]);return $r;});
t(function(){$r=call_user_func_array(new C8,[]);return $r;});
t(function(){$v0=[1];$v1='5 apples';$w0=true;$r=f6(...[$v0,$v1],...['a'=>$w0]);return $r;});
t(function(){$v0=null;$v2=1;$v3='5 apples';$w0=3.0;$w1='x';$w3=2.5;$w4=null;$r=(function($f)use(&$v0,&$v2,&$v3,&$w0,&$w1,&$w3,&$w4){return $f(...[$v0,new ArrayObject([1]),$v2,$v3,'k'=>$w0,'b'=>$w1,'y'=>new ArrayObject([1]),'a'=>$w3,'x'=>$w4]);})('f6');return $r;});
t(function(){$r=(function($f){return $f(...[],...[]);})(new C8);return $r;});
t(function(){$v0='x';$v1=7;$w0='x';$w1=0;$r=call_user_func_array($GLOBALS['f2'],[&$v0,&$v1,'x'=>&$w0,'z'=>&$w1]);return $r;});
