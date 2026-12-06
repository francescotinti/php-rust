<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

function f0(bool &$a,string $b,float|string $c=1.5){$a='M';return [$a,$b,$c];}
function f1(int|float $a,float $b,?float $c=null){return [$a,$b,$c];}
$GLOBALS['f2']=fn(int $a)=>[$a];
class C3{#[\Deprecated("d3")] function m($a,string $b){return [$a,$b];}}
function f4($a,float &$b=2.5){$b='M';return [$a,$b];}
function f5(?int $a=null,string|float $b,?int $c=null){return [$a,$b,$c];}
class C6{static function m(Traversable|array $a,mixed ...$b){return [$a,$b];}}
$GLOBALS['f7']=function(bool $a){return [$a];};
t(function(){$r=call_user_func_array([new C3,'m'],[[1],2.5,'5 apples']);return $r;});
t(function(){$r=f1(new ArrayObject([1]),'5',true);return $r;});
t(function(){$w0=[];$w1='x';$r=f4(a:$w0,b:$w1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$v0=1;$w0='1.5';$r=(function()use(&$v0,&$w0){$f='C6::m';return $f(...[$v0,'a'=>$w0]);})();return $r;});
t(function(){$r=(function(){$f='f5';return $f(...[],...[]);})();return $r;});
t(function(){$r=f5(0,true,'x',new ArrayObject([1]),c:1,a:null);return $r;});
t(function(){$r=(function(){$f=[new C3,'m'];return $f(null,'5 apples');})();return $r;});
t(function(){$r=call_user_func_array('f0',[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f('5 apples');})();return $r;});
t(function(){$r=call_user_func_array('f5',[false]);return $r;});
t(function(){$r=call_user_func([new C3,'m']);return $r;});
t(function(){$v0=null;$w0=[1];$w1=[1];$r=f5(...)($v0);return $r;});
t(function(){$v0='5';$v1=true;$r=(function()use(&$v0,&$v1){$f='f5';return $f(...[$v0,$v1]);})();return $r;});
t(function(){$r=(function(){$f='C6::m';return $f(...[true],...[]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f2'],['a'=>7,'a'=>new ArrayObject([1])]);return $r;});
t(function(){$v0='x';$r=f0(...[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f='f1';return $f(...[7,'x'],...[]);})();return $r;});
t(function(){$v0=0;$v1=[1];$w0='x';$w1='5';$r=(function()use(&$v0,&$v1,&$w0,&$w1){$f='f5';return $f(...[$v0,$v1,'a'=>$w0,'b'=>$w1,'c'=>new ArrayObject([1])]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$v0=true;$v1=2.5;$w0='5';$w1=false;$r=f1(...[$v0,$v1,'a'=>$w0,'a'=>$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$r=(function(){$f='f1';return $f(...[],...['a'=>[1],'b'=>true,'c'=>new ArrayObject([1])]);})();return $r;});
t(function(){$v0=[1];$v1='5';$r=call_user_func_array('f4',[$v0,$v1]);return $r;});
t(function(){$r=C6::m(...[],...['z'=>[1],'a'=>new ArrayObject([1])]);return $r;});
t(function(){$v0=7;$r=f4(...[$v0],...[]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=C6::m(...['5 apples'],...['a'=>null]);return $r;});
t(function(){$r=(function(){$f='C6::m';return $f(...[null],...['a'=>false]);})();return $r;});
t(function(){$r=f0(...[[1],'1.5','5 apples','a'=>[1]]);return $r;});
t(function(){$r=call_user_func_array('f0',[true,'5',false]);return $r;});
t(function(){$r=call_user_func([new C3,'m']);return $r;});
t(function(){$r=call_user_func_array('C6::m',[]);return $r;});
t(function(){$r=(function(){$f='f4';return $f(...[false,7]);})();return $r;});
t(function(){$r=(function(){$f='f0';return $f(...['5',1,new ArrayObject([1])],...[]);})();return $r;});
t(function(){$r=f0(...)('1.5');return $r;});
t(function(){$r=call_user_func_array('C6::m',['a'=>'1.5','z'=>'x']);return $r;});
t(function(){$v0=false;$v1=false;$r=f0(...)($v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=f5(...)();return $r;});
t(function(){$w0='1.5';$r=call_user_func_array('C6::m',['a'=>&$w0]);return $r;});
t(function(){$w0=false;$r=C6::m(...['a'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=f1(...[],...[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(...[]);})();return $r;});
t(function(){$r=(function(){$f='f5';return $f(...[[1],false,'x'],...[]);})();return $r;});
