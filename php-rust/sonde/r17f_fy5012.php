<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

function f0(int|string $a){return [$a];}
class C1{function m(array &$a,?string $b){return [$a,$b];}}
function f2(float|string $a=1.5,Traversable|array $b=[]){return [$a,$b];}
class C3{function __invoke(float|string $a,int $b,int|float $c=1){return [$a,$b,$c];}}
class C4{static function m(&$a='d',string &$b,$c='d',bool $d){return [$a,$b,$c,$d];}}
$GLOBALS['f5']=function(int|string $a=4,float $b=2.5){return [$a,$b];};
$GLOBALS['f6']=function(int|string &$a,string $b='s'){$a='M';return [$a,$b];};
$GLOBALS['f7']=fn(float|string $a=1.5,array $b=[9],mixed $c,int|string $d)=>[$a,$b,$c,$d];
t(function(){$r=(function(){$f='C4::m';return $f();})();return $r;});
t(function(){$w0='5 apples';$r=call_user_func($GLOBALS['f5']);return $r;});
t(function(){$v0='5';$r=(function()use(&$v0){$f=$GLOBALS['f7'];return $f(...[$v0]);})();return $r;});
t(function(){$v0=1;$r=call_user_func_array($GLOBALS['f5'],[&$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f='C4::m';return $f();})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f();})();return $r;});
t(function(){$v0=[];$w0='5';$w1=7;$r=(function()use(&$v0,&$w0,&$w1){$f=new C3;return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$v0=false;$r=call_user_func_array($GLOBALS['f5'],[&$v0]);return $r;});
t(function(){$v0=2.5;$v1=true;$w0=1;$r=call_user_func_array($GLOBALS['f6'],[$v0,$v1,'a'=>$w0]);return $r;});
t(function(){$r=(new C1)->m(...['a'=>[]]);return $r;});
t(function(){$v0=[1];$v1=2.5;$v2=7;$v3='5';$v4='1.5';$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$v4){$f=new C3;return $f(...[$v0,$v1,$v2,$v3,$v4]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$v4];});
t(function(){$w0=[1];$r=(function()use(&$w0){$f='f2';return $f(...['b'=>$w0,'a'=>new ArrayObject([1])]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$v0=2.5;$r=call_user_func('C4::m',$v0);return $r;});
t(function(){$r=(function(){$f=new C3;return $f(...[null]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f('5 apples',2.5);})();return $r;});
t(function(){$v0=2.5;$w0=true;$r=(function()use(&$v0,&$w0){$f='C4::m';return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(...[]);})();return $r;});
t(function(){$w0=null;$w1='x';$r=(function()use(&$w0,&$w1){$f=$GLOBALS['f6'];return $f(...[],...['b'=>$w0,'a'=>$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$v0='5 apples';$w0='5';$r=(function()use(&$v0,&$w0){$f='f2';return $f(...[$v0],...['a'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=(function(){$f='f2';return $f(2.5,[1],true);})();return $r;});
t(function(){$r=(new C1)->m();return $r;});
t(function(){$v0='5 apples';$v1='5 apples';$v2=0;$v3=null;$r=call_user_func_array($GLOBALS['f5'],[$v0,$v1,$v2,$v3]);return $r;});
t(function(){$r=(new C1)->m(...[],...[]);return $r;});
t(function(){$v0='5 apples';$v1=[1];$r=call_user_func('f2',$v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0=1;$v1=1;$v2='1.5';$v3='x';$r=call_user_func_array($GLOBALS['f7'],[$v0,$v1,$v2,$v3]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f7'],[false,null,'x',false]);return $r;});
t(function(){$v0=0;$r=call_user_func_array($GLOBALS['f6'],[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=null;$v1=1;$w0=false;$w1=1;$r=call_user_func('f2',$v0,$v1);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f5'],[1]);return $r;});
t(function(){$r=f0(...[],...[]);return $r;});
t(function(){$r=(function(){$f='f2';return $f([1],false,null);})();return $r;});
t(function(){$r=call_user_func_array(new C3,[]);return $r;});
t(function(){$v0=true;$v1=1;$r=call_user_func_array('f2',[&$v0,&$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=call_user_func(new C3);return $r;});
t(function(){$r=call_user_func('f2','5',[]);return $r;});
t(function(){$r=call_user_func_array([new C1,'m'],[null,[1],0,'x']);return $r;});
t(function(){$r=call_user_func($GLOBALS['f7']);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f('x',true);})();return $r;});
t(function(){$r=(function(){$f='f0';return $f(...[2.5],...['a'=>true,'z'=>'x']);})();return $r;});
t(function(){$v0='5';$v1=2.5;$r=call_user_func_array('f2',[&$v0,&$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
