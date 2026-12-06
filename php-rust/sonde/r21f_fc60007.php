<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='snap'||$n==='u')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function snap($n,$a){$GLOBALS['B'][]=$n.json_encode(nz($a)).'<'.fr(debug_backtrace()).'>';}
function u($r){return $r instanceof Generator?['G',nz(iterator_to_array($r,false))]:nz($r);}
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']=[];$l='-';try{$r=u($f());$o="ok ".json_encode($r);}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=fr($e->getTrace());}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",implode(' ; ',$GLOBALS['B']),"\n";}

function f0($a='d',?int ...$r){snap(func_num_args(),func_get_args());$fw=null;return [$a,$r,$fw];}
function f1(int $a,$b,...$r){snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(1,...$r);})(f0(...)));return [$a,$b,$r,$fw];}
class C2{function __invoke($a,?int ...$r){snap(func_num_args(),func_get_args());$fw=u(f0(1,...$r));return [$a,$r,$fw];}}
class C3{static function m(array ...$r){snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(...$r);})(new C2));return [$r,$fw];}}
class C4{function __invoke(int ...$r){snap(func_num_args(),func_get_args());$fw=null;return [$r,$fw];}}
function f5(array ...$r){snap(func_num_args(),func_get_args());$fw=u(f0(...func_get_args()));return [$r,$fw];}
$GLOBALS['f6']=function(string $a,...$r){snap(func_num_args(),func_get_args());$fw=null;return [$a,$r,$fw];};
class C7{function __invoke($a,string $b='s',string|float &...$r){snap(func_num_args(),func_get_args());$fw=u(call_user_func_array('f5',$r));return [$a,$b,$r,$fw];}}
class C8{public $v;function __construct(?int ...$r){snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(...$r);})(new C7));if(true)throw new Exception('b8');$this->v=[$r,$fw];}}
t(function(){$w0=true;$w1=[1];$r=f5(...[],...['z'=>&$w0,'y'=>&$w1]);return $r;});
t(function(){$w0=2.5;$r=f5(...['k'=>$w0]);return $r;});
t(function(){$v0=3.0;$v1=1;$w0=3.0;$r=(function($f)use(&$v0,&$v1,&$w0){return $f(...[$v0,$v1,'x'=>$w0]);})('C3::m');return $r;});
t(function(){$v0='5 apples';$v1=7;$w0='x';$r=call_user_func_array($GLOBALS['f6'],[$v0,$v1,'a'=>$w0]);return $r;});
t(function(){$r=call_user_func_array(new C7,[]);return $r;});
t(function(){$v0=3.0;$w0=[1];$w1=[1];$r=f5($v0,z:$w0,y:$w1);return $r;});
t(function(){$w0=0;$r=call_user_func_array(new C2,['y'=>$w0]);return $r;});
t(function(){$r=call_user_func_array(new C7,[new ArrayObject([1])]);return $r;});
t(function(){$v0='x';$v1='5 apples';$w0=3.0;$w1=null;$w2=null;$r=(function($f)use(&$v0,&$v1,&$w0,&$w1,&$w2){return $f(...[$v0,$v1],...['x'=>$w0,'z'=>$w1,'y'=>$w2]);})(new C4);return $r;});
t(function(){$w0=0;$r=call_user_func_array(new C2,['a'=>$w0]);return $r;});
t(function(){$v0=3.0;$v1=0;$w0='1.5';$r=(function($f)use(&$v0,&$v1,&$w0){return $f(...[$v0,$v1,'z'=>$w0]);})(new C2);return $r;});
t(function(){$w0=7;$w1=true;$w2=0;$r=f5(...['k'=>$w0,'y'=>$w1,'z'=>$w2]);return $r;});
t(function(){$r=(function($f){return $f(...[]);})(new C2);return $r;});
t(function(){$w0=true;$r=(function($f)use(&$w0){return $f(...[],...['a'=>$w0]);})(new C7);return $r;});
t(function(){$w0='x';$r=(new C8(...['x'=>&$w0]))->v;return $r;});
t(function(){$w0=3.0;$r=call_user_func_array(new C4,['k'=>&$w0]);return $r;});
t(function(){$r=(new C8())->v;return $r;});
t(function(){$w0=0;$w1='1.5';$r=call_user_func_array(new C4,['z'=>$w0,'k'=>$w1]);return $r;});
t(function(){$w0='x';$w1=0;$w2=3.0;$r=f5(k:$w0,y:$w1,x:$w2);return $r;});
t(function(){$w0='5 apples';$w1=true;$r=(function($f)use(&$w0,&$w1){return $f(...[],...['a'=>&$w0,'k'=>&$w1]);})(new C2);return $r;});
t(function(){$v0=[1];$v1=3.0;$w0='5 apples';$r=(function($f)use(&$v0,&$v1,&$w0){return $f(...[$v0,$v1,'a'=>$w0]);})($GLOBALS['f6']);return $r;});
t(function(){$r=(new C8())->v;return $r;});
t(function(){$v0='5 apples';$r=(new C8($v0))->v;return $r;});
t(function(){$r=(new C8(...[]))->v;return $r;});
t(function(){$v0=true;$w0=[1];$w1='5 apples';$w2=3.0;$r=(function($f)use(&$v0,&$w0,&$w1,&$w2){return $f(...[&$v0,'z'=>&$w0,'k'=>&$w1,'y'=>&$w2]);})(new C4);return $r;});
t(function(){$r=C3::m();return $r;});
t(function(){$v0=1;$v1=7;$r=C3::m($v0,$v1);return $r;});
t(function(){$v0=true;$w0=[1];$w2='5 apples';$r=(function($f)use(&$v0,&$w0,&$w2){return $f(...[$v0,'a'=>$w0,'k'=>new ArrayObject([1]),'y'=>$w2]);})($GLOBALS['f6']);return $r;});
t(function(){$r=C3::m(...[]);return $r;});
t(function(){$w0='5 apples';$r=call_user_func_array(new C2,[new ArrayObject([1]),'a'=>$w0]);return $r;});
t(function(){$w0=7;$w1='x';$r=C3::m(...['z'=>$w0,'y'=>$w1]);return $r;});
t(function(){$v1=[1];$v2=2.5;$w0=1;$r=call_user_func_array(new C2,[new ArrayObject([1]),$v1,$v2,'a'=>$w0]);return $r;});
t(function(){$r=call_user_func_array('f5',[]);return $r;});
t(function(){$w0=true;$w1='5';$w2=1;$r=(new C8(...['z'=>&$w0,'x'=>&$w1,'y'=>&$w2]))->v;return $r;});
t(function(){$r=C3::m(...[]);return $r;});
t(function(){$w0='5';$r=f5(...[],...['y'=>$w0]);return $r;});
t(function(){$r=f5(...[]);return $r;});
t(function(){$w0='5';$w1=true;$r=f5(...['y'=>$w0,'x'=>$w1]);return $r;});
t(function(){$v0=0;$w0='5 apples';$w1='x';$r=(function($f)use(&$v0,&$w0,&$w1){return $f(...[$v0,'y'=>$w0,'b'=>$w1]);})(new C7);return $r;});
t(function(){$w0=3.0;$w1=1;$r=f5(...['y'=>$w0,'x'=>$w1]);return $r;});
