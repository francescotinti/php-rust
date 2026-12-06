<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='snap'||$n==='u')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function snap($n,$a){$GLOBALS['B'][]=$n.json_encode(nz($a)).'<'.fr(debug_backtrace()).'>';}
function u($r){return $r instanceof Generator?['G',nz(iterator_to_array($r,false))]:nz($r);}
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']=[];$l='-';try{$r=u($f());$o="ok ".json_encode($r);}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=fr($e->getTrace());}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",implode(' ; ',$GLOBALS['B']),"\n";}

function f0(int|string $a,?int $b,int ...$r){snap(func_num_args(),func_get_args());$fw=null;if(func_num_args()>1)throw new Exception('b0');yield [$a,$b,$r,$fw];}
class C1{public $v;function __construct(...$r){snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(...$r,...['p'=>2]);})('f0'));$this->v=[$r,$fw];}}
class C2{public $v;function __construct(float $a=2.5){snap(func_num_args(),func_get_args());$fw=u((new C1(q:1))->v);if(func_num_args()>1)throw new Exception('b2');$this->v=[$a,$fw];}}
class C3{function __invoke(array ...$r){snap(func_num_args(),func_get_args());$fw=null;return [$r,$fw];}}
class C4{static function m(int|string $a=4,array ...$r){snap(func_num_args(),func_get_args());$fw=u((new C2(...$r))->v);return [$a,$r,$fw];}}
class C5{static function m($a,...$r){snap(func_num_args(),func_get_args());$fw=null;return [$a,$r,$fw];}}
class C6{function __invoke(float ...$r){snap(func_num_args(),func_get_args());$fw=u((new C2(...['p'=>2],...$r))->v);return [$r,$fw];}}
function f7(int $a,?int $b=null){snap(func_num_args(),func_get_args());$fw=u(f0(1,p:2));return [$a,$b,$fw];}
function f8($a){snap(func_num_args(),func_get_args());$fw=u((new C2(1,p:2))->v);return [$a,$fw];}
t(function(){$v0='5';$w0=true;$r=call_user_func_array(new C3,[&$v0,'x'=>&$w0]);return $r;});
t(function(){$r=(function($f){return $f(...[]);})(new C3);return $r;});
t(function(){$v0=null;$v1=3.0;$w0='x';$r=f7(...[$v0,$v1],...['b'=>$w0]);return $r;});
t(function(){$v0=null;$r=(function($f)use(&$v0){return $f(...[&$v0]);})('C5::m');return $r;});
t(function(){$v0=0;$w0=true;$r=call_user_func_array(['C4','m'],[$v0,'a'=>$w0]);return $r;});
t(function(){$v0='5 apples';$w0='x';$r=(new C2(...[$v0],...['a'=>$w0]))->v;return $r;});
t(function(){$w0=1;$w1=null;$w2='5 apples';$r=call_user_func_array(new C3,['k'=>$w0,'y'=>$w1,'z'=>$w2]);return $r;});
t(function(){$w0='5';$r=(new C2(a:$w0))->v;return $r;});
t(function(){$r=f7(...[]);return $r;});
t(function(){$w0=3.0;$r=(function($f)use(&$w0){return $f(...['a'=>$w0]);})('C5::m');return $r;});
t(function(){$v0='x';$v1=3.0;$v2=true;$v3=1;$w0=7;$w1='5 apples';$r=f7($v0,$v1,$v2,$v3,a:$w0,b:$w1);return $r;});
t(function(){$v0=3.0;$r=C4::m(...[$v0]);return $r;});
t(function(){$w0=3.0;$r=f7(a:$w0);return $r;});
t(function(){$r=(function($f){return $f(...[]);})(['C4','m']);return $r;});
t(function(){$w0=true;$r=call_user_func_array('f8',['a'=>$w0]);return $r;});
t(function(){$v0=2.5;$w0=7;$w1='x';$w2=[1];$w3=[1];$r=call_user_func_array('f8',[$v0,'a'=>$w0,'k'=>$w1,'z'=>$w2,'x'=>$w3]);return $r;});
t(function(){$v0=true;$w1=2.5;$r=(function($f)use(&$v0,&$w1){return $f(...[&$v0,'x'=>new ArrayObject([1]),'k'=>&$w1]);})('C5::m');return $r;});
t(function(){$v0=null;$w0='5 apples';$r=f8($v0,a:$w0);return $r;});
t(function(){$w0=3.0;$r=(new C2(y:$w0))->v;return $r;});
t(function(){$w0=[1];$w1=null;$r=f7(b:$w0,a:$w1);return $r;});
t(function(){$r=(function($f){return $f(...[]);})(['C4','m']);return $r;});
t(function(){$w0='1.5';$w1=[1];$r=call_user_func_array(['C4','m'],['a'=>&$w0,'z'=>&$w1]);return $r;});
t(function(){$v0=1;$v1='5 apples';$r=call_user_func_array(new C6,[$v0,$v1,'y'=>new ArrayObject([1])]);return $r;});
t(function(){$r=call_user_func_array(f7(...),[]);return $r;});
t(function(){$r=(function($f){return $f(...[]);})(new C6);return $r;});
t(function(){$w0=null;$w1='1.5';$r=(function($f)use(&$w0,&$w1){return $f(...['z'=>$w0,'y'=>$w1]);})(new C6);return $r;});
t(function(){$v0=1;$v1='1.5';$w0=1;$w1='x';$r=call_user_func_array(new C6,[$v0,$v1,'x'=>$w0,'k'=>$w1]);return $r;});
t(function(){$v0=1;$r=C4::m($v0);return $r;});
t(function(){$v0=[1];$r=(function($f)use(&$v0){return $f(...[$v0],...[]);})(new C3);return $r;});
t(function(){$w0='5 apples';$r=(function($f)use(&$w0){return $f(...['z'=>$w0]);})(new C6);return $r;});
t(function(){$v0=7;$r=(function($f)use(&$v0){return $f(...[$v0]);})('C5::m');return $r;});
t(function(){$v0=7;$v1='1.5';$w0='5 apples';$r=f7(...[$v0,$v1],...['a'=>$w0,'b'=>new ArrayObject([1])]);return $r;});
t(function(){$v0=2.5;$w0=true;$r=(new C2(...[&$v0],...['a'=>&$w0]))->v;return $r;});
t(function(){$r=call_user_func_array(new C6,[]);return $r;});
t(function(){$v0=1;$v1='5 apples';$w0='5';$r=f7(...[&$v0,&$v1],...['a'=>&$w0]);return $r;});
t(function(){$v0=1;$v1=3.0;$v2=[1];$w0='5';$r=C4::m(...[&$v0,&$v1,&$v2],...['y'=>&$w0]);return $r;});
t(function(){$r=call_user_func_array(new C3,[]);return $r;});
t(function(){$v0=7;$w0=[1];$w1='5';$r=(function($f)use(&$v0,&$w0,&$w1){return $f(...[$v0],...['k'=>$w0,'a'=>$w1]);})('C5::m');return $r;});
t(function(){$r=call_user_func_array(new C3,[]);return $r;});
t(function(){$w0=3.0;$r=f8(...['k'=>$w0]);return $r;});
