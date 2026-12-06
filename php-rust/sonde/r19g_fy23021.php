<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

$GLOBALS['f0']=function(?float &$a=null,float|string $b,Traversable|array ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];};
$GLOBALS['f1']=fn(?string $a=null,$b='d',?float $c)=>[$a,$b,$c];
class C2{function __invoke(Traversable|array $a,$b='d'){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
class C3{function m(?float $a=null){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}}
$GLOBALS['f4']=function(string $a,?int $b,$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];};
function f5(Traversable|array ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}
function f6(float|string $a=1.5,?string &$b,string|float ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}
class C7{static function m(int|float $a,int ...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
t(function(){$v0=[1];$r=f6(...)($v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(...['a'=>true]);})();return $r;});
t(function(){$r=call_user_func_array('f5',[]);return $r;});
t(function(){$r=call_user_func_array(new C2,[0,'b'=>0,'a'=>2.5,'z'=>[]]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f1'],[]);return $r;});
t(function(){$v0=null;$v1=2.5;$w0='5 apples';$r=(function()use(&$v0,&$v1,&$w0){$f=$GLOBALS['f0'];return $f($v0,$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$w0='x';$w1='1.5';$r=(function()use(&$w0,&$w1){$f=$GLOBALS['f1'];return $f(...[],...['c'=>$w0,'b'=>$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$r=f5(...[]);return $r;});
t(function(){$v0=1;$v1=7;$v2=null;$w0='1.5';$w1=false;$w2='1.5';$w3=[1];$r=(function()use(&$v0,&$v1,&$v2,&$w0,&$w1,&$w2,&$w3){$f=$GLOBALS['f4'];return $f(...[$v0,$v1,$v2],...['c'=>$w0,'b'=>$w1,'a'=>$w2,'y'=>$w3]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(...[0,[]],...['c'=>2.5,'a'=>[1],'b'=>0,'z'=>7]);})();return $r;});
t(function(){$r=(function(){$f=[new C3,'m'];return $f('5',[1]);})();return $r;});
t(function(){$v0='1.5';$w0=true;$w1=1;$r=(new C3)->m(...[$v0],...['a'=>$w0,'y'=>$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$v0='x';$v1=1;$r=call_user_func_array($GLOBALS['f4'],[$v0,$v1]);return $r;});
t(function(){$v0='5 apples';$w0='5';$r=(function()use(&$v0,&$w0){$f='C7::m';return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$v0=1;$v1=7;$w0='1.5';$w1=7;$w2=7;$r=call_user_func_array('f6',[$v0,$v1,'a'=>$w0,'z'=>$w1,'b'=>$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1,$w2];});
t(function(){$w0='1.5';$r=(function()use(&$w0){$f=$GLOBALS['f4'];return $f();})();return $r;});
t(function(){$v0=1;$v1=false;$w0=1;$r=call_user_func_array(new C2,[&$v0,&$v1,'z'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$r=f5(...[]);return $r;});
t(function(){$v0='5';$r=call_user_func($GLOBALS['f1'],$v0);return $r;});
t(function(){$v0=true;$v1='5';$w0=false;$w1=false;$w2='1.5';$r=call_user_func_array($GLOBALS['f0'],[&$v0,&$v1,'z'=>&$w0,'a'=>&$w1,'b'=>&$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1,$w2];});
t(function(){$w0=false;$r=call_user_func($GLOBALS['f0'],new ArrayObject([1]));return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=f5(...[]);return $r;});
t(function(){$v0=2.5;$r=f6(...[&$v0],...[]);return $r;});
t(function(){$w0=false;$w1='x';$w2=7;$r=(function()use(&$w0,&$w1,&$w2){$f=$GLOBALS['f1'];return $f(...[],...['c'=>$w0,'z'=>$w1,'a'=>$w2]);})();return $r;});
t(function(){$v1='5';$v2=true;$w0=null;$w1='1.5';$w2=true;$r=call_user_func_array($GLOBALS['f1'],[new ArrayObject([1]),$v1,$v2,'b'=>$w0,'a'=>$w1,'a'=>$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1,$v2,$w0,$w1,$w2];});
t(function(){$w0=[1];$w1=null;$w2='5 apples';$w3=false;$r=call_user_func($GLOBALS['f4']);return $r;});
t(function(){$r=f5(...['5',7],...[]);return $r;});
t(function(){$r=f6(...['5 apples','y'=>'1.5','b'=>[1]]);return $r;});
t(function(){$v0=true;$w0=2.5;$w1=null;$r=call_user_func_array($GLOBALS['f4'],[&$v0,'c'=>&$w0,'z'=>&$w1]);return $r;});
t(function(){$r=(function(){$f=new C2;return $f();})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(...[7,'z'=>2.5,'b'=>'1.5']);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f4'],[new ArrayObject([1]),'z'=>7,'a'=>false]);return $r;});
t(function(){$v0=1;$v1='5 apples';$r=(function()use(&$v0,&$v1){$f='f5';return $f(...[&$v0,&$v1],...[]);})();return $r;});
t(function(){$r=call_user_func_array('f5',[]);return $r;});
t(function(){$v0=1;$v1=false;$w0=null;$r=(function()use(&$v0,&$v1,&$w0){$f=[new C3,'m'];return $f(...[$v0,$v1],...['z'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$v0=true;$r=call_user_func_array($GLOBALS['f1'],[&$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$w0=false;$w1='5';$w2=1;$r=(function()use(&$w0,&$w1,&$w2){$f=new C2;return $f(...[new ArrayObject([1]),'b'=>$w0,'a'=>$w1,'z'=>$w2]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f4'],['a'=>7,'b'=>'1.5']);return $r;});
t(function(){$r=call_user_func_array('C7::m',[]);return $r;});
t(function(){$w0=2.5;$w1=2.5;$r=(function()use(&$w0,&$w1){$f=$GLOBALS['f0'];return $f(...[],...['a'=>$w0,'z'=>$w1]);})();return $r;});
