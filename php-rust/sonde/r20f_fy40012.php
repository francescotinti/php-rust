<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

function f0(float $a,int|float $b=1,int $c=3,?int ...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}
$GLOBALS['f1']=function(string $a='s',?int $b,array ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];};
class C2{public $v;function __construct(int $a,array $b,string|float ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c];}}
$GLOBALS['f3']=fn(int &$a,int &$b,?int $c)=>[$a,$b,$c];
function f4(int|string $a,?string $b,int $c,string $d='s'){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}
class C5{function m(float|string ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}}
function f6(int $a=3,$b='d',bool ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}
$GLOBALS['f7']=function(bool ...$a){$a=array_merge($a,['q'=>3]);$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];};
t(function(){$v0=0;$r=call_user_func_array('f4',[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(new C5)->m(...[],...[]);return $r;});
t(function(){$v1=[1];$v2=2.5;$v3='5 apples';$r=f4(...[new ArrayObject([1]),$v1,$v2,$v3]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(1,'1.5');})();return $r;});
t(function(){$v0=7;$v1='5';$v2=0;$r=(function()use(&$v0,&$v1,&$v2){$f='f0';return $f($v0,$v1,$v2);})();return $r;});
t(function(){$v0=true;$v1=null;$r=(function()use(&$v0,&$v1){$f=$GLOBALS['f3'];return $f(...[$v0,$v1],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(new C5)->m();return $r;});
t(function(){$v0=2.5;$w0='5';$w1='x';$w2=0;$w3=true;$r=(function()use(&$v0,&$w0,&$w1,&$w2,&$w3){$f=$GLOBALS['f1'];return $f(...[&$v0,'b'=>&$w0,'a'=>&$w1,'z'=>&$w2,'y'=>&$w3]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2,$w3];});
t(function(){$v0=1;$r=call_user_func_array($GLOBALS['f3'],[&$v0]);return $r;});
t(function(){$r=(new C5)->m();return $r;});
t(function(){$w0=[];$w1=[];$w2=false;$r=call_user_func_array($GLOBALS['f3'],['c'=>$w0,'z'=>$w1,'a'=>$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2];});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(...['5 apples'],...[]);})();return $r;});
t(function(){$r=f6(...)();return $r;});
t(function(){$r=call_user_func_array('f4',[0,'c'=>'5']);return $r;});
t(function(){$v0=[];$v1=2.5;$r=call_user_func_array('f6',[$v0,$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(function(){$f='f4';return $f(...[null]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f();})();return $r;});
t(function(){$r=f0(...[],...[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(...[],...[]);})();return $r;});
t(function(){$v0='5';$r=(function()use(&$v0){$f=$GLOBALS['f7'];return $f(...[&$v0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=array_map($GLOBALS['f3'],[0]);return $r;});
t(function(){$v0=2.5;$v1=[];$w0=[];$r=call_user_func('f4',$v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(...[false],...[]);})();return $r;});
t(function(){$w0='x';$r=(function()use(&$w0){$f=$GLOBALS['f7'];return $f(...[],...['y'=>&$w0]);})();return $r;});
t(function(){$r=call_user_func_array([new C5,'m'],[new ArrayObject([1]),true]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f1'],[[1]]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(...[],...[]);})();return $r;});
t(function(){$v0=1;$w0=null;$w1='5';$r=(function()use(&$v0,&$w0,&$w1){$f=$GLOBALS['f3'];return $f(...[&$v0,'c'=>&$w0,'z'=>&$w1]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(true,0);})();return $r;});
t(function(){$v1=[1];$v3=1;$v4=true;$w0=0;$w1=[];$r=call_user_func_array('f0',[new ArrayObject([1]),$v1,new ArrayObject([1]),$v3,$v4,'c'=>$w0,'b'=>$w1]);return $r;});
t(function(){$r=call_user_func('f4',[1],1,[1]);return $r;});
t(function(){$r=call_user_func_array('f0',['5 apples',true]);return $r;});
t(function(){$v0='1.5';$r=f0(...)($v0);return $r;});
t(function(){$w0=false;$w1=true;$w2=[];$r=(function()use(&$w0,&$w1,&$w2){$f=$GLOBALS['f3'];return $f(...['z'=>$w0,'c'=>$w1,'a'=>$w2]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2];});
t(function(){$r=(function(){$f=[new C5,'m'];return $f();})();return $r;});
t(function(){$r=(function(){$f='f4';return $f(...[null,'a'=>7,'d'=>[]]);})();return $r;});
t(function(){$v0=7;$v2=[1];$r=(new ReflectionClass('C2'))->newInstanceArgs([&$v0,new ArrayObject([1]),&$v2])->v;return $r;});
t(function(){$r=(new C5)->m(...[]);return $r;});
t(function(){$r=f6(...)(new ArrayObject([1]));return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f7'],[]);return $r;});
