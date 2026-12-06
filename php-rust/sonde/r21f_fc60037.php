<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='snap'||$n==='u')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function snap($n,$a){$GLOBALS['B'][]=$n.json_encode(nz($a)).'<'.fr(debug_backtrace()).'>';}
function u($r){return $r instanceof Generator?['G',nz(iterator_to_array($r,false))]:nz($r);}
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']=[];$l='-';try{$r=u($f());$o="ok ".json_encode($r);}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=fr($e->getTrace());}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",implode(' ; ',$GLOBALS['B']),"\n";}

function f0(mixed $a,int|float ...$r){snap(func_num_args(),func_get_args());$fw=null;return [$a,$r,$fw];}
$GLOBALS['f1']=function(int $a,$b,...$r){snap(func_num_args(),func_get_args());$fw=u(f0(...$r));return [$a,$b,$r,$fw];};
function f2($a,int ...$r){snap(func_num_args(),func_get_args());$fw=null;return [$a,$r,$fw];}
class C3{function m($a,?int ...$r){snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(...['p'=>2],...$r);})($GLOBALS['f1']));return [$a,$r,$fw];}}
class C4{function __invoke(){snap(func_num_args(),func_get_args());$fw=null;return [$fw];}}
class C5{function m(int $a){snap(func_num_args(),func_get_args());$fw=u((new C3)->m(q:1));if(func_num_args()>1)throw new Exception('b5');return [$a,$fw];}}
class C6{function m(?int $a,float $b,float ...$r){snap(func_num_args(),func_get_args());$fw=u(f0(...$r,...['p'=>2]));return [$a,$b,$r,$fw];}}
function f7(array $a=[9],string|float &...$r){snap(func_num_args(),func_get_args());$fw=null;yield [$a,$r,$fw];}
class C8{function m(array $a=[9],array ...$r){snap(func_num_args(),func_get_args());$fw=u(call_user_func_array(f0(...),$r));if(func_num_args()>1)throw new Exception('b8');return [$a,$r,$fw];}}
t(function(){$v0=null;$r=(new C5)->m($v0);return $r;});
t(function(){$v0='5';$v1='x';$w0='1.5';$r=(function($f)use(&$v0,&$v1,&$w0){return $f(...[&$v0,&$v1],...['k'=>&$w0]);})(new C4);return $r;});
t(function(){$r=call_user_func_array([new C3,'m'],[]);return $r;});
t(function(){$w0=3.0;$r=(new C8)->m(...['a'=>$w0]);return $r;});
t(function(){$w1=3.0;$w2=true;$w3=null;$r=f7(...['k'=>new ArrayObject([1]),'a'=>&$w1,'z'=>&$w2,'x'=>&$w3]);return $r;});
t(function(){$w0=2.5;$r=f7(...['a'=>&$w0]);return $r;});
t(function(){$v0=[1];$w0='x';$w1=0;$r=(function($f)use(&$v0,&$w0,&$w1){return $f(...[&$v0,'a'=>&$w0,'k'=>&$w1]);})([new C3,'m']);return $r;});
t(function(){$v0=7;$r=(new C8)->m($v0);return $r;});
t(function(){$v0='1.5';$r=(new C8)->m($v0);return $r;});
t(function(){$w0=null;$r=(new C5)->m(z:$w0);return $r;});
t(function(){$v0=null;$v1=1;$r=(new C6)->m(...[&$v0,&$v1],...[]);return $r;});
t(function(){$v0=2.5;$r=call_user_func_array([new C3,'m'],[$v0]);return $r;});
t(function(){$v0=0;$w0=7;$r=(function($f)use(&$v0,&$w0){return $f(...[$v0,'a'=>$w0]);})('f7');return $r;});
t(function(){$v0=null;$r=f7(...[$v0]);return $r;});
t(function(){$w1=[1];$w2=3.0;$r=(function($f)use(&$w1,&$w2){return $f(...[],...['a'=>new ArrayObject([1]),'y'=>$w1,'b'=>$w2]);})([new C6,'m']);return $r;});
t(function(){$w0='1.5';$w1=0;$r=call_user_func_array(new C4,['x'=>$w0,'z'=>$w1]);return $r;});
t(function(){$r=(function($f){return $f(...[]);})(new C4);return $r;});
t(function(){$v0='5';$v1='1.5';$v2='5';$w0='5';$w1='1.5';$r=(new C8)->m(...[&$v0,&$v1,&$v2,'y'=>&$w0,'a'=>&$w1]);return $r;});
t(function(){$w0=2.5;$w1=true;$r=(function($f)use(&$w0,&$w1){return $f(...['a'=>$w0,'y'=>$w1]);})('f7');return $r;});
t(function(){$w0=0;$r=(function($f)use(&$w0){return $f(...['k'=>$w0]);})(new C4);return $r;});
t(function(){$v0=2.5;$w0=3.0;$r=f7($v0,x:$w0,a:new ArrayObject([1]));return $r;});
t(function(){$v0='1.5';$r=(new C5)->m(...[$v0]);return $r;});
t(function(){$w0=3.0;$r=(function($f)use(&$w0){return $f(...['z'=>&$w0]);})(new C4);return $r;});
t(function(){$v0=true;$w0='5 apples';$w1='1.5';$r=(new C6)->m(...[$v0],...['z'=>$w0,'b'=>$w1]);return $r;});
t(function(){$v0='1.5';$w0=[1];$w1='1.5';$w2='5';$r=call_user_func_array('f7',[$v0,'k'=>$w0,'y'=>$w1,'a'=>$w2]);return $r;});
t(function(){$r=(function($f){return $f(...[],...[]);})([new C8,'m']);return $r;});
t(function(){$v0='5';$r=(new C3)->m(...[$v0],...[]);return $r;});
t(function(){$v0=7;$v1=1;$v2=true;$w0=[1];$w1=1;$r=f7($v0,$v1,$v2,z:$w0,k:$w1);return $r;});
t(function(){$w0=0;$w1=0;$r=(function($f)use(&$w0,&$w1){return $f(...['a'=>&$w0,'k'=>&$w1]);})([new C3,'m']);return $r;});
t(function(){$w0=true;$w1=null;$r=(new C5)->m(new ArrayObject([1]),x:$w0,y:$w1);return $r;});
t(function(){$w0='5';$w1='x';$r=(function($f)use(&$w0,&$w1){return $f(...['x'=>$w0,'a'=>$w1]);})([new C5,'m']);return $r;});
t(function(){$v0=[1];$w0=2.5;$r=f2($v0,a:$w0);return $r;});
t(function(){$v0='x';$w0='5 apples';$w1=3.0;$w2=0;$r=(function($f)use(&$v0,&$w0,&$w1,&$w2){return $f(...[$v0,'z'=>$w0,'x'=>$w1,'a'=>$w2]);})([new C8,'m']);return $r;});
t(function(){$v0='x';$w0=7;$r=call_user_func_array([new C8,'m'],[$v0,'a'=>$w0]);return $r;});
t(function(){$v0=null;$v1=[1];$r=f7($v0,$v1);return $r;});
t(function(){$v0=2.5;$v1=null;$w0='5 apples';$w1='1.5';$r=(new C6)->m($v0,$v1,b:$w0,x:$w1);return $r;});
t(function(){$v0=true;$r=(new C3)->m(...[&$v0],...[]);return $r;});
t(function(){$w0='x';$r=(new C3)->m(a:$w0);return $r;});
t(function(){$v0=7;$r=call_user_func_array([new C8,'m'],[&$v0]);return $r;});
t(function(){$r=(new C8)->m(...[],...[]);return $r;});
