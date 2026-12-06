<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

class C0{function __invoke(float|string $a=1.5){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}}
$GLOBALS['f1']=function(float|string $a,?int $b,int|float $c=1){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b,$c];};
function f2(bool $a,$b,bool $c=false){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}
function f3($a='d',$b,float|string $c,int|string $d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}
function f4($a='d',float $b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}
class C5{function __invoke(string $a,?float $b=null,Traversable|array $c=[],int $d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}}
$GLOBALS['f6']=fn(string &$a,$b='d')=>[$a,$b];
class C7{static function m(int $a,string|float $b='d'){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b];}}
t(function(){$r=f2();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(...[]);})();return $r;});
t(function(){$r=(function(){$f=new C0;return $f('1.5');})();return $r;});
t(function(){$r=(function(){$f='f2';return $f(...[],...['c'=>'5 apples','a'=>null,'b'=>'x','y'=>true]);})();return $r;});
t(function(){$v0='1.5';$w1=7;$w2=1;$r=call_user_func_array('f4',[$v0,'z'=>new ArrayObject([1]),'b'=>$w1,'a'=>$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w1,$w2];});
t(function(){$r=call_user_func_array('f3',[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(...[0,2.5,0]);})();return $r;});
t(function(){$v2=null;$v3=7;$w0=true;$w1=2.5;$w2=[];$w3=true;$r=(function()use(&$v2,&$v3,&$w0,&$w1,&$w2,&$w3){$f='f3';return $f(...[new ArrayObject([1]),new ArrayObject([1]),$v2,$v3],...['d'=>$w0,'b'=>$w1,'a'=>$w2,'c'=>$w3]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v2,$v3,$w0,$w1,$w2,$w3];});
t(function(){$v0=false;$v1=0;$v2=0;$w0=1;$w1='x';$r=(function()use(&$v0,&$v1,&$v2,&$w0,&$w1){$f=$GLOBALS['f1'];return $f($v0,$v1,$v2);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1];});
t(function(){$r=call_user_func_array(new C5,['5 apples','5','x',[1],'d'=>'5 apples']);return $r;});
t(function(){$v0=2.5;$v1=1;$r=(function()use(&$v0,&$v1){$f=$GLOBALS['f6'];return $f(...[&$v0,&$v1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(function(){$f=new C5;return $f([1],false,2.5,0);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(...[],...['a'=>'5','c'=>[]]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(0,true);})();return $r;});
t(function(){$r=(function(){$f=new C0;return $f();})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(...[],...[]);})();return $r;});
t(function(){$r=f2();return $r;});
t(function(){$v0=false;$v1=false;$w0='5 apples';$r=(function()use(&$v0,&$v1,&$w0){$f=$GLOBALS['f1'];return $f(...[&$v0,&$v1],...['c'=>&$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f();})();return $r;});
t(function(){$r=call_user_func_array(new C5,[2.5,'1.5','b'=>true,'a'=>1,'c'=>'5','d'=>[1]]);return $r;});
t(function(){$v0=1;$r=(function()use(&$v0){$f=$GLOBALS['f6'];return $f(...[&$v0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(new ArrayObject([1]),2.5,true);})();return $r;});
t(function(){$v0=[1];$r=(function()use(&$v0){$f=$GLOBALS['f1'];return $f($v0);})();return $r;});
t(function(){$r=(function(){$f=new C5;return $f(...[true,0,false],...[]);})();return $r;});
t(function(){$v0=false;$v1=false;$r=(function()use(&$v0,&$v1){$f=$GLOBALS['f6'];return $f(...[&$v0,&$v1],...[]);})();return $r;});
t(function(){$v0='5 apples';$v1=false;$w0='5';$r=call_user_func_array('C7::m',[$v0,$v1,'a'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$v0='x';$v1='1.5';$w0=2.5;$w1=false;$w2=1;$r=(function()use(&$v0,&$v1,&$w0,&$w1,&$w2){$f='C7::m';return $f(...[$v0,$v1,'b'=>$w0,'a'=>$w1,'y'=>$w2]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1,$w2];});
t(function(){$w0=7;$w1='5';$w2=true;$r=(function()use(&$w0,&$w1,&$w2){$f='f2';return $f(...['a'=>$w0,'b'=>$w1,'c'=>$w2]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2];});
t(function(){$r=call_user_func_array('f4',[]);return $r;});
t(function(){$r=(function(){$f=new C0;return $f([1]);})();return $r;});
t(function(){$r=f4(...['x'],...[]);return $r;});
t(function(){$r=call_user_func_array('f3',[[],null,'a'=>new ArrayObject([1]),'b'=>'1.5','c'=>'5','z'=>false,'d'=>2.5]);return $r;});
t(function(){$r=(function(){$f=new C0;return $f(...[]);})();return $r;});
t(function(){$r=f4(...[0]);return $r;});
t(function(){$r=call_user_func($GLOBALS['f6']);return $r;});
t(function(){$r=call_user_func_array('f3',[1,1,'5',[1],'c'=>[],'a'=>'x','b'=>2.5,'d'=>'5 apples','a'=>'5']);return $r;});
t(function(){$w0=0;$r=call_user_func_array($GLOBALS['f1'],[new ArrayObject([1]),'a'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$v0=0;$v1=1;$r=(function()use(&$v0,&$v1){$f=$GLOBALS['f6'];return $f(...[&$v0,&$v1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(function(){$f=new C0;return $f(...[],...[]);})();return $r;});
t(function(){$v0='5';$v1=false;$w0=2.5;$w1='x';$r=call_user_func('f3',$v0,$v1);return $r;});
