<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='snap'||$n==='u')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function snap($n,$a){$GLOBALS['B'][]=$n.json_encode(nz($a)).'<'.fr(debug_backtrace()).'>';}
function u($r){return $r instanceof Generator?['G',nz(iterator_to_array($r,false))]:nz($r);}
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']=[];$l='-';try{$r=u($f());$o="ok ".json_encode($r);}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=fr($e->getTrace());}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",implode(' ; ',$GLOBALS['B']),"\n";}

function f0(string $a,...$r){snap(func_num_args(),func_get_args());$r=array_reverse($r,true);snap(func_num_args(),func_get_args());$fw=null;return [$a,$r,$fw];}
function f1(mixed $a=null,?int ...$r){snap(func_num_args(),func_get_args());$fw=u(call_user_func_array('f0',$r));return [$a,$r,$fw];}
class C2{function __invoke(array ...$r){snap(func_num_args(),func_get_args());$fw=u(f0(...$r));return [$r,$fw];}}
class C3{public $v;function __construct(string|float ...$r){snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(...$r,...['p'=>2]);})(new C2));$this->v=[$r,$fw];}}
class C4{static function m(int|float ...$r){snap(func_num_args(),func_get_args());$fw=null;if(count(func_get_args())%2)throw new Exception('b4');return [$r,$fw];}}
class C5{function __invoke(mixed $a,int|float ...$r){snap(func_num_args(),func_get_args());$fw=u(f1(1,...$r));return [$a,$r,$fw];}}
class C6{static function m(?int $a,string ...$r){snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(...['p'=>2],...$r);})(new C2));return [$a,$r,$fw];}}
function f7($a='d',int|float &...$r){snap(func_num_args(),func_get_args());$fw=null;return [$a,$r,$fw];}
class C8{public $v;function __construct(){snap(func_num_args(),func_get_args());$fw=u((function($f){return $f(...[]);})(['C4','m']));$this->v=[$fw];}}
t(function(){$w0=7;$r=(function($f)use(&$w0){return $f(...['y'=>$w0]);})(new C5);return $r;});
t(function(){$v0=true;$v1='x';$v2='x';$w1='5 apples';$w2=3.0;$r=C6::m($v0,$v1,$v2,z:new ArrayObject([1]),k:$w1,y:$w2,a:new ArrayObject([1]));return $r;});
t(function(){$v0=null;$w0=true;$r=(function($f)use(&$v0,&$w0){return $f(...[$v0],...['x'=>$w0,'a'=>new ArrayObject([1])]);})(new C5);return $r;});
t(function(){$v0='5 apples';$w0='x';$w1='5 apples';$r=(function($f)use(&$v0,&$w0,&$w1){return $f(...[$v0],...['x'=>$w0,'a'=>$w1]);})(['C6','m']);return $r;});
t(function(){$w0=1;$w1=true;$w2='5 apples';$r=C6::m(...[new ArrayObject([1])],...['k'=>&$w0,'a'=>&$w1,'x'=>&$w2]);return $r;});
t(function(){$r=(function($f){return $f(...[],...[]);})(['C4','m']);return $r;});
t(function(){$w0=3.0;$r=call_user_func_array(['C4','m'],['z'=>$w0]);return $r;});
t(function(){$v0=3.0;$r=call_user_func_array(f7(...),[$v0]);return $r;});
t(function(){$v0=1;$r=(new C3(...[&$v0],...[]))->v;return $r;});
t(function(){$w0=true;$r=call_user_func_array(['C4','m'],['z'=>$w0]);return $r;});
t(function(){$w1='1.5';$r=call_user_func_array(new C5,['k'=>new ArrayObject([1]),'z'=>&$w1]);return $r;});
t(function(){$w0=2.5;$r=C6::m(a:$w0);return $r;});
t(function(){$r=(function($f){return $f(...[]);})(new C5);return $r;});
t(function(){$r=(function($f){return $f(...['x'=>new ArrayObject([1])]);})(new C2);return $r;});
t(function(){$v1='1.5';$w0='5';$r=call_user_func_array(new C5,[new ArrayObject([1]),$v1,'y'=>$w0]);return $r;});
t(function(){$v0='x';$w0='1.5';$r=(function($f)use(&$v0,&$w0){return $f(...[$v0],...['z'=>$w0]);})(new C5);return $r;});
t(function(){$v0=1;$r=(function($f)use(&$v0){return $f(...[&$v0]);})(new C2);return $r;});
t(function(){$r=(new C3())->v;return $r;});
t(function(){$v0=2.5;$r=call_user_func_array(new C2,[&$v0]);return $r;});
t(function(){$r=call_user_func_array(f7(...),[]);return $r;});
t(function(){$v0=[1];$v1=2.5;$w1=1;$r=C4::m($v0,$v1,y:new ArrayObject([1]),k:$w1);return $r;});
t(function(){$r=(new C3(...[]))->v;return $r;});
t(function(){$v0=null;$w0=3.0;$w1=[1];$r=(function($f)use(&$v0,&$w0,&$w1){return $f(...[$v0,'a'=>$w0,'z'=>$w1]);})(f7(...));return $r;});
t(function(){$w0='x';$r=call_user_func_array(new C2,['k'=>$w0]);return $r;});
t(function(){$r=call_user_func_array(['C4','m'],[]);return $r;});
t(function(){$w0='5';$r=(new C3(...[],...['k'=>$w0]))->v;return $r;});
t(function(){$v0=true;$r=(new C3($v0))->v;return $r;});
t(function(){$v0=3.0;$v1=3.0;$r=(new C8($v0,$v1))->v;return $r;});
t(function(){$w0=7;$w2=3.0;$r=call_user_func_array(new C2,['k'=>$w0,'y'=>new ArrayObject([1]),'x'=>$w2]);return $r;});
t(function(){$v0=1;$w0=null;$w1=true;$w2=3.0;$w3='5';$r=call_user_func_array(['C6','m'],[&$v0,'z'=>&$w0,'k'=>&$w1,'a'=>&$w2,'x'=>&$w3]);return $r;});
t(function(){$w0='5 apples';$r=(function($f)use(&$w0){return $f(...['a'=>$w0]);})(f7(...));return $r;});
t(function(){$v0='5 apples';$v1=null;$r=call_user_func_array(new C5,[$v0,$v1]);return $r;});
t(function(){$v0=null;$r=call_user_func_array(['C4','m'],[$v0]);return $r;});
t(function(){$v0='x';$w0='x';$w2=true;$r=(function($f)use(&$v0,&$w0,&$w2){return $f(...[$v0],...['a'=>$w0,'z'=>new ArrayObject([1]),'x'=>$w2]);})(new C5);return $r;});
t(function(){$w0=2.5;$w1='x';$r=C4::m(...['k'=>$w0,'y'=>$w1]);return $r;});
t(function(){$r=C4::m();return $r;});
t(function(){$r=C4::m();return $r;});
t(function(){$r=call_user_func_array(f7(...),[new ArrayObject([1]),new ArrayObject([1])]);return $r;});
t(function(){$v0=2.5;$r=f7(...[$v0]);return $r;});
t(function(){$v0=true;$r=call_user_func_array(new C2,[$v0]);return $r;});
