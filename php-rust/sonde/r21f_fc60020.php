<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='snap'||$n==='u')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function snap($n,$a){$GLOBALS['B'][]=$n.json_encode(nz($a)).'<'.fr(debug_backtrace()).'>';}
function u($r){return $r instanceof Generator?['G',nz(iterator_to_array($r,false))]:nz($r);}
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']=[];$l='-';try{$r=u($f());$o="ok ".json_encode($r);}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=fr($e->getTrace());}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",implode(' ; ',$GLOBALS['B']),"\n";}

$GLOBALS['f0']=function(?int ...$r){snap(func_num_args(),func_get_args());$fw=null;return [$r,$fw];};
class C1{function __invoke(array $a,string $b,array ...$r){snap(func_num_args(),func_get_args());ksort($r);snap(func_num_args(),func_get_args());$fw=u(call_user_func_array($GLOBALS['f0'],$r));return [$a,$b,$r,$fw];}}
class C2{function __invoke(int|float ...$r){snap(func_num_args(),func_get_args());$r[]=7;snap(func_num_args(),func_get_args());$fw=null;return [$r,$fw];}}
class C3{static function m(?int $a,...$r){snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(...$r);})(new C1));return [$a,$r,$fw];}}
function f4(?int ...$r){snap(func_num_args(),func_get_args());$fw=u(C3::m(1,...$r));return [$r,$fw];}
class C5{public $v;function __construct(string $a,...$r){snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(...$r);})($GLOBALS['f0']));$this->v=[$a,$r,$fw];}}
function f6(string $a,$b,int|float ...$r){snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(...$r,...['q'=>1]);})(new C1));yield [$a,$b,$r,$fw];}
function f7(array $a=[9],string|float &...$r){snap(func_num_args(),func_get_args());$r['zz']=5;snap(func_num_args(),func_get_args());$fw=u(f6(...$r));yield [$a,$r,$fw];}
$GLOBALS['f8']=function(float $a=2.5,int|float ...$r){snap(func_num_args(),func_get_args());$fw=u((new C5(...$r,q:1))->v);if(count(func_get_args())%2)throw new Exception('b8');return [$a,$r,$fw];};
t(function(){$v0='1.5';$v1=2.5;$w0='1.5';$w1='1.5';$r=f6($v0,$v1,b:$w0,k:$w1);return $r;});
t(function(){$v0=null;$w0=7;$r=f6(...[&$v0,'a'=>&$w0]);return $r;});
t(function(){$v0='5';$v1=2.5;$r=call_user_func_array($GLOBALS['f8'],[$v0,$v1]);return $r;});
t(function(){$v0=true;$w1=3.0;$w3=2.5;$r=(new C5($v0,y:new ArrayObject([1]),k:$w1,a:new ArrayObject([1]),z:$w3))->v;return $r;});
t(function(){$w0=2.5;$w1='5 apples';$w2='x';$w3=null;$r=(function($f)use(&$w0,&$w1,&$w2,&$w3){return $f(...[],...['z'=>&$w0,'a'=>&$w1,'y'=>&$w2,'x'=>&$w3]);})($GLOBALS['f8']);return $r;});
t(function(){$v0=2.5;$r=f7($v0,a:new ArrayObject([1]));return $r;});
t(function(){$r=C3::m(...['a'=>new ArrayObject([1])]);return $r;});
t(function(){$w0=null;$w1='1.5';$r=call_user_func_array('f6',['y'=>$w0,'x'=>$w1]);return $r;});
t(function(){$v0=true;$r=call_user_func_array('f6',[$v0]);return $r;});
t(function(){$r=(function($f){return $f(...[]);})($GLOBALS['f8']);return $r;});
t(function(){$r=(function($f){return $f(...[],...[]);})(new C2);return $r;});
t(function(){$v0='5 apples';$w0=3.0;$r=(function($f)use(&$v0,&$w0){return $f(...[$v0],...['a'=>$w0]);})('f7');return $r;});
t(function(){$v0=true;$w0=0;$w1='5';$w2=true;$r=call_user_func_array('f6',[$v0,'x'=>$w0,'k'=>$w1,'z'=>$w2]);return $r;});
t(function(){$r=(new C5())->v;return $r;});
t(function(){$v0='5';$v1=3.0;$r=(new C5($v0,$v1))->v;return $r;});
t(function(){$w0='1.5';$r=(function($f)use(&$w0){return $f(...[],...['b'=>$w0]);})('f6');return $r;});
t(function(){$v0='1.5';$w1='1.5';$r=(function($f)use(&$v0,&$w1){return $f(...[$v0,'a'=>new ArrayObject([1]),'x'=>$w1]);})($GLOBALS['f8']);return $r;});
t(function(){$r=call_user_func_array(new C2,[]);return $r;});
t(function(){$v0=true;$w0=0;$w1='1.5';$r=call_user_func_array($GLOBALS['f8'],[$v0,'k'=>$w0,'z'=>$w1]);return $r;});
t(function(){$v0='1.5';$w0=[1];$r=call_user_func_array('f4',[$v0,'y'=>$w0]);return $r;});
t(function(){$w0=1;$w1='1.5';$w2=2.5;$r=(function($f)use(&$w0,&$w1,&$w2){return $f(...['x'=>$w0,'y'=>$w1,'a'=>$w2]);})(['C3','m']);return $r;});
t(function(){$w0=7;$w1=7;$w2=true;$r=(function($f)use(&$w0,&$w1,&$w2){return $f(...[],...['z'=>$w0,'k'=>$w1,'a'=>$w2]);})($GLOBALS['f8']);return $r;});
t(function(){$w0=1;$r=call_user_func_array(new C2,['x'=>$w0]);return $r;});
t(function(){$r=call_user_func_array(new C2,[]);return $r;});
t(function(){$v0='5';$r=(function($f)use(&$v0){return $f(...[$v0]);})(['C3','m']);return $r;});
t(function(){$w0=3.0;$r=(new C5(...['a'=>$w0]))->v;return $r;});
t(function(){$w0=2.5;$r=call_user_func_array($GLOBALS['f8'],['a'=>$w0]);return $r;});
t(function(){$r=f4();return $r;});
t(function(){$w0=7;$w1='1.5';$w2=null;$w3=0;$w4=0;$r=call_user_func_array('f6',['a'=>&$w0,'x'=>&$w1,'z'=>&$w2,'b'=>&$w3,'y'=>&$w4]);return $r;});
t(function(){$v0='5';$w0='5 apples';$r=(new C5($v0,a:$w0))->v;return $r;});
t(function(){$v0=0;$r=call_user_func_array(['C3','m'],[$v0]);return $r;});
t(function(){$v0='5';$r=f4($v0);return $r;});
t(function(){$w0=0;$r=(function($f)use(&$w0){return $f(...[],...['y'=>&$w0]);})(new C2);return $r;});
t(function(){$v0=null;$w0='5 apples';$r=(new C5(...[$v0,'x'=>$w0]))->v;return $r;});
t(function(){$r=C3::m(...[]);return $r;});
t(function(){$r=f4(...[],...[]);return $r;});
t(function(){$w0=7;$r=f4(z:$w0);return $r;});
t(function(){$v0=7;$w0='x';$r=call_user_func_array(new C2,[$v0,new ArrayObject([1]),'x'=>$w0]);return $r;});
t(function(){$r=(new C5(...[]))->v;return $r;});
t(function(){$r=(function($f){return $f(...[],...[]);})(new C2);return $r;});
