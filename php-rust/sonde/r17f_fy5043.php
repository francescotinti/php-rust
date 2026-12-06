<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

class C0{function __invoke($a,$b,?int $c,int|string $d=4){return [$a,$b,$c,$d];}}
class C1{#[\Deprecated("d1")] function m(array $a=[9],?int ...$b){return [$a,$b];}}
class C2{static function m($a='d',float|string $b,int|string $c){return [$a,$b,$c];}}
class C3{static function m(float|string $a=1.5,?float $b=null){return [$a,$b];}}
function f4(?int $a,?int $b=null,$c='d'){return [$a,$b,$c];}
class C5{function m($a){return [$a];}}
$GLOBALS['f6']=fn(?int &$a)=>[$a];
$GLOBALS['f7']=function(float|string $a){return [$a];};
t(function(){$r=call_user_func_array($GLOBALS['f7'],[]);return $r;});
t(function(){$r=(new C1)->m(...[]);return $r;});
t(function(){$r=array_map([new C1,'m'],[1]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(...[[1]]);})();return $r;});
t(function(){$v0=0;$r=(function()use(&$v0){$f=$GLOBALS['f6'];return $f($v0);})();return $r;});
t(function(){$r=C2::m(...[true]);return $r;});
t(function(){$r=(function(){$f=[new C5,'m'];return $f(...[],...[]);})();return $r;});
t(function(){$v0='x';$r=call_user_func_array($GLOBALS['f6'],[$v0]);return $r;});
t(function(){$r=call_user_func('C3::m','x');return $r;});
t(function(){$r=array_map('C2::m',[1]);return $r;});
t(function(){$v0=null;$v1=[1];$v2=false;$w0='5';$r=call_user_func_array($GLOBALS['f7'],[$v0,$v1,$v2,'a'=>$w0]);return $r;});
t(function(){$r=(function(){$f='C3::m';return $f(...[]);})();return $r;});
t(function(){$r=call_user_func('C3::m',null,7);return $r;});
t(function(){$v0=false;$w0=0;$r=(function()use(&$v0,&$w0){$f=[new C5,'m'];return $f(...[&$v0],...['a'=>&$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$w0=false;$w1=null;$r=call_user_func_array($GLOBALS['f6'],['a'=>$w0,'a'=>$w1]);return $r;});
t(function(){$v0='x';$v1=[];$r=f4(...[$v0,$v1,new ArrayObject([1])]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(function(){$f=[new C1,'m'];return $f(...[]);})();return $r;});
t(function(){$r=f4(...[],...[]);return $r;});
t(function(){$v0=1;$w0=null;$r=(new C5)->m(...[&$v0,'a'=>&$w0]);return $r;});
t(function(){$r=(new C5)->m(1,'1.5',true);return $r;});
t(function(){$v0='x';$v1='1.5';$w0='1.5';$w1=2.5;$w2=[1];$r=call_user_func_array('C2::m',[&$v0,&$v1,new ArrayObject([1]),'b'=>&$w0,'a'=>&$w1,'c'=>&$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1,$w2];});
t(function(){$v0=null;$r=(function()use(&$v0){$f=$GLOBALS['f7'];return $f(...[$v0],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=1;$v2=1;$w0=0;$w1=[];$r=(function()use(&$v0,&$v2,&$w0,&$w1){$f='f4';return $f($v0,new ArrayObject([1]),$v2);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v2,$w0,$w1];});
t(function(){$r=call_user_func_array([new C5,'m'],[]);return $r;});
t(function(){$r=(function(){$f='C3::m';return $f('5 apples');})();return $r;});
t(function(){$r=C3::m(...[1,7]);return $r;});
t(function(){$v0=null;$w0=[];$r=(function()use(&$v0,&$w0){$f=[new C1,'m'];return $f(...[$v0,'a'=>$w0]);})();return $r;});
t(function(){$r=(function(){$f=[new C5,'m'];return $f(...['z'=>0,'a'=>new ArrayObject([1]),'a'=>2.5]);})();return $r;});
t(function(){$r=(function(){$f='C2::m';return $f(true,[]);})();return $r;});
t(function(){$w0='5';$w1=0;$r=C3::m(...[],...['a'=>$w0,'b'=>$w1]);return $r;});
t(function(){$v0='5 apples';$w0='1.5';$r=(new C5)->m($v0,a:$w0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=call_user_func_array($GLOBALS['f7'],[[],'a'=>'x','z'=>2.5]);return $r;});
t(function(){$r=call_user_func($GLOBALS['f6'],7);return $r;});
t(function(){$r=call_user_func([new C5,'m'],'x');return $r;});
t(function(){$r=(function(){$f='C2::m';return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f6'],[]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f7'],[]);return $r;});
t(function(){$r=(function(){$f='C3::m';return $f();})();return $r;});
t(function(){$v0=[];$v1=1;$v2='5';$v3='x';$v4='5 apples';$v5=null;$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$v4,&$v5){$f=new C0;return $f(...[$v0,$v1,$v2,$v3,$v4,$v5]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$v4,$v5];});
t(function(){$r=(function(){$f='C2::m';return $f(...[new ArrayObject([1]),'1.5'],...['a'=>false,'b'=>null]);})();return $r;});
