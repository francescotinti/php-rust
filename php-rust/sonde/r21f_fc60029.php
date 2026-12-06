<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='snap'||$n==='u')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function snap($n,$a){$GLOBALS['B'][]=$n.json_encode(nz($a)).'<'.fr(debug_backtrace()).'>';}
function u($r){return $r instanceof Generator?['G',nz(iterator_to_array($r,false))]:nz($r);}
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']=[];$l='-';try{$r=u($f());$o="ok ".json_encode($r);}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=fr($e->getTrace());}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",implode(' ; ',$GLOBALS['B']),"\n";}

class C0{static function m(mixed $a,int $b,int ...$r){snap(func_num_args(),func_get_args());$r['zz']=5;snap(func_num_args(),func_get_args());$fw=null;return [$a,$b,$r,$fw];}}
function f1(int $a=3,?int ...$r){snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(...$r);})(['C0','m']));return [$a,$r,$fw];}
class C2{static function m(float ...$r){snap(func_num_args(),func_get_args());$fw=null;return [$r,$fw];}}
class C3{function __invoke(float $a=2.5,float ...$r){snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(...$r);})(['C0','m']));return [$a,$r,$fw];}}
class C4{function __invoke(array $a,...$r){snap(func_num_args(),func_get_args());$fw=null;return [$a,$r,$fw];}}
class C5{static function m(int|float ...$r){snap(func_num_args(),func_get_args());$fw=null;return [$r,$fw];}}
class C6{function m(){snap(func_num_args(),func_get_args());$fw=u((function($f){return $f(...['q'=>1]);})(new C3));return [$fw];}}
class C7{public $v;function __construct($a,...$r){snap(func_num_args(),func_get_args());$fw=null;$this->v=[$a,$r,$fw];}}
class C8{public $v;function __construct(?int $a,...$r){snap(func_num_args(),func_get_args());$fw=u(call_user_func_array(['C0','m'],func_get_args()));$this->v=[$a,$r,$fw];}}
t(function(){$v0=7;$v1=2.5;$w0='1.5';$r=(new C7($v0,$v1,z:$w0))->v;return $r;});
t(function(){$v0=0;$w0=true;$r=(new C6)->m(...[$v0],...['k'=>$w0]);return $r;});
t(function(){$v0='x';$r=C5::m($v0,new ArrayObject([1]));return $r;});
t(function(){$v0='5';$r=call_user_func_array(new C4,[$v0,new ArrayObject([1])]);return $r;});
t(function(){$w0=3.0;$r=(function($f)use(&$w0){return $f(...['a'=>$w0]);})(new C4);return $r;});
t(function(){$v0=true;$r=(function($f)use(&$v0){return $f(...[$v0]);})(new C4);return $r;});
t(function(){$v0=3.0;$r=(function($f)use(&$v0){return $f(...[&$v0]);})(new C4);return $r;});
t(function(){$r=call_user_func_array(new C4,[]);return $r;});
t(function(){$v0=7;$w0=[1];$r=(new C6)->m($v0,k:$w0);return $r;});
t(function(){$v0=3.0;$v1=true;$r=(new C6)->m(...[$v0,$v1]);return $r;});
t(function(){$w0=[1];$r=(function($f)use(&$w0){return $f(...[],...['z'=>$w0]);})(['C5','m']);return $r;});
t(function(){$v0=1;$r=(new C7($v0))->v;return $r;});
t(function(){$v0=true;$w0=2.5;$w1=1;$r=(new C6)->m(...[&$v0],...['x'=>&$w0,'y'=>&$w1]);return $r;});
t(function(){$v0=2.5;$w0=7;$r=(new C8(...[&$v0],...['a'=>&$w0]))->v;return $r;});
t(function(){$v0=[1];$v1=7;$w0=0;$w1=1;$w2=3.0;$r=(function($f)use(&$v0,&$v1,&$w0,&$w1,&$w2){return $f(...[&$v0,&$v1,'y'=>&$w0,'z'=>&$w1,'k'=>&$w2]);})(new C3);return $r;});
t(function(){$r=call_user_func_array(new C4,[]);return $r;});
t(function(){$w0='5 apples';$r=call_user_func_array('C2::m',['z'=>$w0]);return $r;});
t(function(){$v1=[1];$r=call_user_func_array(new C4,[new ArrayObject([1]),$v1,new ArrayObject([1])]);return $r;});
t(function(){$r=(function($f){return $f(...[]);})([new C6,'m']);return $r;});
t(function(){$v0='5 apples';$w0='x';$r=(new C7($v0,k:$w0))->v;return $r;});
t(function(){$w0=[1];$r=(new C7(...[],...['z'=>$w0]))->v;return $r;});
t(function(){$r=(new C8())->v;return $r;});
t(function(){$w1=7;$r=(function($f)use(&$w1){return $f(...['k'=>new ArrayObject([1]),'a'=>&$w1]);})(new C4);return $r;});
t(function(){$v0='5 apples';$w0=true;$r=(function($f)use(&$v0,&$w0){return $f(...[$v0,'a'=>$w0]);})(new C3);return $r;});
t(function(){$w0='5';$r=call_user_func_array([new C6,'m'],['y'=>&$w0]);return $r;});
t(function(){$r=(new C7(...[]))->v;return $r;});
t(function(){$v0='1.5';$v1=true;$r=call_user_func_array(new C4,[&$v0,&$v1]);return $r;});
t(function(){$w0=7;$w1=3.0;$r=call_user_func_array(new C4,['a'=>&$w0,'k'=>&$w1]);return $r;});
t(function(){$r=C2::m(...[]);return $r;});
t(function(){$v0='5 apples';$w0=1;$r=call_user_func_array(new C3,[&$v0,'a'=>&$w0]);return $r;});
t(function(){$v0=7;$r=C5::m(...[&$v0]);return $r;});
t(function(){$v1='5 apples';$w0=true;$w1='5';$w2=3.0;$w3=1;$r=(new C7(...[new ArrayObject([1]),$v1],...['a'=>$w0,'y'=>$w1,'x'=>$w2,'z'=>$w3]))->v;return $r;});
t(function(){$v0='x';$w0=true;$r=(new C8($v0,y:$w0))->v;return $r;});
t(function(){$w0=7;$r=call_user_func_array('C2::m',['y'=>$w0]);return $r;});
t(function(){$w0='5 apples';$r=(new C7(...['z'=>&$w0]))->v;return $r;});
t(function(){$v0='5';$w0=1;$w1=null;$r=call_user_func_array('C2::m',[$v0,'z'=>$w0,'x'=>$w1,'y'=>new ArrayObject([1])]);return $r;});
t(function(){$w0=true;$w1=3.0;$r=C2::m(...[],...['z'=>$w0,'y'=>$w1]);return $r;});
t(function(){$r=(new C7(...[],...[]))->v;return $r;});
t(function(){$v0=0;$r=(new C7($v0))->v;return $r;});
t(function(){$r=(new C6)->m(...[]);return $r;});
