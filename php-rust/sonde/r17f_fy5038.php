<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

function f0(float|string $a=1.5,array $b,int|string $c,bool &$d){return [$a,$b,$c,$d];}
class C1{static function m(?int $a,Traversable|array $b,$c,mixed $d){return [$a,$b,$c,$d];}}
function f2(Traversable|array $a){return [$a];}
function f3(int &$a,$b='d',int|float $c,float &$d=2.5){return [$a,$b,$c,$d];}
$GLOBALS['f4']=function(int|float $a,string &$b='s'){$b='M';return [$a,$b];};
$GLOBALS['f5']=fn(int|float &$a=1,float &$b,int|float &$c=1)=>[$a,$b,$c];
function f6(string|float $a,int|string $b,?string $c=null,?int &$d){return [$a,$b,$c,$d];}
class C7{static function m(string|float $a='d',string|float $b='d',?int ...$c){return [$a,$b,$c];}}
t(function(){$v0='5';$r=call_user_func_array('f2',[&$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v1=1;$r=call_user_func($GLOBALS['f4'],new ArrayObject([1]),$v1);return $r;});
t(function(){$r=call_user_func_array('C1::m',['5 apples']);return $r;});
t(function(){$r=f6(1,false,[],c:new ArrayObject([1]));return $r;});
t(function(){$r=C7::m([],7);return $r;});
t(function(){$v0=0;$v1=[1];$v2=1;$w0=null;$w1='1.5';$w2='5 apples';$r=f3(...[$v0,$v1,$v2,'d'=>$w0,'b'=>$w1,'c'=>$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1,$w2];});
t(function(){$v0=[];$r=array_map('C7::m',[$v0]);return $r;});
t(function(){$w1=1;$r=(function()use(&$w1){$f=$GLOBALS['f4'];return $f(...['z'=>new ArrayObject([1]),'a'=>&$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w1];});
t(function(){$v0=0;$w0=null;$r=call_user_func_array('f2',[&$v0,'a'=>&$w0]);return $r;});
t(function(){$v0=2.5;$v1=2.5;$v2=null;$w0=0;$r=f0($v0,$v1,$v2,a:$w0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0];});
t(function(){$r=f0(new ArrayObject([1]),false,7,[1],c:2.5);return $r;});
t(function(){$v0=0;$v1=2.5;$v2='1.5';$v3=[1];$w0=[];$w1=0;$w3='x';$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$w0,&$w1,&$w3){$f='C1::m';return $f(...[$v0,$v1,$v2,$v3,'a'=>$w0,'d'=>$w1,'c'=>new ArrayObject([1]),'b'=>$w3]);})();return $r;});
t(function(){$r=(function(){$f='f2';return $f(...[null,'a'=>'x']);})();return $r;});
t(function(){$v0=7;$v1=[1];$w0=null;$w1=2.5;$w2=0;$r=(function()use(&$v0,&$v1,&$w0,&$w1,&$w2){$f=$GLOBALS['f5'];return $f($v0,$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1,$w2];});
t(function(){$v0=[1];$v1=false;$v2='x';$w0=[];$w1='x';$w2=0;$w3=1;$r=call_user_func_array('f3',[$v0,$v1,$v2,'c'=>$w0,'b'=>$w1,'a'=>$w2,'d'=>$w3]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1,$w2,$w3];});
t(function(){$v0=false;$v1=true;$r=C1::m($v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=call_user_func_array('f0',['x','5 apples',7,'5','c'=>1,'d'=>'x']);return $r;});
t(function(){$r=call_user_func($GLOBALS['f4'],true,null);return $r;});
t(function(){$r=call_user_func_array('C7::m',['1.5',true,'b'=>'5','a'=>new ArrayObject([1])]);return $r;});
t(function(){$r=f6(a:7,b:2.5,d:1,c:new ArrayObject([1]));return $r;});
t(function(){$r=f2();return $r;});
t(function(){$r=call_user_func_array('f3',[null,1,[],'c'=>2.5]);return $r;});
t(function(){$r=call_user_func_array('f2',[0,2.5,'x']);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[]);})();return $r;});
t(function(){$r=call_user_func('f0');return $r;});
t(function(){$r=(function(){$f='f2';return $f('1.5');})();return $r;});
t(function(){$r=(function(){$f='f6';return $f(...['5'],...[]);})();return $r;});
t(function(){$r=f3(...[],...['d'=>new ArrayObject([1]),'b'=>1,'c'=>'1.5','a'=>2.5]);return $r;});
t(function(){$r=(function(){$f='f0';return $f(...[7,1,null,1,'a'=>2.5]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[2.5,'a'=>'x','a'=>'x','b'=>'5 apples']);})();return $r;});
t(function(){$r=f3(...)();return $r;});
t(function(){$r=call_user_func('C1::m',true);return $r;});
t(function(){$r=(function(){$f='f2';return $f(...[]);})();return $r;});
t(function(){$v0='5';$v1=2.5;$v2=true;$w0=7;$w1='5';$r=C1::m(...[&$v0,&$v1,&$v2,'c'=>&$w0,'b'=>&$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1];});
t(function(){$v0=0;$v1=true;$r=(function()use(&$v0,&$v1){$f=$GLOBALS['f4'];return $f($v0,$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(function(){$f='C1::m';return $f(...[[1],2.5,'1.5'],...[]);})();return $r;});
t(function(){$v0=[1];$v1=1;$r=f6(...)($v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0=0;$v1=null;$r=(function()use(&$v0,&$v1){$f=$GLOBALS['f5'];return $f($v0,$v1,new ArrayObject([1]));})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=f3(...)([1],null);return $r;});
t(function(){$v0=7;$r=(function()use(&$v0){$f='f6';return $f(...[$v0],...[]);})();return $r;});
