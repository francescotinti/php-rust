<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

class C0{function __invoke(int|string &...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}}
class C1{function __invoke(array $a=[9],Traversable|array $b,$c='d'){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
class C2{function __invoke(float|string $a,float|string $b,?float ...$c){$c+=['z'=>2];$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
$GLOBALS['f3']=function(Traversable|array $a,?float &$b,...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];};
function f4(string|float $a='d',?float &$b,?string $c=null){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$b='M';return [$a,$b,$c];}
class C5{function m(?string $a,$b,array &$c,?float ...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$c='M';return [$a,$b,$c,$d];}}
$GLOBALS['f6']=function(int $a,?int $b,?string ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b,$c];};
function f7(array $a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}
t(function(){$r=call_user_func($GLOBALS['f6']);return $r;});
t(function(){$r=call_user_func(new C1,null,'5 apples','5 apples',2.5);return $r;});
t(function(){$v0=[];$w0='5 apples';$r=(function()use(&$v0,&$w0){$f=$GLOBALS['f3'];return $f(...[$v0],...['a'=>$w0]);})();return $r;});
t(function(){$v1=7;$v2=0;$w0='5';$w1='5 apples';$w2='x';$r=call_user_func_array([new C5,'m'],[new ArrayObject([1]),&$v1,&$v2,'c'=>&$w0,'b'=>&$w1,'a'=>&$w2]);return $r;});
t(function(){$r=call_user_func_array(new C1,['5 apples','c'=>2.5]);return $r;});
t(function(){$v1=false;$w0=[1];$r=call_user_func($GLOBALS['f3'],new ArrayObject([1]),$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1,$w0];});
t(function(){$r=call_user_func_array($GLOBALS['f3'],[]);return $r;});
t(function(){$r=call_user_func_array(new C2,[1,'5 apples','a'=>7]);return $r;});
t(function(){$v0=0;$r=array_map(new C1,[$v0]);return $r;});
t(function(){$v0='x';$v1=true;$v2=0;$w0=false;$r=(function()use(&$v0,&$v1,&$v2,&$w0){$f='f7';return $f(...[$v0,$v1,$v2],...['a'=>$w0]);})();return $r;});
t(function(){$v1=[1];$v2='x';$r=(function()use(&$v1,&$v2){$f=new C1;return $f(...[new ArrayObject([1]),$v1,$v2],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1,$v2];});
t(function(){$r=call_user_func_array('f7',[1,'z'=>new ArrayObject([1]),'a'=>[1]]);return $r;});
t(function(){$v0=true;$r=call_user_func_array($GLOBALS['f3'],[$v0,new ArrayObject([1])]);return $r;});
t(function(){$r=call_user_func($GLOBALS['f6']);return $r;});
t(function(){$v0=[];$v1=true;$v2=[1];$w0=[];$w1=0;$w2='x';$r=(new C5)->m(...[$v0,$v1,$v2],...['b'=>$w0,'y'=>$w1,'c'=>$w2]);return $r;});
t(function(){$r=(function(){$f=[new C5,'m'];return $f(...[],...['a'=>[],'c'=>'1.5','b'=>true,'z'=>true]);})();return $r;});
t(function(){$r=array_map(new C1,[7]);return $r;});
t(function(){$r=(function(){$f='f7';return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f=[new C5,'m'];return $f('5 apples',2.5,false);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...[],...[]);})();return $r;});
t(function(){$v0=[1];$r=array_map('f7',[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0='5';$v1=null;$v2=[];$w0=[1];$r=(function()use(&$v0,&$v1,&$v2,&$w0){$f=$GLOBALS['f3'];return $f(...[&$v0,&$v1,&$v2],...['b'=>&$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0];});
t(function(){$r=call_user_func_array([new C5,'m'],['5 apples',new ArrayObject([1]),'x']);return $r;});
t(function(){$w0=true;$w1=true;$r=call_user_func_array(new C1,['c'=>&$w0,'a'=>&$w1]);return $r;});
t(function(){$v0=1;$v1=false;$r=f4(...[$v0,$v1],...[]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$w0=2.5;$r=(function()use(&$w0){$f=$GLOBALS['f6'];return $f(new ArrayObject([1]));})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=call_user_func_array(new C0,[]);return $r;});
t(function(){$v0=null;$v1=null;$w0=2.5;$w1='5 apples';$w2=1;$r=(function()use(&$v0,&$v1,&$w0,&$w1,&$w2){$f=new C1;return $f($v0,$v1);})();return $r;});
t(function(){$r=call_user_func_array(new C0,[]);return $r;});
t(function(){$v0=false;$v1='x';$r=(new C5)->m($v0,$v1);return $r;});
t(function(){$v0=1;$w0=[];$w1=2.5;$w2='5 apples';$r=call_user_func_array($GLOBALS['f3'],[$v0,'a'=>$w0,'y'=>$w1,'b'=>$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2];});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...['x',7,'b'=>0,'z'=>0]);})();return $r;});
t(function(){$v0=false;$v2=[1];$r=call_user_func(new C1,$v0,new ArrayObject([1]),$v2);return $r;});
t(function(){$v0=7;$v1=7;$r=(function()use(&$v0,&$v1){$f='f4';return $f(...[&$v0,&$v1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=call_user_func_array(new C2,[true]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(...[null,'a'=>[],'b'=>null,'z'=>1]);})();return $r;});
t(function(){$v0=1;$v1=true;$r=call_user_func_array(new C2,[&$v0,&$v1]);return $r;});
t(function(){$r=(function(){$f=new C2;return $f();})();return $r;});
t(function(){$v1=7;$r=call_user_func(new C2,new ArrayObject([1]),$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1];});
t(function(){$r=call_user_func_array($GLOBALS['f3'],[]);return $r;});
