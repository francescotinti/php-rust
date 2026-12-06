<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='snap'||$n==='u')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function snap($n,$a){$GLOBALS['B'][]=$n.json_encode(nz($a)).'<'.fr(debug_backtrace()).'>';}
function u($r){return $r instanceof Generator?['G',nz(iterator_to_array($r,false))]:nz($r);}
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']=[];$l='-';try{$r=u($f());$o="ok ".json_encode($r);}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=fr($e->getTrace());}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",implode(' ; ',$GLOBALS['B']),"\n";}

class C0{public $v;function __construct(array $a=[9],$b='d',...$r){snap(func_num_args(),func_get_args());$fw=null;$this->v=[$a,$b,$r,$fw];}}
function f1(...$r){snap(func_num_args(),func_get_args());$fw=u((new C0(...$r))->v);return [$r,$fw];}
class C2{function __invoke($a,array $b,...$r){snap(func_num_args(),func_get_args());$fw=null;return [$a,$b,$r,$fw];}}
function f3(){snap(func_num_args(),func_get_args());$fw=u((function($f){return $f(1,...['p'=>2]);})('f1'));if(func_num_args()>1)throw new Exception('b3');return [$fw];}
class C4{public $v;function __construct(float ...$r){snap(func_num_args(),func_get_args());$fw=u((new C0(...func_get_args()))->v);$this->v=[$r,$fw];}}
function f5(array ...$r){snap(func_num_args(),func_get_args());$fw=u(f3(...$r,...['p'=>2]));return [$r,$fw];}
$GLOBALS['f6']=function(int|float ...$r){snap(func_num_args(),func_get_args());$fw=u(f5(...$r,q:1));if(true)throw new Exception('b6');return [$r,$fw];};
class C7{static function m(int|float ...$r){snap(func_num_args(),func_get_args());$fw=u(call_user_func_array(new C2,$r));return [$r,$fw];}}
class C8{static function m(?int $a){snap(func_num_args(),func_get_args());$fw=u((new C4(...['p'=>2,'q'=>3]))->v);return [$a,$fw];}}
t(function(){$v0='x';$w0=true;$r=call_user_func_array(new C2,[$v0,'a'=>$w0]);return $r;});
t(function(){$v0=3.0;$r=(new C4($v0))->v;return $r;});
t(function(){$v0=1;$v1='5';$w0='x';$w1='x';$w2=3.0;$r=(function($f)use(&$v0,&$v1,&$w0,&$w1,&$w2){return $f(...[$v0,$v1],...['k'=>$w0,'a'=>$w1,'b'=>$w2]);})(new C2);return $r;});
t(function(){$r=call_user_func_array(new C2,[]);return $r;});
t(function(){$v0=1;$v1=2.5;$w0=7;$r=f5($v0,$v1,y:$w0);return $r;});
t(function(){$w1=0;$w2='5';$r=call_user_func_array($GLOBALS['f6'],['k'=>new ArrayObject([1]),'y'=>$w1,'x'=>$w2]);return $r;});
t(function(){$w0=true;$r=call_user_func_array($GLOBALS['f6'],['k'=>$w0]);return $r;});
t(function(){$r=call_user_func_array('f3',[]);return $r;});
t(function(){$v0=7;$w0=[1];$w1=0;$r=(function($f)use(&$v0,&$w0,&$w1){return $f(...[$v0,'k'=>$w0,'z'=>$w1]);})(new C2);return $r;});
t(function(){$w0='x';$r=(new C4(x:$w0))->v;return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f6'],[]);return $r;});
t(function(){$w0='5';$r=f3(...['y'=>$w0]);return $r;});
t(function(){$v0=true;$r=(function($f)use(&$v0){return $f(...[$v0]);})('C8::m');return $r;});
t(function(){$r=(new C4())->v;return $r;});
t(function(){$r=(function($f){return $f(...[],...[]);})(f5(...));return $r;});
t(function(){$v0='1.5';$w0=3.0;$w1=7;$r=call_user_func_array('C8::m',[&$v0,'k'=>&$w0,'a'=>&$w1]);return $r;});
t(function(){$v0=0;$w0=7;$r=C8::m($v0,new ArrayObject([1]),x:$w0);return $r;});
t(function(){$v0=1;$w0=3.0;$r=(function($f)use(&$v0,&$w0){return $f(...[$v0,'a'=>$w0]);})('C8::m');return $r;});
t(function(){$w0=2.5;$r=C8::m(x:$w0);return $r;});
t(function(){$r=(function($f){return $f(...[],...[]);})($GLOBALS['f6']);return $r;});
t(function(){$w0=7;$w1=7;$r=(new C4(...[],...['y'=>$w0,'z'=>$w1]))->v;return $r;});
t(function(){$r=call_user_func_array(f5(...),[]);return $r;});
t(function(){$r=call_user_func_array('f3',[]);return $r;});
t(function(){$v0='5 apples';$w0=0;$w1=2.5;$r=C7::m(...[$v0,'y'=>$w0,'z'=>$w1]);return $r;});
t(function(){$w1='5';$w2='1.5';$r=(function($f)use(&$w1,&$w2){return $f(...[],...['y'=>new ArrayObject([1]),'k'=>$w1,'x'=>$w2]);})('C8::m');return $r;});
t(function(){$r=(function($f){return $f(...[],...[]);})('f3');return $r;});
t(function(){$v0=[1];$v1='1.5';$w0=true;$w1=1;$w2=1;$r=call_user_func_array('C7::m',[&$v0,&$v1,'z'=>&$w0,'k'=>&$w1,'y'=>&$w2]);return $r;});
t(function(){$r=(function($f){return $f(...[]);})(f5(...));return $r;});
t(function(){$v0=0;$r=call_user_func_array('f3',[$v0]);return $r;});
t(function(){$v0=2.5;$v1='5 apples';$r=call_user_func_array(new C2,[$v0,$v1]);return $r;});
t(function(){$w0=0;$r=(new C4(...[],...['x'=>$w0]))->v;return $r;});
t(function(){$r=(function($f){return $f(...[],...[]);})(f5(...));return $r;});
t(function(){$r=f5(...[]);return $r;});
t(function(){$w0='5';$w1=7;$r=(new C4(y:$w0,x:$w1))->v;return $r;});
t(function(){$w0='x';$w1=null;$r=call_user_func_array(f5(...),['z'=>&$w0,'x'=>&$w1]);return $r;});
t(function(){$v0=0;$w0=3.0;$w1=0;$r=(function($f)use(&$v0,&$w0,&$w1){return $f(...[&$v0,'k'=>&$w0,'a'=>&$w1]);})(new C2);return $r;});
t(function(){$v0='5 apples';$r=(function($f)use(&$v0){return $f(...[$v0]);})('C8::m');return $r;});
t(function(){$w0='1.5';$w1=[1];$r=(function($f)use(&$w0,&$w1){return $f(...[new ArrayObject([1]),'y'=>$w0,'a'=>$w1]);})(new C2);return $r;});
t(function(){$r=(function($f){return $f(...[]);})('C7::m');return $r;});
t(function(){$v0=3.0;$v2='5';$r=(function($f)use(&$v0,&$v2){return $f(...[$v0,new ArrayObject([1]),$v2]);})(new C2);return $r;});
