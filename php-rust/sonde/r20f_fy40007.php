<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

function f0(float $a,int|string $b,int ...$c){$c['k']=5;$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}
class C1{function m($a='d',?string $b=null,float|string $c,float|string ...$d){$d+=['z'=>2];$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);throw new Exception('b');return [$a,$b,$c,$d];}}
class C2{static function m(float $a=2.5,?float $b,mixed $c,?float ...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}}
class C3{static function m(?float $a,string|float $b,?float $c,&...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}}
function f4(?string $a=null,int $b=3,?float $c=null,int|float ...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}
class C5{function __invoke(?float $a,bool $b=false,self|float $c=2.5){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
function f6(float|string $a,bool $b=false,int|string ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}
function f7(string $a,?int ...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b];}
t(function(){$v0=null;$w0=[1];$w1='5';$r=array_map('f6',[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$r=(function(){$f=new C5;return $f(...['x',2.5]);})();return $r;});
t(function(){$v0=2.5;$r=(function()use(&$v0){$f='C3::m';return $f(...[$v0],...[]);})();return $r;});
t(function(){$r=(function(){$f=[new C1,'m'];return $f(...[]);})();return $r;});
t(function(){$r=(function(){$f='f6';return $f(...[]);})();return $r;});
t(function(){$r=call_user_func('f4',[],'5','5 apples');return $r;});
t(function(){$r=call_user_func_array('f7',[]);return $r;});
t(function(){$r=(function(){$f=new C5;return $f(...[null,7,0,new ArrayObject([1])],...[]);})();return $r;});
t(function(){$v0=true;$v1=[1];$v2=[1];$w0=2.5;$r=(function()use(&$v0,&$v1,&$v2,&$w0){$f='C2::m';return $f(...[$v0,$v1,$v2,'a'=>$w0]);})();return $r;});
t(function(){$r=call_user_func_array('f6',[0]);return $r;});
t(function(){$v0=true;$v1='5 apples';$v2=2.5;$r=call_user_func_array([new C1,'m'],[$v0,$v1,$v2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$v0=null;$r=(function()use(&$v0){$f='C2::m';return $f(...[&$v0],...[]);})();return $r;});
t(function(){$r=f4(...)();return $r;});
t(function(){$v0=2.5;$w0=7;$w1=[1];$r=(function()use(&$v0,&$w0,&$w1){$f='f7';return $f(...[&$v0,'z'=>&$w0,'a'=>&$w1]);})();return $r;});
t(function(){$r=call_user_func_array([new C1,'m'],[0,'a'=>true,'b'=>0,'c'=>true]);return $r;});
t(function(){$v0=1;$r=(function()use(&$v0){$f='f0';return $f($v0);})();return $r;});
t(function(){$v0=1;$w0=[];$r=(function()use(&$v0,&$w0){$f='f7';return $f($v0);})();return $r;});
t(function(){$r=(function(){$f=new C5;return $f(...[new ArrayObject([1])]);})();return $r;});
t(function(){$w0=0;$r=f7(a:$w0);return $r;});
t(function(){$r=(function(){$f='f7';return $f(...[]);})();return $r;});
t(function(){$v0='1.5';$r=C2::m($v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=[];$r=call_user_func_array('C3::m',[$v0,new ArrayObject([1])]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=0;$v1=7;$r=f6(...[$v0,$v1]);return $r;});
t(function(){$r=call_user_func_array('f6',[]);return $r;});
t(function(){$v0=[1];$r=call_user_func('f6',$v0);return $r;});
t(function(){$r=(function(){$f='f7';return $f('5');})();return $r;});
t(function(){$r=(function(){$f='f0';return $f(...['b'=>false,'y'=>0]);})();return $r;});
t(function(){$r=call_user_func_array('f4',['x',2.5,'y'=>1,'c'=>'5','a'=>'1.5','z'=>null,'b'=>0]);return $r;});
t(function(){$r=call_user_func_array('f0',[0]);return $r;});
t(function(){$r=call_user_func('f7',[1],2.5);return $r;});
t(function(){$r=(function(){$f='C2::m';return $f(1);})();return $r;});
t(function(){$r=call_user_func_array([new C1,'m'],['1.5','5 apples','5','a'=>false,'c'=>[1],'y'=>[1],'b'=>'5 apples']);return $r;});
t(function(){$v0='5';$r=call_user_func_array(new C5,[$v0]);return $r;});
t(function(){$v0=1;$v1='1.5';$v2=1;$r=C2::m(...[$v0,$v1,$v2]);return $r;});
t(function(){$v0='x';$r=(function()use(&$v0){$f='C3::m';return $f(...[$v0],...[]);})();return $r;});
t(function(){$v0=false;$v1=null;$v2=[1];$r=(function()use(&$v0,&$v1,&$v2){$f=[new C1,'m'];return $f(...[$v0,$v1,$v2,'c'=>new ArrayObject([1])]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=(function(){$f='C2::m';return $f('x',new ArrayObject([1]));})();return $r;});
t(function(){$r=(function(){$f='C3::m';return $f(...['a'=>'x']);})();return $r;});
t(function(){$r=f7(...[null,'a'=>null]);return $r;});
t(function(){$r=call_user_func_array(new C5,[]);return $r;});
