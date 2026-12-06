<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='snap'||$n==='u')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function snap($n,$a){$GLOBALS['B'][]=$n.json_encode(nz($a)).'<'.fr(debug_backtrace()).'>';}
function u($r){return $r instanceof Generator?['G',nz(iterator_to_array($r,false))]:nz($r);}
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']=[];$l='-';try{$r=u($f());$o="ok ".json_encode($r);}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=fr($e->getTrace());}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",implode(' ; ',$GLOBALS['B']),"\n";}

class C0{public $v;function __construct(int|string $a){snap(func_num_args(),func_get_args());$fw=null;$this->v=[$a,$fw];}}
class C1{static function m(int|float ...$r){snap(func_num_args(),func_get_args());$fw=u((new C0(1,...$r))->v);return [$r,$fw];}}
function f2($a,array $b=[9],int ...$r){snap(func_num_args(),func_get_args());$fw=u((new C0(...$r))->v);return [$a,$b,$r,$fw];}
class C3{function __invoke($a,$b){snap(func_num_args(),func_get_args());$fw=u((new C0(...['p'=>2,'q'=>3]))->v);return [$a,$b,$fw];}}
function f4($a,int ...$r){snap(func_num_args(),func_get_args());$fw=u(call_user_func_array('f2',$r));yield [$a,$r,$fw];}
function f5($a){snap(func_num_args(),func_get_args());$fw=u(f2(...['p'=>2,'q'=>3]));return [$a,$fw];}
function f6(){snap(func_num_args(),func_get_args());$fw=u(f5(q:1));return [$fw];}
function f7(){snap(func_num_args(),func_get_args());$fw=null;yield [$fw];}
function f8(int $a,array ...$r){snap(func_num_args(),func_get_args());$fw=u(C1::m(1,...$r));if(func_num_args()>1)throw new Exception('b8');return [$a,$r,$fw];}
t(function(){$v0='1.5';$w0=1;$w1=0;$w2='x';$w3='x';$r=call_user_func_array(new C3,[$v0,'x'=>$w0,'a'=>$w1,'k'=>$w2,'y'=>$w3]);return $r;});
t(function(){$v0=0;$v1=3.0;$w0=[1];$w1='5 apples';$w2=[1];$w3=null;$r=call_user_func_array('f4',[&$v0,&$v1,'y'=>&$w0,'a'=>&$w1,'z'=>&$w2,'k'=>&$w3]);return $r;});
t(function(){$v0=2.5;$v1=3.0;$w0=2.5;$w1=3.0;$r=f2($v0,$v1,a:$w0,b:$w1);return $r;});
t(function(){$v0='1.5';$v1=7;$r=f4($v0,$v1);return $r;});
t(function(){$v0=true;$v1='x';$w0=null;$w1=2.5;$w2=true;$r=(function($f)use(&$v0,&$v1,&$w0,&$w1,&$w2){return $f(...[&$v0,&$v1,'x'=>&$w0,'y'=>&$w1,'k'=>&$w2]);})('f6');return $r;});
t(function(){$v0=3.0;$v1=[1];$w0=true;$r=(function($f)use(&$v0,&$v1,&$w0){return $f(...[$v0,$v1,'z'=>$w0]);})('f5');return $r;});
t(function(){$v0=7;$w0=[1];$r=f5(...[$v0,'a'=>$w0]);return $r;});
t(function(){$w0=1;$w1='x';$r=f6(k:$w0,z:$w1);return $r;});
t(function(){$w0=1;$w1='1.5';$r=(function($f)use(&$w0,&$w1){return $f(...['k'=>$w0,'y'=>$w1]);})('f6');return $r;});
t(function(){$v0=0;$w0='x';$w1='5';$r=(function($f)use(&$v0,&$w0,&$w1){return $f(...[$v0,new ArrayObject([1]),'z'=>$w0,'b'=>$w1]);})(new C3);return $r;});
t(function(){$v0=0;$r=(function($f)use(&$v0){return $f(...[$v0],...[]);})('f4');return $r;});
t(function(){$r=f7();return $r;});
t(function(){$w0=null;$r=(function($f)use(&$w0){return $f(...['x'=>$w0]);})(new C3);return $r;});
t(function(){$v0=null;$r=f4(...[$v0]);return $r;});
t(function(){$v0='x';$v1=0;$r=f2($v0,$v1);return $r;});
t(function(){$w0='1.5';$r=f4(a:$w0);return $r;});
t(function(){$r=call_user_func_array('f5',[]);return $r;});
t(function(){$w0='5';$w1=null;$r=call_user_func_array(new C3,['a'=>&$w0,'b'=>&$w1]);return $r;});
t(function(){$w1='1.5';$r=(function($f)use(&$w1){return $f(...[],...['k'=>new ArrayObject([1]),'a'=>&$w1]);})('f8');return $r;});
t(function(){$v0=[1];$w0=0;$w1=true;$r=(function($f)use(&$v0,&$w0,&$w1){return $f(...[$v0],...['z'=>$w0,'a'=>$w1]);})('f5');return $r;});
t(function(){$v0=[1];$w0=3.0;$w1=3.0;$r=f5($v0,new ArrayObject([1]),a:$w0,k:$w1);return $r;});
t(function(){$v0=true;$w0=true;$w1=null;$r=call_user_func_array(new C3,[$v0,'b'=>$w0,'a'=>$w1]);return $r;});
t(function(){$w0='1.5';$w1=0;$w2=true;$r=(function($f)use(&$w0,&$w1,&$w2){return $f(...['a'=>$w0,'z'=>$w1,'x'=>$w2]);})(new C3);return $r;});
t(function(){$v0=true;$v1='1.5';$w0=[1];$r=f2(...[$v0,$v1,new ArrayObject([1]),'b'=>$w0]);return $r;});
t(function(){$r=f7(...[new ArrayObject([1])],...[]);return $r;});
t(function(){$r=call_user_func_array('f7',[]);return $r;});
t(function(){$v0=3.0;$w0=3.0;$w1='x';$r=(function($f)use(&$v0,&$w0,&$w1){return $f(...[&$v0,'k'=>&$w0,'b'=>&$w1]);})('f2');return $r;});
t(function(){$w0=[1];$w1=2.5;$r=(function($f)use(&$w0,&$w1){return $f(...['y'=>$w0,'a'=>$w1]);})(new C3);return $r;});
t(function(){$v0=[1];$v1='x';$w0=3.0;$r=f7($v0,$v1,y:$w0);return $r;});
t(function(){$v0=0;$w0=[1];$r=call_user_func_array('f4',[$v0,'y'=>$w0]);return $r;});
t(function(){$r=(function($f){return $f(...[]);})('f7');return $r;});
t(function(){$w0='1.5';$w2='5';$r=f6(...['z'=>$w0,'x'=>new ArrayObject([1]),'y'=>$w2]);return $r;});
t(function(){$v0=null;$w0=[1];$r=f5(...[$v0,'a'=>$w0]);return $r;});
t(function(){$v0=[1];$v1='1.5';$w0='x';$w1='x';$r=call_user_func_array(new C3,[&$v0,&$v1,'z'=>&$w0,'k'=>&$w1]);return $r;});
t(function(){$v0=3.0;$v1=3.0;$w0=1;$w1='5 apples';$w2=1;$w3='5';$r=f4($v0,$v1,y:$w0,a:$w1,z:$w2,x:$w3);return $r;});
t(function(){$w0=1;$w1=0;$w3=7;$r=f8(z:$w0,y:$w1,x:new ArrayObject([1]),a:$w3);return $r;});
t(function(){$w0='x';$w1=[1];$w2=null;$r=f2(...[],...['y'=>$w0,'k'=>$w1,'b'=>$w2]);return $r;});
t(function(){$v0='5 apples';$w0='x';$r=call_user_func_array('f4',[$v0,'a'=>$w0]);return $r;});
t(function(){$r=f7(...[]);return $r;});
t(function(){$r=call_user_func_array('f7',[]);return $r;});
