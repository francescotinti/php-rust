<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='snap'||$n==='u')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function snap($n,$a){$GLOBALS['B'][]=$n.json_encode(nz($a)).'<'.fr(debug_backtrace()).'>';}
function u($r){return $r instanceof Generator?['G',nz(iterator_to_array($r,false))]:nz($r);}
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']=[];$l='-';try{$r=u($f());$o="ok ".json_encode($r);}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=fr($e->getTrace());}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",implode(' ; ',$GLOBALS['B']),"\n";}

class C0{static function m(float ...$r){snap(func_num_args(),func_get_args());$fw=null;if(count(func_get_args())%2)throw new Exception('b0');return [$r,$fw];}}
class C1{public $v;function __construct(...$r){snap(func_num_args(),func_get_args());$fw=null;$this->v=[$r,$fw];}}
$GLOBALS['f2']=function(){snap(func_num_args(),func_get_args());$fw=null;return [$fw];};
function f3(){snap(func_num_args(),func_get_args());$fw=null;return [$fw];}
class C4{function __invoke(string $a='s',?int ...$r){snap(func_num_args(),func_get_args());$fw=u(C0::m(...$r,q:1));return [$a,$r,$fw];}}
class C5{public $v;function __construct(){snap(func_num_args(),func_get_args());$fw=u(C0::m(...['p'=>2,'q'=>3]));if(func_num_args()>1)throw new Exception('b5');$this->v=[$fw];}}
class C6{public $v;function __construct($a='d',?int ...$r){snap(func_num_args(),func_get_args());$r['zz']=5;snap(func_num_args(),func_get_args());$fw=null;$this->v=[$a,$r,$fw];}}
function f7(mixed $a,array $b,array ...$r){snap(func_num_args(),func_get_args());$fw=u((new C5(...$r))->v);return [$a,$b,$r,$fw];}
class C8{public $v;function __construct(){snap(func_num_args(),func_get_args());$fw=u((function($f){return $f(...['q'=>1]);})(['C0','m']));$this->v=[$fw];}}
t(function(){$v0=2.5;$v1=true;$r=f3(...[$v0,$v1]);return $r;});
t(function(){$v0=2.5;$r=f3($v0);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f2'],[]);return $r;});
t(function(){$r=(new C6())->v;return $r;});
t(function(){$r=(new C8(...[],...[]))->v;return $r;});
t(function(){$v0=1;$w0=7;$r=call_user_func_array(new C4,[$v0,'a'=>$w0]);return $r;});
t(function(){$v0=[1];$r=(new C6($v0,new ArrayObject([1]),z:new ArrayObject([1])))->v;return $r;});
t(function(){$v0='5 apples';$r=call_user_func_array($GLOBALS['f2'],[$v0,new ArrayObject([1])]);return $r;});
t(function(){$w0=null;$r=(new C5(...['x'=>$w0]))->v;return $r;});
t(function(){$v0='5 apples';$v1='x';$w0='1.5';$r=call_user_func_array('f7',[$v0,$v1,'b'=>$w0]);return $r;});
t(function(){$v0='5';$v1=3.0;$r=(new C5($v0,$v1))->v;return $r;});
t(function(){$r=(new C5(...['k'=>new ArrayObject([1])]))->v;return $r;});
t(function(){$w0=2.5;$r=(new C6(y:$w0))->v;return $r;});
t(function(){$r=(new C6(...[],...[]))->v;return $r;});
t(function(){$v0='5';$w1=0;$w2=3.0;$r=call_user_func_array(new C4,[$v0,'y'=>new ArrayObject([1]),'k'=>$w1,'a'=>$w2]);return $r;});
t(function(){$w0=null;$w1=true;$r=(new C8(...[],...['y'=>$w0,'z'=>$w1]))->v;return $r;});
t(function(){$v0=7;$w0=3.0;$r=f3(...[$v0,'y'=>$w0]);return $r;});
t(function(){$v0=[1];$v1=true;$v2=1;$r=f7(...[$v0,$v1,$v2]);return $r;});
t(function(){$r=f3(...[]);return $r;});
t(function(){$v0=[1];$w0=2.5;$w2=1;$w3=2.5;$w4=true;$r=call_user_func_array('f7',[$v0,'a'=>$w0,'k'=>new ArrayObject([1]),'z'=>$w2,'x'=>$w3,'b'=>$w4]);return $r;});
t(function(){$w0='x';$r=(function($f)use(&$w0){return $f(...[],...['z'=>$w0]);})($GLOBALS['f2']);return $r;});
t(function(){$w0=1;$w1=null;$r=(new C8(z:$w0,y:$w1))->v;return $r;});
t(function(){$v0='1.5';$w0='5';$r=(new C8($v0,y:$w0))->v;return $r;});
t(function(){$v0=3.0;$w0=null;$r=(function($f)use(&$v0,&$w0){return $f(...[&$v0,'a'=>&$w0]);})(new C4);return $r;});
t(function(){$w0=true;$w1=[1];$w2=true;$r=(function($f)use(&$w0,&$w1,&$w2){return $f(...[new ArrayObject([1])],...['k'=>&$w0,'y'=>&$w1,'x'=>&$w2]);})($GLOBALS['f2']);return $r;});
t(function(){$r=(new C5(...[]))->v;return $r;});
t(function(){$w1='1.5';$w2=7;$r=call_user_func_array(f3(...),['x'=>new ArrayObject([1]),'y'=>$w1,'k'=>$w2]);return $r;});
t(function(){$w0=0;$r=f7(x:$w0);return $r;});
t(function(){$v0=null;$w0=7;$r=call_user_func_array($GLOBALS['f2'],[$v0,'k'=>$w0]);return $r;});
t(function(){$v0=2.5;$v1=7;$r=call_user_func_array(new C4,[$v0,$v1]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f2'],[]);return $r;});
t(function(){$r=(function($f){return $f(...[]);})($GLOBALS['f2']);return $r;});
t(function(){$v0='5 apples';$w0='x';$w1=[1];$r=f7(...[$v0],...['x'=>$w0,'y'=>$w1]);return $r;});
t(function(){$r=f3();return $r;});
t(function(){$v0=[1];$v1='5 apples';$w0=3.0;$w1='x';$r=call_user_func_array(new C4,[$v0,$v1,'z'=>$w0,'a'=>$w1]);return $r;});
t(function(){$w0='x';$w1=null;$r=(function($f)use(&$w0,&$w1){return $f(...['y'=>&$w0,'k'=>&$w1]);})(f3(...));return $r;});
t(function(){$v0=null;$v1=3.0;$w0='5 apples';$w1='5 apples';$r=call_user_func_array(new C4,[$v0,$v1,'y'=>$w0,'a'=>$w1]);return $r;});
t(function(){$v0=0;$w0=1;$r=(new C6(...[$v0],...['a'=>$w0]))->v;return $r;});
t(function(){$v0=null;$v1=null;$r=(new C8(...[$v0,$v1]))->v;return $r;});
t(function(){$w0=null;$r=(new C5(...['z'=>$w0]))->v;return $r;});
