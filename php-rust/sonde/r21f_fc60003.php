<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='snap'||$n==='u')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function snap($n,$a){$GLOBALS['B'][]=$n.json_encode(nz($a)).'<'.fr(debug_backtrace()).'>';}
function u($r){return $r instanceof Generator?['G',nz(iterator_to_array($r,false))]:nz($r);}
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']=[];$l='-';try{$r=u($f());$o="ok ".json_encode($r);}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=fr($e->getTrace());}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",implode(' ; ',$GLOBALS['B']),"\n";}

class C0{static function m($a,$b,int|float ...$r){snap(func_num_args(),func_get_args());$fw=null;return [$a,$b,$r,$fw];}}
class C1{function __invoke($a,int $b){snap(func_num_args(),func_get_args());$fw=u(C0::m(...func_get_args()));return [$a,$b,$fw];}}
class C2{function m($a,...$r){snap(func_num_args(),func_get_args());$fw=u(C0::m(...func_get_args()));return [$a,$r,$fw];}}
class C3{public $v;function __construct($a,mixed $b,?int ...$r){snap(func_num_args(),func_get_args());$fw=null;$this->v=[$a,$b,$r,$fw];}}
class C4{function m($a,string ...$r){snap(func_num_args(),func_get_args());$fw=u((new C2)->m(...func_get_args()));return [$a,$r,$fw];}}
class C5{static function m($a='d',int ...$r){snap(func_num_args(),func_get_args());$fw=u((new C3(1,...$r))->v);if(count(func_get_args())%2)throw new Exception('b5');return [$a,$r,$fw];}}
class C6{public $v;function __construct(...$r){snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(1,...$r);})(new C1));$this->v=[$r,$fw];}}
class C7{public $v;function __construct($a,...$r){snap(func_num_args(),func_get_args());$fw=u((new C3(...func_get_args()))->v);$this->v=[$a,$r,$fw];}}
function f8(float ...$r){snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(...$r);})([new C4,'m']));return [$r,$fw];}
t(function(){$v0=0;$v1=2.5;$w0=null;$r=(new C6($v0,$v1,z:$w0))->v;return $r;});
t(function(){$w0=[1];$r=(new C6(z:$w0))->v;return $r;});
t(function(){$v0='1.5';$v1='1.5';$w0=true;$w1=7;$r=(function($f)use(&$v0,&$v1,&$w0,&$w1){return $f(...[$v0,$v1],...['a'=>$w0,'x'=>$w1]);})([new C4,'m']);return $r;});
t(function(){$w0='5 apples';$w1=0;$r=(new C2)->m(...['a'=>$w0,'x'=>$w1]);return $r;});
t(function(){$v0=null;$w0=true;$w1=0;$w2='5';$r=(function($f)use(&$v0,&$w0,&$w1,&$w2){return $f(...[$v0],...['a'=>$w0,'x'=>$w1,'y'=>$w2]);})([new C2,'m']);return $r;});
t(function(){$v0='1.5';$v1=1;$v2=3.0;$r=call_user_func_array([new C2,'m'],[$v0,$v1,$v2]);return $r;});
t(function(){$v0='5 apples';$v1=0;$w0=true;$r=(function($f)use(&$v0,&$v1,&$w0){return $f(...[$v0,$v1],...['a'=>$w0]);})([new C4,'m']);return $r;});
t(function(){$v0='1.5';$r=C5::m(...[&$v0,new ArrayObject([1])],...[]);return $r;});
t(function(){$v0='x';$v1='1.5';$r=call_user_func_array('f8',[&$v0,&$v1]);return $r;});
t(function(){$w0=0;$r=(new C4)->m(...[],...['z'=>&$w0]);return $r;});
t(function(){$v1=null;$w0='1.5';$r=(new C3(new ArrayObject([1]),$v1,z:$w0))->v;return $r;});
t(function(){$w0='5 apples';$w1=0;$w2='5';$r=call_user_func_array('C5::m',[new ArrayObject([1]),'z'=>$w0,'a'=>$w1,'x'=>$w2]);return $r;});
t(function(){$v0='1.5';$w0=7;$r=(new C2)->m(...[&$v0],...['z'=>&$w0]);return $r;});
t(function(){$r=(new C6(...[],...[]))->v;return $r;});
t(function(){$w0=null;$r=(new C4)->m(a:$w0);return $r;});
t(function(){$v0=null;$w0=null;$w1=0;$w2=0;$w3='5';$r=call_user_func_array([new C2,'m'],[&$v0,'z'=>&$w0,'a'=>&$w1,'x'=>&$w2,'k'=>&$w3]);return $r;});
t(function(){$w0='1.5';$w1='5';$w2=1;$w3=7;$r=(new C3(y:$w0,b:$w1,k:$w2,a:$w3))->v;return $r;});
t(function(){$v0='x';$v1=true;$v2='5';$w0='1.5';$w1=3.0;$r=call_user_func_array('C5::m',[&$v0,&$v1,&$v2,'x'=>&$w0,'a'=>&$w1]);return $r;});
t(function(){$w0='1.5';$r=(new C4)->m(...['a'=>&$w0]);return $r;});
t(function(){$r=f8();return $r;});
t(function(){$v0=true;$v1=3.0;$w0='1.5';$r=(new C7($v0,$v1,a:$w0))->v;return $r;});
t(function(){$w0=3.0;$r=(new C2)->m(a:$w0);return $r;});
t(function(){$w0='5 apples';$r=f8(...[],...['y'=>&$w0]);return $r;});
t(function(){$v0=7;$v1='x';$v2=[1];$w0=[1];$r=(new C2)->m($v0,$v1,$v2,x:$w0);return $r;});
t(function(){$r=C5::m();return $r;});
t(function(){$v1=7;$w0=[1];$r=(new C7(new ArrayObject([1]),$v1,a:$w0))->v;return $r;});
t(function(){$r=f8(...[],...[]);return $r;});
t(function(){$w0=null;$r=(new C3(...[],...['b'=>&$w0]))->v;return $r;});
t(function(){$v0='1.5';$r=(function($f)use(&$v0){return $f(...[&$v0]);})([new C2,'m']);return $r;});
t(function(){$v0=null;$r=(new C3($v0))->v;return $r;});
t(function(){$w0='5 apples';$r=(new C6(...[],...['y'=>$w0]))->v;return $r;});
t(function(){$v0=1;$w0=true;$w1=true;$r=call_user_func_array('C5::m',[&$v0,'y'=>&$w0,'a'=>&$w1]);return $r;});
t(function(){$w0='5 apples';$w1=null;$r=call_user_func_array([new C2,'m'],[new ArrayObject([1]),'y'=>$w0,'a'=>$w1]);return $r;});
t(function(){$w0=3.0;$w1=7;$r=(new C6(...[],...['x'=>&$w0,'y'=>&$w1]))->v;return $r;});
t(function(){$v0='1.5';$v1=2.5;$v2='5';$w0=null;$w1=0;$r=C5::m($v0,$v1,$v2,k:$w0,y:$w1,z:new ArrayObject([1]));return $r;});
t(function(){$v0='5 apples';$w0=true;$r=C5::m($v0,a:$w0);return $r;});
t(function(){$v0='x';$w0=3.0;$w1='5 apples';$r=call_user_func_array('C5::m',[$v0,'a'=>$w0,'z'=>$w1]);return $r;});
t(function(){$v0=0;$r=C5::m($v0);return $r;});
t(function(){$w0=7;$r=(function($f)use(&$w0){return $f(...['a'=>&$w0]);})([new C4,'m']);return $r;});
t(function(){$r=(new C2)->m();return $r;});
