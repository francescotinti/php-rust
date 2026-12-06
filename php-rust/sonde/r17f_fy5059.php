<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

class C0{static function m($a='d',?float $b=null,float|string $c){return [$a,$b,$c];}}
$GLOBALS['f1']=fn(mixed $a,float $b,?int ...$c)=>[$a,$b,$c];
class C2{function m(Traversable|array $a=[],?string $b,?float $c=null,array $d){yield [$a,$b,$c,$d];}}
function f3(string $a,$b='d'){return [$a,$b];}
class C4{static function m($a,int $b){return [$a,$b];}}
class C5{public $v;function __construct(?string $a,int|float $b=1,int $c=3){$this->v=[$a,$b,$c];}}
class C6{#[\Deprecated("d6")] static function m(Traversable|array $a){return [$a];}}
class C7{static function m(array $a=[9],?int $b,int|string &$c=4,$d='d'){$c='M';return [$a,$b,$c,$d];}}
t(function(){$r=C7::m(...[],...[]);return $r;});
t(function(){$r=call_user_func_array('C4::m',[]);return $r;});
t(function(){$r=C0::m(...['1.5',7,[],2.5]);return $r;});
t(function(){$v0=1;$v1='1.5';$w0=7;$r=call_user_func($GLOBALS['f1'],$v0,$v1);return $r;});
t(function(){$r=(function(){$f=[new C2,'m'];return $f(...['5 apples',0,true,new ArrayObject([1])],...['d'=>1]);})();return $r;});
t(function(){$r=C4::m(...[]);return $r;});
t(function(){$v0=0;$v1='1.5';$r=(new C2)->m($v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=C7::m(...[null,false]);return $r;});
t(function(){$v0='5';$v1=2.5;$r=call_user_func('C7::m',$v0,$v1,new ArrayObject([1]));return $r;});
t(function(){$w0=2.5;$w1=1;$r=call_user_func_array($GLOBALS['f1'],['b'=>&$w0,'a'=>&$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$r=(function(){$f='C6::m';return $f('1.5');})();return $r;});
t(function(){$w0=7;$r=call_user_func_array('C7::m',['d'=>$w0,'a'=>new ArrayObject([1])]);return $r;});
t(function(){$r=call_user_func_array('C4::m',[]);return $r;});
t(function(){$r=f3(...[]);return $r;});
t(function(){$r=(function(){$f=[new C2,'m'];return $f(0,null);})();return $r;});
t(function(){$r=call_user_func('f3','1.5',1,[1]);return $r;});
t(function(){$r=(new C5(...['5','1.5'],...[]))->v;return $r;});
t(function(){$w0='5';$r=call_user_func_array($GLOBALS['f1'],['a'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$v0='5 apples';$v1=0;$v2=null;$r=call_user_func([new C2,'m'],$v0,$v1,$v2,new ArrayObject([1]));return $r;});
t(function(){$r=C6::m(...[],...[]);return $r;});
t(function(){$r=(new C5(2.5,new ArrayObject([1])))->v;return $r;});
t(function(){$r=call_user_func('C4::m',null);return $r;});
t(function(){$r=(function(){$f='f3';return $f(...[7,2.5],...['b'=>'1.5','a'=>true]);})();return $r;});
t(function(){$v0=0;$v1='5 apples';$r=f3(...[$v0,$v1],...['a'=>new ArrayObject([1])]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f1'],[]);return $r;});
t(function(){$v0=7;$r=array_map('C6::m',[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func_array($GLOBALS['f1'],['x','a'=>false]);return $r;});
t(function(){$r=(function(){$f='C4::m';return $f(7,false,1);})();return $r;});
t(function(){$r=C0::m(...[],...['c'=>0,'a'=>'1.5','b'=>null]);return $r;});
t(function(){$r=(new C5(...[0,'z'=>0]))->v;return $r;});
t(function(){$w0='x';$r=C7::m(a:$w0);return $r;});
t(function(){$w1=false;$r=(function()use(&$w1){$f=$GLOBALS['f1'];return $f(...['a'=>new ArrayObject([1]),'b'=>&$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w1];});
t(function(){$w0='1.5';$r=C6::m(a:$w0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$v0=0;$v1=1;$w0=[1];$w1=[];$r=C0::m(...[$v0,$v1,'a'=>$w0,'c'=>$w1]);return $r;});
t(function(){$r=(function(){$f='C6::m';return $f(...[]);})();return $r;});
t(function(){$v0=[];$r=f3(...[$v0],...[]);return $r;});
t(function(){$v0=0;$v1='5 apples';$r=(function()use(&$v0,&$v1){$f=$GLOBALS['f1'];return $f(...[&$v0,&$v1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=C4::m(...[],...[]);return $r;});
t(function(){$r=(function(){$f='C6::m';return $f(...[1]);})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f1'],new ArrayObject([1]));return $r;});
