<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='snap'||$n==='u')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function snap($n,$a){$GLOBALS['B'][]=$n.json_encode(nz($a)).'<'.fr(debug_backtrace()).'>';}
function u($r){return $r instanceof Generator?['G',nz(iterator_to_array($r,false))]:nz($r);}
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']=[];$l='-';try{$r=u($f());$o="ok ".json_encode($r);}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=fr($e->getTrace());}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",implode(' ; ',$GLOBALS['B']),"\n";}

class C0{public $v;function __construct(...$r){snap(func_num_args(),func_get_args());$fw=null;if(func_num_args()>1)throw new Exception('b0');$this->v=[$r,$fw];}}
function f1(array $a,int $b){snap(func_num_args(),func_get_args());$fw=null;return [$a,$b,$fw];}
class C2{function __invoke(string $a,string ...$r){snap(func_num_args(),func_get_args());$fw=u(f1(...$r,q:1));return [$a,$r,$fw];}}
function f3(...$r){snap(func_num_args(),func_get_args());$fw=null;return [$r,$fw];}
class C4{function __invoke(array $a,$b,?int ...$r){snap(func_num_args(),func_get_args());$fw=u(f3(...$r,...['p'=>2]));return [$a,$b,$r,$fw];}}
class C5{public $v;function __construct($a){snap(func_num_args(),func_get_args());$fw=u((function($f){return $f(...[]);})(new C2));if(count(func_get_args())%2)throw new Exception('b5');$this->v=[$a,$fw];}}
$GLOBALS['f6']=function(int|string $a){snap(func_num_args(),func_get_args());$fw=null;return [$a,$fw];};
class C7{static function m(){snap(func_num_args(),func_get_args());$fw=u((new C0(...func_get_args()))->v);return [$fw];}}
function f8(float $a,string|float ...$r){snap(func_num_args(),func_get_args());$fw=u(f3(...$r,q:1));if(func_num_args()>1)throw new Exception('b8');return [$a,$r,$fw];}
t(function(){$v0='1.5';$w0=3.0;$w1='x';$w2='5 apples';$r=call_user_func_array($GLOBALS['f6'],[&$v0,'x'=>&$w0,'y'=>&$w1,'z'=>&$w2]);return $r;});
t(function(){$r=f3(...[],...[]);return $r;});
t(function(){$r=(new C5())->v;return $r;});
t(function(){$r=C7::m(...[],...[]);return $r;});
t(function(){$r=f3(...[]);return $r;});
t(function(){$v0=2.5;$v1='x';$r=(function($f)use(&$v0,&$v1){return $f(...[$v0,$v1],...[]);})(new C4);return $r;});
t(function(){$v0=1;$w0='x';$r=call_user_func_array(new C4,[&$v0,new ArrayObject([1]),'b'=>&$w0]);return $r;});
t(function(){$r=(function($f){return $f(...[]);})($GLOBALS['f6']);return $r;});
t(function(){$v0=[1];$w0='5';$w1='x';$r=(function($f)use(&$v0,&$w0,&$w1){return $f(...[$v0,new ArrayObject([1])],...['x'=>$w0,'k'=>$w1]);})(new C2);return $r;});
t(function(){$v0=[1];$v1='1.5';$r=call_user_func_array($GLOBALS['f6'],[$v0,$v1]);return $r;});
t(function(){$w0=1;$r=call_user_func_array(f8(...),['x'=>$w0]);return $r;});
t(function(){$w0='1.5';$r=(function($f)use(&$w0){return $f(...['a'=>$w0]);})(f8(...));return $r;});
t(function(){$w0='x';$r=(function($f)use(&$w0){return $f(...['a'=>$w0]);})($GLOBALS['f6']);return $r;});
t(function(){$v0=[1];$w0=[1];$r=call_user_func_array(f8(...),[$v0,'a'=>$w0]);return $r;});
t(function(){$r=call_user_func_array(f3(...),[]);return $r;});
t(function(){$v0='5';$w0=[1];$r=f3(...[$v0,new ArrayObject([1]),'y'=>$w0]);return $r;});
t(function(){$v0=1;$v1=7;$w0='5 apples';$r=call_user_func_array(new C2,[&$v0,&$v1,'a'=>&$w0]);return $r;});
t(function(){$v0='5';$w0=2.5;$w1='1.5';$w2='x';$w3='1.5';$r=(function($f)use(&$v0,&$w0,&$w1,&$w2,&$w3){return $f(...[&$v0,'y'=>&$w0,'a'=>&$w1,'z'=>&$w2,'x'=>&$w3]);})(f8(...));return $r;});
t(function(){$r=C7::m();return $r;});
t(function(){$w1='1.5';$r=(new C5(a:new ArrayObject([1]),x:$w1))->v;return $r;});
t(function(){$r=f3(...[]);return $r;});
t(function(){$r=call_user_func_array('C7::m',[]);return $r;});
t(function(){$v0=true;$r=(function($f)use(&$v0){return $f(...[$v0]);})(f8(...));return $r;});
t(function(){$v0=true;$v1='1.5';$w0=1;$w1=3.0;$w2=3.0;$r=(new C5(...[$v0,$v1,'k'=>$w0,'a'=>$w1,'x'=>$w2]))->v;return $r;});
t(function(){$r=C7::m(...[],...[]);return $r;});
t(function(){$v0=7;$v1='5';$w0=7;$r=(new C5($v0,$v1,a:$w0))->v;return $r;});
t(function(){$v0=1;$w0=3.0;$r=call_user_func_array(f8(...),[$v0,new ArrayObject([1]),'a'=>$w0]);return $r;});
t(function(){$v0='5';$w0=0;$r=C7::m($v0,y:$w0);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f6'],[]);return $r;});
t(function(){$w0=[1];$w1=null;$r=call_user_func_array(new C4,['b'=>&$w0,'z'=>&$w1]);return $r;});
t(function(){$w0='x';$w1=1;$w2='5 apples';$r=f8(k:$w0,x:$w1,y:$w2);return $r;});
t(function(){$r=(function($f){return $f(...[]);})(new C2);return $r;});
t(function(){$v0=true;$r=(function($f)use(&$v0){return $f(...[$v0],...[]);})(new C2);return $r;});
t(function(){$w0='5 apples';$r=(function($f)use(&$w0){return $f(...['x'=>$w0,'k'=>new ArrayObject([1])]);})(f3(...));return $r;});
t(function(){$v0='1.5';$r=C7::m(...[$v0]);return $r;});
t(function(){$r=call_user_func_array(f3(...),[]);return $r;});
t(function(){$w0=null;$r=(function($f)use(&$w0){return $f(...['k'=>$w0]);})('C7::m');return $r;});
t(function(){$v0=0;$v1=3.0;$w0='x';$w1=7;$w2=true;$r=(function($f)use(&$v0,&$v1,&$w0,&$w1,&$w2){return $f(...[$v0,$v1],...['a'=>$w0,'z'=>$w1,'x'=>$w2]);})(new C2);return $r;});
t(function(){$r=call_user_func_array(new C2,[]);return $r;});
t(function(){$v0=0;$v1='5';$w0=null;$w1=3.0;$r=call_user_func_array(new C4,[$v0,$v1,'b'=>$w0,'y'=>$w1]);return $r;});
