<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

function f0(string $a,&$b,$c='d',int|string $d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b,$c,$d];}
class C1{public $v;function __construct(&$a,mixed $b,?string $c,array &$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c,$d];}}
function f2(mixed $a=null){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}
function f3($a,bool $b,$c,float $d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}
class C4{#[\Deprecated("d4")] function m(int &$a=3,float $b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b];}}
function f5(?string $a,float $b,$c='d'){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}
$GLOBALS['f6']=function($a='d',float|string $b=1.5){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];};
function f7(int|string $a,float|string $b=1.5,int|string $c=4){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(...['b'=>false]);})();return $r;});
t(function(){$r=call_user_func_array([new C4,'m'],[7,'a'=>true]);return $r;});
t(function(){$v0=[1];$v1=null;$v2='5';$v3=2.5;$v4=7;$v5=[];$r=(new ReflectionClass('C1'))->newInstanceArgs([$v0,$v1,$v2,$v3,$v4,$v5])->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$v4,$v5];});
t(function(){$r=call_user_func('f2');return $r;});
t(function(){$v0=true;$v1=2.5;$r=call_user_func('f7',$v0,$v1,new ArrayObject([1]));return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0=0;$v1='5';$v2='5';$r=f5(...[&$v0,&$v1,&$v2]);return $r;});
t(function(){$r=array_map('f3',[[]]);return $r;});
t(function(){$r=f2(...[],...[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(new ArrayObject([1]),new ArrayObject([1]));})();return $r;});
t(function(){$r=f0(...[],...[]);return $r;});
t(function(){$v0=[];$r=(function()use(&$v0){$f=$GLOBALS['f6'];return $f(...[&$v0]);})();return $r;});
t(function(){$r=(function(){$f=[new C4,'m'];return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(...['5','5'],...['b'=>'1.5']);})();return $r;});
t(function(){$r=call_user_func_array('f2',[]);return $r;});
t(function(){$v0=true;$v1=7;$r=call_user_func_array('f3',[&$v0,&$v1]);return $r;});
t(function(){$r=call_user_func_array('f5',[]);return $r;});
t(function(){$r=call_user_func_array('f3',['5','x',false,'5 apples']);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(...[true],...['a'=>[1]]);})();return $r;});
t(function(){$v0=false;$v1=true;$r=(function()use(&$v0,&$v1){$f=[new C4,'m'];return $f($v0,$v1);})();return $r;});
t(function(){$v0=2.5;$r=(new ReflectionClass('C1'))->newInstanceArgs([&$v0])->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=f3(...)(2.5);return $r;});
t(function(){$v0='5';$v1=2.5;$r=(new ReflectionClass('C1'))->newInstanceArgs([$v0,$v1])->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0=1;$r=array_map([new C4,'m'],[$v0]);return $r;});
t(function(){$r=(new C1(...[null]))->v;return $r;});
t(function(){$r=(new C1([],[],0))->v;return $r;});
t(function(){$r=f5(a:1);return $r;});
t(function(){$r=f2(...)();return $r;});
t(function(){$r=f0('5 apples',null,true,[1],a:'x');return $r;});
t(function(){$v0=null;$v1=2.5;$v2=[1];$r=(function()use(&$v0,&$v1,&$v2){$f='f7';return $f(...[$v0,$v1,$v2]);})();return $r;});
t(function(){$r=call_user_func_array('f5',[null]);return $r;});
t(function(){$v0=null;$w0=[1];$w1=0;$r=(new C4)->m($v0,a:$w0,b:$w1);return $r;});
t(function(){$r=f3();return $r;});
t(function(){$v0=false;$r=array_map($GLOBALS['f6'],[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(new C1(...[1,'5',2.5],...['c'=>'5','a'=>7,'z'=>'5 apples','d'=>[],'b'=>0]))->v;return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f6'],[]);return $r;});
t(function(){$v0='x';$v1='5 apples';$w0=false;$w1=0;$r=(function()use(&$v0,&$v1,&$w0,&$w1){$f='f5';return $f(...[$v0,$v1,'c'=>$w0,'b'=>$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$r=(function(){$f=[new C4,'m'];return $f(new ArrayObject([1]),0);})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f6']);return $r;});
t(function(){$v0=0;$v2=1;$v3='1.5';$v4='5 apples';$w0='1.5';$w1='1.5';$r=call_user_func('f3',$v0,new ArrayObject([1]),$v2,$v3,$v4);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v2,$v3,$v4,$w0,$w1];});
t(function(){$r=f3(...['1.5',[1],'5 apples']);return $r;});
