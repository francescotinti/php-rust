<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='snap'||$n==='u')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function snap($n,$a){$GLOBALS['B'][]=$n.json_encode(nz($a)).'<'.fr(debug_backtrace()).'>';}
function u($r){return $r instanceof Generator?['G',nz(iterator_to_array($r,false))]:nz($r);}
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']=[];$l='-';try{$r=u($f());$o="ok ".json_encode($r);}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=fr($e->getTrace());}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",implode(' ; ',$GLOBALS['B']),"\n";}

function f0(int|string $a=4,?int ...$r){snap(func_num_args(),func_get_args());$fw=null;return [$a,$r,$fw];}
class C1{public $v;function __construct(?int $a,&...$r){snap(func_num_args(),func_get_args());$fw=u(call_user_func_array('f0',$r));$this->v=[$a,$r,$fw];}}
function f2($a,float $b=2.5){snap(func_num_args(),func_get_args());$fw=u((new C1(1,p:2))->v);yield [$a,$b,$fw];}
class C3{function m(mixed $a=null){snap(func_num_args(),func_get_args());$fw=null;return [$a,$fw];}}
function f4(string $a,string ...$r){snap(func_num_args(),func_get_args());$fw=u((new C1(...$r))->v);yield [$a,$r,$fw];}
class C5{function __invoke(int|string $a=4){snap(func_num_args(),func_get_args());$fw=null;return [$a,$fw];}}
class C6{function __invoke(float $a){snap(func_num_args(),func_get_args());$fw=u(f0(1,p:2));return [$a,$fw];}}
function f7(?int $a=null,float ...$r){snap(func_num_args(),func_get_args());$fw=null;yield [$a,$r,$fw];}
class C8{static function m(float $a=2.5,string ...$r){snap(func_num_args(),func_get_args());$fw=u((new C3)->m(...$r));if(true)throw new Exception('b8');return [$a,$r,$fw];}}
t(function(){$r=f4(...[],...[]);return $r;});
t(function(){$v0=null;$v1=3.0;$v2=0;$w0=2.5;$w1='1.5';$r=f4(...[$v0,$v1,$v2,'k'=>$w0,'a'=>$w1]);return $r;});
t(function(){$r=(function($f){return $f(...[]);})(['C8','m']);return $r;});
t(function(){$v0='5 apples';$w0=true;$r=(new C3)->m(...[$v0,'a'=>$w0]);return $r;});
t(function(){$v1=true;$w1='5 apples';$w2=2.5;$r=call_user_func_array(new C5,[new ArrayObject([1]),$v1,'z'=>new ArrayObject([1]),'k'=>$w1,'a'=>$w2]);return $r;});
t(function(){$r=f7(...[new ArrayObject([1])],...[]);return $r;});
t(function(){$v0=1;$w0=[1];$w1=true;$w2=2.5;$w3='5';$w4=[1];$r=call_user_func_array('f2',[&$v0,'x'=>&$w0,'a'=>&$w1,'b'=>&$w2,'k'=>&$w3,'y'=>&$w4]);return $r;});
t(function(){$v0='5 apples';$r=call_user_func_array('f4',[$v0]);return $r;});
t(function(){$v0='5';$r=call_user_func_array('f7',[$v0]);return $r;});
t(function(){$v0=true;$v1=7;$r=(function($f)use(&$v0,&$v1){return $f(...[$v0,$v1],...[]);})(new C6);return $r;});
t(function(){$v0=2.5;$v1='5 apples';$w1=2.5;$w2='5 apples';$r=call_user_func_array(new C6,[$v0,$v1,'a'=>new ArrayObject([1]),'z'=>$w1,'x'=>$w2]);return $r;});
t(function(){$v0=0;$v1=0;$w0=true;$r=call_user_func_array(new C6,[$v0,$v1,'z'=>$w0]);return $r;});
t(function(){$r=f2(...[]);return $r;});
t(function(){$w0=1;$r=C8::m(a:$w0);return $r;});
t(function(){$r=call_user_func_array(['C8','m'],[]);return $r;});
t(function(){$w0='1.5';$w1=1;$r=call_user_func_array(new C6,['x'=>$w0,'a'=>$w1]);return $r;});
t(function(){$v0=null;$v1=true;$w0=0;$r=call_user_func_array('f2',[&$v0,&$v1,'a'=>&$w0]);return $r;});
t(function(){$v0=1;$v1=[1];$r=call_user_func_array(new C5,[$v0,$v1,'a'=>new ArrayObject([1])]);return $r;});
t(function(){$v0=3.0;$w0='5 apples';$r=(function($f)use(&$v0,&$w0){return $f(...[$v0,'a'=>$w0]);})(new C6);return $r;});
t(function(){$v0=0;$v1=null;$w0='5 apples';$r=f7($v0,$v1,a:$w0);return $r;});
t(function(){$w0='5';$w1=7;$w2=3.0;$r=call_user_func_array(new C5,['z'=>$w0,'x'=>$w1,'a'=>$w2]);return $r;});
t(function(){$w0=0;$w1='1.5';$w2=7;$r=call_user_func_array(new C6,['x'=>$w0,'a'=>$w1,'k'=>$w2]);return $r;});
t(function(){$v0=1;$v1='5';$w0=1;$w1='x';$w2='1.5';$r=call_user_func_array(new C6,[&$v0,&$v1,'y'=>&$w0,'a'=>&$w1,'x'=>&$w2]);return $r;});
t(function(){$r=f7(...[new ArrayObject([1])]);return $r;});
t(function(){$v0='5';$v1='5';$v2='1.5';$w0=3.0;$w1=2.5;$r=(function($f)use(&$v0,&$v1,&$v2,&$w0,&$w1){return $f(...[&$v0,&$v1,&$v2,'y'=>&$w0,'a'=>&$w1]);})([new C3,'m']);return $r;});
t(function(){$v0='5 apples';$w0=null;$r=call_user_func_array(new C5,[$v0,'x'=>$w0]);return $r;});
t(function(){$v0=null;$r=f2(...[&$v0]);return $r;});
t(function(){$w0='5 apples';$r=f2(b:$w0);return $r;});
t(function(){$v0='5';$v1=0;$v2=true;$w0=true;$w1='5';$r=call_user_func_array([new C3,'m'],[&$v0,&$v1,&$v2,'y'=>&$w0,'a'=>&$w1,'k'=>new ArrayObject([1])]);return $r;});
t(function(){$w0=true;$w1='x';$r=(new C3)->m(a:$w0,z:$w1);return $r;});
t(function(){$v0=true;$v1=null;$w0=1;$w1=7;$r=(new C3)->m($v0,$v1,a:$w0,k:$w1);return $r;});
t(function(){$v0=7;$v1='x';$v2=1;$w0=3.0;$r=call_user_func_array(new C5,[$v0,$v1,$v2,'x'=>$w0]);return $r;});
t(function(){$v0=true;$r=call_user_func_array('f4',[$v0]);return $r;});
t(function(){$r=(function($f){return $f(...[],...[]);})(new C6);return $r;});
t(function(){$v0=[1];$v1='1.5';$w0=1;$w1=[1];$r=(new C3)->m($v0,$v1,y:$w0,z:$w1,a:new ArrayObject([1]));return $r;});
t(function(){$v0=true;$w0=3.0;$w1=7;$r=(function($f)use(&$v0,&$w0,&$w1){return $f(...[&$v0,'a'=>&$w0,'y'=>&$w1]);})(['C8','m']);return $r;});
t(function(){$w0=2.5;$w1='1.5';$w2=0;$r=(function($f)use(&$w0,&$w1,&$w2){return $f(...['y'=>&$w0,'a'=>&$w1,'k'=>&$w2]);})([new C3,'m']);return $r;});
t(function(){$v0=true;$w0=2.5;$w1='1.5';$r=(function($f)use(&$v0,&$w0,&$w1){return $f(...[$v0,'k'=>$w0,'a'=>$w1]);})(new C6);return $r;});
t(function(){$v0=0;$r=(function($f)use(&$v0){return $f(...[$v0]);})(new C5);return $r;});
t(function(){$v0=1;$w0=2.5;$w1=2.5;$w2=null;$r=call_user_func_array(['C8','m'],[&$v0,'y'=>&$w0,'a'=>&$w1,'x'=>&$w2]);return $r;});
