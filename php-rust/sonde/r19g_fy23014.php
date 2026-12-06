<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

class C0{function m(self|float $a=2.5,?float &$b=null,...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
$GLOBALS['f1']=function($a,$b,?float &...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];};
class C2{static function m(bool ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}}
$GLOBALS['f3']=fn(?int &$a,&...$b)=>[$a,$b];
class C4{static function m(?float $a,string $b,int|float $c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
function f5(?string &$a,int|string $b,?int $c=null,int|string $d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}
class C6{function m(int|float $a=1,Traversable|array &...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b];}}
$GLOBALS['f7']=function($a='d',mixed $b,$c,int $d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b,$c,$d];};
t(function(){$r=f5(...[],...['a'=>'1.5','c'=>1]);return $r;});
t(function(){$v0=1;$w0=null;$r=(function()use(&$v0,&$w0){$f=$GLOBALS['f1'];return $f(...[&$v0],...['a'=>&$w0]);})();return $r;});
t(function(){$v0='5';$v1=true;$v2='5 apples';$v3=[];$r=(function()use(&$v0,&$v1,&$v2,&$v3){$f='f5';return $f($v0,$v1,$v2,$v3);})();return $r;});
t(function(){$r=call_user_func_array([new C6,'m'],['5 apples',true,7]);return $r;});
t(function(){$r=call_user_func('f5');return $r;});
t(function(){$v0=null;$r=(new C0)->m(...[&$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f=[new C6,'m'];return $f(...[],...[]);})();return $r;});
t(function(){$v0=null;$w0=2.5;$r=C2::m(...[$v0,'z'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...[]);})();return $r;});
t(function(){$v0=2.5;$v1=[];$v2=0;$v3='x';$r=(function()use(&$v0,&$v1,&$v2,&$v3){$f='f5';return $f(...[$v0,$v1,$v2,$v3]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(...[],...[]);})();return $r;});
t(function(){$r=(new C6)->m(z:'5 apples',a:[1],y:'5');return $r;});
t(function(){$r=call_user_func('C4::m');return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f1'],[[1]]);return $r;});
t(function(){$v0=false;$v1=true;$w0='5';$r=(function()use(&$v0,&$v1,&$w0){$f=[new C6,'m'];return $f(...[$v0,$v1,'a'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$v0='x';$w0=[1];$r=(function()use(&$v0,&$w0){$f=[new C6,'m'];return $f($v0);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(...[new ArrayObject([1]),new ArrayObject([1]),'5 apples',7]);})();return $r;});
t(function(){$w0=[1];$r=call_user_func_array('C4::m',['b'=>&$w0,'a'=>new ArrayObject([1])]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$v0='1.5';$r=(function()use(&$v0){$f=$GLOBALS['f1'];return $f(...[$v0],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...[1],...[]);})();return $r;});
t(function(){$r=C4::m(...['5 apples',[],'5 apples']);return $r;});
t(function(){$w0='x';$w1=null;$r=(function()use(&$w0,&$w1){$f=$GLOBALS['f3'];return $f(new ArrayObject([1]));})();return $r;});
t(function(){$r=(new C6)->m(...['5 apples'],...[]);return $r;});
t(function(){$v0='x';$v1=1;$r=C4::m(...[$v0,$v1],...[]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(function(){$f=[new C0,'m'];return $f(...[false,'5 apples'],...['b'=>[1],'y'=>7,'a'=>new ArrayObject([1]),'z'=>null]);})();return $r;});
t(function(){$v0=[1];$v1=false;$r=(function()use(&$v0,&$v1){$f=$GLOBALS['f7'];return $f(...[$v0,$v1,new ArrayObject([1])],...[]);})();return $r;});
t(function(){$r=array_map('f5',[[1]]);return $r;});
t(function(){$r=call_user_func('C2::m');return $r;});
t(function(){$r=C2::m();return $r;});
t(function(){$r=(function(){$f='C2::m';return $f(...[0]);})();return $r;});
t(function(){$w0='x';$w1=1;$r=(function()use(&$w0,&$w1){$f=$GLOBALS['f3'];return $f(...['a'=>&$w0,'z'=>&$w1]);})();return $r;});
t(function(){$r=call_user_func_array('C4::m',[null,1,'a'=>null,'b'=>'1.5','c'=>'x','a'=>'1.5','z'=>null]);return $r;});
t(function(){$w0=1;$w1=null;$r=(function()use(&$w0,&$w1){$f=$GLOBALS['f1'];return $f();})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$v0='x';$v1='5';$v2='x';$r=call_user_func_array('C4::m',[$v0,$v1,$v2]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...['5 apples']);})();return $r;});
t(function(){$r=(function(){$f=[new C0,'m'];return $f(...[false,1],...[]);})();return $r;});
t(function(){$v0='x';$w0='1.5';$r=call_user_func([new C6,'m'],$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=call_user_func_array('C2::m',[]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f3'],[]);return $r;});
t(function(){$v1=false;$v2=7;$v3='1.5';$r=(function()use(&$v1,&$v2,&$v3){$f=$GLOBALS['f7'];return $f(new ArrayObject([1]),$v1,$v2,$v3);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1,$v2,$v3];});
