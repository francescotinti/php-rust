<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='snap'||$n==='u')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function snap($n,$a){$GLOBALS['B'][]=$n.json_encode(nz($a)).'<'.fr(debug_backtrace()).'>';}
function u($r){return $r instanceof Generator?['G',nz(iterator_to_array($r,false))]:nz($r);}
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']=[];$l='-';try{$r=u($f());$o="ok ".json_encode($r);}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=fr($e->getTrace());}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",implode(' ; ',$GLOBALS['B']),"\n";}

$GLOBALS['f0']=function(?int $a){snap(func_num_args(),func_get_args());$fw=null;return [$a,$fw];};
function f1(int ...$r){snap(func_num_args(),func_get_args());$fw=null;yield [$r,$fw];}
$GLOBALS['f2']=function(float $a,array ...$r){snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(...$r);})($GLOBALS['f0']));if(count(func_get_args())%2)throw new Exception('b2');return [$a,$r,$fw];};
class C3{static function m(?int ...$r){snap(func_num_args(),func_get_args());$fw=u(call_user_func_array($GLOBALS['f0'],$r));if(func_num_args()>1)throw new Exception('b3');return [$r,$fw];}}
function f4($a,...$r){snap(func_num_args(),func_get_args());$fw=null;return [$a,$r,$fw];}
class C5{function m(mixed $a,array ...$r){snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(1,...$r);})($GLOBALS['f2']));if(func_num_args()>1)throw new Exception('b5');return [$a,$r,$fw];}}
class C6{function m(int|float ...$r){snap(func_num_args(),func_get_args());$fw=u(f4(...func_get_args()));return [$r,$fw];}}
class C7{public $v;function __construct(string|float ...$r){snap(func_num_args(),func_get_args());$r['zz']=5;snap(func_num_args(),func_get_args());$fw=null;$this->v=[$r,$fw];}}
class C8{function m(int $a,string|float ...$r){snap(func_num_args(),func_get_args());$r['zz']=5;snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(...$r,...['p'=>2]);})('f1'));return [$a,$r,$fw];}}
t(function(){$v0='x';$r=(new C8)->m($v0,a:new ArrayObject([1]));return $r;});
t(function(){$v0='1.5';$v1=true;$r=(new C8)->m($v0,$v1);return $r;});
t(function(){$w1=2.5;$r=f4(a:new ArrayObject([1]),y:$w1);return $r;});
t(function(){$v0=null;$w0=[1];$r=f4($v0,a:$w0);return $r;});
t(function(){$v0='5';$v1=1;$w0='x';$w1=[1];$r=(new C7(...[$v0,$v1],...['k'=>$w0,'x'=>$w1]))->v;return $r;});
t(function(){$r=(new C6)->m();return $r;});
t(function(){$v0=2.5;$v1='5 apples';$r=C3::m(...[$v0,$v1]);return $r;});
t(function(){$w0=null;$r=(new C7(z:$w0))->v;return $r;});
t(function(){$v0=2.5;$v1=7;$r=(function($f)use(&$v0,&$v1){return $f(...[$v0,$v1],...[]);})([new C5,'m']);return $r;});
t(function(){$v0='5 apples';$v1='5 apples';$v2=1;$r=call_user_func_array([new C5,'m'],[$v0,$v1,$v2]);return $r;});
t(function(){$v0='5';$r=(new C7($v0))->v;return $r;});
t(function(){$v0='5 apples';$w0='1.5';$r=(function($f)use(&$v0,&$w0){return $f(...[$v0,'z'=>$w0]);})($GLOBALS['f2']);return $r;});
t(function(){$r=call_user_func_array(['C3','m'],[]);return $r;});
t(function(){$v0='x';$v1='5';$w1=7;$w2=null;$r=f4($v0,$v1,a:new ArrayObject([1]),z:$w1,y:$w2);return $r;});
t(function(){$w0=2.5;$w1=1;$r=(new C6)->m(z:$w0,x:$w1);return $r;});
t(function(){$v0='5';$r=(new C5)->m($v0);return $r;});
t(function(){$v0=true;$v1=7;$r=call_user_func_array([new C6,'m'],[$v0,$v1]);return $r;});
t(function(){$v0='5 apples';$w0='5 apples';$w1=true;$w2='x';$r=call_user_func_array($GLOBALS['f2'],[$v0,'z'=>$w0,'k'=>$w1,'a'=>$w2]);return $r;});
t(function(){$w0='1.5';$w1='5 apples';$w2=[1];$w3='5';$r=(function($f)use(&$w0,&$w1,&$w2,&$w3){return $f(...['x'=>$w0,'z'=>$w1,'a'=>$w2,'y'=>$w3]);})($GLOBALS['f2']);return $r;});
t(function(){$v0=0;$r=f4($v0);return $r;});
t(function(){$v0='5';$w0=2.5;$r=(function($f)use(&$v0,&$w0){return $f(...[$v0],...['a'=>$w0]);})([new C5,'m']);return $r;});
t(function(){$w0='1.5';$r=(new C5)->m(...[],...['z'=>$w0]);return $r;});
t(function(){$v0=null;$r=(function($f)use(&$v0){return $f(...[$v0],...[]);})(['C3','m']);return $r;});
t(function(){$r=call_user_func_array(['C3','m'],[]);return $r;});
t(function(){$v0=3.0;$w0=1;$w1=3.0;$w2=3.0;$r=(new C8)->m(...[&$v0,'k'=>&$w0,'y'=>&$w1,'a'=>&$w2]);return $r;});
t(function(){$w0=1;$r=(new C7(y:$w0))->v;return $r;});
t(function(){$w0='1.5';$r=call_user_func_array($GLOBALS['f2'],['y'=>$w0]);return $r;});
t(function(){$v0=[1];$w0=1;$w1=true;$w2=3.0;$w3='5';$r=call_user_func_array($GLOBALS['f2'],[&$v0,'a'=>&$w0,'x'=>&$w1,'k'=>&$w2,'z'=>&$w3]);return $r;});
t(function(){$v0=true;$w0=0;$w1=0;$r=(new C6)->m($v0,z:$w0,x:$w1);return $r;});
t(function(){$w0='5 apples';$r=(new C7(y:$w0))->v;return $r;});
t(function(){$r=call_user_func_array([new C6,'m'],[]);return $r;});
t(function(){$r=call_user_func_array([new C5,'m'],[]);return $r;});
t(function(){$r=(function($f){return $f(...[]);})([new C6,'m']);return $r;});
t(function(){$r=call_user_func_array([new C6,'m'],[]);return $r;});
t(function(){$v0=1;$w0='5 apples';$r=(function($f)use(&$v0,&$w0){return $f(...[$v0],...['a'=>$w0]);})($GLOBALS['f2']);return $r;});
t(function(){$v0=3.0;$r=(function($f)use(&$v0){return $f(...[$v0],...[]);})('f4');return $r;});
t(function(){$w0='5 apples';$r=C3::m(new ArrayObject([1]),k:$w0);return $r;});
t(function(){$w0=[1];$r=(new C5)->m(x:$w0);return $r;});
t(function(){$w0=0;$w1=7;$r=(function($f)use(&$w0,&$w1){return $f(...[],...['y'=>$w0,'a'=>$w1]);})($GLOBALS['f2']);return $r;});
t(function(){$v0='5 apples';$w0=3.0;$r=(new C7($v0,x:$w0))->v;return $r;});
