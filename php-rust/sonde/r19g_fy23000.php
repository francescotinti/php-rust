<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

class C0{function m(?string $a=null,?float $b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b];}}
class C1{function m($a,bool $b=false,?int $c=null){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
$GLOBALS['f2']=function($a='d'){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];};
function f3($a='d',int &$b,...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}
function f4(?int ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}
function f5(bool $a=false,?int ...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}
function f6(int|float ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}
$GLOBALS['f7']=function(array $a,int $b,?string ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];};
t(function(){$r=(function(){$f='f3';return $f('1.5',false);})();return $r;});
t(function(){$r=call_user_func_array([new C1,'m'],[]);return $r;});
t(function(){$w0=true;$r=(function()use(&$w0){$f='f5';return $f(...[new ArrayObject([1])],...['a'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$v0=true;$w0=7;$w1='1.5';$r=(new C1)->m(...[&$v0,'z'=>&$w0,'b'=>&$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$r=(function(){$f='f3';return $f();})();return $r;});
t(function(){$r=(function(){$f='f5';return $f();})();return $r;});
t(function(){$r=call_user_func_array([new C0,'m'],[[]]);return $r;});
t(function(){$r=f5();return $r;});
t(function(){$r=(new C1)->m();return $r;});
t(function(){$v0=null;$v1=[1];$v2=2.5;$v3=7;$v4='5 apples';$r=call_user_func_array([new C1,'m'],[&$v0,&$v1,&$v2,&$v3,&$v4]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$v4];});
t(function(){$r=(new C0)->m(...[]);return $r;});
t(function(){$r=(function(){$f='f3';return $f(...[[],[]]);})();return $r;});
t(function(){$r=call_user_func_array([new C0,'m'],[new ArrayObject([1]),'5 apples','a'=>'5','z'=>false]);return $r;});
t(function(){$v0=true;$r=(function()use(&$v0){$f=$GLOBALS['f2'];return $f(...[$v0],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f=[new C0,'m'];return $f();})();return $r;});
t(function(){$v0=true;$v1=false;$r=(function()use(&$v0,&$v1){$f=[new C0,'m'];return $f($v0,$v1);})();return $r;});
t(function(){$w0=false;$w1=2.5;$r=f4(...)();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$r=(function(){$f='f6';return $f(...[]);})();return $r;});
t(function(){$v0='5';$v1=[1];$r=(function()use(&$v0,&$v1){$f='f3';return $f(...[&$v0,&$v1],...[]);})();return $r;});
t(function(){$r=call_user_func('f6');return $r;});
t(function(){$v0=null;$r=(function()use(&$v0){$f='f5';return $f(...[$v0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=f4(...[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(...['a'=>[1]]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f();})();return $r;});
t(function(){$v0=2.5;$r=(function()use(&$v0){$f=$GLOBALS['f2'];return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0='1.5';$w0='1.5';$r=call_user_func_array('f3',[&$v0,'b'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=(function(){$f=[new C1,'m'];return $f(...[2.5,'5 apples',[1]],...[]);})();return $r;});
t(function(){$v0=true;$r=call_user_func_array($GLOBALS['f7'],[&$v0]);return $r;});
t(function(){$v0='1.5';$w0=0;$w1=[1];$r=(new C0)->m(...[&$v0],...['b'=>&$w0,'a'=>&$w1]);return $r;});
t(function(){$r=call_user_func([new C1,'m']);return $r;});
t(function(){$r=f5(a:7);return $r;});
t(function(){$w0='1.5';$r=f6(...['z'=>$w0]);return $r;});
t(function(){$r=call_user_func_array('f5',[[],0]);return $r;});
t(function(){$w0=1;$r=call_user_func_array('f6',['z'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=call_user_func_array('f4',[]);return $r;});
t(function(){$v0='1.5';$v1=[1];$w0='5 apples';$r=(function()use(&$v0,&$v1,&$w0){$f='f3';return $f(...[$v0,$v1,'a'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$r=call_user_func_array('f3',['a'=>'5']);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f7'],[null,false]);return $r;});
t(function(){$v0=[1];$w0='5 apples';$r=(function()use(&$v0,&$w0){$f=$GLOBALS['f2'];return $f(...[$v0],...['z'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$v0=[];$r=call_user_func_array('f3',[&$v0,new ArrayObject([1])]);return $r;});
