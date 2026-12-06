<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

class C0{function m(mixed &$a){return [$a];}}
class C1{function __invoke(int $a=3){return [$a];}}
class C2{static function m(float|string $a,string $b,Traversable|array ...$c){return [$a,$b,$c];}}
class C3{function m(int|float $a,array $b,int $c=3){yield [$a,$b,$c];}}
#[\Deprecated("d4")] function f4(float $a=2.5){return [$a];}
function f5(bool ...$a){return [$a];}
class C6{#[\Deprecated("d6")] static function m(int $a,int|float $b,?int $c){return [$a,$b,$c];}}
$GLOBALS['f7']=fn(&$a)=>[$a];
t(function(){$r=C2::m(...['5 apples','x'],...[]);return $r;});
t(function(){$w0=true;$r=call_user_func_array($GLOBALS['f7'],['a'=>$w0]);return $r;});
t(function(){$r=call_user_func_array(new C1,[]);return $r;});
t(function(){$r=C2::m(...[],...['a'=>new ArrayObject([1]),'a'=>'5 apples']);return $r;});
t(function(){$r=f5(...[]);return $r;});
t(function(){$r=C6::m(...[[1],new ArrayObject([1])]);return $r;});
t(function(){$r=C2::m(...[null,2.5],...['b'=>'5 apples']);return $r;});
t(function(){$v0='1.5';$r=array_map('C6::m',[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func_array([new C0,'m'],[]);return $r;});
t(function(){$r=call_user_func_array([new C0,'m'],[[]]);return $r;});
t(function(){$r=(function(){$f='C6::m';return $f(1);})();return $r;});
t(function(){$v0=7;$r=call_user_func_array(new C1,[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$w0=[1];$r=C6::m(new ArrayObject([1]),b:$w0);return $r;});
t(function(){$r=call_user_func('f5');return $r;});
t(function(){$r=(function(){$f=[new C0,'m'];return $f();})();return $r;});
t(function(){$v0=1;$v1='5';$w0=2.5;$r=C2::m(...[&$v0,&$v1,'a'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$w0='5 apples';$r=call_user_func(new C1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$v0=0;$v1=7;$w0=0;$r=(function()use(&$v0,&$v1,&$w0){$f=$GLOBALS['f7'];return $f(...[&$v0,&$v1],...['a'=>&$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$v0=1;$v1=2.5;$w0=[1];$w1=[1];$r=f4(...)($v0,$v1);return $r;});
t(function(){$r=f5();return $r;});
t(function(){$w0='1.5';$r=(function()use(&$w0){$f=new C1;return $f(...['a'=>&$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=call_user_func($GLOBALS['f7']);return $r;});
t(function(){$v0=true;$r=array_map([new C0,'m'],[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f=[new C3,'m'];return $f(...['1.5',[1],false,'b'=>'5 apples']);})();return $r;});
t(function(){$r=C6::m(...['a'=>true,'c'=>[1],'b'=>'1.5','z'=>7]);return $r;});
t(function(){$r=(function(){$f='f5';return $f(...[]);})();return $r;});
t(function(){$v0='5';$v1='5';$w0=2.5;$r=(function()use(&$v0,&$v1,&$w0){$f=[new C3,'m'];return $f($v0,$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$w0=1;$r=(function()use(&$w0){$f='f4';return $f(...[],...['a'=>$w0]);})();return $r;});
t(function(){$r=f4();return $r;});
t(function(){$w0=true;$w1='x';$r=(function()use(&$w0,&$w1){$f=$GLOBALS['f7'];return $f(...[],...['z'=>$w0,'a'=>$w1]);})();return $r;});
t(function(){$v0=null;$r=call_user_func_array([new C3,'m'],[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0='x';$w0=2.5;$w1=true;$w2=[1];$r=(function()use(&$v0,&$w0,&$w1,&$w2){$f='f4';return $f($v0);})();return $r;});
t(function(){$r=call_user_func(new C1);return $r;});
t(function(){$r=call_user_func_array(new C1,[[1],true,1,'a'=>1]);return $r;});
t(function(){$r=call_user_func('f4','5 apples');return $r;});
t(function(){$w0=7;$r=call_user_func(new C1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=call_user_func($GLOBALS['f7'],false);return $r;});
t(function(){$r=(function(){$f='f5';return $f(...[]);})();return $r;});
t(function(){$r=(new C0)->m(...[],...[]);return $r;});
t(function(){$r=(function(){$f='f5';return $f(...[]);})();return $r;});
