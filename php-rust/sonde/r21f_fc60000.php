<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function nz($x){return is_object($x)?get_class($x):(is_array($x)?array_map('nz',$x):$x);}
function fr($t){$o=[];foreach($t as $f){if($f['function']==='t')break;$n=str_contains($f['function'],'{closure')?'{c}':$f['function'];if($n==='snap'||$n==='u')continue;$o[]=$n.json_encode(nz(array_values($f['args']??['-'])));}return implode(' ',$o);}
function snap($n,$a){$GLOBALS['B'][]=$n.json_encode(nz($a)).'<'.fr(debug_backtrace()).'>';}
function u($r){return $r instanceof Generator?['G',nz(iterator_to_array($r,false))]:nz($r);}
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']=[];$l='-';try{$r=u($f());$o="ok ".json_encode($r);}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=fr($e->getTrace());}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",implode(' ; ',$GLOBALS['B']),"\n";}

class C0{public $v;function __construct(int|string $a,array $b,float ...$r){snap(func_num_args(),func_get_args());$fw=null;$this->v=[$a,$b,$r,$fw];}}
class C1{function __invoke($a='d',string|float ...$r){snap(func_num_args(),func_get_args());$fw=null;return [$a,$r,$fw];}}
$GLOBALS['f2']=function(int $a,$b='d',...$r){snap(func_num_args(),func_get_args());$fw=null;return [$a,$b,$r,$fw];};
class C3{public $v;function __construct(...$r){snap(func_num_args(),func_get_args());$fw=null;$this->v=[$r,$fw];}}
class C4{static function m(){snap(func_num_args(),func_get_args());$fw=null;return [$fw];}}
$GLOBALS['f5']=function(...$r){snap(func_num_args(),func_get_args());$fw=u(C4::m(...func_get_args()));if(count(func_get_args())%2)throw new Exception('b5');return [$r,$fw];};
function f6($a='d',...$r){snap(func_num_args(),func_get_args());$fw=u(call_user_func_array('C4::m',$r));return [$a,$r,$fw];}
class C7{public $v;function __construct($a='d',...$r){snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(...$r,...['p'=>2]);})($GLOBALS['f5']));$this->v=[$a,$r,$fw];}}
function f8(int ...$r){snap(func_num_args(),func_get_args());$fw=u((function($f)use(&$r){return $f(...$r);})($GLOBALS['f2']));return [$r,$fw];}
t(function(){$v0='5';$w0=3.0;$r=(new C7(...[&$v0,'a'=>&$w0]))->v;return $r;});
t(function(){$v0=[1];$w0=0;$w1=2.5;$w2=null;$r=call_user_func_array('C4::m',[$v0,'k'=>$w0,'y'=>$w1,'z'=>$w2]);return $r;});
t(function(){$w0='5 apples';$r=f6(y:$w0);return $r;});
t(function(){$r=(function($f){return $f(...[]);})('f8');return $r;});
t(function(){$w0=2.5;$r=call_user_func_array('f8',['x'=>$w0]);return $r;});
t(function(){$r=(new C3())->v;return $r;});
t(function(){$v0='5';$r=(function($f)use(&$v0){return $f(...[$v0]);})('C4::m');return $r;});
t(function(){$v0='5 apples';$w0=[1];$w1=0;$w2=[1];$r=f8($v0,x:$w0,k:$w1,y:$w2);return $r;});
t(function(){$w0=7;$w1=7;$r=(function($f)use(&$w0,&$w1){return $f(...[],...['k'=>$w0,'z'=>$w1]);})($GLOBALS['f5']);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f5'],[]);return $r;});
t(function(){$r=(new C3(...[]))->v;return $r;});
t(function(){$v0=2.5;$v1='1.5';$v2='5 apples';$w1='1.5';$w2=1;$r=(function($f)use(&$v0,&$v1,&$v2,&$w1,&$w2){return $f(...[&$v0,&$v1,&$v2],...['b'=>new ArrayObject([1]),'x'=>&$w1,'y'=>&$w2]);})($GLOBALS['f2']);return $r;});
t(function(){$w0=[1];$r=call_user_func_array($GLOBALS['f5'],['x'=>&$w0]);return $r;});
t(function(){$v0='1.5';$v1='x';$r=(new C3($v0,$v1))->v;return $r;});
t(function(){$r=(new C3())->v;return $r;});
t(function(){$v0=[1];$v1=null;$r=f6($v0,$v1);return $r;});
t(function(){$v0='x';$r=(function($f)use(&$v0){return $f(...[$v0]);})('C4::m');return $r;});
t(function(){$w0=2.5;$w1='1.5';$r=f8(k:$w0,y:$w1);return $r;});
t(function(){$r=(function($f){return $f(...[],...[]);})('f8');return $r;});
t(function(){$r=f8();return $r;});
t(function(){$w0='5 apples';$r=call_user_func_array($GLOBALS['f2'],['b'=>$w0]);return $r;});
t(function(){$r=C4::m();return $r;});
t(function(){$w0=null;$w1=7;$w2=0;$r=(new C3(y:$w0,k:$w1,x:$w2))->v;return $r;});
t(function(){$v0='x';$w0='5';$w1=1;$w2=null;$w3=1;$r=(function($f)use(&$v0,&$w0,&$w1,&$w2,&$w3){return $f(...[$v0,'y'=>$w0,'k'=>$w1,'z'=>$w2,'a'=>$w3]);})('f6');return $r;});
t(function(){$v0=7;$w0='5';$w1='1.5';$r=call_user_func_array('f6',[&$v0,'a'=>&$w0,'x'=>&$w1]);return $r;});
t(function(){$r=(function($f){return $f(...[],...[]);})($GLOBALS['f5']);return $r;});
t(function(){$v0=1;$r=(new C3(...[$v0,new ArrayObject([1])]))->v;return $r;});
t(function(){$r=(function($f){return $f(...[],...[]);})('C4::m');return $r;});
t(function(){$v0=0;$w0=0;$w1=1;$w2='5 apples';$r=(new C7(...[&$v0,'k'=>&$w0,'a'=>&$w1,'y'=>&$w2]))->v;return $r;});
t(function(){$w0=1;$w1='x';$w2=0;$r=(new C7(y:$w0,a:$w1,z:$w2))->v;return $r;});
t(function(){$v0=2.5;$r=(new C7(...[&$v0]))->v;return $r;});
t(function(){$v0=true;$v1=null;$r=call_user_func_array($GLOBALS['f5'],[$v0,$v1]);return $r;});
t(function(){$v0=[1];$w0='5';$w1='5';$r=(new C3(...[$v0,'z'=>$w0,'x'=>$w1,'k'=>new ArrayObject([1])]))->v;return $r;});
t(function(){$v0='5 apples';$r=f8(...[$v0]);return $r;});
t(function(){$w0=true;$r=call_user_func_array('f6',[new ArrayObject([1]),'y'=>$w0]);return $r;});
t(function(){$w0='5 apples';$w1=1;$r=f8(z:$w0,x:$w1,k:new ArrayObject([1]));return $r;});
t(function(){$w0='5';$r=(new C3(z:$w0))->v;return $r;});
t(function(){$v0=7;$r=f8($v0);return $r;});
t(function(){$v0=true;$v1=null;$v2=7;$w0=1;$w1=null;$r=f6(...[&$v0,&$v1,&$v2],...['a'=>&$w0,'x'=>&$w1]);return $r;});
t(function(){$r=(function($f){return $f(...[]);})('C4::m');return $r;});
