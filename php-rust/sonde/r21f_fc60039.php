<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='snap'||$n==='u')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function snap($n,$a){$GLOBALS['B'][]=$n.json_encode(nz($a)).'<'.fr(debug_backtrace()).'>';}
function u($r){return $r instanceof Generator?['G',nz(iterator_to_array($r,false))]:nz($r);}
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']=[];$l='-';try{$r=u($f());$o="ok ".json_encode($r);}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=fr($e->getTrace());}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",implode(' ; ',$GLOBALS['B']),"\n";}

class C0{public $v;function __construct($a='d'){snap(func_num_args(),func_get_args());$fw=null;$this->v=[$a,$fw];}}
$GLOBALS['f1']=function(int ...$r){snap(func_num_args(),func_get_args());$fw=u((new C0(...$r))->v);if(func_num_args()>1)throw new Exception('b1');return [$r,$fw];};
function f2(string $a,$b,string ...$r){snap(func_num_args(),func_get_args());$fw=u((new C0(...$r))->v);yield [$a,$b,$r,$fw];}
function f3(array ...$r){snap(func_num_args(),func_get_args());$fw=u((new C0(...$r,...['p'=>2]))->v);if(func_num_args()>1)throw new Exception('b3');return [$r,$fw];}
function f4(mixed $a,int ...$r){snap(func_num_args(),func_get_args());$fw=u(call_user_func_array('f2',$r));return [$a,$r,$fw];}
function f5(string|float ...$r){snap(func_num_args(),func_get_args());$fw=u(f4(...func_get_args()));if(count(func_get_args())%2)throw new Exception('b5');return [$r,$fw];}
class C6{static function m($a,string ...$r){snap(func_num_args(),func_get_args());$fw=u((new C0(...$r))->v);return [$a,$r,$fw];}}
function f7($a,...$r){snap(func_num_args(),func_get_args());$fw=u(f3(...$r));return [$a,$r,$fw];}
class C8{function m(int $a,int|float ...$r){snap(func_num_args(),func_get_args());$fw=u(call_user_func_array('f2',func_get_args()));return [$a,$r,$fw];}}
t(function(){$w0=1;$w1='1.5';$r=(function($f)use(&$w0,&$w1){return $f(...[],...['b'=>$w0,'a'=>$w1]);})('f2');return $r;});
t(function(){$w0=0;$w1=null;$r=(function($f)use(&$w0,&$w1){return $f(...[],...['x'=>$w0,'y'=>$w1]);})('f7');return $r;});
t(function(){$w0='5';$w1=[1];$r=f2(...['a'=>$w0,'b'=>$w1]);return $r;});
t(function(){$r=f3();return $r;});
t(function(){$r=(function($f){return $f(...[],...[]);})('C6::m');return $r;});
t(function(){$v0='1.5';$r=f7(...[$v0]);return $r;});
t(function(){$w0=1;$w1=3.0;$r=(function($f)use(&$w0,&$w1){return $f(...['a'=>$w0,'x'=>$w1]);})('C6::m');return $r;});
t(function(){$r=f7(...[],...[]);return $r;});
t(function(){$w0='x';$w2=2.5;$r=(function($f)use(&$w0,&$w2){return $f(...['a'=>$w0,'x'=>new ArrayObject([1]),'z'=>$w2,'y'=>new ArrayObject([1])]);})([new C8,'m']);return $r;});
t(function(){$r=f5(new ArrayObject([1]));return $r;});
t(function(){$v0=true;$v1=2.5;$w0=2.5;$w1=null;$r=(function($f)use(&$v0,&$v1,&$w0,&$w1){return $f(...[&$v0,&$v1,'a'=>&$w0,'x'=>&$w1]);})([new C8,'m']);return $r;});
t(function(){$v1='x';$r=f4(...[new ArrayObject([1]),&$v1]);return $r;});
t(function(){$v0=1;$v2=0;$w0='5 apples';$w1=[1];$r=C6::m(...[&$v0,new ArrayObject([1]),&$v2,'a'=>&$w0,'y'=>&$w1]);return $r;});
t(function(){$v0=2.5;$v1='5 apples';$w0=1;$r=f2(...[$v0,$v1,'b'=>$w0]);return $r;});
t(function(){$v0=[1];$v1=2.5;$r=call_user_func_array('f3',[&$v0,&$v1]);return $r;});
t(function(){$w0=2.5;$r=(function($f)use(&$w0){return $f(...['k'=>&$w0]);})(f4(...));return $r;});
t(function(){$r=call_user_func_array(f4(...),[]);return $r;});
t(function(){$v0=0;$v1=[1];$v2=3.0;$v3='5 apples';$w0='5';$r=f2($v0,$v1,$v2,$v3,a:$w0);return $r;});
t(function(){$v0='5 apples';$w0=0;$w1=7;$r=call_user_func_array('f2',[&$v0,'a'=>&$w0,'y'=>&$w1,'k'=>new ArrayObject([1])]);return $r;});
t(function(){$r=f3();return $r;});
t(function(){$v1=0;$r=(new C8)->m(new ArrayObject([1]),$v1);return $r;});
t(function(){$w0='5';$w1=3.0;$r=f3(z:$w0,k:$w1);return $r;});
t(function(){$v0=7;$r=call_user_func_array('f7',[$v0,'y'=>new ArrayObject([1])]);return $r;});
t(function(){$v0=true;$r=f2($v0);return $r;});
t(function(){$v0='5 apples';$w0='5 apples';$r=f4($v0,a:$w0);return $r;});
t(function(){$v0=0;$r=(function($f)use(&$v0){return $f(...[$v0]);})('f7');return $r;});
t(function(){$w0=3.0;$w1=null;$r=call_user_func_array('f2',['k'=>$w0,'z'=>$w1]);return $r;});
t(function(){$r=f4();return $r;});
t(function(){$v0='5 apples';$w0=3.0;$w1=[1];$r=C6::m(...[$v0],...['a'=>$w0,'z'=>$w1]);return $r;});
t(function(){$r=f3();return $r;});
t(function(){$r=call_user_func_array('f5',[]);return $r;});
t(function(){$v0='5';$w0=[1];$r=(new C8)->m(...[$v0,'a'=>$w0]);return $r;});
t(function(){$r=f5();return $r;});
t(function(){$w0='x';$w1='5';$w2=[1];$r=(function($f)use(&$w0,&$w1,&$w2){return $f(...[],...['z'=>$w0,'a'=>$w1,'y'=>$w2]);})('C6::m');return $r;});
t(function(){$v0='x';$w0=[1];$r=f3($v0,z:$w0);return $r;});
t(function(){$r=call_user_func_array(f4(...),[]);return $r;});
t(function(){$v0='1.5';$v1=0;$r=call_user_func_array('f2',[$v0,$v1]);return $r;});
t(function(){$v0=2.5;$r=f5($v0);return $r;});
t(function(){$v0='x';$w0=[1];$w1='5';$w2=null;$w3=1;$r=(function($f)use(&$v0,&$w0,&$w1,&$w2,&$w3){return $f(...[$v0,'a'=>$w0,'z'=>$w1,'k'=>$w2,'y'=>$w3]);})('C6::m');return $r;});
t(function(){$v0=null;$r=(function($f)use(&$v0){return $f(...[$v0]);})(f4(...));return $r;});
