<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

function f0($a,$b='d',?string $c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b,$c];}
$GLOBALS['f1']=function(string $a='s',?string $b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];};
class C2{static function m(mixed $a,$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
class C3{function m(mixed $a=null,$b='d'){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
function f4($a,int $b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}
$GLOBALS['f5']=function(?string $a,?float $b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b];};
$GLOBALS['f6']=function(?int $a,int|string $b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];};
class C7{static function m($a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}}
t(function(){$r=f0(true,[1]);return $r;});
t(function(){$r=f0(...[]);return $r;});
t(function(){$v0=0;$w0=0;$w1=1;$w2=true;$r=call_user_func_array([new C3,'m'],[&$v0,'y'=>&$w0,'z'=>&$w1,'a'=>&$w2]);return $r;});
t(function(){$r=(function(){$f='C2::m';return $f(new ArrayObject([1]),false);})();return $r;});
t(function(){$r=(function(){$f='f0';return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f();})();return $r;});
t(function(){$r=C7::m(...[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(1,[1]);})();return $r;});
t(function(){$v0='1.5';$r=(new C3)->m(...[&$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f='C2::m';return $f(...[],...['b'=>'1.5','a'=>null,'y'=>true]);})();return $r;});
t(function(){$r=f0(...[0],...['a'=>2.5]);return $r;});
t(function(){$w0='1.5';$w1=2.5;$r=(function()use(&$w0,&$w1){$f=$GLOBALS['f6'];return $f();})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$r=(function(){$f='C7::m';return $f();})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(...[]);})();return $r;});
t(function(){$v0=7;$r=f4(...)($v0);return $r;});
t(function(){$v0=true;$r=call_user_func('f4',$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$w0='1.5';$r=(new C3)->m(...['b'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=call_user_func_array($GLOBALS['f5'],[7,'a'=>'5']);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(...[],...[]);})();return $r;});
t(function(){$w0=[];$r=C7::m(...[],...['a'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$v0='5 apples';$v1=[];$r=call_user_func_array('C2::m',[&$v0,&$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0='x';$v1=null;$r=(function()use(&$v0,&$v1){$f='C2::m';return $f(...[$v0,$v1],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=call_user_func_array($GLOBALS['f6'],['5',1,'a'=>7]);return $r;});
t(function(){$v1=2.5;$v2='1.5';$v4='x';$w0='1.5';$r=call_user_func('f0',new ArrayObject([1]),$v1,$v2,new ArrayObject([1]),$v4);return $r;});
t(function(){$r=f4(...[],...[]);return $r;});
t(function(){$r=(function(){$f='C2::m';return $f(...['x'],...[]);})();return $r;});
t(function(){$r=(new C3)->m(...[null,[1]]);return $r;});
t(function(){$w0=[1];$w1=0;$w2='5';$r=(function()use(&$w0,&$w1,&$w2){$f=$GLOBALS['f5'];return $f();})();return $r;});
t(function(){$r=call_user_func_array('C2::m',[[],1]);return $r;});
t(function(){$r=(function(){$f='f4';return $f(...[7],...['a'=>1]);})();return $r;});
t(function(){$v0='5 apples';$r=call_user_func_array($GLOBALS['f5'],[$v0]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(...['b'=>null,'a'=>null]);})();return $r;});
t(function(){$v0=true;$r=(new C3)->m(...[$v0],...[]);return $r;});
t(function(){$r=(function(){$f=[new C3,'m'];return $f(...['a'=>false,'a'=>'5']);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(...[],...[]);})();return $r;});
t(function(){$r=C2::m(...[],...['a'=>1,'z'=>'5 apples','a'=>new ArrayObject([1]),'b'=>null]);return $r;});
t(function(){$r=f0(...['5','5','a'=>'1.5','b'=>'x','c'=>[1]]);return $r;});
t(function(){$v0=7;$v1=false;$r=f4(...)($v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=f0(...[false,0,'5 apples']);return $r;});
t(function(){$r=(function(){$f='C7::m';return $f(1);})();return $r;});
