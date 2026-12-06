<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='snap'||$n==='u')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function snap($n,$a){$GLOBALS['B'][]=$n.json_encode(nz($a)).'<'.fr(debug_backtrace()).'>';}
function u($r){return $r instanceof Generator?['G',nz(iterator_to_array($r,false))]:nz($r);}
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']=[];$l='-';try{$r=u($f());$o="ok ".json_encode($r);}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=fr($e->getTrace());}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",implode(' ; ',$GLOBALS['B']),"\n";}

class C0{public $v;function __construct(int|float ...$r){snap(func_num_args(),func_get_args());$fw=null;$this->v=[$r,$fw];}}
class C1{static function m(...$r){snap(func_num_args(),func_get_args());$fw=u((new C0(...['p'=>2],...$r))->v);return [$r,$fw];}}
$GLOBALS['f2']=function(){snap(func_num_args(),func_get_args());$fw=u(call_user_func_array(['C1','m'],func_get_args()));return [$fw];};
class C3{static function m(?int $a=null,float $b=2.5,...$r){snap(func_num_args(),func_get_args());$fw=null;if(count(func_get_args())%2)throw new Exception('b3');return [$a,$b,$r,$fw];}}
function f4(?int $a=null,int|float ...$r){snap(func_num_args(),func_get_args());$fw=u(C1::m(...['p'=>2],...$r));if(true)throw new Exception('b4');return [$a,$r,$fw];}
function f5(int|float ...$r){snap(func_num_args(),func_get_args());$r[]=7;snap(func_num_args(),func_get_args());$fw=u((new C0(...$r))->v);return [$r,$fw];}
function f6($a,$b){snap(func_num_args(),func_get_args());$fw=u((function($f){return $f(...['p'=>2,'q'=>3]);})('f4'));return [$a,$b,$fw];}
function f7(?int ...$r){snap(func_num_args(),func_get_args());$fw=null;return [$r,$fw];}
function f8(array $a){snap(func_num_args(),func_get_args());$fw=null;return [$a,$fw];}
t(function(){$v0='5';$v1='1.5';$w0=[1];$r=call_user_func_array('f6',[$v0,$v1,'x'=>$w0]);return $r;});
t(function(){$v0='x';$r=call_user_func_array(f8(...),[&$v0]);return $r;});
t(function(){$r=call_user_func_array('f5',['z'=>new ArrayObject([1])]);return $r;});
t(function(){$w0='x';$w1=null;$r=f4(k:$w0,x:$w1);return $r;});
t(function(){$v0='1.5';$w0='5';$w1=true;$w3=3.0;$w4=0;$r=C3::m($v0,y:$w0,x:$w1,b:new ArrayObject([1]),k:$w3,a:$w4);return $r;});
t(function(){$v0='5 apples';$v1=0;$r=(function($f)use(&$v0,&$v1){return $f(...[$v0,$v1]);})('f6');return $r;});
t(function(){$w0=7;$w1=0;$w2=true;$r=f6(x:$w0,b:$w1,z:$w2);return $r;});
t(function(){$r=call_user_func_array('f5',[]);return $r;});
t(function(){$w0=true;$r=(function($f)use(&$w0){return $f(...[],...['y'=>$w0]);})(f7(...));return $r;});
t(function(){$v0=3.0;$r=f4(...[$v0]);return $r;});
t(function(){$w0=1;$r=(function($f)use(&$w0){return $f(...['a'=>$w0]);})(f8(...));return $r;});
t(function(){$v0=true;$r=call_user_func_array($GLOBALS['f2'],[$v0]);return $r;});
t(function(){$w0=1;$w1=null;$r=(function($f)use(&$w0,&$w1){return $f(...[],...['x'=>$w0,'a'=>$w1]);})(f8(...));return $r;});
t(function(){$r=f4();return $r;});
t(function(){$v0=7;$v1=1;$w0=7;$w1=1;$w2=2.5;$w3='1.5';$r=C3::m($v0,$v1,b:$w0,y:$w1,k:$w2,x:$w3);return $r;});
t(function(){$w0=7;$r=call_user_func_array('f5',['z'=>$w0]);return $r;});
t(function(){$w0=true;$w1='5 apples';$r=call_user_func_array($GLOBALS['f2'],['x'=>$w0,'y'=>$w1]);return $r;});
t(function(){$v0=1;$w0=[1];$w1=[1];$w2=[1];$r=call_user_func_array('f6',[$v0,'y'=>$w0,'b'=>$w1,'a'=>$w2]);return $r;});
t(function(){$v0=1;$v1=true;$v2=3.0;$w0='x';$r=call_user_func_array('f4',[&$v0,&$v1,&$v2,'a'=>&$w0]);return $r;});
t(function(){$v0=[1];$w0='5';$w1=[1];$r=f8(...[$v0],...['a'=>$w0,'y'=>$w1]);return $r;});
t(function(){$v0='x';$v1='5';$v2=3.0;$w0=1;$r=f6(...[$v0,$v1,$v2],...['z'=>$w0]);return $r;});
t(function(){$w1=7;$w2=2.5;$r=C3::m(z:new ArrayObject([1]),b:$w1,a:$w2);return $r;});
t(function(){$v0=3.0;$v1=1;$w0='1.5';$w1=3.0;$w3=7;$r=C3::m($v0,$v1,a:$w0,z:$w1,b:new ArrayObject([1]),k:$w3);return $r;});
t(function(){$r=f7(...[],...[]);return $r;});
t(function(){$v0=3.0;$v1='5 apples';$w0='1.5';$w1=[1];$w2='5';$r=f8($v0,$v1,z:$w0,a:$w1,x:$w2);return $r;});
t(function(){$r=f5(...[]);return $r;});
t(function(){$w0='5';$r=(function($f)use(&$w0){return $f(...[],...['z'=>&$w0]);})('f5');return $r;});
t(function(){$v0=[1];$r=(function($f)use(&$v0){return $f(...[&$v0],...[]);})(f8(...));return $r;});
t(function(){$v0=2.5;$v1='x';$w0=0;$w1=0;$r=f5(...[$v0,$v1,'x'=>$w0,'y'=>$w1]);return $r;});
t(function(){$w0='1.5';$r=f5(new ArrayObject([1]),x:$w0);return $r;});
t(function(){$r=f7(...[new ArrayObject([1])]);return $r;});
t(function(){$v0=2.5;$w1='1.5';$w2=0;$r=call_user_func_array(['C3','m'],[$v0,'k'=>new ArrayObject([1]),'a'=>$w1,'b'=>$w2]);return $r;});
t(function(){$w0='5';$w1=1;$w2=1;$r=f8(...[],...['a'=>$w0,'k'=>$w1,'z'=>$w2]);return $r;});
t(function(){$w0=1;$r=f6(b:$w0);return $r;});
t(function(){$w0=true;$r=call_user_func_array($GLOBALS['f2'],['y'=>&$w0]);return $r;});
t(function(){$w0=1;$w1=true;$r=f6(...['a'=>&$w0,'b'=>&$w1]);return $r;});
t(function(){$w0=2.5;$w1='5 apples';$w2=1;$r=(function($f)use(&$w0,&$w1,&$w2){return $f(...['b'=>&$w0,'a'=>&$w1,'z'=>&$w2]);})(['C3','m']);return $r;});
t(function(){$w0='5';$w1=0;$r=f5(x:$w0,y:$w1,z:new ArrayObject([1]));return $r;});
t(function(){$v0=[1];$v1=true;$w0=null;$w1='5';$r=(function($f)use(&$v0,&$v1,&$w0,&$w1){return $f(...[$v0,$v1],...['k'=>$w0,'a'=>$w1]);})('f4');return $r;});
t(function(){$w0=null;$w1='1.5';$r=f5(...[],...['y'=>$w0,'x'=>$w1]);return $r;});
