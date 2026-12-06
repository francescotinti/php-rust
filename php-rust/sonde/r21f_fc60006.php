<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='snap'||$n==='u')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function snap($n,$a){$GLOBALS['B'][]=$n.json_encode(nz($a)).'<'.fr(debug_backtrace()).'>';}
function u($r){return $r instanceof Generator?['G',nz(iterator_to_array($r,false))]:nz($r);}
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']=[];$l='-';try{$r=u($f());$o="ok ".json_encode($r);}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=fr($e->getTrace());}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",implode(' ; ',$GLOBALS['B']),"\n";}

class C0{function __invoke(){snap(func_num_args(),func_get_args());$fw=null;return [$fw];}}
function f1(int $a=3,int|float ...$r){snap(func_num_args(),func_get_args());$r=array_reverse($r,true);snap(func_num_args(),func_get_args());$fw=null;return [$a,$r,$fw];}
function f2(...$r){snap(func_num_args(),func_get_args());$fw=null;if(true)throw new Exception('b2');return [$r,$fw];}
function f3($a,$b='d',string|float ...$r){snap(func_num_args(),func_get_args());$fw=u(f1(...func_get_args()));return [$a,$b,$r,$fw];}
class C4{static function m($a,int|float ...$r){snap(func_num_args(),func_get_args());$fw=u(call_user_func_array(new C0,$r));if(count(func_get_args())%2)throw new Exception('b4');return [$a,$r,$fw];}}
function f5(mixed $a=null,...$r){snap(func_num_args(),func_get_args());$fw=null;return [$a,$r,$fw];}
class C6{public $v;function __construct(mixed $a,string ...$r){snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(...['p'=>2],...$r);})('f3'));$this->v=[$a,$r,$fw];}}
function f7(int|float ...$r){snap(func_num_args(),func_get_args());$fw=null;return [$r,$fw];}
class C8{function m(){snap(func_num_args(),func_get_args());$fw=u(C4::m(q:1));return [$fw];}}
t(function(){$r=f7(...[]);return $r;});
t(function(){$w0=2.5;$r=(new C6(a:$w0))->v;return $r;});
t(function(){$v0='x';$w0='x';$w1=3.0;$r=(function($f)use(&$v0,&$w0,&$w1){return $f(...[$v0],...['z'=>$w0,'a'=>$w1,'b'=>new ArrayObject([1])]);})('f3');return $r;});
t(function(){$v0='x';$w0=null;$w1=[1];$r=call_user_func_array('f3',[$v0,'b'=>$w0,'a'=>$w1]);return $r;});
t(function(){$v0='x';$r=f2(...[$v0]);return $r;});
t(function(){$v0=0;$v1=2.5;$r=f5(...[&$v0,&$v1],...[]);return $r;});
t(function(){$w0=null;$r=(function($f)use(&$w0){return $f(...['a'=>$w0]);})(f5(...));return $r;});
t(function(){$r=call_user_func_array(f7(...),[]);return $r;});
t(function(){$w0='x';$r=call_user_func_array(f5(...),['y'=>$w0,'a'=>new ArrayObject([1])]);return $r;});
t(function(){$r=f2();return $r;});
t(function(){$w0='5';$r=f3(...['a'=>$w0]);return $r;});
t(function(){$r=f5();return $r;});
t(function(){$v0=2.5;$r=(new C8)->m(...[&$v0],...[]);return $r;});
t(function(){$v0=2.5;$r=(function($f)use(&$v0){return $f(...[$v0],...[]);})([new C8,'m']);return $r;});
t(function(){$r=(function($f){return $f(...[]);})(f7(...));return $r;});
t(function(){$v0=2.5;$v1=1;$w0='x';$w1=2.5;$r=f5($v0,$v1,z:$w0,k:$w1);return $r;});
t(function(){$v0=2.5;$v1=null;$r=call_user_func_array('f3',[$v0,$v1]);return $r;});
t(function(){$v0='x';$w0='5';$r=(new C6(...[$v0,'a'=>$w0]))->v;return $r;});
t(function(){$v0='5';$v1=7;$w0=1;$w1=0;$w2=3.0;$r=C4::m($v0,$v1,y:$w0,a:$w1,x:$w2);return $r;});
t(function(){$w0='5 apples';$r=(new C6(a:$w0))->v;return $r;});
t(function(){$v0=0;$r=f3(...[$v0]);return $r;});
t(function(){$v0='5 apples';$v1=0;$w0=0;$r=(function($f)use(&$v0,&$v1,&$w0){return $f(...[&$v0,&$v1,new ArrayObject([1]),'a'=>&$w0]);})(['C4','m']);return $r;});
t(function(){$v0='5 apples';$w0='1.5';$w1=7;$r=f3($v0,b:$w0,a:$w1);return $r;});
t(function(){$r=(new C8)->m(...[],...[]);return $r;});
t(function(){$w0=7;$w1=0;$r=(new C6(...[],...['a'=>&$w0,'z'=>&$w1]))->v;return $r;});
t(function(){$w0=0;$w1=1;$w2=true;$r=(function($f)use(&$w0,&$w1,&$w2){return $f(...[],...['y'=>&$w0,'k'=>&$w1,'a'=>&$w2]);})(f5(...));return $r;});
t(function(){$w0=true;$r=(function($f)use(&$w0){return $f(...[],...['a'=>$w0]);})('f3');return $r;});
t(function(){$r=f7();return $r;});
t(function(){$w0=0;$r=f7(...[],...['x'=>$w0]);return $r;});
t(function(){$w0=0;$w1=0;$r=call_user_func_array([new C8,'m'],['x'=>&$w0,'y'=>&$w1]);return $r;});
t(function(){$v0='5';$w0='5 apples';$r=(new C6(...[$v0],...['x'=>$w0]))->v;return $r;});
t(function(){$r=C4::m(...[]);return $r;});
t(function(){$v0=7;$r=f5($v0);return $r;});
t(function(){$v0=[1];$v1=true;$w0=3.0;$r=(new C6(...[$v0,$v1,'a'=>$w0]))->v;return $r;});
t(function(){$w0='1.5';$r=call_user_func_array([new C8,'m'],['z'=>$w0]);return $r;});
t(function(){$v0=2.5;$w0=1;$r=(function($f)use(&$v0,&$w0){return $f(...[&$v0],...['z'=>&$w0]);})('f3');return $r;});
t(function(){$w0=1;$w1='5 apples';$r=(new C6(a:$w0,z:$w1))->v;return $r;});
t(function(){$v0=7;$r=(new C6(...[&$v0],...[]))->v;return $r;});
t(function(){$v0=1;$w0=2.5;$w1='5';$w2=2.5;$w3=null;$r=(function($f)use(&$v0,&$w0,&$w1,&$w2,&$w3){return $f(...[$v0,'a'=>$w0,'y'=>$w1,'k'=>$w2,'z'=>$w3]);})(f5(...));return $r;});
t(function(){$r=f2(...[]);return $r;});
