<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

$GLOBALS['f0']=function(?float $a,mixed $b,float|string $c,?float $d=null){return [$a,$b,$c,$d];};
class C1{static function m(string|float $a='d',bool $b){return [$a,$b];}}
function f2(float &$a,mixed $b=null){return [$a,$b];}
$GLOBALS['f3']=function(...$a){return [$a];};
class C4{static function m(Traversable|array $a,?float &$b,int|float $c){$b='M';return [$a,$b,$c];}}
$GLOBALS['f5']=function($a,int $b,float $c,bool $d=false){return [$a,$b,$c,$d];};
class C6{function __invoke(float $a,string|float $b){return [$a,$b];}}
class C7{static function m(?string $a=null,bool $b,float|string $c){return [$a,$b,$c];}}
t(function(){$v0=null;$v1='5 apples';$r=C4::m(...[&$v0,&$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0=7;$w0='5 apples';$w1=1;$r=(function()use(&$v0,&$w0,&$w1){$f=$GLOBALS['f0'];return $f(...[$v0,new ArrayObject([1]),'a'=>$w0,'c'=>$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$v0=7;$v1=7;$v2=null;$v3='x';$w0='x';$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$w0){$f='f2';return $f($v0,$v1,$v2,$v3);})();return $r;});
t(function(){$r=(function(){$f='C1::m';return $f([1],false);})();return $r;});
t(function(){$v0=[1];$r=call_user_func_array('f2',[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func($GLOBALS['f3']);return $r;});
t(function(){$r=(function(){$f='C1::m';return $f('5',[1]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(...[7,7,true]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f3'],[]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f3'],[]);return $r;});
t(function(){$v0='x';$w0=[];$w1='5 apples';$w2=2.5;$r=call_user_func_array($GLOBALS['f0'],[&$v0,'a'=>&$w0,'z'=>&$w1,'b'=>&$w2]);return $r;});
t(function(){$r=(function(){$f=new C6;return $f();})();return $r;});
t(function(){$w0=0;$w1=1;$r=(function()use(&$w0,&$w1){$f=new C6;return $f(...[new ArrayObject([1]),'b'=>$w0,'a'=>$w1]);})();return $r;});
t(function(){$v0=null;$v1='1.5';$v2=0;$w0=2.5;$r=(function()use(&$v0,&$v1,&$v2,&$w0){$f='C4::m';return $f($v0,$v1,$v2);})();return $r;});
t(function(){$v0=true;$v2=null;$v3='x';$r=(function()use(&$v0,&$v2,&$v3){$f=$GLOBALS['f5'];return $f(...[$v0,new ArrayObject([1]),$v2,$v3],...[]);})();return $r;});
t(function(){$v0='5';$w0=2.5;$r=(function()use(&$v0,&$w0){$f=$GLOBALS['f0'];return $f(...[$v0],...['b'=>$w0]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f('x','5');})();return $r;});
t(function(){$r=(function(){$f=new C6;return $f('1.5');})();return $r;});
t(function(){$r=(function(){$f='f2';return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(...[[]]);})();return $r;});
t(function(){$v0='5';$r=C4::m(...[$v0]);return $r;});
t(function(){$r=(function(){$f='C1::m';return $f(...[]);})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f0'],'5 apples',[]);return $r;});
t(function(){$r=(function(){$f=new C6;return $f(...[],...[]);})();return $r;});
t(function(){$v0=2.5;$r=call_user_func_array(new C6,[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=C1::m();return $r;});
t(function(){$r=C7::m(...[new ArrayObject([1])],...['b'=>new ArrayObject([1]),'a'=>'5','c'=>'1.5']);return $r;});
t(function(){$v0='5 apples';$v1=1;$v2='1.5';$r=call_user_func_array($GLOBALS['f5'],[$v0,$v1,$v2]);return $r;});
t(function(){$r=f2([1],a:2.5);return $r;});
t(function(){$v0=7;$v1=[1];$v2='5 apples';$v3=2.5;$r=(function()use(&$v0,&$v1,&$v2,&$v3){$f=$GLOBALS['f5'];return $f(...[&$v0,&$v1,&$v2,&$v3]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3];});
t(function(){$v0='x';$v1='5';$r=call_user_func_array($GLOBALS['f0'],[&$v0,&$v1]);return $r;});
t(function(){$r=call_user_func_array(new C6,[]);return $r;});
t(function(){$v0='5';$v1=null;$v2=7;$v3=7;$w0=7;$w1='x';$w2=7;$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$w0,&$w1,&$w2){$f=$GLOBALS['f5'];return $f($v0,$v1,$v2,$v3);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$w0,$w1,$w2];});
t(function(){$v0=0;$v1=null;$w0=null;$r=call_user_func_array(new C6,[&$v0,&$v1,'b'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(2.5);})();return $r;});
t(function(){$r=(function(){$f=new C6;return $f(...['5 apples',true,'b'=>'5 apples']);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f3'],[new ArrayObject([1]),1]);return $r;});
t(function(){$r=(function(){$f='C7::m';return $f(...[true]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(...[null,null,1],...['a'=>0,'d'=>0,'b'=>2.5]);})();return $r;});
t(function(){$v0='x';$w0=0;$w1='5';$r=call_user_func_array('C7::m',[$v0,'c'=>$w0,'a'=>$w1]);return $r;});
