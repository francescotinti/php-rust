<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='snap'||$n==='u')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function snap($n,$a){$GLOBALS['B'][]=$n.json_encode(nz($a)).'<'.fr(debug_backtrace()).'>';}
function u($r){return $r instanceof Generator?['G',nz(iterator_to_array($r,false))]:nz($r);}
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']=[];$l='-';try{$r=u($f());$o="ok ".json_encode($r);}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=fr($e->getTrace());}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",implode(' ; ',$GLOBALS['B']),"\n";}

class C0{function m(?int ...$r){snap(func_num_args(),func_get_args());$r=array_reverse($r,true);snap(func_num_args(),func_get_args());$fw=null;return [$r,$fw];}}
class C1{public $v;function __construct(string ...$r){snap(func_num_args(),func_get_args());$fw=u((new C0)->m(...$r));$this->v=[$r,$fw];}}
class C2{static function m(){snap(func_num_args(),func_get_args());$fw=u((function($f){return $f(...[]);})([new C0,'m']));return [$fw];}}
class C3{static function m(?int $a,int ...$r){snap(func_num_args(),func_get_args());$fw=null;return [$a,$r,$fw];}}
function f4(?int $a=null,...$r){snap(func_num_args(),func_get_args());$fw=u(C2::m(...func_get_args()));return [$a,$r,$fw];}
function f5(string ...$r){snap(func_num_args(),func_get_args());$fw=null;yield [$r,$fw];}
class C6{function m(int|string $a=4,...$r){snap(func_num_args(),func_get_args());$fw=u(C3::m(...func_get_args()));if(func_num_args()>1)throw new Exception('b6');return [$a,$r,$fw];}}
function f7($a,string|float ...$r){snap(func_num_args(),func_get_args());$fw=u((new C0)->m(1,...$r));return [$a,$r,$fw];}
class C8{static function m($a,string|float ...$r){snap(func_num_args(),func_get_args());$fw=u(f4(...$r,q:1));return [$a,$r,$fw];}}
t(function(){$r=C2::m();return $r;});
t(function(){$v0=7;$w1=3.0;$w2=2.5;$r=f7($v0,z:new ArrayObject([1]),a:$w1,x:$w2);return $r;});
t(function(){$v0='x';$v1='x';$w0='x';$r=(new C6)->m($v0,$v1,a:$w0);return $r;});
t(function(){$v0=1;$r=(new C6)->m($v0);return $r;});
t(function(){$v0='5';$v1='5';$v2='1.5';$r=C3::m(...[&$v0,&$v1,&$v2],...[]);return $r;});
t(function(){$w0=2.5;$r=C2::m(...[],...['y'=>$w0]);return $r;});
t(function(){$w0='5 apples';$w1='5';$w2=true;$r=C3::m(...[],...['y'=>$w0,'z'=>$w1,'a'=>$w2]);return $r;});
t(function(){$v0=true;$r=f5($v0);return $r;});
t(function(){$r=(function($f){return $f(...[],...[]);})('f5');return $r;});
t(function(){$v0=1;$w0='x';$w1=null;$w2=true;$w3=[1];$r=(function($f)use(&$v0,&$w0,&$w1,&$w2,&$w3){return $f(...[&$v0,'y'=>&$w0,'x'=>&$w1,'a'=>&$w2,'k'=>&$w3]);})([new C6,'m']);return $r;});
t(function(){$v0=true;$v1='5 apples';$r=f5($v0,$v1);return $r;});
t(function(){$w0='1.5';$w1='1.5';$w2='1.5';$r=f7(a:$w0,x:$w1,z:$w2);return $r;});
t(function(){$v0=0;$w0=0;$r=(function($f)use(&$v0,&$w0){return $f(...[$v0],...['a'=>$w0]);})('f4');return $r;});
t(function(){$r=(function($f){return $f(...[]);})(['C8','m']);return $r;});
t(function(){$v0='5 apples';$r=call_user_func_array(['C8','m'],[$v0]);return $r;});
t(function(){$r=C2::m();return $r;});
t(function(){$v0=7;$v1=3.0;$r=(new C6)->m(...[&$v0,&$v1],...[]);return $r;});
t(function(){$v0=2.5;$v1=7;$w0=7;$w1=[1];$r=f4($v0,$v1,a:$w0,x:$w1);return $r;});
t(function(){$w0=null;$r=call_user_func_array(['C2','m'],['k'=>$w0]);return $r;});
t(function(){$w0='1.5';$r=call_user_func_array(['C2','m'],['z'=>$w0]);return $r;});
t(function(){$w0=1;$r=(new C6)->m(...['a'=>$w0]);return $r;});
t(function(){$w0=1;$w1=2.5;$w2=3.0;$r=C2::m(k:$w0,z:$w1,y:$w2);return $r;});
t(function(){$v1=[1];$r=f7(...[new ArrayObject([1]),$v1],...[]);return $r;});
t(function(){$r=(function($f){return $f(...[],...[]);})('C3::m');return $r;});
t(function(){$v0='5 apples';$v1='5';$w0=null;$w1=null;$r=f7(...[$v0,$v1,'k'=>$w0,'a'=>$w1]);return $r;});
t(function(){$w0=2.5;$w1=null;$r=f4(x:$w0,a:$w1);return $r;});
t(function(){$w1='5';$r=(new C6)->m(y:new ArrayObject([1]),k:$w1);return $r;});
t(function(){$r=f4();return $r;});
t(function(){$w0='5';$w2='5 apples';$w3=0;$r=call_user_func_array('f4',['z'=>$w0,'a'=>new ArrayObject([1]),'y'=>$w2,'k'=>$w3]);return $r;});
t(function(){$r=call_user_func_array('f7',[]);return $r;});
t(function(){$v0=7;$r=call_user_func_array([new C6,'m'],[$v0]);return $r;});
t(function(){$r=call_user_func_array(['C2','m'],[]);return $r;});
t(function(){$r=f5();return $r;});
t(function(){$v0=7;$v1=true;$w0=true;$r=C3::m(...[$v0,$v1],...['a'=>$w0]);return $r;});
t(function(){$w0=true;$r=C2::m(...[],...['y'=>&$w0]);return $r;});
t(function(){$v0='5 apples';$v1=1;$v2=[1];$r=C3::m(...[$v0,$v1,$v2]);return $r;});
t(function(){$w0=[1];$w1=[1];$r=(function($f)use(&$w0,&$w1){return $f(...[new ArrayObject([1])],...['a'=>$w0,'x'=>$w1]);})('f4');return $r;});
t(function(){$w0=true;$w1=3.0;$r=f7(y:$w0,x:$w1);return $r;});
t(function(){$w0=0;$r=call_user_func_array(['C2','m'],['z'=>&$w0]);return $r;});
t(function(){$w0=3.0;$r=(new C6)->m(a:$w0);return $r;});
