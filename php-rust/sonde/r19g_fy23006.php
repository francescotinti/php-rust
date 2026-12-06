<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

class C0{static function m(mixed $a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a];}}
function f1(string|float $a,Traversable|array &$b=[],?int $c,int ...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}
class C2{function m(array $a=[9],mixed ...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
class C3{function __invoke(?string ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}}
class C4{function m(array $a,mixed $b=null){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b];}}
$GLOBALS['f5']=fn(?string $a,bool $b=false)=>[$a,$b];
function f6($a,array ...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b];}
class C7{function __invoke(Traversable|array $a=[],?string $b,float &$c=2.5,int|float ...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}}
t(function(){$r=call_user_func_array('C0::m',[]);return $r;});
t(function(){$r=(new C2)->m(...[0],...['y'=>1,'a'=>'5 apples']);return $r;});
t(function(){$v0=0;$v1='5';$r=(function()use(&$v0,&$v1){$f=new C7;return $f(...[$v0,$v1],...[]);})();return $r;});
t(function(){$r=f6('5',z:0);return $r;});
t(function(){$r=(new C4)->m(...[],...[]);return $r;});
t(function(){$w0=null;$r=(function()use(&$w0){$f=new C3;return $f();})();return $r;});
t(function(){$w0='5 apples';$w1='5';$w2=[1];$r=f1(...)();return $r;});
t(function(){$r=(function(){$f=new C7;return $f(...[1,7],...[]);})();return $r;});
t(function(){$r=call_user_func_array([new C4,'m'],[new ArrayObject([1]),'5',true]);return $r;});
t(function(){$v0='1.5';$r=call_user_func_array([new C2,'m'],[&$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=array_map($GLOBALS['f5'],['5 apples']);return $r;});
t(function(){$r=call_user_func([new C2,'m']);return $r;});
t(function(){$v0=0;$v1=[];$v3=0;$w0='x';$w1=7;$w2=true;$w3='5 apples';$r=(function()use(&$v0,&$v1,&$v3,&$w0,&$w1,&$w2,&$w3){$f=new C7;return $f($v0,$v1,new ArrayObject([1]),$v3);})();return $r;});
t(function(){$r=(function(){$f='C0::m';return $f();})();return $r;});
t(function(){$r=call_user_func('f6');return $r;});
t(function(){$v0=2.5;$w0=0;$w1='1.5';$w2=[];$r=(function()use(&$v0,&$w0,&$w1,&$w2){$f=new C7;return $f(...[&$v0],...['a'=>&$w0,'b'=>&$w1,'c'=>&$w2]);})();return $r;});
t(function(){$v0=true;$r=call_user_func_array(new C7,[&$v0]);return $r;});
t(function(){$v0='x';$v1=[1];$r=(function()use(&$v0,&$v1){$f=[new C4,'m'];return $f(...[$v0,$v1],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=call_user_func(new C7,[1],'1.5');return $r;});
t(function(){$r=(function(){$f=new C3;return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f='C0::m';return $f(...[1,2.5,'1.5','a'=>null]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f('x','5 apples');})();return $r;});
t(function(){$r=(function(){$f=new C3;return $f(...[]);})();return $r;});
t(function(){$v0=true;$v1=[1];$v2='5 apples';$r=(function()use(&$v0,&$v1,&$v2){$f='f1';return $f($v0,$v1,$v2);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$v0=1;$v1='1.5';$w0=[1];$w1=true;$r=f1(...)($v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$r=f6(...['5 apples']);return $r;});
t(function(){$r=(function(){$f=new C7;return $f(null);})();return $r;});
t(function(){$r=call_user_func_array('C0::m',['x']);return $r;});
t(function(){$v0=1;$v1=7;$v2='1.5';$r=call_user_func_array('f6',[$v0,$v1,$v2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(...[],...[]);})();return $r;});
t(function(){$v0=2.5;$r=call_user_func_array([new C2,'m'],[$v0]);return $r;});
t(function(){$r=(function(){$f=new C3;return $f();})();return $r;});
t(function(){$r=(function(){$f='f6';return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func_array('C0::m',[]);return $r;});
t(function(){$r=array_map($GLOBALS['f5'],[0]);return $r;});
t(function(){$r=call_user_func(new C7,'5',new ArrayObject([1]));return $r;});
t(function(){$r=call_user_func([new C4,'m'],1,'5','5','5');return $r;});
t(function(){$r=call_user_func_array(new C7,[2.5,[],'5 apples']);return $r;});
t(function(){$v0='1.5';$v1=7;$v2=0;$w0=true;$w2=0;$r=call_user_func_array('f1',[$v0,$v1,$v2,'c'=>$w0,'a'=>new ArrayObject([1]),'b'=>$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w2];});
t(function(){$v0=[1];$v1='1.5';$v2=null;$r=call_user_func_array(new C7,[&$v0,&$v1,&$v2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
