<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='snap'||$n==='u')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function snap($n,$a){$GLOBALS['B'][]=$n.json_encode(nz($a)).'<'.fr(debug_backtrace()).'>';}
function u($r){return $r instanceof Generator?['G',nz(iterator_to_array($r,false))]:nz($r);}
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']=[];$l='-';try{$r=u($f());$o="ok ".json_encode($r);}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=fr($e->getTrace());}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",implode(' ; ',$GLOBALS['B']),"\n";}

$GLOBALS['f0']=function(float ...$r){snap(func_num_args(),func_get_args());$fw=null;if(func_num_args()>1)throw new Exception('b0');return [$r,$fw];};
class C1{function __invoke(int ...$r){snap(func_num_args(),func_get_args());$fw=null;return [$r,$fw];}}
class C2{static function m(int|float &...$r){snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(...$r,...['q'=>1]);})(new C1));if(true)throw new Exception('b2');return [$r,$fw];}}
function f3($a='d',...$r){snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(...$r);})(['C2','m']));yield [$a,$r,$fw];}
function f4(){snap(func_num_args(),func_get_args());$fw=null;return [$fw];}
class C5{public $v;function __construct(mixed $a=null,int ...$r){snap(func_num_args(),func_get_args());$fw=null;if(func_num_args()>1)throw new Exception('b5');$this->v=[$a,$r,$fw];}}
function f6($a,float $b,string ...$r){snap(func_num_args(),func_get_args());$fw=u(call_user_func_array('f3',$r));return [$a,$b,$r,$fw];}
function f7(string|float ...$r){snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(...$r);})($GLOBALS['f0']));if(count(func_get_args())%2)throw new Exception('b7');return [$r,$fw];}
function f8(array $a=[9],int ...$r){snap(func_num_args(),func_get_args());$fw=u(f6(1,...$r));return [$a,$r,$fw];}
t(function(){$v0=true;$w0=true;$w1=1;$r=f6($v0,b:$w0,x:$w1);return $r;});
t(function(){$v0=7;$v1=7;$v2='x';$w0=3.0;$r=call_user_func_array('f6',[$v0,$v1,$v2,'x'=>$w0]);return $r;});
t(function(){$w0=1;$w1='1.5';$w2=3.0;$r=(function($f)use(&$w0,&$w1,&$w2){return $f(...['x'=>&$w0,'z'=>&$w1,'a'=>&$w2]);})(f8(...));return $r;});
t(function(){$r=(function($f){return $f(...[],...[]);})('f3');return $r;});
t(function(){$w0='1.5';$w1=null;$r=(function($f)use(&$w0,&$w1){return $f(...[],...['z'=>$w0,'a'=>$w1]);})(f8(...));return $r;});
t(function(){$r=(function($f){return $f(...[],...[]);})('f4');return $r;});
t(function(){$v0=true;$v1='1.5';$v2=2.5;$w0='5 apples';$w1='x';$w2=0;$r=f8($v0,$v1,$v2,k:$w0,x:$w1,z:$w2);return $r;});
t(function(){$r=f8();return $r;});
t(function(){$r=(new C5())->v;return $r;});
t(function(){$w0=2.5;$r=call_user_func_array(['C2','m'],['k'=>$w0]);return $r;});
t(function(){$v0=0;$v1=2.5;$w0='x';$w1='5 apples';$w2=0;$r=(function($f)use(&$v0,&$v1,&$w0,&$w1,&$w2){return $f(...[&$v0,&$v1],...['a'=>&$w0,'k'=>&$w1,'z'=>&$w2]);})(f8(...));return $r;});
t(function(){$r=f4();return $r;});
t(function(){$w0='5 apples';$r=(function($f)use(&$w0){return $f(...[],...['a'=>$w0]);})('f6');return $r;});
t(function(){$w0='5 apples';$r=f8(new ArrayObject([1]),new ArrayObject([1]),a:$w0);return $r;});
t(function(){$w0='1.5';$w1='5';$r=call_user_func_array('f4',['k'=>$w0,'x'=>$w1]);return $r;});
t(function(){$r=f7();return $r;});
t(function(){$r=(new C5(...[],...[]))->v;return $r;});
t(function(){$r=f7(...[],...[]);return $r;});
t(function(){$r=(function($f){return $f(...[],...[]);})(f7(...));return $r;});
t(function(){$v0=2.5;$v1='5';$w0=null;$w1=2.5;$w2=true;$r=(function($f)use(&$v0,&$v1,&$w0,&$w1,&$w2){return $f(...[$v0,$v1],...['x'=>$w0,'z'=>$w1,'k'=>$w2]);})('f4');return $r;});
t(function(){$v0=true;$v1=0;$w0=[1];$w1='5';$w2=1;$r=f8($v0,$v1,x:$w0,y:$w1,k:$w2);return $r;});
t(function(){$w0='1.5';$r=(function($f)use(&$w0){return $f(...['a'=>&$w0]);})('f3');return $r;});
t(function(){$r=f7();return $r;});
t(function(){$v0=1;$w0=[1];$w1='5';$r=f8(...[$v0,new ArrayObject([1])],...['a'=>$w0,'z'=>$w1]);return $r;});
t(function(){$v1=3.0;$w0=7;$w1=7;$r=f8(new ArrayObject([1]),$v1,x:$w0,z:$w1);return $r;});
t(function(){$r=(function($f){return $f(...[]);})(f7(...));return $r;});
t(function(){$w0=7;$w1=null;$w2=null;$r=call_user_func_array('f3',['a'=>$w0,'z'=>$w1,'k'=>$w2]);return $r;});
t(function(){$r=call_user_func_array(f8(...),[new ArrayObject([1])]);return $r;});
t(function(){$v0=7;$r=C2::m(...[$v0]);return $r;});
t(function(){$v1=0;$w0=2.5;$w1='1.5';$w2=0;$r=call_user_func_array('f3',[new ArrayObject([1]),&$v1,'y'=>&$w0,'x'=>&$w1,'a'=>&$w2]);return $r;});
t(function(){$v0='1.5';$v1=3.0;$w0=7;$r=call_user_func_array(f7(...),[$v0,$v1,'x'=>$w0]);return $r;});
t(function(){$v0=1;$r=f3(...[$v0],...[]);return $r;});
t(function(){$v0=7;$w0=[1];$w1=3.0;$w2=true;$r=f4($v0,x:$w0,y:$w1,z:$w2);return $r;});
t(function(){$v0=3.0;$v1=null;$w0=2.5;$w1=7;$r=(new C5($v0,$v1,a:$w0,x:$w1))->v;return $r;});
t(function(){$r=call_user_func_array(f8(...),[]);return $r;});
t(function(){$r=f7(...[]);return $r;});
t(function(){$r=f7(...[],...[]);return $r;});
t(function(){$v0=[1];$v1='5 apples';$w0=7;$w1='1.5';$w2='5';$w3=7;$r=(function($f)use(&$v0,&$v1,&$w0,&$w1,&$w2,&$w3){return $f(...[&$v0,&$v1,'y'=>&$w0,'k'=>&$w1,'a'=>&$w2,'b'=>&$w3]);})('f6');return $r;});
t(function(){$w0=null;$w1='5 apples';$r=(new C5(k:$w0,a:$w1))->v;return $r;});
t(function(){$w0='x';$w1=3.0;$r=f8(a:$w0,k:$w1);return $r;});
