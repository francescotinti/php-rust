<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='snap'||$n==='u')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function snap($n,$a){$GLOBALS['B'][]=$n.json_encode(nz($a)).'<'.fr(debug_backtrace()).'>';}
function u($r){return $r instanceof Generator?['G',nz(iterator_to_array($r,false))]:nz($r);}
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']=[];$l='-';try{$r=u($f());$o="ok ".json_encode($r);}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=fr($e->getTrace());}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",implode(' ; ',$GLOBALS['B']),"\n";}

function f0($a,int ...$r){snap(func_num_args(),func_get_args());$fw=null;return [$a,$r,$fw];}
function f1(string|float ...$r){snap(func_num_args(),func_get_args());$fw=null;if(func_num_args()>1)throw new Exception('b1');return [$r,$fw];}
function f2(float $a,string ...$r){snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(...['p'=>2],...$r);})('f1'));if(func_num_args()>1)throw new Exception('b2');return [$a,$r,$fw];}
class C3{public $v;function __construct(float ...$r){snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(...$r,...['p'=>2]);})('f0'));if(count(func_get_args())%2)throw new Exception('b3');$this->v=[$r,$fw];}}
class C4{static function m(mixed $a=null,float $b=2.5,...$r){snap(func_num_args(),func_get_args());$fw=null;return [$a,$b,$r,$fw];}}
class C5{static function m($a,array ...$r){snap(func_num_args(),func_get_args());$fw=u((new C3(...['p'=>2],...$r))->v);return [$a,$r,$fw];}}
function f6(int|float ...$r){snap(func_num_args(),func_get_args());$r['zz']=5;snap(func_num_args(),func_get_args());$fw=u(call_user_func_array('f1',$r));return [$r,$fw];}
class C7{static function m(mixed $a=null,...$r){snap(func_num_args(),func_get_args());$fw=u((new C3(...func_get_args()))->v);return [$a,$r,$fw];}}
function f8($a='d',...$r){snap(func_num_args(),func_get_args());$fw=null;return [$a,$r,$fw];}
t(function(){$w0=7;$w1=true;$r=(function($f)use(&$w0,&$w1){return $f(...['y'=>&$w0,'a'=>&$w1]);})('C7::m');return $r;});
t(function(){$w0=3.0;$r=(new C3(...['x'=>&$w0]))->v;return $r;});
t(function(){$v0=2.5;$r=(function($f)use(&$v0){return $f(...[$v0],...[]);})('f8');return $r;});
t(function(){$v0='1.5';$w0=3.0;$r=f8($v0,a:$w0);return $r;});
t(function(){$v0=null;$r=C4::m(...[$v0],...[]);return $r;});
t(function(){$v0=null;$v1=[1];$r=C5::m(...[$v0,$v1],...[]);return $r;});
t(function(){$r=(function($f){return $f(...[],...[]);})('f8');return $r;});
t(function(){$v0=[1];$v1=1;$v2=true;$r=call_user_func_array(f2(...),[$v0,$v1,$v2]);return $r;});
t(function(){$v0=1;$w0=[1];$w1='x';$w2=3.0;$r=(function($f)use(&$v0,&$w0,&$w1,&$w2){return $f(...[&$v0,'z'=>&$w0,'a'=>&$w1,'x'=>&$w2]);})(f2(...));return $r;});
t(function(){$w0=null;$w1=[1];$w2=true;$r=(function($f)use(&$w0,&$w1,&$w2){return $f(...[],...['z'=>&$w0,'a'=>&$w1,'x'=>&$w2]);})(f2(...));return $r;});
t(function(){$v0='5';$w0='x';$w1='5';$w2=3.0;$w3=0;$r=(function($f)use(&$v0,&$w0,&$w1,&$w2,&$w3){return $f(...[$v0,'x'=>$w0,'a'=>$w1,'y'=>$w2,'k'=>$w3]);})('f8');return $r;});
t(function(){$v0=7;$w0='x';$r=(function($f)use(&$v0,&$w0){return $f(...[&$v0],...['a'=>&$w0]);})(['C5','m']);return $r;});
t(function(){$v0='x';$r=(function($f)use(&$v0){return $f(...[$v0],...[]);})('C7::m');return $r;});
t(function(){$v0='x';$w0=true;$w1=1;$w2=0;$w3=0;$r=C7::m(...[$v0],...['a'=>$w0,'y'=>$w1,'x'=>$w2,'z'=>$w3]);return $r;});
t(function(){$v0=0;$w0='x';$w1=[1];$r=C4::m($v0,a:$w0,b:$w1);return $r;});
t(function(){$w0=[1];$r=f2(z:$w0);return $r;});
t(function(){$w0='5 apples';$w1=true;$r=C5::m(k:$w0,z:$w1);return $r;});
t(function(){$v0=2.5;$w0=[1];$w1=3.0;$w2='5';$w3=true;$r=C7::m($v0,k:$w0,y:$w1,z:$w2,a:$w3);return $r;});
t(function(){$w0=true;$r=call_user_func_array(['C4','m'],['k'=>$w0]);return $r;});
t(function(){$v0='1.5';$v1=true;$r=(function($f)use(&$v0,&$v1){return $f(...[&$v0,&$v1],...[]);})(['C4','m']);return $r;});
t(function(){$w0='1.5';$w1='5';$w2='1.5';$w3=2.5;$r=f8(...[],...['k'=>&$w0,'a'=>&$w1,'z'=>&$w2,'y'=>&$w3]);return $r;});
t(function(){$v0=2.5;$v1=null;$r=(function($f)use(&$v0,&$v1){return $f(...[$v0,$v1],...[]);})(f2(...));return $r;});
t(function(){$r=(function($f){return $f(...[],...[]);})('C7::m');return $r;});
t(function(){$v0=2.5;$v1=[1];$w0=null;$r=(function($f)use(&$v0,&$v1,&$w0){return $f(...[$v0,$v1,'x'=>$w0]);})('C7::m');return $r;});
t(function(){$v0=3.0;$v1='x';$v2=true;$w0=[1];$w1=2.5;$w2=[1];$r=C7::m($v0,$v1,$v2,x:$w0,z:$w1,a:$w2);return $r;});
t(function(){$v0='5';$r=f2(...[$v0],...[]);return $r;});
t(function(){$r=f2();return $r;});
t(function(){$v0=[1];$w0=[1];$r=f8($v0,a:$w0);return $r;});
t(function(){$r=f6();return $r;});
t(function(){$v0=7;$v1=7;$w0=3.0;$r=f6(...[$v0,$v1,'y'=>$w0]);return $r;});
t(function(){$v0=7;$v1=2.5;$w1=0;$r=f6($v0,$v1,k:new ArrayObject([1]),y:$w1);return $r;});
t(function(){$v0=null;$v1=3.0;$w0=true;$w1='5 apples';$r=C4::m(...[$v0,$v1],...['a'=>$w0,'x'=>$w1,'k'=>new ArrayObject([1])]);return $r;});
t(function(){$r=(function($f){return $f(...[]);})('f6');return $r;});
t(function(){$w0=null;$r=(new C3(z:$w0))->v;return $r;});
t(function(){$v0='5 apples';$w0=true;$r=call_user_func_array('C7::m',[$v0,'a'=>$w0]);return $r;});
t(function(){$v0='5 apples';$v1='1.5';$w0=null;$w1=null;$r=(function($f)use(&$v0,&$v1,&$w0,&$w1){return $f(...[$v0,$v1],...['a'=>$w0,'x'=>$w1]);})(['C4','m']);return $r;});
t(function(){$r=(function($f){return $f(...[]);})('f6');return $r;});
t(function(){$v0=[1];$w1=2.5;$w2=2.5;$r=f2(...[$v0],...['y'=>new ArrayObject([1]),'x'=>$w1,'a'=>$w2]);return $r;});
t(function(){$v0=[1];$r=call_user_func_array('C7::m',[$v0,'a'=>new ArrayObject([1])]);return $r;});
t(function(){$w0=null;$r=(function($f)use(&$w0){return $f(...['z'=>$w0]);})(f2(...));return $r;});
