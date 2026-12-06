<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

class C0{public $v;function __construct(string|float $a='d',float|string ...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b];}}
$GLOBALS['f1']=fn(?string $a,Traversable|array $b)=>[$a,$b];
class C2{function __invoke(mixed $a,int|float $b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
class C3{function m($a,string $b='s',int|float $c=1){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
$GLOBALS['f4']=function(?float $a=null,$b,mixed $c,...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];};
$GLOBALS['f5']=function(int $a,string|float $b='d'){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];};
function f6($a='d',$b='d',?string $c=null,string ...$d){$d['k']=5;$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}
function f7(float|string ...$a){$a[]=7;$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}
t(function(){$r=call_user_func($GLOBALS['f4'],null,'5');return $r;});
t(function(){$v0=0;$v1='x';$v2='1.5';$w0=null;$r=(function()use(&$v0,&$v1,&$v2,&$w0){$f=[new C3,'m'];return $f($v0,$v1,$v2);})();return $r;});
t(function(){$r=(new C0(y:2.5))->v;return $r;});
t(function(){$v0=0;$r=call_user_func($GLOBALS['f5'],$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=f6(...)('5');return $r;});
t(function(){$r=call_user_func($GLOBALS['f4']);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(null,true,0);})();return $r;});
t(function(){$r=(function(){$f='f7';return $f(...[]);})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f1'],'1.5');return $r;});
t(function(){$r=(function(){$f=[new C3,'m'];return $f(...['x']);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(...[1],...['a'=>'x']);})();return $r;});
t(function(){$r=(function(){$f='f7';return $f(...[]);})();return $r;});
t(function(){$r=(function(){$f=[new C3,'m'];return $f(null,2.5);})();return $r;});
t(function(){$r=f7();return $r;});
t(function(){$r=call_user_func('f6',2.5,[]);return $r;});
t(function(){$r=call_user_func_array(new C2,[1,'x','5','z'=>0,'a'=>'5 apples','b'=>1]);return $r;});
t(function(){$r=f7(y:[]);return $r;});
t(function(){$v0=2.5;$w0=[1];$w1=[1];$r=(function()use(&$v0,&$w0,&$w1){$f=$GLOBALS['f1'];return $f(...[$v0,new ArrayObject([1])],...['a'=>$w0,'b'=>$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(...[],...[]);})();return $r;});
t(function(){$v0=[];$v1='x';$v2=0;$v3=true;$w0='5';$w1=7;$w2=[];$r=f6(...[$v0,$v1,$v2,$v3,'a'=>$w0,'b'=>$w1,'y'=>$w2]);return $r;});
t(function(){$r=f6(...['5','5','a'=>[1],'b'=>'5']);return $r;});
t(function(){$r=(function(){$f=[new C3,'m'];return $f(...[1,'c'=>null,'b'=>[],'a'=>1]);})();return $r;});
t(function(){$v0=[1];$v1=7;$w0='x';$w1=null;$r=call_user_func_array($GLOBALS['f1'],[$v0,$v1,'a'=>$w0,'b'=>$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$r=(function(){$f=[new C3,'m'];return $f(true,new ArrayObject([1]),new ArrayObject([1]));})();return $r;});
t(function(){$v0=2.5;$r=(new C0($v0))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v1='1.5';$v2=false;$r=call_user_func_array($GLOBALS['f5'],[new ArrayObject([1]),$v1,$v2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1,$v2];});
t(function(){$r=call_user_func_array([new C3,'m'],[[1],[]]);return $r;});
t(function(){$r=(function(){$f=[new C3,'m'];return $f(...['x'],...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[],...['b'=>null]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f1'],['b'=>'1.5','a'=>[1]]);return $r;});
t(function(){$r=call_user_func_array('f7',[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(...[2.5],...['y'=>[1],'b'=>1,'z'=>'5','a'=>'1.5']);})();return $r;});
t(function(){$w0=7;$w1=[1];$r=(function()use(&$w0,&$w1){$f=new C2;return $f(...[],...['b'=>$w0,'a'=>$w1]);})();return $r;});
t(function(){$r=call_user_func('f6',0,'5 apples',[1],'1.5');return $r;});
t(function(){$r=(function(){$f=[new C3,'m'];return $f(...[]);})();return $r;});
t(function(){$r=f6(...[2.5]);return $r;});
t(function(){$r=call_user_func_array('f7',[]);return $r;});
t(function(){$v0=false;$w0=7;$r=array_map(new C2,[$v0]);return $r;});
t(function(){$r=call_user_func('f6','1.5');return $r;});
t(function(){$w0=0;$r=(function()use(&$w0){$f='f6';return $f(...[],...['z'=>&$w0]);})();return $r;});
