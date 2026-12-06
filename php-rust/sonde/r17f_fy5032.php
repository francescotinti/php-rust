<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

class C0{#[\Deprecated("d0")] function m(string|float $a,int|float &$b=1,int|float $c=1,$d){$b='M';return [$a,$b,$c,$d];}}
class C1{function m(string $a='s',$b='d',?float ...$c){return [$a,$b,$c];}}
$GLOBALS['f2']=function(string $a,Traversable|array $b,array $c){return [$a,$b,$c];};
function f3(string|float ...$a){return [$a];}
class C4{public $v;function __construct($a,int|string $b){$this->v=[$a,$b];}}
class C5{static function m(string|float $a,?float $b){return [$a,$b];}}
function f6(bool $a=false,Traversable|array $b=[],int|float $c,?string $d){return [$a,$b,$c,$d];}
class C7{static function m(int|string $a=4,bool $b=false){return [$a,$b];}}
t(function(){$v1=false;$v2=true;$r=(function()use(&$v1,&$v2){$f=$GLOBALS['f2'];return $f(new ArrayObject([1]),$v1,$v2);})();return $r;});
t(function(){$v0='1.5';$v1=1;$r=call_user_func_array('C5::m',[&$v0,&$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(function(){$f=[new C1,'m'];return $f(...[0,2.5,'b'=>0,'a'=>[1]]);})();return $r;});
t(function(){$r=call_user_func_array('f6',[[],true,7,'a'=>false]);return $r;});
t(function(){$r=f3(...)();return $r;});
t(function(){$v0=[1];$v1=[1];$r=f3(...[$v0,$v1],...[]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0='5';$v1='x';$r=call_user_func($GLOBALS['f2'],$v0,$v1);return $r;});
t(function(){$v0=1;$v1='1.5';$w0=false;$r=call_user_func_array([new C0,'m'],[&$v0,&$v1,new ArrayObject([1]),'d'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$r=call_user_func_array('f3',[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(...[[],'5 apples',null,'1.5','c'=>'5 apples','a'=>false,'b'=>'1.5']);})();return $r;});
t(function(){$r=(function(){$f='C7::m';return $f(...['x',2.5,'a'=>'1.5']);})();return $r;});
t(function(){$r=(new ReflectionClass('C4'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=(new C0)->m(...[new ArrayObject([1]),0,'x',null,new ArrayObject([1]),[1],'a'=>true]);return $r;});
t(function(){$v0=true;$v1=7;$v2=true;$w0='5 apples';$w1=[];$w2=[1];$w3='5 apples';$r=(new C0)->m(...[$v0,$v1,$v2,'c'=>$w0,'a'=>$w1,'d'=>$w2,'b'=>$w3]);return $r;});
t(function(){$r=(function(){$f='f3';return $f(...[],...[]);})();return $r;});
t(function(){$r=f3(...[],...[]);return $r;});
t(function(){$r=f3(...[]);return $r;});
t(function(){$r=(new C4(...[new ArrayObject([1]),[1]],...[]))->v;return $r;});
t(function(){$r=(function(){$f='f6';return $f(...[]);})();return $r;});
t(function(){$r=(function(){$f=[new C1,'m'];return $f('1.5','5',7);})();return $r;});
t(function(){$v0='5';$w0=null;$r=C5::m($v0,b:$w0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=(function(){$f=[new C1,'m'];return $f(...[],...['a'=>2.5]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f2'],[null,'x']);return $r;});
t(function(){$v0=[1];$v1=true;$w0=2.5;$w1=null;$r=call_user_func([new C1,'m'],$v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$r=call_user_func_array($GLOBALS['f2'],['a'=>2.5,'b'=>[1]]);return $r;});
t(function(){$v0=[1];$v1='5';$w0='5 apples';$w1='1.5';$w2=true;$w3=0;$r=call_user_func_array([new C0,'m'],[&$v0,&$v1,'c'=>&$w0,'a'=>&$w1,'b'=>&$w2,'d'=>&$w3]);return $r;});
t(function(){$r=(function(){$f='f6';return $f();})();return $r;});
t(function(){$r=(new C4(...[null],...[]))->v;return $r;});
t(function(){$v0='5';$r=(function()use(&$v0){$f=[new C1,'m'];return $f(...[&$v0],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(new C4(...['x','x'],...[]))->v;return $r;});
t(function(){$w0='5 apples';$w1=[];$r=(function()use(&$w0,&$w1){$f=[new C1,'m'];return $f(...[],...['b'=>&$w0,'a'=>&$w1]);})();return $r;});
t(function(){$r=call_user_func_array('f3',[]);return $r;});
t(function(){$v1=false;$r=call_user_func([new C1,'m'],new ArrayObject([1]),$v1);return $r;});
t(function(){$v1=0;$w0=[];$r=(function()use(&$v1,&$w0){$f='C5::m';return $f(new ArrayObject([1]),$v1);})();return $r;});
t(function(){$v0='5';$v1=0;$w0='5';$w1='5';$r=C7::m(...[$v0,$v1],...['a'=>$w0,'b'=>$w1]);return $r;});
t(function(){$w0=[];$w1=[1];$r=(function()use(&$w0,&$w1){$f=[new C1,'m'];return $f(...[],...['a'=>&$w0,'b'=>&$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$v0='5';$v1=false;$r=(new C1)->m(...[$v0,$v1],...[]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0='1.5';$v1=2.5;$w0=2.5;$w1=true;$w2=true;$r=call_user_func('C7::m',$v0,$v1);return $r;});
t(function(){$r=call_user_func('C5::m',7,[1]);return $r;});
t(function(){$v0=[1];$r=call_user_func_array('C7::m',[&$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
