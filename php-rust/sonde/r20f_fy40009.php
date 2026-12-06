<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

class C0{function __invoke(int|string ...$a){$a['k']=5;$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}}
class C1{#[\Deprecated("d1")] function m(?float ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}}
class C2{function __invoke(?float $a,Traversable|array $b,?int &...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
$GLOBALS['f3']=function(mixed $a,bool $b,int|float $c,float|string ...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];};
class C4{function m(float|string $a=1.5,float $b,?float ...$c){$c+=['z'=>2];$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
class C5{function __invoke(bool $a=false,Traversable|array $b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
function f6(string|float ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a];}
$GLOBALS['f7']=fn(?float $a,mixed $b,?string ...$c)=>[$a,$b,$c];
t(function(){$r=call_user_func_array(new C2,[1,[1]]);return $r;});
t(function(){$r=(new C4)->m(...[false]);return $r;});
t(function(){$r=call_user_func_array(new C2,[[],'a'=>'x']);return $r;});
t(function(){$v0=null;$r=call_user_func_array(new C5,[$v0]);return $r;});
t(function(){$v0=7;$r=call_user_func(new C2,$v0);return $r;});
t(function(){$r=(function(){$f=[new C1,'m'];return $f(...[],...[]);})();return $r;});
t(function(){$r=f6(...)();return $r;});
t(function(){$r=call_user_func_array([new C1,'m'],[]);return $r;});
t(function(){$r=call_user_func_array(new C2,['a'=>'x','b'=>'5','z'=>'5 apples']);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(false);})();return $r;});
t(function(){$r=(new C4)->m(...[true],...['z'=>[1],'a'=>2.5]);return $r;});
t(function(){$r=call_user_func_array(new C0,[]);return $r;});
t(function(){$r=(function(){$f=new C5;return $f(...[1],...['b'=>false]);})();return $r;});
t(function(){$r=call_user_func_array(new C5,[true]);return $r;});
t(function(){$r=call_user_func($GLOBALS['f3']);return $r;});
t(function(){$w0=false;$w1=false;$w2=null;$w3=[];$r=call_user_func_array($GLOBALS['f3'],['b'=>&$w0,'c'=>&$w1,'y'=>&$w2,'a'=>&$w3]);return $r;});
t(function(){$w0=[];$r=(function()use(&$w0){$f=$GLOBALS['f3'];return $f(...[],...['b'=>&$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=f6(...)();return $r;});
t(function(){$r=(function(){$f=new C5;return $f(...[[],true,false],...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(...[[1]]);})();return $r;});
t(function(){$r=f6(...)(null);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f7'],[7,2.5]);return $r;});
t(function(){$v0='x';$r=(function()use(&$v0){$f=[new C1,'m'];return $f(...[$v0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=7;$v1=null;$v2=null;$w0=0;$w1=false;$w2=false;$w3=2.5;$r=call_user_func_array($GLOBALS['f3'],[$v0,$v1,$v2,'c'=>$w0,'a'=>$w1,'b'=>$w2,'a'=>$w3]);return $r;});
t(function(){$r=call_user_func([new C1,'m']);return $r;});
t(function(){$r=array_map(new C2,[7]);return $r;});
t(function(){$r=call_user_func(new C0);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f7'],[]);return $r;});
t(function(){$v0=0;$r=call_user_func_array($GLOBALS['f7'],[$v0]);return $r;});
t(function(){$v0=1;$v1=[1];$r=call_user_func($GLOBALS['f3'],$v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(new C1)->m();return $r;});
t(function(){$r=call_user_func(new C0);return $r;});
t(function(){$r=call_user_func_array(new C2,[true,'5 apples']);return $r;});
t(function(){$v0=7;$r=(function()use(&$v0){$f=new C2;return $f($v0);})();return $r;});
t(function(){$r=call_user_func_array(new C5,[[1]]);return $r;});
t(function(){$r=(new C1)->m(...[[]]);return $r;});
t(function(){$r=(function(){$f=[new C4,'m'];return $f();})();return $r;});
t(function(){$r=(new C1)->m();return $r;});
t(function(){$v0='x';$r=(function()use(&$v0){$f=new C5;return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=0;$v1=[];$r=(function()use(&$v0,&$v1){$f=new C0;return $f(...[$v0,$v1]);})();return $r;});
