<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

class C0{public $v;function __construct(int ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a];}}
function f1(?string $a,int|string &...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}
function f2(array $a,array $b,?int ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}
$GLOBALS['f3']=function(...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];};
$GLOBALS['f4']=fn(int|float $a,?float ...$b)=>[$a,$b];
class C5{static function m(?string $a=null,int ...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
$GLOBALS['f6']=fn(mixed $a,mixed $b=null)=>[$a,$b];
$GLOBALS['f7']=function(bool $a=false,Traversable|array $b=[]){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];};
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...[]);})();return $r;});
t(function(){$v0=2.5;$v1=7;$r=call_user_func_array('f2',[$v0,$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=call_user_func($GLOBALS['f3'],'1.5','x');return $r;});
t(function(){$v0='1.5';$v1=1;$r=(function()use(&$v0,&$v1){$f='C5::m';return $f($v0,$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0=false;$r=(new C0(...[$v0,new ArrayObject([1])],...[]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$w0='5 apples';$w1='5';$r=(function()use(&$w0,&$w1){$f=$GLOBALS['f4'];return $f(...['y'=>$w0,'a'=>$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$w0=0;$w1=true;$w2='1.5';$r=(function()use(&$w0,&$w1,&$w2){$f='f1';return $f(...['a'=>&$w0,'z'=>&$w1,'y'=>&$w2]);})();return $r;});
t(function(){$r=C5::m(...[],...[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(2.5,true);})();return $r;});
t(function(){$v0='1.5';$r=f2(...[$v0]);return $r;});
t(function(){$w0='5 apples';$r=call_user_func('f1');return $r;});
t(function(){$w0='x';$w1=[1];$r=(function()use(&$w0,&$w1){$f=$GLOBALS['f6'];return $f(...['b'=>$w0,'z'=>$w1]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f4'],[]);return $r;});
t(function(){$v0='5 apples';$v1=2.5;$w0='5';$r=(function()use(&$v0,&$v1,&$w0){$f=$GLOBALS['f7'];return $f(...[&$v0,&$v1,'z'=>&$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$v0='x';$v1=null;$r=(new C0($v0,$v1))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(new C0())->v;return $r;});
t(function(){$r=call_user_func('C5::m');return $r;});
t(function(){$v0=2.5;$v1=2.5;$r=f2(...)($v0,$v1);return $r;});
t(function(){$r=array_map($GLOBALS['f7'],[false]);return $r;});
t(function(){$r=(new C0(...[]))->v;return $r;});
t(function(){$w0=1;$r=f2(b:$w0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=call_user_func_array($GLOBALS['f7'],[]);return $r;});
t(function(){$r=(function(){$f='f2';return $f(...['5',7,'a'=>7]);})();return $r;});
t(function(){$r=call_user_func_array('C5::m',[]);return $r;});
t(function(){$w0='5 apples';$r=(function()use(&$w0){$f='f1';return $f(...[],...['z'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$v0=[];$v1=7;$r=f1($v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(function(){$f='f2';return $f(...[7,true],...[]);})();return $r;});
t(function(){$w0=1;$w2=0;$w3=0;$r=call_user_func_array($GLOBALS['f6'],['b'=>&$w0,'z'=>new ArrayObject([1]),'y'=>&$w2,'a'=>&$w3]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w2,$w3];});
t(function(){$r=(function(){$f='f2';return $f(...[[]],...['b'=>'x','z'=>'5 apples','a'=>'x']);})();return $r;});
t(function(){$r=C5::m();return $r;});
t(function(){$v0='1.5';$r=(function()use(&$v0){$f=$GLOBALS['f6'];return $f(...[&$v0,new ArrayObject([1])],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...[]);})();return $r;});
t(function(){$r=C5::m(...['x']);return $r;});
t(function(){$v0=[];$v1=[];$w0=[];$w1='5';$r=(function()use(&$v0,&$v1,&$w0,&$w1){$f='f1';return $f(...[&$v0,&$v1],...['z'=>&$w0,'a'=>&$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$r=call_user_func_array($GLOBALS['f6'],[2.5,[]]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(...[[],'x'],...['b'=>'1.5']);})();return $r;});
t(function(){$v0=7;$w0=false;$r=array_map('f1',[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=(function(){$f='C5::m';return $f(...[],...[]);})();return $r;});
t(function(){$v0=7;$w0=[1];$w1='5';$w2=[1];$r=(function()use(&$v0,&$w0,&$w1,&$w2){$f=$GLOBALS['f6'];return $f(...[$v0],...['b'=>$w0,'a'=>$w1,'a'=>$w2]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2];});
t(function(){$r=call_user_func('f1');return $r;});
