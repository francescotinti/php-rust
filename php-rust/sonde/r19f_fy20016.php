<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

function f0(float|string $a,int $b,?int $c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}
$GLOBALS['f1']=fn(?float $a,$b='d',...$c)=>[$a,$b,$c];
function f2($a='d',Traversable|array $b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}
class C3{function __invoke(Traversable|array $a=[],&$b='d'){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$b='M';return [$a,$b];}}
class C4{static function m(?string $a,string|float $b='d',?float &$c,float|string ...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}}
$GLOBALS['f5']=function(?float $a=null){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];};
#[\Deprecated("d6")] function f6(mixed $a,$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}
function f7(Traversable|array $a,int|string &$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}
t(function(){$r=(function(){$f='f0';return $f(...[1,new ArrayObject([1])],...[]);})();return $r;});
t(function(){$r=f0(...[],...['c'=>0]);return $r;});
t(function(){$v0=true;$r=f2($v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f='f0';return $f(...['5',null,null],...[]);})();return $r;});
t(function(){$r=call_user_func_array(new C3,['x','5']);return $r;});
t(function(){$v0='5';$v1=null;$r=call_user_func_array('f6',[&$v0,&$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=call_user_func(new C3,'5 apples',new ArrayObject([1]));return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f1'],['1.5']);return $r;});
t(function(){$r=(function(){$f='f2';return $f(...[0,null],...[]);})();return $r;});
t(function(){$r=call_user_func_array(new C3,[]);return $r;});
t(function(){$v0=2.5;$v1=null;$v2=[];$v3=[1];$v4='5';$r=call_user_func('C4::m',$v0,$v1,$v2,$v3,$v4);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(...['b'=>null,'a'=>'5']);})();return $r;});
t(function(){$v0=[1];$r=call_user_func($GLOBALS['f1'],$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func_array($GLOBALS['f1'],[0,7,'b'=>2.5]);return $r;});
t(function(){$r=(function(){$f='C4::m';return $f('5',0,[1]);})();return $r;});
t(function(){$r=call_user_func_array(new C3,[1,0]);return $r;});
t(function(){$v0=0;$v1=7;$r=C4::m(...[$v0,$v1],...[]);return $r;});
t(function(){$r=call_user_func_array('f0',[]);return $r;});
t(function(){$r=f6(null,[1],a:'1.5');return $r;});
t(function(){$v0=7;$r=C4::m(...[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func($GLOBALS['f5']);return $r;});
t(function(){$v0=true;$r=call_user_func('f7',$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=[1];$r=call_user_func('f0',$v0);return $r;});
t(function(){$r=call_user_func_array('f7',[]);return $r;});
t(function(){$r=f7(...['a'=>null]);return $r;});
t(function(){$v0='x';$w0=null;$r=call_user_func_array($GLOBALS['f1'],[$v0,'a'=>$w0]);return $r;});
t(function(){$w0=0;$w1=0;$w2=0;$w3=false;$r=(function()use(&$w0,&$w1,&$w2,&$w3){$f='f0';return $f(...['a'=>$w0,'b'=>$w1,'z'=>$w2,'c'=>$w3]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2,$w3];});
t(function(){$v0=7;$r=C4::m($v0);return $r;});
t(function(){$v0=7;$r=C4::m($v0);return $r;});
t(function(){$r=call_user_func('f7');return $r;});
t(function(){$v0='5 apples';$v1=[1];$r=(function()use(&$v0,&$v1){$f=$GLOBALS['f1'];return $f(...[&$v0,&$v1],...[]);})();return $r;});
t(function(){$w0='1.5';$r=call_user_func_array('f2',['b'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(null,'5 apples');})();return $r;});
t(function(){$r=f2(...[[1],7,null,7],...[]);return $r;});
t(function(){$v0=7;$v1=2.5;$r=call_user_func_array(new C3,[$v0,$v1]);return $r;});
t(function(){$r=call_user_func_array('f0',['x',1,'5',2.5,null]);return $r;});
t(function(){$r=array_map('C4::m',['5']);return $r;});
t(function(){$r=call_user_func_array('f6',[]);return $r;});
t(function(){$r=call_user_func(new C3,true,'5');return $r;});
t(function(){$r=f7(...[false,'a'=>null,'b'=>2.5,'z'=>2.5]);return $r;});
