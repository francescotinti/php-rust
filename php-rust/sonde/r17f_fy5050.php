<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

function f0(float|string $a=1.5){return [$a];}
class C1{static function m(string|float $a){return [$a];}}
$GLOBALS['f2']=function(bool $a,?float $b=null,bool $c){return [$a,$b,$c];};
class C3{function __invoke(&...$a){return [$a];}}
$GLOBALS['f4']=function(array $a){return [$a];};
class C5{static function m(string $a){yield [$a];}}
function f6(?float $a){return [$a];}
class C7{static function m(mixed ...$a){return [$a];}}
t(function(){$w0=1;$w1=false;$w2=7;$w3=null;$r=call_user_func_array($GLOBALS['f2'],['z'=>$w0,'b'=>$w1,'a'=>$w2,'c'=>$w3]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2,$w3];});
t(function(){$v0=7;$v1='1.5';$v2=true;$r=call_user_func_array($GLOBALS['f2'],[&$v0,&$v1,&$v2]);return $r;});
t(function(){$v0=[1];$r=(function()use(&$v0){$f='f0';return $f(...[$v0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func('C7::m');return $r;});
t(function(){$r=(function(){$f='C5::m';return $f(...[],...[]);})();return $r;});
t(function(){$r=f0(...)(true);return $r;});
t(function(){$v0=[];$w0='5';$r=(function()use(&$v0,&$w0){$f=$GLOBALS['f4'];return $f($v0);})();return $r;});
t(function(){$v0=true;$r=call_user_func_array('C1::m',[$v0]);return $r;});
t(function(){$r=array_map('C1::m',[true]);return $r;});
t(function(){$r=(function(){$f=new C3;return $f();})();return $r;});
t(function(){$r=C7::m();return $r;});
t(function(){$r=(function(){$f='C7::m';return $f(...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f();})();return $r;});
t(function(){$r=call_user_func_array(new C3,[]);return $r;});
t(function(){$r=(function(){$f=new C3;return $f(...[0]);})();return $r;});
t(function(){$r=call_user_func_array('C7::m',[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(7);})();return $r;});
t(function(){$r=call_user_func_array('f0',[]);return $r;});
t(function(){$r=call_user_func_array('C5::m',[]);return $r;});
t(function(){$v0=[1];$r=(function()use(&$v0){$f='C1::m';return $f(...[$v0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func(new C3);return $r;});
t(function(){$v0=null;$r=call_user_func_array('C5::m',[$v0]);return $r;});
t(function(){$v0='5';$r=call_user_func_array('f0',[&$v0]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f4'],[1,[],'a'=>'x']);return $r;});
t(function(){$r=(function(){$f='C1::m';return $f(...[],...['a'=>new ArrayObject([1]),'z'=>'5']);})();return $r;});
t(function(){$r=call_user_func_array(new C3,[]);return $r;});
t(function(){$r=call_user_func('C5::m');return $r;});
t(function(){$r=f6();return $r;});
t(function(){$w0='5';$r=(function()use(&$w0){$f='f0';return $f(...['z'=>&$w0]);})();return $r;});
t(function(){$r=C5::m(null);return $r;});
t(function(){$r=(function(){$f='f6';return $f(...[]);})();return $r;});
t(function(){$r=(function(){$f='C1::m';return $f(...[],...[]);})();return $r;});
t(function(){$w0=2.5;$r=(function()use(&$w0){$f=new C3;return $f(...[],...['a'=>$w0]);})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f4'],new ArrayObject([1]));return $r;});
t(function(){$r=call_user_func(new C3);return $r;});
t(function(){$r=call_user_func_array('C1::m',[]);return $r;});
t(function(){$r=call_user_func(new C3);return $r;});
t(function(){$r=(function(){$f=new C3;return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func('f0');return $r;});
t(function(){$r=call_user_func_array(new C3,[]);return $r;});
