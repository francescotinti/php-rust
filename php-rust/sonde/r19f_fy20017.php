<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

class C0{static function m(string|float $a='d'){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}}
class C1{static function m(?string $a,int $b,?int $c=null){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
function f2(?float $a=null,float $b=2.5,int|float $c,float|string $d=1.5){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}
function f3(mixed $a,float $b=2.5){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}
$GLOBALS['f4']=fn(Traversable|array $a=[])=>[$a];
class C5{function __invoke(array $a=[9],Traversable|array $b=[],int|float $c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
class C6{function __invoke(Traversable|array ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}}
$GLOBALS['f7']=function(float $a=2.5,$b='d',int|float $c=1){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];};
t(function(){$r=(function(){$f='C1::m';return $f();})();return $r;});
t(function(){$v0=true;$r=call_user_func($GLOBALS['f4'],$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f=new C5;return $f(...['5 apples',0],...[]);})();return $r;});
t(function(){$v0=false;$w0=1;$r=C0::m(...[$v0],...['a'=>$w0]);return $r;});
t(function(){$w0=[];$w1=false;$w2=2.5;$r=(function()use(&$w0,&$w1,&$w2){$f=$GLOBALS['f7'];return $f(...['c'=>$w0,'b'=>$w1,'a'=>$w2]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func(new C5,new ArrayObject([1]));return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f4'],[]);return $r;});
t(function(){$r=call_user_func($GLOBALS['f7']);return $r;});
t(function(){$v0=[];$w0='1.5';$w1=0;$w2=2.5;$r=(function()use(&$v0,&$w0,&$w1,&$w2){$f='f3';return $f(...[$v0],...['b'=>$w0,'a'=>$w1,'a'=>$w2]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f7'],[0]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(...[],...[]);})();return $r;});
t(function(){$v0='1.5';$v1=false;$w0=0;$r=call_user_func(new C5,$v0,$v1);return $r;});
t(function(){$r=C1::m(null,'x','5 apples');return $r;});
t(function(){$w0=true;$r=call_user_func_array(new C6,['z'=>$w0]);return $r;});
t(function(){$r=(function(){$f=new C5;return $f(...[7,[],'5'],...['b'=>'1.5']);})();return $r;});
t(function(){$r=f3();return $r;});
t(function(){$v0='5 apples';$v1=[];$r=call_user_func($GLOBALS['f4'],$v0,$v1);return $r;});
t(function(){$r=(function(){$f=new C6;return $f();})();return $r;});
t(function(){$v0='x';$w0='5';$r=C0::m(...[$v0,'a'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=call_user_func_array('f3',[]);return $r;});
t(function(){$r=(function(){$f='C0::m';return $f(...[]);})();return $r;});
t(function(){$r=C0::m(0);return $r;});
t(function(){$r=f3(...[],...['a'=>'x']);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[new ArrayObject([1])]);})();return $r;});
t(function(){$r=(function(){$f=new C6;return $f(...[]);})();return $r;});
t(function(){$r=call_user_func(new C5,0);return $r;});
t(function(){$r=C0::m(...[],...[]);return $r;});
t(function(){$r=call_user_func('f2',null,[1]);return $r;});
t(function(){$r=array_map($GLOBALS['f4'],[null]);return $r;});
t(function(){$r=call_user_func('C0::m',[1],[1],[]);return $r;});
t(function(){$r=(function(){$f=new C5;return $f(...[]);})();return $r;});
t(function(){$v0=true;$v1='1.5';$v2='5 apples';$r=C1::m($v0,$v1,$v2);return $r;});
t(function(){$r=call_user_func_array(new C5,[2.5,7,null,'5 apples',0,'c'=>false,'b'=>7]);return $r;});
t(function(){$r=(function(){$f=new C6;return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[0]);})();return $r;});
t(function(){$r=C0::m(...[],...['a'=>new ArrayObject([1])]);return $r;});
t(function(){$r=C1::m(...['5','x','5 apples',0,null]);return $r;});
t(function(){$r=call_user_func('f2',7,[],1);return $r;});
t(function(){$v0=0;$v1=2.5;$w0='x';$w1=1;$w2='x';$w3=7;$w4=0;$r=call_user_func_array(new C5,[$v0,$v1,'a'=>$w0,'b'=>$w1,'a'=>$w2,'z'=>$w3,'c'=>$w4]);return $r;});
