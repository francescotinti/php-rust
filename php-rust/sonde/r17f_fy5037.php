<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

$GLOBALS['f0']=function(bool $a,?string $b,?string &$c,bool &$d){return [$a,$b,$c,$d];};
class C1{function m(Traversable|array $a,?string $b){return [$a,$b];}}
function f2(?float &$a,Traversable|array $b,?int $c=null){return [$a,$b,$c];}
class C3{static function m(Traversable|array $a,?int $b){yield [$a,$b];}}
class C4{static function m(string|float $a='d'){return [$a];}}
class C5{static function m(int|float $a,?float $b){yield [$a,$b];}}
class C6{static function m($a,array &$b,bool $c=false,?float $d=null){$b='M';return [$a,$b,$c,$d];}}
class C7{static function m(int $a,self|float $b){return [$a,$b];}}
t(function(){$r=f2(...)('5 apples',null,new ArrayObject([1]));return $r;});
t(function(){$r=C6::m(...[],...['c'=>true,'a'=>new ArrayObject([1]),'b'=>new ArrayObject([1]),'d'=>[1]]);return $r;});
t(function(){$r=array_map('C5::m',[new ArrayObject([1])]);return $r;});
t(function(){$v0=false;$v1='x';$w0=[1];$w1=0;$w2=0;$r=(function()use(&$v0,&$v1,&$w0,&$w1,&$w2){$f='C6::m';return $f(...[&$v0,&$v1,'d'=>&$w0,'a'=>&$w1,'b'=>&$w2]);})();return $r;});
t(function(){$r=C6::m('1.5',1,c:7,b:7,d:true);return $r;});
t(function(){$v0=7;$v1='x';$v2='x';$w0=0;$w1=false;$r=f2(...[$v0,$v1,$v2],...['c'=>$w0,'a'=>$w1]);return $r;});
t(function(){$v0='5';$w0=[];$w1=false;$r=(function()use(&$v0,&$w0,&$w1){$f='f2';return $f(...[&$v0,new ArrayObject([1])],...['c'=>&$w0,'b'=>&$w1]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f();})();return $r;});
t(function(){$v0=1;$v1=0;$w0=[1];$r=(function()use(&$v0,&$v1,&$w0){$f='f2';return $f($v0,$v1);})();return $r;});
t(function(){$v0=null;$v1=[];$v2=7;$r=call_user_func('f2',$v0,$v1,$v2);return $r;});
t(function(){$r=C3::m(...['x',[1]],...['b'=>0]);return $r;});
t(function(){$r=call_user_func('C3::m');return $r;});
t(function(){$r=C5::m([],'5 apples',0,a:true,b:true);return $r;});
t(function(){$r=C7::m(...[[],[1]],...['a'=>'5 apples','z'=>'x']);return $r;});
t(function(){$r=C7::m(...[false,'5'],...['b'=>'1.5']);return $r;});
t(function(){$r=call_user_func('C7::m');return $r;});
t(function(){$v1=[];$r=C5::m(new ArrayObject([1]),$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1];});
t(function(){$r=call_user_func_array('C4::m',[]);return $r;});
t(function(){$r=call_user_func_array([new C1,'m'],[true]);return $r;});
t(function(){$v0=[];$r=(new C1)->m(...[$v0]);return $r;});
t(function(){$v0=1;$w0='x';$w1='5';$w2='5 apples';$r=(function()use(&$v0,&$w0,&$w1,&$w2){$f='C6::m';return $f($v0);})();return $r;});
t(function(){$w0=true;$w1=true;$r=C5::m(...[],...['b'=>$w0,'a'=>$w1]);return $r;});
t(function(){$r=(function(){$f='C5::m';return $f(...['z'=>null]);})();return $r;});
t(function(){$r=(function(){$f='C6::m';return $f(...[null,[1],2.5]);})();return $r;});
t(function(){$v1=0;$w0=0;$r=(new C1)->m(...[new ArrayObject([1]),&$v1],...['a'=>&$w0]);return $r;});
t(function(){$v0=7;$w0=[1];$r=call_user_func_array('C5::m',[&$v0,'a'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$v0=true;$v1=1;$w0=0;$w1=[];$r=f2(...[$v0,$v1],...['c'=>$w0,'b'=>$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$r=(function(){$f='f2';return $f(...[null],...[]);})();return $r;});
t(function(){$r=C5::m(...[],...[]);return $r;});
t(function(){$v0=2.5;$v1=2.5;$v3='5 apples';$r=call_user_func_array($GLOBALS['f0'],[&$v0,&$v1,new ArrayObject([1]),&$v3]);return $r;});
t(function(){$v0='5';$r=call_user_func([new C1,'m'],$v0);return $r;});
t(function(){$r=call_user_func_array('C7::m',[]);return $r;});
t(function(){$v0=7;$r=(new C1)->m(...[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=C7::m(...[[1]],...['a'=>0]);return $r;});
t(function(){$v0=null;$v1='x';$r=(function()use(&$v0,&$v1){$f='C7::m';return $f($v0,$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=call_user_func_array('C7::m',[[1]]);return $r;});
t(function(){$r=C5::m(...[null,2.5]);return $r;});
t(function(){$r=(function(){$f='C4::m';return $f('x',0,7);})();return $r;});
t(function(){$r=(function(){$f=[new C1,'m'];return $f();})();return $r;});
t(function(){$v0=0;$r=call_user_func_array('C4::m',[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
