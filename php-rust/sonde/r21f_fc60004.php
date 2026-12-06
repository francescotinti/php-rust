<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='snap'||$n==='u')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function snap($n,$a){$GLOBALS['B'][]=$n.json_encode(nz($a)).'<'.fr(debug_backtrace()).'>';}
function u($r){return $r instanceof Generator?['G',nz(iterator_to_array($r,false))]:nz($r);}
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']=[];$l='-';try{$r=u($f());$o="ok ".json_encode($r);}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=fr($e->getTrace());}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",implode(' ; ',$GLOBALS['B']),"\n";}

function f0(?int ...$r){snap(func_num_args(),func_get_args());$fw=null;return [$r,$fw];}
$GLOBALS['f1']=function(string ...$r){snap(func_num_args(),func_get_args());$fw=u(call_user_func_array('f0',$r));return [$r,$fw];};
class C2{function m(array ...$r){snap(func_num_args(),func_get_args());$fw=null;return [$r,$fw];}}
class C3{static function m(string $a='s',...$r){snap(func_num_args(),func_get_args());$fw=u(call_user_func_array($GLOBALS['f1'],$r));return [$a,$r,$fw];}}
function f4(float ...$r){snap(func_num_args(),func_get_args());$fw=null;if(count(func_get_args())%2)throw new Exception('b4');return [$r,$fw];}
class C5{public $v;function __construct($a='d',string $b='s'){snap(func_num_args(),func_get_args());$fw=u(C3::m(1,p:2));$this->v=[$a,$b,$fw];}}
function f6($a='d'){snap(func_num_args(),func_get_args());$fw=u((function($f){return $f(1,...['p'=>2]);})([new C2,'m']));return [$a,$fw];}
class C7{public $v;function __construct(float $a){snap(func_num_args(),func_get_args());$fw=null;$this->v=[$a,$fw];}}
function f8(int ...$r){snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(...$r);})(f6(...)));return [$r,$fw];}
t(function(){$r=(new C2)->m(...[]);return $r;});
t(function(){$v1=1;$w0=2.5;$r=call_user_func_array(f6(...),[new ArrayObject([1]),$v1,'z'=>$w0]);return $r;});
t(function(){$w0=2.5;$w1='5';$w2=2.5;$r=f8(x:$w0,k:$w1,z:$w2);return $r;});
t(function(){$v0=[1];$w0=null;$r=call_user_func_array('f4',[$v0,'k'=>$w0]);return $r;});
t(function(){$w0=null;$r=f6(a:$w0);return $r;});
t(function(){$r=call_user_func_array('f8',[]);return $r;});
t(function(){$w1='5 apples';$w2='5';$r=(new C7(a:new ArrayObject([1]),k:$w1,y:$w2))->v;return $r;});
t(function(){$r=call_user_func_array('f4',[]);return $r;});
t(function(){$v0='1.5';$v1='5';$w0='5 apples';$r=(new C7(...[$v0,$v1,'a'=>$w0]))->v;return $r;});
t(function(){$v0=true;$r=(new C2)->m(...[&$v0,new ArrayObject([1])],...[]);return $r;});
t(function(){$v0='1.5';$w0=0;$r=f6($v0,a:$w0);return $r;});
t(function(){$v0=true;$r=(new C5(...[&$v0],...[]))->v;return $r;});
t(function(){$r=(new C2)->m(...[],...[]);return $r;});
t(function(){$w0='5 apples';$w1='5';$r=call_user_func_array([new C2,'m'],['y'=>$w0,'z'=>$w1]);return $r;});
t(function(){$r=(function($f){return $f(...[],...[]);})('f8');return $r;});
t(function(){$v0='5';$v1=[1];$r=(function($f)use(&$v0,&$v1){return $f(...[$v0,$v1]);})(['C3','m']);return $r;});
t(function(){$v0='x';$w0=null;$w1='5 apples';$r=(new C5($v0,b:$w0,a:$w1,x:new ArrayObject([1])))->v;return $r;});
t(function(){$v0=7;$w0=true;$w1=true;$r=(new C5(...[$v0],...['b'=>$w0,'x'=>$w1]))->v;return $r;});
t(function(){$w0=1;$w1=[1];$w2=0;$r=(new C7(a:$w0,y:$w1,x:$w2))->v;return $r;});
t(function(){$v0=3.0;$v1='5';$w0=3.0;$r=f4($v0,$v1,x:$w0);return $r;});
t(function(){$r=(function($f){return $f(...[]);})([new C2,'m']);return $r;});
t(function(){$v0=7;$w0='x';$w1='1.5';$w2=7;$r=call_user_func_array(f6(...),[&$v0,'y'=>&$w0,'a'=>&$w1,'k'=>&$w2]);return $r;});
t(function(){$w0=2.5;$r=call_user_func_array('f8',['z'=>$w0]);return $r;});
t(function(){$v0='5';$w0='1.5';$w1='5';$w2=3.0;$w4=null;$r=(new C5(...[$v0],...['z'=>$w0,'y'=>$w1,'a'=>$w2,'k'=>new ArrayObject([1]),'b'=>$w4]))->v;return $r;});
t(function(){$w0=0;$r=(new C7(...['y'=>&$w0]))->v;return $r;});
t(function(){$v0=0;$r=(new C7(...[&$v0]))->v;return $r;});
t(function(){$w0=7;$w1=1;$r=(new C5(...[],...['a'=>$w0,'b'=>$w1]))->v;return $r;});
t(function(){$r=f6();return $r;});
t(function(){$w0=7;$w1=0;$r=(new C2)->m(...[],...['k'=>$w0,'y'=>$w1]);return $r;});
t(function(){$w0=1;$w1=1;$r=C3::m(...['k'=>&$w0,'a'=>&$w1]);return $r;});
t(function(){$v1=0;$w0=3.0;$w1=null;$r=call_user_func_array(['C3','m'],[new ArrayObject([1]),$v1,'k'=>$w0,'a'=>$w1]);return $r;});
t(function(){$w0=3.0;$w1=7;$w2=[1];$r=(function($f)use(&$w0,&$w1,&$w2){return $f(...[],...['y'=>$w0,'z'=>$w1,'x'=>$w2]);})('f4');return $r;});
t(function(){$r=call_user_func_array('f8',[]);return $r;});
t(function(){$v0=3.0;$w0=0;$w1=[1];$r=(new C7(...[$v0],...['y'=>$w0,'a'=>$w1]))->v;return $r;});
t(function(){$r=f8();return $r;});
t(function(){$w0='1.5';$r=(new C2)->m(...[],...['z'=>&$w0]);return $r;});
t(function(){$r=(new C2)->m();return $r;});
t(function(){$v0='x';$v1=[1];$w0='1.5';$w1=true;$r=(function($f)use(&$v0,&$v1,&$w0,&$w1){return $f(...[$v0,$v1,'z'=>$w0,'a'=>$w1]);})(f6(...));return $r;});
t(function(){$w0='5 apples';$w1=0;$r=call_user_func_array('f8',['x'=>$w0,'z'=>$w1]);return $r;});
t(function(){$w0=1;$r=call_user_func_array('f8',['k'=>$w0]);return $r;});
