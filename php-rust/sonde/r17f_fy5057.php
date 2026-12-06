<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

$GLOBALS['f0']=fn($a,Traversable|array $b,$c)=>[$a,$b,$c];
class C1{static function m(mixed $a,$b,array &$c=[9],?float ...$d){return [$a,$b,$c,$d];}}
class C2{function __invoke(float $a,$b='d',string &$c,$d){return [$a,$b,$c,$d];}}
class C3{function m($a='d',bool $b=false){return [$a,$b];}}
$GLOBALS['f4']=fn(string &$a,float|string $b)=>[$a,$b];
class C5{static function m(?string $a,int|string $b=4,$c='d',int $d=3){yield [$a,$b,$c,$d];}}
#[\Deprecated("d6")] function f6(mixed $a,?int $b){return [$a,$b];}
$GLOBALS['f7']=fn(bool $a)=>[$a];
t(function(){$r=call_user_func_array($GLOBALS['f7'],[]);return $r;});
t(function(){$v0=true;$v1=null;$v2='x';$v3='1.5';$w0=null;$w1=true;$w2=null;$w3='x';$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$w0,&$w1,&$w2,&$w3){$f=new C2;return $f(...[&$v0,&$v1,&$v2,&$v3],...['b'=>&$w0,'d'=>&$w1,'c'=>&$w2,'a'=>&$w3]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$w0,$w1,$w2,$w3];});
t(function(){$r=(function(){$f='C1::m';return $f([1],true,[1]);})();return $r;});
t(function(){$v0=true;$w0=0;$r=call_user_func('C1::m',$v0);return $r;});
t(function(){$v0=2.5;$v1='1.5';$v2='5';$v3='1.5';$w0=null;$w1=0;$w2='x';$r=call_user_func(new C2,$v0,$v1,$v2,$v3);return $r;});
t(function(){$v0='x';$v1='5';$v2=[1];$v3='x';$v4=true;$v5=2.5;$r=call_user_func_array(new C2,[&$v0,&$v1,&$v2,&$v3,&$v4,&$v5]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$v4,$v5];});
t(function(){$v0=true;$r=C5::m($v0);return $r;});
t(function(){$r=C1::m(...['x','z'=>[1],'a'=>'x','c'=>'5','b'=>null]);return $r;});
t(function(){$r=call_user_func_array([new C3,'m'],['5','b'=>true,'a'=>[]]);return $r;});
t(function(){$v0=false;$w0=true;$w1=false;$w2=1;$w3=false;$r=call_user_func('C1::m',$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2,$w3];});
t(function(){$v0=1;$w0=0;$r=(function()use(&$v0,&$w0){$f=$GLOBALS['f4'];return $f(...[&$v0,'a'=>&$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$w0=1;$w1='5 apples';$r=(function()use(&$w0,&$w1){$f=$GLOBALS['f7'];return $f(...[],...['a'=>$w0,'z'=>$w1]);})();return $r;});
t(function(){$w0=[1];$r=f6(...[],...['b'=>$w0]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f();})();return $r;});
t(function(){$r=call_user_func_array('f6',['1.5',false]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f7'],[]);return $r;});
t(function(){$r=(function(){$f='C5::m';return $f(...[]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f0'],[2.5]);return $r;});
t(function(){$r=f6(0,7,a:'x',a:7,b:'1.5');return $r;});
t(function(){$r=call_user_func('f6');return $r;});
t(function(){$v0='5';$v2=null;$w0='5';$r=C1::m(...[&$v0,new ArrayObject([1]),&$v2,'c'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v2,$w0];});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...['5'],...[]);})();return $r;});
t(function(){$v0=[];$r=(function()use(&$v0){$f='C5::m';return $f(...[$v0],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f=[new C3,'m'];return $f(...[]);})();return $r;});
t(function(){$v0='1.5';$r=call_user_func_array($GLOBALS['f0'],[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(...[],...[]);})();return $r;});
t(function(){$v0='x';$w0=[1];$r=call_user_func_array('f6',[&$v0,'b'=>&$w0]);return $r;});
t(function(){$r=(new C3)->m(...[1,[1],'a'=>2.5]);return $r;});
t(function(){$r=(function(){$f=new C2;return $f();})();return $r;});
t(function(){$r=C1::m(new ArrayObject([1]),'5 apples',1,a:'1.5');return $r;});
t(function(){$r=(function(){$f='f6';return $f(...[false,[1]],...[]);})();return $r;});
t(function(){$v0=null;$v1=false;$v2=null;$w0='5';$w1=1;$w2=null;$r=call_user_func_array(new C2,[$v0,$v1,$v2,'a'=>$w0,'d'=>$w1,'b'=>$w2]);return $r;});
t(function(){$w0='5 apples';$r=f6(...['a'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$v0=null;$w0=0;$w1=7;$w2=7;$r=call_user_func_array($GLOBALS['f0'],[$v0,'a'=>$w0,'c'=>$w1,'b'=>$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2];});
t(function(){$r=(function(){$f='C5::m';return $f(...['5 apples'],...['a'=>7,'b'=>[1],'c'=>'5','d'=>'1.5']);})();return $r;});
t(function(){$w0=[];$r=call_user_func_array('C5::m',['b'=>&$w0,'d'=>new ArrayObject([1])]);return $r;});
t(function(){$v0='5';$w0=null;$r=call_user_func_array('f6',[$v0,'b'=>$w0,'a'=>new ArrayObject([1])]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$v1=[];$v2=2.5;$r=(function()use(&$v1,&$v2){$f=$GLOBALS['f0'];return $f(new ArrayObject([1]),$v1,$v2);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1,$v2];});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(0);})();return $r;});
t(function(){$v0=2.5;$r=C1::m(...[&$v0,new ArrayObject([1])],...[]);return $r;});
