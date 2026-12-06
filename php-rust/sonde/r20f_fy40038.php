<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

function f0(?string $a=null,string $b,int|string $c,float|string ...$d){$d+=['z'=>2];$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}
function f1(?string $a=null,float $b,?int $c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}
class C2{function m(int $a,...$b){unset($b);$b=[];$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);throw new Exception('b');yield [$a,$b];}}
class C3{function m(int|float $a,array $b=[9],int|float ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
class C4{function __invoke(float|string $a,$b='d',...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
$GLOBALS['f5']=fn(float|string $a)=>[$a];
$GLOBALS['f6']=function(string|float $a,int|float $b,...$c){unset($c);$c=[];$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b,$c];};
class C7{static function m(mixed $a,array $b,int ...$c){$c=array_merge($c,['q'=>3]);$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);throw new Exception('b');yield [$a,$b,$c];}}
t(function(){$w0=0;$r=call_user_func_array(new C4,['a'=>&$w0]);return $r;});
t(function(){$r=call_user_func_array([new C3,'m'],[true,'a'=>'x']);return $r;});
t(function(){$r=call_user_func('C7::m');return $r;});
t(function(){$v0='5';$v1='5 apples';$w0=false;$r=(new C3)->m(...[&$v0,&$v1,'b'=>&$w0]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f6'],['5']);return $r;});
t(function(){$w0=1;$r=call_user_func($GLOBALS['f5']);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=(function(){$f=new C4;return $f();})();return $r;});
t(function(){$r=f1(...)(0);return $r;});
t(function(){$w0='x';$w1=false;$r=(function()use(&$w0,&$w1){$f='f0';return $f(...[],...['a'=>$w0,'y'=>$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$v0=7;$v1='5 apples';$r=call_user_func_array('f1',[$v0,$v1,new ArrayObject([1])]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=call_user_func_array([new C3,'m'],[7,'5 apples',null]);return $r;});
t(function(){$v0='5 apples';$w0='5 apples';$w1='5 apples';$w2=0;$w3='5';$r=(function()use(&$v0,&$w0,&$w1,&$w2,&$w3){$f=$GLOBALS['f6'];return $f($v0);})();return $r;});
t(function(){$r=C7::m(new ArrayObject([1]),true,a:null);return $r;});
t(function(){$r=call_user_func('f0',true,new ArrayObject([1]),0);return $r;});
t(function(){$v0='5 apples';$v1=7;$w0=true;$w1=1;$r=C7::m($v0,$v1,a:$w0,z:$w1,b:new ArrayObject([1]));return $r;});
t(function(){$v0=0;$r=array_map('C7::m',[$v0]);return $r;});
t(function(){$v0=2.5;$v1='5 apples';$w0=true;$w1=null;$r=call_user_func($GLOBALS['f6'],$v0,$v1);return $r;});
t(function(){$v0=[1];$w0=1;$w1=7;$w2='x';$r=(function()use(&$v0,&$w0,&$w1,&$w2){$f=$GLOBALS['f6'];return $f(...[&$v0,'a'=>&$w0,'b'=>&$w1,'a'=>&$w2]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2];});
t(function(){$r=f1(null,0,0,'x');return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f5'],[1,2.5,null]);return $r;});
t(function(){$r=call_user_func_array('f0',[2.5,[1]]);return $r;});
t(function(){$r=f0(...['5',1,'5',[1]]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(...['z'=>true,'b'=>'x']);})();return $r;});
t(function(){$r=f0(...['x']);return $r;});
t(function(){$r=call_user_func_array([new C2,'m'],['5',true,'z'=>7]);return $r;});
t(function(){$v0=false;$r=call_user_func_array([new C3,'m'],[&$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f='f1';return $f(...['5 apples','1.5',[1],'1.5','a'=>'x']);})();return $r;});
t(function(){$r=(new C2)->m(...[7]);return $r;});
t(function(){$v0=0;$v1=false;$w0=2.5;$r=(function()use(&$v0,&$v1,&$w0){$f=new C4;return $f(...[$v0,$v1],...['b'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$w0='5';$r=call_user_func([new C2,'m']);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=call_user_func_array('f1',[0,'1.5']);return $r;});
t(function(){$v0=2.5;$v1=false;$r=(function()use(&$v0,&$v1){$f=[new C3,'m'];return $f(...[&$v0,&$v1],...[]);})();return $r;});
t(function(){$r=(function(){$f='f0';return $f(...[[1],'5 apples']);})();return $r;});
t(function(){$v0=[1];$v1=true;$v2=1;$w0=2.5;$r=(function()use(&$v0,&$v1,&$v2,&$w0){$f='f1';return $f(...[$v0,$v1,$v2,'a'=>$w0,'c'=>new ArrayObject([1])]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0];});
t(function(){$v0='1.5';$w0='1.5';$r=call_user_func($GLOBALS['f5'],$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=f0(...)([]);return $r;});
t(function(){$r=call_user_func_array('f0',[]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f5'],[]);return $r;});
t(function(){$r=(new C2)->m(...[],...[]);return $r;});
t(function(){$v0='5';$w0=7;$r=(function()use(&$v0,&$w0){$f=$GLOBALS['f5'];return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
