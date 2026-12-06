<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='snap'||$n==='u')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function snap($n,$a){$GLOBALS['B'][]=$n.json_encode(nz($a)).'<'.fr(debug_backtrace()).'>';}
function u($r){return $r instanceof Generator?['G',nz(iterator_to_array($r,false))]:nz($r);}
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']=[];$l='-';try{$r=u($f());$o="ok ".json_encode($r);}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=fr($e->getTrace());}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",implode(' ; ',$GLOBALS['B']),"\n";}

class C0{static function m(float $a,string|float ...$r){snap(func_num_args(),func_get_args());$fw=null;return [$a,$r,$fw];}}
class C1{static function m($a,mixed $b,...$r){snap(func_num_args(),func_get_args());$fw=u(C0::m(...['p'=>2],...$r));if(func_num_args()>1)throw new Exception('b1');return [$a,$b,$r,$fw];}}
class C2{public $v;function __construct(){snap(func_num_args(),func_get_args());$fw=u(C0::m(...func_get_args()));$this->v=[$fw];}}
function f3(int|string $a){snap(func_num_args(),func_get_args());$fw=null;yield [$a,$fw];}
function f4(){snap(func_num_args(),func_get_args());$fw=null;return [$fw];}
function f5(?int ...$r){snap(func_num_args(),func_get_args());$fw=u(C1::m(...$r,q:1));if(true)throw new Exception('b5');return [$r,$fw];}
class C6{static function m(?int $a,array $b,?int ...$r){snap(func_num_args(),func_get_args());$fw=null;return [$a,$b,$r,$fw];}}
class C7{static function m(array $a,...$r){snap(func_num_args(),func_get_args());$fw=u(f5(...$r));return [$a,$r,$fw];}}
class C8{function __invoke(){snap(func_num_args(),func_get_args());$fw=u(f5(...func_get_args()));return [$fw];}}
t(function(){$v0='5 apples';$r=f3(...[$v0],...['a'=>new ArrayObject([1])]);return $r;});
t(function(){$v0=1;$v1=2.5;$w0='5';$w1=0;$r=(function($f)use(&$v0,&$v1,&$w0,&$w1){return $f(...[&$v0,&$v1,'z'=>&$w0,'k'=>&$w1]);})('f3');return $r;});
t(function(){$v0=0;$r=(function($f)use(&$v0){return $f(...[&$v0]);})('f5');return $r;});
t(function(){$w0=1;$w1=true;$r=f5(...['y'=>$w0,'z'=>$w1]);return $r;});
t(function(){$v0='5 apples';$w0=7;$r=(function($f)use(&$v0,&$w0){return $f(...[$v0],...['a'=>$w0]);})('f3');return $r;});
t(function(){$w0=1;$r=f5(y:$w0);return $r;});
t(function(){$v0='1.5';$r=call_user_func_array('f5',[$v0]);return $r;});
t(function(){$w0='5 apples';$r=f3(a:$w0);return $r;});
t(function(){$v0=7;$r=f5($v0);return $r;});
t(function(){$r=f4(...[]);return $r;});
t(function(){$v0=[1];$r=f3($v0);return $r;});
t(function(){$w0='5 apples';$w1='5';$r=C6::m(a:$w0,b:$w1);return $r;});
t(function(){$w0=[1];$w1=2.5;$r=C6::m(...[],...['z'=>$w0,'a'=>$w1]);return $r;});
t(function(){$r=f4(...[]);return $r;});
t(function(){$r=call_user_func_array('f5',[]);return $r;});
t(function(){$v0=true;$w0=null;$r=call_user_func_array('f4',[$v0,'z'=>$w0]);return $r;});
t(function(){$w0=0;$r=(new C2(x:$w0))->v;return $r;});
t(function(){$r=f4(...[],...[]);return $r;});
t(function(){$v0='1.5';$r=f3(...[$v0]);return $r;});
t(function(){$w0=1;$w1=3.0;$r=f3(...['a'=>$w0,'z'=>$w1]);return $r;});
t(function(){$w0=null;$r=(function($f)use(&$w0){return $f(...[],...['x'=>$w0]);})('f5');return $r;});
t(function(){$w0='x';$w1=[1];$r=C6::m(a:$w0,b:$w1);return $r;});
t(function(){$v0=2.5;$r=(new C2(...[$v0],...[]))->v;return $r;});
t(function(){$v0=2.5;$v1='5';$w0=3.0;$r=C6::m(...[$v0,$v1],...['a'=>$w0]);return $r;});
t(function(){$v0=[1];$v1='x';$w0=1;$w1=null;$w2=0;$w3=0;$r=C6::m(...[$v0,$v1,'b'=>$w0,'y'=>$w1,'x'=>$w2,'z'=>$w3]);return $r;});
t(function(){$v0=7;$v1=1;$w0=null;$w1='5 apples';$w2=0;$r=call_user_func_array(['C6','m'],[$v0,$v1,'a'=>$w0,'x'=>$w1,'b'=>$w2]);return $r;});
t(function(){$v0='5 apples';$w0='1.5';$r=C6::m(...[$v0,'a'=>$w0]);return $r;});
t(function(){$w0=0;$r=(new C2(new ArrayObject([1]),z:$w0))->v;return $r;});
t(function(){$v0=7;$v2=[1];$w0=2.5;$r=call_user_func_array('f3',[$v0,new ArrayObject([1]),$v2,'k'=>$w0]);return $r;});
t(function(){$w0=true;$r=f3(y:$w0);return $r;});
t(function(){$r=(new C2(...[],...[]))->v;return $r;});
t(function(){$v0='5';$w0='5 apples';$r=call_user_func_array('f5',[$v0,'y'=>$w0]);return $r;});
t(function(){$r=f5();return $r;});
t(function(){$w0=true;$r=call_user_func_array(['C6','m'],['b'=>$w0]);return $r;});
t(function(){$v0=null;$v1='1.5';$w0=[1];$r=f3(...[&$v0,&$v1,'k'=>&$w0]);return $r;});
t(function(){$r=f4(new ArrayObject([1]));return $r;});
t(function(){$r=(new C2(...[],...[]))->v;return $r;});
t(function(){$v0='1.5';$r=(new C2($v0))->v;return $r;});
t(function(){$r=(function($f){return $f(...[]);})('f3');return $r;});
t(function(){$v0='5';$w0=0;$r=call_user_func_array('f3',[&$v0,'a'=>&$w0]);return $r;});
