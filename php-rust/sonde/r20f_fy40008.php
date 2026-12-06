<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

function f0(int|string $a,int|float $b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b];}
function f1(float|string $a,?int ...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}
class C2{function __invoke(int $a=3,float|string ...$b){unset($b);$b=[];$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
class C3{public $v;function __construct(float ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a];}}
class C4{function __invoke(array $a,float $b=2.5,?string ...$c){unset($c);$c=[];$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
function f5(int|string $a=4,Traversable|array $b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}
class C6{function m($a,...$b){$b['k']=5;$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);throw new Exception('b');yield [$a,$b];}}
function f7(array &$a=[9],?float $b,int|string ...$c){array_pop($c);$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);throw new Exception('b');$a='M';return [$a,$b,$c];}
t(function(){$r=(new C3())->v;return $r;});
t(function(){$r=(function(){$f='f7';return $f(true,'5');})();return $r;});
t(function(){$v0='1.5';$w0=1;$r=f7(...)($v0);return $r;});
t(function(){$v0=0;$v1='5';$r=f0(...[$v0,$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(new C3(...[],...[]))->v;return $r;});
t(function(){$v0=1;$r=(function()use(&$v0){$f='f7';return $f(...[&$v0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func(new C4,true);return $r;});
t(function(){$r=(new C6)->m(...[],...['z'=>[],'a'=>1]);return $r;});
t(function(){$r=call_user_func_array('f0',[true,2.5]);return $r;});
t(function(){$v0=true;$v1='5';$r=call_user_func_array('f5',[$v0,$v1]);return $r;});
t(function(){$r=(new C3(...[],...['y'=>new ArrayObject([1])]))->v;return $r;});
t(function(){$r=call_user_func_array('f5',['x','b'=>null,'z'=>2.5]);return $r;});
t(function(){$r=(new C3())->v;return $r;});
t(function(){$v0=[1];$r=(function()use(&$v0){$f=new C4;return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=true;$r=(new C6)->m(...[$v0],...[]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=array_map('f7',['x']);return $r;});
t(function(){$r=(function(){$f=new C2;return $f(...[],...[]);})();return $r;});
t(function(){$r=f7('5',0,y:true,b:2.5);return $r;});
t(function(){$r=f5(...[7,'z'=>[1],'b'=>'5 apples','y'=>[1],'a'=>[1]]);return $r;});
t(function(){$r=(new C3(...[]))->v;return $r;});
t(function(){$r=(new C3(z:0))->v;return $r;});
t(function(){$r=call_user_func_array('f5',[7]);return $r;});
t(function(){$v0=null;$w0='5';$w1='5';$w2='x';$r=f5($v0,y:$w0,a:$w1,b:$w2);return $r;});
t(function(){$r=call_user_func_array(new C2,[]);return $r;});
t(function(){$v0=1;$v1='5';$r=f5(...)($v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=call_user_func_array('f5',['z'=>'5 apples','a'=>'5','b'=>'x']);return $r;});
t(function(){$r=call_user_func(new C2);return $r;});
t(function(){$r=call_user_func_array(new C4,[7,'b'=>7,'a'=>7]);return $r;});
t(function(){$r=call_user_func('f0',2.5);return $r;});
t(function(){$r=(function(){$f='f7';return $f();})();return $r;});
t(function(){$v0='x';$w0=null;$w1=[1];$w2=null;$r=f0(...[$v0,'y'=>$w0,'b'=>$w1,'a'=>$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2];});
t(function(){$v0=null;$r=(function()use(&$v0){$f='f1';return $f(...[&$v0]);})();return $r;});
t(function(){$v0=true;$w0=true;$r=call_user_func('f5',$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=(function(){$f=new C2;return $f();})();return $r;});
t(function(){$r=(new C3(...[],...[]))->v;return $r;});
t(function(){$v0=2.5;$r=array_map('f7',[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=f0();return $r;});
t(function(){$r=call_user_func_array([new C6,'m'],[2.5,'y'=>7]);return $r;});
t(function(){$r=(function(){$f='f0';return $f();})();return $r;});
t(function(){$v0=0;$r=f1(...[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
