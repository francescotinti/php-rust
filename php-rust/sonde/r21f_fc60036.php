<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='snap'||$n==='u')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function snap($n,$a){$GLOBALS['B'][]=$n.json_encode(nz($a)).'<'.fr(debug_backtrace()).'>';}
function u($r){return $r instanceof Generator?['G',nz(iterator_to_array($r,false))]:nz($r);}
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']=[];$l='-';try{$r=u($f());$o="ok ".json_encode($r);}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=fr($e->getTrace());}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",implode(' ; ',$GLOBALS['B']),"\n";}

class C0{static function m(?int ...$r){snap(func_num_args(),func_get_args());$fw=null;return [$r,$fw];}}
function f1($a='d',...$r){snap(func_num_args(),func_get_args());$fw=null;return [$a,$r,$fw];}
function f2(...$r){snap(func_num_args(),func_get_args());$fw=null;yield [$r,$fw];}
function f3(float $a){snap(func_num_args(),func_get_args());$fw=null;return [$a,$fw];}
function f4($a='d',$b='d',...$r){snap(func_num_args(),func_get_args());$fw=u(f2(...['p'=>2],...$r));return [$a,$b,$r,$fw];}
class C5{function __invoke(?int $a,int|string $b=4){snap(func_num_args(),func_get_args());$fw=null;return [$a,$b,$fw];}}
function f6(int ...$r){snap(func_num_args(),func_get_args());$fw=u(call_user_func_array(f1(...),$r));if(count(func_get_args())%2)throw new Exception('b6');return [$r,$fw];}
function f7(...$r){snap(func_num_args(),func_get_args());$fw=u(call_user_func_array('f6',$r));return [$r,$fw];}
function f8($a='d',float ...$r){snap(func_num_args(),func_get_args());$fw=u(f4(...$r,...['p'=>2]));return [$a,$r,$fw];}
t(function(){$v0=1;$w0='1.5';$w1=3.0;$w2='5 apples';$r=f8($v0,a:$w0,x:$w1,y:$w2);return $r;});
t(function(){$r=(function($f){return $f(...[]);})('f3');return $r;});
t(function(){$v0=null;$w0=null;$r=call_user_func_array('f7',[&$v0,'z'=>&$w0]);return $r;});
t(function(){$v0=1;$w0='5 apples';$w1=3.0;$r=f4(...[$v0,'x'=>$w0,'k'=>$w1,'b'=>new ArrayObject([1])]);return $r;});
t(function(){$w0='5';$w1='x';$r=call_user_func_array('f7',['x'=>$w0,'k'=>$w1]);return $r;});
t(function(){$v0=true;$v1='x';$w0=null;$r=call_user_func_array('f7',[$v0,$v1,'x'=>$w0]);return $r;});
t(function(){$w0=0;$r=(function($f)use(&$w0){return $f(...['z'=>&$w0]);})('f6');return $r;});
t(function(){$v0=null;$v1='5 apples';$v2=[1];$v3='x';$w0='x';$w1=1;$r=(function($f)use(&$v0,&$v1,&$v2,&$v3,&$w0,&$w1){return $f(...[$v0,$v1,$v2,$v3],...['b'=>$w0,'a'=>$w1]);})('f4');return $r;});
t(function(){$v0=true;$v1=0;$v2=[1];$w0='5 apples';$w1=2.5;$r=f8($v0,$v1,$v2,a:$w0,x:$w1);return $r;});
t(function(){$v0=0;$w0='x';$w1='5 apples';$r=f4(...[$v0,'b'=>$w0,'k'=>$w1]);return $r;});
t(function(){$v0=7;$w0=null;$w1='5 apples';$r=(function($f)use(&$v0,&$w0,&$w1){return $f(...[&$v0],...['k'=>&$w0,'x'=>&$w1]);})('f7');return $r;});
t(function(){$w0=3.0;$w1=true;$r=(function($f)use(&$w0,&$w1){return $f(...['z'=>$w0,'x'=>$w1]);})('f2');return $r;});
t(function(){$v0=3.0;$w0=3.0;$r=call_user_func_array(new C5,[$v0,'x'=>$w0]);return $r;});
t(function(){$w0=2.5;$w1=null;$w2=[1];$r=call_user_func_array('f3',['a'=>&$w0,'k'=>&$w1,'z'=>&$w2]);return $r;});
t(function(){$v0=1;$r=call_user_func_array('f4',[&$v0]);return $r;});
t(function(){$w0=null;$w1=2.5;$r=(function($f)use(&$w0,&$w1){return $f(...['k'=>$w0,'y'=>$w1]);})('f6');return $r;});
t(function(){$v0='5';$w0=1;$w1=1;$r=f3($v0,a:$w0,y:$w1);return $r;});
t(function(){$r=(function($f){return $f(...[],...[]);})('f2');return $r;});
t(function(){$v0='1.5';$r=(function($f)use(&$v0){return $f(...[$v0]);})('f2');return $r;});
t(function(){$v0=null;$v1='5 apples';$w0=[1];$w1='5';$w2=2.5;$r=f3($v0,$v1,z:$w0,a:$w1,x:$w2);return $r;});
t(function(){$v0=3.0;$r=f6($v0);return $r;});
t(function(){$v0='5';$r=f8(...[$v0],...['z'=>new ArrayObject([1])]);return $r;});
t(function(){$v0=0;$v1=3.0;$r=(function($f)use(&$v0,&$v1){return $f(...[$v0,$v1],...[]);})(f8(...));return $r;});
t(function(){$r=(function($f){return $f(...[]);})(new C5);return $r;});
t(function(){$w0=null;$w1='x';$r=f6(k:$w0,x:$w1);return $r;});
t(function(){$v0=2.5;$r=call_user_func_array('f6',[$v0]);return $r;});
t(function(){$v0=2.5;$v1=true;$w0='1.5';$w1='1.5';$r=f4(...[$v0,$v1,'b'=>$w0,'a'=>$w1]);return $r;});
t(function(){$v0=true;$r=(function($f)use(&$v0){return $f(...[$v0],...[]);})('f2');return $r;});
t(function(){$v2='5 apples';$v3='1.5';$w0=7;$w1=true;$w2='x';$r=(function($f)use(&$v2,&$v3,&$w0,&$w1,&$w2){return $f(...[new ArrayObject([1]),new ArrayObject([1]),$v2,$v3],...['x'=>$w0,'a'=>$w1,'b'=>$w2]);})(new C5);return $r;});
t(function(){$v0=null;$w0=[1];$w1=0;$r=f4($v0,z:$w0,b:$w1);return $r;});
t(function(){$v0='x';$v1=3.0;$w0='5 apples';$r=call_user_func_array('f4',[$v0,$v1,'k'=>$w0]);return $r;});
t(function(){$w0='x';$r=call_user_func_array('f6',['y'=>$w0]);return $r;});
t(function(){$w0='5';$w1=7;$r=(function($f)use(&$w0,&$w1){return $f(...[],...['y'=>$w0,'x'=>$w1,'z'=>new ArrayObject([1])]);})(new C5);return $r;});
t(function(){$w0='5';$w1=null;$r=(function($f)use(&$w0,&$w1){return $f(...['b'=>$w0,'y'=>$w1,'x'=>new ArrayObject([1])]);})(new C5);return $r;});
t(function(){$v0=0;$w0='1.5';$w1=null;$r=f3($v0,new ArrayObject([1]),y:$w0,x:$w1);return $r;});
t(function(){$v0='1.5';$w0=null;$w1='1.5';$r=call_user_func_array(new C5,[$v0,'b'=>$w0,'a'=>$w1]);return $r;});
t(function(){$w0='1.5';$r=(function($f)use(&$w0){return $f(...[],...['y'=>$w0]);})('f7');return $r;});
t(function(){$v0='5';$v1='5 apples';$r=f6($v0,$v1);return $r;});
t(function(){$v0=7;$v1='5 apples';$w0=true;$w1=3.0;$w2=0;$w3='5 apples';$r=(function($f)use(&$v0,&$v1,&$w0,&$w1,&$w2,&$w3){return $f(...[$v0,$v1,'x'=>$w0,'y'=>$w1,'b'=>$w2,'a'=>$w3]);})('f4');return $r;});
t(function(){$v0=true;$v1='5';$w0='5';$w1=3.0;$w2=[1];$r=f4(...[$v0,$v1],...['b'=>$w0,'z'=>$w1,'y'=>$w2]);return $r;});
