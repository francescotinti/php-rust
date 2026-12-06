<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

function f0(Traversable|array &$a,string|float $b,$c,?int $d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}
class C1{static function m(?string $a,string $b='s',string ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
class C2{function __invoke(string|float &$a,float $b=2.5,int ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$a='M';return [$a,$b,$c];}}
class C3{function m(int|float $a=1,int $b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
$GLOBALS['f4']=fn(float $a,?string ...$b)=>[$a,$b];
function f5(string $a,int|float $b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}
function f6(?float $a,int $b,mixed ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}
class C7{public $v;function __construct(?float ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a];}}
t(function(){$v0=[1];$v1=0;$w0=[];$w1='x';$r=(function()use(&$v0,&$v1,&$w0,&$w1){$f=[new C3,'m'];return $f(...[$v0,$v1],...['b'=>$w0,'z'=>$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f();})();return $r;});
t(function(){$v0=[];$w0='5 apples';$w1=[];$w2=1;$w3='5';$r=call_user_func('f5',$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2,$w3];});
t(function(){$r=C1::m(...[true,0,2.5,'b'=>[]]);return $r;});
t(function(){$r=f0(...)(new ArrayObject([1]),'5 apples',0);return $r;});
t(function(){$r=(new C7(a:new ArrayObject([1])))->v;return $r;});
t(function(){$r=f5(...[],...['b'=>'x','z'=>new ArrayObject([1])]);return $r;});
t(function(){$r=array_map('f6',[1]);return $r;});
t(function(){$r=call_user_func('f5','1.5',new ArrayObject([1]));return $r;});
t(function(){$r=call_user_func('f6');return $r;});
t(function(){$r=call_user_func_array('f0',[false,[1],new ArrayObject([1]),new ArrayObject([1]),null]);return $r;});
t(function(){$v0=null;$v1='5 apples';$r=call_user_func_array('f6',[&$v0,&$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=call_user_func_array('f5',[]);return $r;});
t(function(){$r=(new C7(...[],...[]))->v;return $r;});
t(function(){$r=C1::m(...[7]);return $r;});
t(function(){$v0='1.5';$w0=[1];$r=call_user_func_array(new C2,[&$v0,'z'=>&$w0]);return $r;});
t(function(){$v0=[1];$v1=[];$v2=2.5;$r=f5(...[&$v0,&$v1,&$v2],...[]);return $r;});
t(function(){$r=call_user_func(new C2,'5',[]);return $r;});
t(function(){$v0='x';$v1=0;$r=call_user_func_array('C1::m',[$v0,$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(function(){$f='f0';return $f(...[0],...['z'=>[],'a'=>2.5,'b'=>'x','d'=>false,'c'=>0]);})();return $r;});
t(function(){$v0=7;$v1=[1];$w0=0;$w1=true;$r=(function()use(&$v0,&$v1,&$w0,&$w1){$f=new C2;return $f(...[$v0,$v1,'z'=>$w0,'b'=>$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[],...[]);})();return $r;});
t(function(){$v0=[];$r=(function()use(&$v0){$f=$GLOBALS['f4'];return $f(...[$v0]);})();return $r;});
t(function(){$v0='5';$v1='1.5';$w0=true;$r=(function()use(&$v0,&$v1,&$w0){$f=[new C3,'m'];return $f(...[&$v0,&$v1,'b'=>&$w0]);})();return $r;});
t(function(){$r=(new C3)->m(...[7],...[]);return $r;});
t(function(){$v0=1;$w0=[];$r=(function()use(&$v0,&$w0){$f=$GLOBALS['f4'];return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=call_user_func_array('f0',[]);return $r;});
t(function(){$r=f0();return $r;});
t(function(){$r=(new C7(...[]))->v;return $r;});
t(function(){$r=f6([1],1,y:null,b:0);return $r;});
t(function(){$r=array_map('f5',[[]]);return $r;});
t(function(){$r=(new C7())->v;return $r;});
t(function(){$v0=[1];$v1='1.5';$v2=2.5;$v3='1.5';$r=(function()use(&$v0,&$v1,&$v2,&$v3){$f='f6';return $f(...[$v0,$v1,$v2,$v3]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3];});
t(function(){$r=(function(){$f='f0';return $f(new ArrayObject([1]));})();return $r;});
t(function(){$v0=true;$r=call_user_func_array([new C3,'m'],[$v0]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f4'],['a'=>0,'a'=>0]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f4'],['a'=>7,'z'=>false]);return $r;});
t(function(){$r=(function(){$f='f0';return $f(...[2.5,1]);})();return $r;});
t(function(){$r=(new ReflectionClass('C7'))->newInstanceArgs([])->v;return $r;});
t(function(){$v0=0;$w0=false;$w1=false;$w2='x';$w3='1.5';$r=f6(...[$v0,'b'=>$w0,'a'=>$w1,'y'=>$w2,'z'=>$w3]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2,$w3];});
