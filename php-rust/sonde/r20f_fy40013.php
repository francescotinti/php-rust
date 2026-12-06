<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

$GLOBALS['f0']=fn(int|string &$a,float|string ...$b)=>[$a,$b];
function f1(string $a='s',$b,mixed ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}
class C2{function __invoke($a,?int $b,string $c,self|float &...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}}
class C3{function m($a,string $b,Traversable|array ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
function f4(int|float $a=1,array $b=[9],$c='d',mixed ...$d){$d=array_merge($d,['q'=>3]);$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}
function f5(?string ...$a){$a=array_merge($a,['q'=>3]);$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}
$GLOBALS['f6']=fn(mixed &$a,mixed $b,int|float $c,int|float $d=1)=>[$a,$b,$c,$d];
class C7{static function m(float &$a=2.5,Traversable|array $b,bool $c=false){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
t(function(){$r=call_user_func_array('C7::m',[1,new ArrayObject([1])]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f0'],[]);return $r;});
t(function(){$r=f5();return $r;});
t(function(){$v0=true;$w0='5';$w1=7;$w2=[1];$r=C7::m(...[&$v0,'z'=>&$w0,'a'=>&$w1,'c'=>&$w2]);return $r;});
t(function(){$r=f5(...[],...[]);return $r;});
t(function(){$v0='1.5';$r=C7::m($v0);return $r;});
t(function(){$v0=[1];$v2=[];$v3='x';$r=call_user_func_array($GLOBALS['f6'],[&$v0,new ArrayObject([1]),&$v2,&$v3]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v2,$v3];});
t(function(){$v0=1;$v1=false;$r=call_user_func_array(new C2,[$v0,$v1]);return $r;});
t(function(){$r=call_user_func_array('f5',['y'=>[1],'a'=>1]);return $r;});
t(function(){$r=call_user_func('f4');return $r;});
t(function(){$r=call_user_func_array(new C2,['1.5']);return $r;});
t(function(){$v0='5 apples';$v1='x';$v2=7;$v3='1.5';$r=(function()use(&$v0,&$v1,&$v2,&$v3){$f=$GLOBALS['f6'];return $f(...[$v0,$v1,$v2,$v3],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3];});
t(function(){$v1=2.5;$r=(function()use(&$v1){$f='f4';return $f(new ArrayObject([1]),$v1);})();return $r;});
t(function(){$r=C7::m();return $r;});
t(function(){$r=(function(){$f=new C2;return $f(...['5 apples',7],...['z'=>'1.5','b'=>2.5]);})();return $r;});
t(function(){$r=(function(){$f=[new C3,'m'];return $f(...['5'],...['y'=>7]);})();return $r;});
t(function(){$r=call_user_func_array('C7::m',[7]);return $r;});
t(function(){$r=f4('1.5',1,'1.5');return $r;});
t(function(){$r=call_user_func_array('C7::m',[[],2.5,0]);return $r;});
t(function(){$r=(function(){$f=new C2;return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f='f1';return $f(0,'1.5');})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f6'],'x','x');return $r;});
t(function(){$r=(new C3)->m(...[],...[]);return $r;});
t(function(){$r=(function(){$f='f5';return $f(...[],...[]);})();return $r;});
t(function(){$v0=1;$w0=false;$r=call_user_func_array($GLOBALS['f0'],[$v0,'a'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(...[],...['a'=>[1],'z'=>new ArrayObject([1])]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f();})();return $r;});
t(function(){$r=f4(...)();return $r;});
t(function(){$v0=[];$r=call_user_func_array($GLOBALS['f6'],[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=f5(...[0]);return $r;});
t(function(){$v0=true;$v1=true;$v2=false;$w0=null;$w1='1.5';$w2=false;$w3='5 apples';$r=call_user_func('f4',$v0,$v1,$v2);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1,$w2,$w3];});
t(function(){$w0='5';$w1='5 apples';$w2='5';$r=(function()use(&$w0,&$w1,&$w2){$f=new C2;return $f();})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2];});
t(function(){$r=call_user_func_array($GLOBALS['f0'],['a'=>new ArrayObject([1]),'a'=>'1.5']);return $r;});
t(function(){$r=call_user_func_array([new C3,'m'],[]);return $r;});
t(function(){$r=call_user_func_array(new C2,[true,'5','x','c'=>'x']);return $r;});
t(function(){$r=(new C3)->m([1],z:'x');return $r;});
t(function(){$r=call_user_func('f4',false);return $r;});
t(function(){$v0=7;$v1=true;$r=(function()use(&$v0,&$v1){$f='C7::m';return $f(...[&$v0,&$v1],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(function(){$f=new C2;return $f('1.5');})();return $r;});
