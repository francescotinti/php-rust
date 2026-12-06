<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='snap'||$n==='u')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function snap($n,$a){$GLOBALS['B'][]=$n.json_encode(nz($a)).'<'.fr(debug_backtrace()).'>';}
function u($r){return $r instanceof Generator?['G',nz(iterator_to_array($r,false))]:nz($r);}
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']=[];$l='-';try{$r=u($f());$o="ok ".json_encode($r);}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=fr($e->getTrace());}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",implode(' ; ',$GLOBALS['B']),"\n";}

function f0(float $a,int|string $b,string|float ...$r){snap(func_num_args(),func_get_args());$fw=null;yield [$a,$b,$r,$fw];}
function f1(int|float ...$r){snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(...['p'=>2],...$r);})('f0'));yield [$r,$fw];}
function f2($a='d',float &...$r){snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(...$r,...['p'=>2]);})('f1'));return [$a,$r,$fw];}
function f3(int|float ...$r){snap(func_num_args(),func_get_args());$fw=u(f1(...$r));return [$r,$fw];}
class C4{function m($a='d',string|float ...$r){snap(func_num_args(),func_get_args());$fw=u(f0(...$r));return [$a,$r,$fw];}}
class C5{public $v;function __construct(?int $a,array $b=[9],float ...$r){snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(...$r,...['p'=>2]);})('f2'));$this->v=[$a,$b,$r,$fw];}}
function f6($a='d'){snap(func_num_args(),func_get_args());$fw=null;return [$a,$fw];}
class C7{static function m(string ...$r){snap(func_num_args(),func_get_args());$fw=null;return [$r,$fw];}}
$GLOBALS['f8']=function(...$r){snap(func_num_args(),func_get_args());$fw=u(C7::m(...$r));if(func_num_args()>1)throw new Exception('b8');return [$r,$fw];};
t(function(){$r=C7::m();return $r;});
t(function(){$r=call_user_func_array(f3(...),[]);return $r;});
t(function(){$r=(function($f){return $f(...[],...[]);})($GLOBALS['f8']);return $r;});
t(function(){$v1=null;$w0='x';$r=C7::m(new ArrayObject([1]),$v1,z:$w0);return $r;});
t(function(){$v0=true;$v1=2.5;$r=C7::m(...[$v0,$v1]);return $r;});
t(function(){$w0=7;$r=call_user_func_array('f2',['a'=>$w0]);return $r;});
t(function(){$v0='5 apples';$v1=true;$w0='5 apples';$r=call_user_func_array(['C7','m'],[&$v0,&$v1,'k'=>&$w0]);return $r;});
t(function(){$r=call_user_func_array(['C7','m'],[]);return $r;});
t(function(){$v0=3.0;$w0='x';$r=f2(...[$v0,'a'=>$w0]);return $r;});
t(function(){$w0='5';$w1=true;$w2=null;$r=(new C4)->m(k:$w0,x:$w1,y:$w2);return $r;});
t(function(){$v0=7;$r=call_user_func_array([new C4,'m'],[$v0]);return $r;});
t(function(){$w0=0;$r=call_user_func_array(['C7','m'],['z'=>$w0]);return $r;});
t(function(){$r=(function($f){return $f(...[],...[]);})('f2');return $r;});
t(function(){$v0=null;$w0=true;$w1='5 apples';$w2='5 apples';$r=f6(...[&$v0],...['x'=>&$w0,'a'=>&$w1,'k'=>&$w2]);return $r;});
t(function(){$v0='5';$w0='5 apples';$r=f6($v0,a:$w0);return $r;});
t(function(){$w0='5 apples';$w1=true;$w2=1;$r=call_user_func_array([new C4,'m'],['y'=>$w0,'k'=>$w1,'z'=>$w2]);return $r;});
t(function(){$v0=1;$v1=0;$v2=7;$w0=2.5;$r=(new C5($v0,$v1,$v2,a:$w0))->v;return $r;});
t(function(){$v0='1.5';$w0=[1];$r=(function($f)use(&$v0,&$w0){return $f(...[&$v0],...['z'=>&$w0]);})(f3(...));return $r;});
t(function(){$v0=true;$v1=null;$v2='5 apples';$w0='5';$w1='5 apples';$w2=2.5;$r=(new C5($v0,$v1,$v2,y:$w0,b:$w1,z:$w2))->v;return $r;});
t(function(){$r=(new C4)->m();return $r;});
t(function(){$w0=2.5;$r=(function($f)use(&$w0){return $f(...[],...['z'=>$w0]);})(f3(...));return $r;});
t(function(){$w0='1.5';$r=f2(y:$w0);return $r;});
t(function(){$v0=0;$r=call_user_func_array($GLOBALS['f8'],[&$v0]);return $r;});
t(function(){$w0='5';$r=C7::m(y:$w0);return $r;});
t(function(){$w0='5 apples';$w1=2.5;$r=f3(...[],...['y'=>&$w0,'z'=>&$w1]);return $r;});
t(function(){$w0='1.5';$r=f6(...[],...['a'=>$w0]);return $r;});
t(function(){$v1=1;$r=(function($f)use(&$v1){return $f(...[new ArrayObject([1]),$v1,'z'=>new ArrayObject([1])]);})([new C4,'m']);return $r;});
t(function(){$w0='5';$w1='5 apples';$w2='5';$r=(function($f)use(&$w0,&$w1,&$w2){return $f(...[],...['x'=>$w0,'y'=>$w1,'k'=>$w2]);})(f3(...));return $r;});
t(function(){$v0='1.5';$w0=2.5;$w1=2.5;$r=f6(...[$v0],...['a'=>$w0,'x'=>$w1]);return $r;});
t(function(){$v0=[1];$r=f6($v0);return $r;});
t(function(){$r=f3(...[],...[]);return $r;});
t(function(){$w0='5 apples';$r=(function($f)use(&$w0){return $f(...['x'=>$w0]);})(['C7','m']);return $r;});
t(function(){$w0=7;$r=(new C4)->m(a:$w0);return $r;});
t(function(){$w0=7;$w1=null;$w2=1;$r=(function($f)use(&$w0,&$w1,&$w2){return $f(...[],...['z'=>$w0,'k'=>$w1,'x'=>$w2]);})($GLOBALS['f8']);return $r;});
t(function(){$w0=2.5;$w1=null;$r=f2(...['z'=>$w0,'k'=>$w1]);return $r;});
t(function(){$r=(new C4)->m(...[]);return $r;});
t(function(){$w0=1;$r=(function($f)use(&$w0){return $f(...['x'=>$w0]);})(f3(...));return $r;});
t(function(){$v0=null;$v1=true;$r=f6($v0,$v1);return $r;});
t(function(){$r=call_user_func_array(f3(...),[]);return $r;});
t(function(){$v0='x';$v1='x';$w0=true;$r=call_user_func_array($GLOBALS['f8'],[$v0,$v1,'y'=>$w0]);return $r;});
