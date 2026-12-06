<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

#[\Deprecated("d0")] function f0(float $a,mixed $b,$c,...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}
function f1(array ...$a){$a=array_merge($a,['q'=>3]);$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}
class C2{function __invoke(string|float $a='d',float ...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
function f3(array $a=[9],&$b='d',string $c,int ...$d){$d['k']=5;$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$b='M';return [$a,$b,$c,$d];}
function f4(?string $a,?int $b=null,array $c=[9]){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b,$c];}
$GLOBALS['f5']=function(Traversable|array $a,string|float $b,...$c){unset($c);$c=[];$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);throw new Exception('b');return [$a,$b,$c];};
class C6{function __invoke($a='d',float|string &$b=1.5,string ...$c){$c=array_merge($c,['q'=>3]);$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$b='M';return [$a,$b,$c];}}
class C7{function m(?int $a=null,float|string $b,string|float ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
t(function(){$r=f4(0,'1.5');return $r;});
t(function(){$v0=1;$r=(function()use(&$v0){$f=new C2;return $f(...[$v0],...[]);})();return $r;});
t(function(){$r=call_user_func('f3');return $r;});
t(function(){$r=call_user_func_array(new C2,[1,'a'=>[1]]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f5'],[]);return $r;});
t(function(){$v0='5 apples';$r=f4(...[&$v0,new ArrayObject([1])],...[]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f=new C2;return $f('1.5');})();return $r;});
t(function(){$v0=[1];$r=(function()use(&$v0){$f=$GLOBALS['f5'];return $f(...[&$v0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=f1(y:1,z:7);return $r;});
t(function(){$r=f4(true,1,'1.5',a:7);return $r;});
t(function(){$v0='5';$v1=7;$w0=2.5;$w1=[];$w2='x';$w3='x';$r=(new C7)->m(...[$v0,$v1],...['a'=>$w0,'b'=>$w1,'y'=>$w2,'z'=>$w3]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1,$w2,$w3];});
t(function(){$r=array_map($GLOBALS['f5'],['5 apples']);return $r;});
t(function(){$v0=7;$v1='x';$v2=1;$r=(function()use(&$v0,&$v1,&$v2){$f='f4';return $f(...[$v0,$v1,$v2]);})();return $r;});
t(function(){$v0='5';$r=array_map($GLOBALS['f5'],[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func_array(new C6,[1,[],'b'=>'5']);return $r;});
t(function(){$v0=null;$w0=[1];$w1=7;$r=f4(...)($v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$v0='5';$w0=7;$w1=7;$w2='1.5';$w3=1;$r=(function()use(&$v0,&$w0,&$w1,&$w2,&$w3){$f='f3';return $f(...[&$v0],...['c'=>&$w0,'a'=>&$w1,'z'=>&$w2,'b'=>&$w3]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2,$w3];});
t(function(){$w0=[1];$r=(function()use(&$w0){$f=[new C7,'m'];return $f(...['b'=>$w0]);})();return $r;});
t(function(){$r=f1(...[]);return $r;});
t(function(){$r=f1(...[],...[]);return $r;});
t(function(){$w0=true;$r=call_user_func_array(new C2,['a'=>&$w0]);return $r;});
t(function(){$v0='5 apples';$w0=true;$w1=true;$r=call_user_func_array('f4',[$v0,'y'=>$w0,'c'=>$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$r=call_user_func_array(new C2,[]);return $r;});
t(function(){$r=array_map(new C6,[[]]);return $r;});
t(function(){$v0=0;$v1='1.5';$v2='5';$w0=[1];$w1=7;$w2=7;$r=call_user_func('f3',$v0,$v1,$v2);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1,$w2];});
t(function(){$r=f0(...[],...[]);return $r;});
t(function(){$r=call_user_func_array('f0',[7,'x','5 apples',1,[1]]);return $r;});
t(function(){$r=f0(...[null]);return $r;});
t(function(){$v0=null;$w0=[];$w1=true;$w2=null;$r=f4(...)($v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2];});
t(function(){$r=f1(...)();return $r;});
t(function(){$r=f1(...[],...[]);return $r;});
t(function(){$v0='1.5';$w0='5';$w1=0;$w2='5 apples';$w3='x';$r=(function()use(&$v0,&$w0,&$w1,&$w2,&$w3){$f=$GLOBALS['f5'];return $f(...[&$v0,'b'=>&$w0,'a'=>&$w1,'a'=>&$w2,'y'=>&$w3]);})();return $r;});
t(function(){$v0=true;$v1=[];$v2=[1];$w0='x';$w3=false;$r=call_user_func_array(new C6,[$v0,$v1,$v2,'b'=>$w0,'y'=>new ArrayObject([1]),'a'=>new ArrayObject([1]),'z'=>$w3]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w3];});
t(function(){$v0=0;$v1='x';$w0=[];$w1='5';$w2=false;$r=call_user_func_array('f0',[&$v0,&$v1,'z'=>&$w0,'c'=>&$w1,'b'=>&$w2]);return $r;});
t(function(){$r=call_user_func_array('f3',[0,'5']);return $r;});
t(function(){$r=(new C7)->m(...[]);return $r;});
t(function(){$r=f4(...)('x',2.5,'5 apples');return $r;});
t(function(){$r=(function(){$f='f0';return $f(null);})();return $r;});
t(function(){$r=call_user_func_array('f4',[1,2.5,1,'5 apples']);return $r;});
t(function(){$r=(new C7)->m(...[],...['b'=>2.5,'a'=>'5 apples']);return $r;});
