<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

class C0{static function m(?float $a=null,array &$b,float|string $c,?string ...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}}
$GLOBALS['f1']=fn(int $a,float &$b=2.5,float $c,Traversable|array ...$d)=>[$a,$b,$c,$d];
$GLOBALS['f2']=function(...$a){unset($a);$a=[];$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];};
class C3{function __invoke(Traversable|array $a=[],bool ...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
function f4(int|float $a=1,string|float $b,mixed $c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}
$GLOBALS['f5']=fn(?string $a=null,float|string $b=1.5)=>[$a,$b];
function f6(float|string $a,array $b,?string $c=null,...$d){$d[]=7;$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}
class C7{function __invoke($a='d',?float ...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
t(function(){$r=call_user_func_array($GLOBALS['f5'],[]);return $r;});
t(function(){$v0=7;$r=(function()use(&$v0){$f=new C7;return $f(...[&$v0],...[]);})();return $r;});
t(function(){$r=(function(){$f=new C3;return $f(...['x']);})();return $r;});
t(function(){$w1=0;$w2='1.5';$w3=[];$r=(function()use(&$w1,&$w2,&$w3){$f=$GLOBALS['f1'];return $f(...['a'=>new ArrayObject([1]),'c'=>$w1,'a'=>$w2,'b'=>$w3]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w1,$w2,$w3];});
t(function(){$r=(function(){$f='C0::m';return $f(...[0,null,new ArrayObject([1]),'5 apples'],...['a'=>false]);})();return $r;});
t(function(){$w0=1;$r=(function()use(&$w0){$f=$GLOBALS['f1'];return $f(...['z'=>$w0,'c'=>new ArrayObject([1])]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$v0=0;$v2=2.5;$r=f6(...[&$v0,new ArrayObject([1]),&$v2],...[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f();})();return $r;});
t(function(){$v0='1.5';$r=(function()use(&$v0){$f=new C7;return $f(...[&$v0,'a'=>new ArrayObject([1])]);})();return $r;});
t(function(){$w0=false;$r=(function()use(&$w0){$f=$GLOBALS['f2'];return $f(...[],...['a'=>&$w0]);})();return $r;});
t(function(){$v0=2.5;$v1=[];$w0='x';$w1='1.5';$w2='1.5';$r=f4(...)($v0,$v1);return $r;});
t(function(){$r=(function(){$f=new C7;return $f(...[1],...['a'=>new ArrayObject([1])]);})();return $r;});
t(function(){$v0=true;$v1=[1];$v2=false;$r=(function()use(&$v0,&$v1,&$v2){$f='f6';return $f($v0,$v1,$v2);})();return $r;});
t(function(){$v0=2.5;$r=call_user_func(new C7,$v0);return $r;});
t(function(){$r=(function(){$f='f4';return $f(...['5 apples']);})();return $r;});
t(function(){$r=(function(){$f=new C7;return $f(...[]);})();return $r;});
t(function(){$r=(function(){$f=new C7;return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f='f4';return $f(...['b'=>'1.5','a'=>null,'c'=>false]);})();return $r;});
t(function(){$r=call_user_func(new C3,new ArrayObject([1]),'5');return $r;});
t(function(){$v0='5';$w0=0;$w1=0;$w2='x';$w3='x';$r=call_user_func_array('f6',[$v0,'b'=>$w0,'z'=>$w1,'a'=>$w2,'c'=>$w3]);return $r;});
t(function(){$v0=false;$w0=1;$r=(function()use(&$v0,&$w0){$f=new C7;return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=call_user_func_array($GLOBALS['f5'],[]);return $r;});
t(function(){$v0=7;$v1=1;$v2=1;$w0=1;$w1=null;$r=(function()use(&$v0,&$v1,&$v2,&$w0,&$w1){$f='f4';return $f(...[$v0,$v1,$v2],...['b'=>$w0,'a'=>$w1,'c'=>new ArrayObject([1])]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1];});
t(function(){$v0=2.5;$r=C0::m(...[$v0]);return $r;});
t(function(){$v0='5';$v1=1;$r=call_user_func_array(new C7,[$v0,$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(...[[]],...[]);})();return $r;});
t(function(){$r=(function(){$f=new C3;return $f(...[2.5]);})();return $r;});
t(function(){$w0=2.5;$w1='x';$r=(function()use(&$w0,&$w1){$f='f4';return $f();})();return $r;});
t(function(){$w0=[];$w1=0;$r=call_user_func_array('f4',[new ArrayObject([1]),'b'=>$w0,'z'=>$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$w0='5 apples';$r=call_user_func_array('f6',['y'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$v0=[];$r=f6(...[$v0],...[]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f='C0::m';return $f();})();return $r;});
t(function(){$v0=0;$w0=0;$w1=[1];$r=(function()use(&$v0,&$w0,&$w1){$f=new C7;return $f(...[$v0],...['a'=>$w0,'z'=>$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$r=f6(...)(1,false,new ArrayObject([1]),[]);return $r;});
t(function(){$r=(function(){$f=new C7;return $f(...['a'=>'1.5']);})();return $r;});
t(function(){$r=call_user_func(new C7);return $r;});
t(function(){$r=call_user_func_array(new C7,[1]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f2'],[]);return $r;});
t(function(){$v0='5 apples';$v1='5';$v2=true;$v3='1.5';$v4=1;$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$v4){$f=$GLOBALS['f1'];return $f(...[$v0,$v1,$v2,$v3,$v4],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$v4];});
t(function(){$r=call_user_func(new C7);return $r;});
