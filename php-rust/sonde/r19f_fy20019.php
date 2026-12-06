<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

class C0{static function m(?string $a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}}
function f1(int|string $a=4,mixed $b,int|string $c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}
class C2{static function m(?int $a=null,Traversable|array $b=[],$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
function f3($a,?int $b=null,array $c,?string $d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}
class C4{function m($a='d',?int $b=null){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
$GLOBALS['f5']=function(?int $a=null,?float $b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];};
$GLOBALS['f6']=function(?float &$a=null,int $b,mixed $c,int|string $d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];};
class C7{static function m(array &$a=[9]){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$a='M';return [$a];}}
t(function(){$r=C0::m(...[]);return $r;});
t(function(){$v0=1;$v1=0;$r=(function()use(&$v0,&$v1){$f=$GLOBALS['f5'];return $f(...[$v0,$v1]);})();return $r;});
t(function(){$r=f3();return $r;});
t(function(){$w0=1;$w1='5 apples';$r=call_user_func_array($GLOBALS['f5'],['b'=>&$w0,'a'=>&$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$v0=true;$r=C0::m(...[$v0],...[]);return $r;});
t(function(){$v0=true;$r=(function()use(&$v0){$f='f1';return $f(...[&$v0],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=C7::m(...['5 apples','a'=>1]);return $r;});
t(function(){$r=f3(...[0,new ArrayObject([1]),'1.5','5 apples']);return $r;});
t(function(){$r=call_user_func($GLOBALS['f5']);return $r;});
t(function(){$v0=true;$r=(function()use(&$v0){$f='C7::m';return $f(...[$v0],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=false;$w0=[];$r=(function()use(&$v0,&$w0){$f='C7::m';return $f(...[$v0,'a'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=call_user_func_array($GLOBALS['f6'],['1.5','1.5',true,2.5]);return $r;});
t(function(){$v0=true;$v1='5';$v2='5 apples';$v3=null;$r=f3(...[$v0,$v1,$v2,$v3],...[]);return $r;});
t(function(){$r=(function(){$f='C7::m';return $f(...[]);})();return $r;});
t(function(){$v0='5 apples';$w0=1;$w1='x';$r=call_user_func_array($GLOBALS['f5'],[$v0,'b'=>$w0,'a'=>$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$r=call_user_func_array([new C4,'m'],[7,'b'=>[]]);return $r;});
t(function(){$v0=[];$v1='5';$r=C2::m($v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0=null;$r=array_map('f1',[$v0]);return $r;});
t(function(){$v0='x';$w0='5 apples';$r=call_user_func_array('C0::m',[&$v0,'z'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$v0='1.5';$r=array_map('C7::m',[$v0]);return $r;});
t(function(){$r=(new C4)->m(...[]);return $r;});
t(function(){$v0=false;$v1=2.5;$w0=null;$w1='x';$r=f3(...[$v0,$v1,'a'=>$w0,'b'=>$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$v0='x';$r=call_user_func_array('C2::m',[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=f1(...)(false);return $r;});
t(function(){$r=(function(){$f=[new C4,'m'];return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f=[new C4,'m'];return $f(...[true,'5'],...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f='C0::m';return $f();})();return $r;});
t(function(){$r=(function(){$f=[new C4,'m'];return $f(...[[1],0,0]);})();return $r;});
t(function(){$v0=true;$v1=true;$r=(function()use(&$v0,&$v1){$f=$GLOBALS['f5'];return $f(...[$v0,$v1,new ArrayObject([1])]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=C2::m(7,[],[1]);return $r;});
t(function(){$r=call_user_func([new C4,'m'],[1],'5');return $r;});
t(function(){$w0='5';$r=C2::m(...['b'=>$w0]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(...[new ArrayObject([1]),'5 apples',new ArrayObject([1]),7,'x',false],...['c'=>[],'a'=>new ArrayObject([1]),'d'=>'x']);})();return $r;});
t(function(){$v1='5 apples';$r=call_user_func('C7::m',new ArrayObject([1]),$v1);return $r;});
t(function(){$r=f1([1],2.5,[1],c:new ArrayObject([1]),a:'5');return $r;});
t(function(){$v0=2.5;$w0=1;$r=C7::m(...[&$v0,'a'=>&$w0]);return $r;});
t(function(){$r=C7::m(...[],...[]);return $r;});
t(function(){$r=call_user_func_array('C2::m',['x','b'=>1,'c'=>'x','a'=>null]);return $r;});
t(function(){$r=(function(){$f='f1';return $f('5 apples',1,7);})();return $r;});
