<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='snap'||$n==='u')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function snap($n,$a){$GLOBALS['B'][]=$n.json_encode(nz($a)).'<'.fr(debug_backtrace()).'>';}
function u($r){return $r instanceof Generator?['G',nz(iterator_to_array($r,false))]:nz($r);}
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']=[];$l='-';try{$r=u($f());$o="ok ".json_encode($r);}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=fr($e->getTrace());}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",implode(' ; ',$GLOBALS['B']),"\n";}

class C0{function m(array ...$r){snap(func_num_args(),func_get_args());$fw=null;return [$r,$fw];}}
class C1{static function m(array $a=[9]){snap(func_num_args(),func_get_args());$fw=u((new C0)->m(...['p'=>2,'q'=>3]));return [$a,$fw];}}
class C2{static function m(mixed $a,string ...$r){snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(...$r);})([new C0,'m']));if(func_num_args()>1)throw new Exception('b2');return [$a,$r,$fw];}}
$GLOBALS['f3']=function(array $a=[9],string ...$r){snap(func_num_args(),func_get_args());$fw=null;if(count(func_get_args())%2)throw new Exception('b3');return [$a,$r,$fw];};
class C4{function __invoke($a,int ...$r){snap(func_num_args(),func_get_args());$fw=null;return [$a,$r,$fw];}}
$GLOBALS['f5']=function(int ...$r){snap(func_num_args(),func_get_args());$fw=u((new C0)->m(...$r,...['p'=>2]));return [$r,$fw];};
$GLOBALS['f6']=function(array $a,?int ...$r){snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(1,...$r);})($GLOBALS['f3']));return [$a,$r,$fw];};
class C7{static function m(){snap(func_num_args(),func_get_args());$fw=u(C1::m(...['p'=>2,'q'=>3]));return [$fw];}}
function f8($a='d',$b='d',string ...$r){snap(func_num_args(),func_get_args());$fw=null;if(true)throw new Exception('b8');return [$a,$b,$r,$fw];}
t(function(){$v0=true;$w0=7;$r=(function($f)use(&$v0,&$w0){return $f(...[$v0],...['a'=>$w0]);})(new C4);return $r;});
t(function(){$v0='x';$v1=[1];$w0=7;$r=call_user_func_array('f8',[$v0,$v1,'b'=>$w0]);return $r;});
t(function(){$w0='5';$w1=0;$r=C2::m(z:$w0,a:$w1);return $r;});
t(function(){$v0=0;$w0=0;$w1=[1];$r=C2::m(...[$v0],...['x'=>$w0,'a'=>$w1]);return $r;});
t(function(){$v0=3.0;$w0=7;$r=call_user_func_array($GLOBALS['f3'],[&$v0,'a'=>&$w0]);return $r;});
t(function(){$w0='1.5';$w1=2.5;$w2='x';$w3=0;$r=call_user_func_array(new C4,['z'=>$w0,'a'=>$w1,'y'=>$w2,'x'=>$w3]);return $r;});
t(function(){$w0=null;$r=(function($f)use(&$w0){return $f(...['a'=>$w0]);})(new C4);return $r;});
t(function(){$w0=7;$w1='5 apples';$w2='5 apples';$w3=2.5;$r=(function($f)use(&$w0,&$w1,&$w2,&$w3){return $f(...[],...['y'=>$w0,'k'=>$w1,'a'=>$w2,'x'=>$w3]);})($GLOBALS['f6']);return $r;});
t(function(){$v0='5 apples';$v1='5';$v2=true;$w0='x';$w1=7;$w2='1.5';$r=(function($f)use(&$v0,&$v1,&$v2,&$w0,&$w1,&$w2){return $f(...[&$v0,&$v1,&$v2,'a'=>&$w0,'z'=>&$w1,'x'=>&$w2,'y'=>new ArrayObject([1])]);})($GLOBALS['f3']);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f3'],[]);return $r;});
t(function(){$v0=[1];$w0='x';$w1=0;$r=C2::m(...[$v0,'y'=>$w0,'z'=>$w1]);return $r;});
t(function(){$r=C7::m();return $r;});
t(function(){$v0='5 apples';$w0=1;$r=(function($f)use(&$v0,&$w0){return $f(...[$v0],...['x'=>$w0]);})(['C7','m']);return $r;});
t(function(){$v0=7;$w0='5';$r=call_user_func_array($GLOBALS['f6'],[&$v0,'k'=>&$w0,'a'=>new ArrayObject([1])]);return $r;});
t(function(){$r=(function($f){return $f(...[]);})($GLOBALS['f6']);return $r;});
t(function(){$v0=0;$w0=2.5;$r=call_user_func_array($GLOBALS['f6'],[&$v0,'y'=>&$w0,'a'=>new ArrayObject([1])]);return $r;});
t(function(){$v0=0;$w0=null;$r=call_user_func_array($GLOBALS['f6'],[$v0,'a'=>$w0]);return $r;});
t(function(){$v0=2.5;$v1='1.5';$w0=0;$r=(function($f)use(&$v0,&$v1,&$w0){return $f(...[$v0,$v1],...['a'=>$w0]);})($GLOBALS['f6']);return $r;});
t(function(){$v0=0;$v1=3.0;$w0=[1];$r=(function($f)use(&$v0,&$v1,&$w0){return $f(...[$v0,$v1],...['a'=>$w0]);})($GLOBALS['f6']);return $r;});
t(function(){$r=(function($f){return $f(...[]);})($GLOBALS['f3']);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f3'],[]);return $r;});
t(function(){$w0=3.0;$w1='x';$r=(function($f)use(&$w0,&$w1){return $f(...['k'=>$w0,'y'=>$w1]);})(['C2','m']);return $r;});
t(function(){$w0='5';$w1=2.5;$w2=true;$w3=3.0;$r=(function($f)use(&$w0,&$w1,&$w2,&$w3){return $f(...[],...['z'=>$w0,'x'=>$w1,'a'=>$w2,'y'=>$w3]);})($GLOBALS['f6']);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f6'],[]);return $r;});
t(function(){$v0=true;$w0=null;$w1=3.0;$r=(function($f)use(&$v0,&$w0,&$w1){return $f(...[&$v0,'z'=>&$w0,'a'=>&$w1]);})('f8');return $r;});
t(function(){$v0=2.5;$w0=2.5;$r=(function($f)use(&$v0,&$w0){return $f(...[&$v0],...['z'=>&$w0]);})(new C4);return $r;});
t(function(){$v0='x';$w0=null;$r=call_user_func_array($GLOBALS['f3'],[&$v0,'z'=>&$w0]);return $r;});
t(function(){$v0='5';$v1=[1];$r=call_user_func_array(new C4,[$v0,$v1]);return $r;});
t(function(){$v0=true;$w0='5';$w1=1;$r=C2::m($v0,new ArrayObject([1]),a:$w0,y:$w1);return $r;});
t(function(){$v0='5';$v1=true;$w0=3.0;$w1=2.5;$r=(function($f)use(&$v0,&$v1,&$w0,&$w1){return $f(...[&$v0,&$v1,'z'=>&$w0,'x'=>&$w1]);})(['C7','m']);return $r;});
t(function(){$r=(function($f){return $f(...[],...[]);})($GLOBALS['f3']);return $r;});
t(function(){$w0='5';$w1='1.5';$r=(function($f)use(&$w0,&$w1){return $f(...[],...['a'=>$w0,'x'=>$w1]);})($GLOBALS['f3']);return $r;});
t(function(){$w0=1;$w1='5';$w2='5';$r=call_user_func_array(['C7','m'],['z'=>&$w0,'k'=>&$w1,'x'=>&$w2]);return $r;});
t(function(){$v0=2.5;$v1=7;$v2='1.5';$w0=0;$w1=null;$w2='x';$w3='5';$r=call_user_func_array('f8',[$v0,$v1,$v2,'a'=>$w0,'k'=>$w1,'y'=>$w2,'b'=>$w3,'z'=>new ArrayObject([1])]);return $r;});
t(function(){$r=(function($f){return $f(...[]);})($GLOBALS['f6']);return $r;});
t(function(){$w0='1.5';$w1=0;$w2=7;$w3=0;$r=(function($f)use(&$w0,&$w1,&$w2,&$w3){return $f(...['k'=>$w0,'z'=>$w1,'y'=>$w2,'a'=>$w3]);})(new C4);return $r;});
t(function(){$w1='x';$r=f8(b:new ArrayObject([1]),x:$w1);return $r;});
t(function(){$w0=null;$w1=[1];$r=(function($f)use(&$w0,&$w1){return $f(...['y'=>$w0,'a'=>$w1]);})($GLOBALS['f3']);return $r;});
t(function(){$v0=0;$r=(function($f)use(&$v0){return $f(...[$v0,new ArrayObject([1])]);})($GLOBALS['f3']);return $r;});
t(function(){$r=C7::m(...[],...[]);return $r;});
