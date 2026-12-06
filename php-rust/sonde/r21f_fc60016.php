<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='snap'||$n==='u')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function snap($n,$a){$GLOBALS['B'][]=$n.json_encode(nz($a)).'<'.fr(debug_backtrace()).'>';}
function u($r){return $r instanceof Generator?['G',nz(iterator_to_array($r,false))]:nz($r);}
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']=[];$l='-';try{$r=u($f());$o="ok ".json_encode($r);}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=fr($e->getTrace());}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",implode(' ; ',$GLOBALS['B']),"\n";}

class C0{public $v;function __construct($a='d',string|float ...$r){snap(func_num_args(),func_get_args());$r['zz']=5;snap(func_num_args(),func_get_args());$fw=null;$this->v=[$a,$r,$fw];}}
function f1(array $a,int $b=3,...$r){snap(func_num_args(),func_get_args());$fw=u((new C0(...$r,q:1))->v);if(true)throw new Exception('b1');yield [$a,$b,$r,$fw];}
class C2{function __invoke(mixed $a,$b,int ...$r){snap(func_num_args(),func_get_args());$fw=null;if(func_num_args()>1)throw new Exception('b2');return [$a,$b,$r,$fw];}}
class C3{public $v;function __construct(array ...$r){snap(func_num_args(),func_get_args());$fw=null;$this->v=[$r,$fw];}}
function f4(int|string $a=4,...$r){snap(func_num_args(),func_get_args());$fw=u((new C0(1,...$r))->v);if(true)throw new Exception('b4');yield [$a,$r,$fw];}
function f5($a,int $b){snap(func_num_args(),func_get_args());$fw=null;yield [$a,$b,$fw];}
$GLOBALS['f6']=function(float $a=2.5,...$r){snap(func_num_args(),func_get_args());$fw=u(f5(...$r,q:1));return [$a,$r,$fw];};
class C7{public $v;function __construct(string|float ...$r){snap(func_num_args(),func_get_args());$fw=u((new C0(...func_get_args()))->v);$this->v=[$r,$fw];}}
class C8{static function m($a,$b){snap(func_num_args(),func_get_args());$fw=u((new C7(...func_get_args()))->v);return [$a,$b,$fw];}}
t(function(){$w0=7;$w1=[1];$r=f4(...['a'=>$w0,'k'=>$w1]);return $r;});
t(function(){$w1='1.5';$r=(function($f)use(&$w1){return $f(...['a'=>new ArrayObject([1]),'y'=>&$w1]);})(new C2);return $r;});
t(function(){$r=(new C7(...['z'=>new ArrayObject([1])]))->v;return $r;});
t(function(){$v0=[1];$r=call_user_func_array(new C2,[&$v0]);return $r;});
t(function(){$w0=3.0;$r=(new C3(...['y'=>$w0]))->v;return $r;});
t(function(){$w0=[1];$r=(new C3(k:$w0))->v;return $r;});
t(function(){$v0='5 apples';$w0=2.5;$r=call_user_func_array('f4',[$v0,'x'=>$w0]);return $r;});
t(function(){$r=(new C3())->v;return $r;});
t(function(){$w0=0;$w1=2.5;$r=(function($f)use(&$w0,&$w1){return $f(...[],...['z'=>$w0,'b'=>$w1]);})('f5');return $r;});
t(function(){$w0='5 apples';$r=(new C3(x:$w0))->v;return $r;});
t(function(){$r=(new C3(...[],...[]))->v;return $r;});
t(function(){$r=(new C7())->v;return $r;});
t(function(){$r=call_user_func_array('f4',[]);return $r;});
t(function(){$v0=3.0;$v1=1;$w0=[1];$r=(function($f)use(&$v0,&$v1,&$w0){return $f(...[$v0,$v1,new ArrayObject([1])],...['a'=>$w0]);})(new C2);return $r;});
t(function(){$w0=1;$w1='1.5';$r=call_user_func_array('f4',['a'=>$w0,'z'=>$w1]);return $r;});
t(function(){$v0=true;$w0='x';$w1='x';$w2=true;$r=call_user_func_array(['C8','m'],[$v0,'a'=>$w0,'b'=>$w1,'y'=>$w2]);return $r;});
t(function(){$v0=7;$w0=0;$w1=0;$w2='x';$r=call_user_func_array('f4',[&$v0,'a'=>&$w0,'y'=>&$w1,'z'=>&$w2]);return $r;});
t(function(){$w0=[1];$w1=2.5;$r=(function($f)use(&$w0,&$w1){return $f(...['a'=>$w0,'x'=>$w1]);})('f5');return $r;});
t(function(){$w0=1;$w1=2.5;$w2=7;$r=call_user_func_array(new C2,['a'=>$w0,'z'=>$w1,'k'=>$w2]);return $r;});
t(function(){$w0='x';$r=(new C7(...[],...['y'=>&$w0]))->v;return $r;});
t(function(){$w0='x';$r=(function($f)use(&$w0){return $f(...[],...['k'=>$w0]);})('f4');return $r;});
t(function(){$r=(function($f){return $f(...[],...[]);})(['C8','m']);return $r;});
t(function(){$v0='5 apples';$w0=3.0;$r=(new C3($v0,x:$w0))->v;return $r;});
t(function(){$r=(new C3(...[new ArrayObject([1])]))->v;return $r;});
t(function(){$v0='x';$w0=2.5;$r=(function($f)use(&$v0,&$w0){return $f(...[&$v0,'k'=>&$w0]);})('f4');return $r;});
t(function(){$r=(new C3(...[],...[]))->v;return $r;});
t(function(){$r=(function($f){return $f(...[],...[]);})(new C2);return $r;});
t(function(){$w0='5';$r=(new C7(x:$w0))->v;return $r;});
t(function(){$v0=7;$w0=0;$r=(new C3($v0,x:$w0))->v;return $r;});
t(function(){$r=C8::m();return $r;});
t(function(){$v0='1.5';$w0=null;$w1=0;$w2='1.5';$r=call_user_func_array(['C8','m'],[&$v0,'b'=>&$w0,'a'=>&$w1,'k'=>&$w2]);return $r;});
t(function(){$v0=3.0;$w0=true;$w1='5';$w2='1.5';$r=call_user_func_array($GLOBALS['f6'],[$v0,'z'=>$w0,'x'=>$w1,'a'=>$w2]);return $r;});
t(function(){$w0=7;$w1='5';$w2='x';$r=(function($f)use(&$w0,&$w1,&$w2){return $f(...[],...['y'=>$w0,'z'=>$w1,'a'=>$w2]);})($GLOBALS['f6']);return $r;});
t(function(){$w0='5 apples';$r=(new C7(y:$w0))->v;return $r;});
t(function(){$v0='1.5';$v1=1;$w0='1.5';$w1=7;$r=(function($f)use(&$v0,&$v1,&$w0,&$w1){return $f(...[&$v0,&$v1,'a'=>&$w0,'b'=>&$w1]);})(new C2);return $r;});
t(function(){$r=(new C3(z:new ArrayObject([1])))->v;return $r;});
t(function(){$v0=7;$w0=0;$w1=2.5;$w2=[1];$r=(function($f)use(&$v0,&$w0,&$w1,&$w2){return $f(...[$v0],...['y'=>$w0,'b'=>$w1,'a'=>$w2]);})(new C2);return $r;});
t(function(){$v0=true;$r=(new C7($v0,y:new ArrayObject([1])))->v;return $r;});
t(function(){$v0=[1];$w0='5';$w1=1;$w2=3.0;$r=f5(...[$v0],...['y'=>$w0,'b'=>$w1,'a'=>$w2]);return $r;});
t(function(){$v0=0;$w0=3.0;$r=(new C3($v0,y:$w0))->v;return $r;});
