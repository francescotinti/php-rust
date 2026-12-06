<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

$GLOBALS['f0']=fn(&$a,array $b,float|string $c)=>[$a,$b,$c];
class C1{public $v;function __construct(...$a){$this->v=[$a];}}
class C2{function m(bool $a,Traversable|array ...$b){return [$a,$b];}}
class C3{public $v;function __construct(int|string $a,?int &$b,?string &$c,?float $d){$this->v=[$a,$b,$c,$d];}}
class C4{#[\Deprecated("d4")] function m(int|float &...$a){return [$a];}}
$GLOBALS['f5']=fn($a='d',mixed $b=null,string $c='s')=>[$a,$b,$c];
$GLOBALS['f6']=fn($a='d')=>[$a];
class C7{static function m(?int $a=null,?int &$b,...$c){return [$a,$b,$c];}}
t(function(){$r=(function(){$f='C7::m';return $f(...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(...[]);})();return $r;});
t(function(){$v0=null;$v1=7;$w0='x';$r=(function()use(&$v0,&$v1,&$w0){$f=$GLOBALS['f5'];return $f(...[$v0,$v1,'b'=>$w0]);})();return $r;});
t(function(){$v0='1.5';$v1='x';$r=(new C1(...[&$v0,&$v1],...[]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(function(){$f=[new C2,'m'];return $f(...[]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f6'],[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(...[null,new ArrayObject([1]),'5 apples'],...[]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f6'],[]);return $r;});
t(function(){$r=(new C4)->m(...[]);return $r;});
t(function(){$r=(new C3(b:2.5,a:'5',d:false))->v;return $r;});
t(function(){$r=(new ReflectionClass('C3'))->newInstanceArgs([[1],true,[1]])->v;return $r;});
t(function(){$r=call_user_func($GLOBALS['f5'],null,'5',7);return $r;});
t(function(){$w0='x';$w1=2.5;$r=call_user_func('C7::m');return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$v0=[];$v1=true;$v2='5';$v3='1.5';$w0=2.5;$w1=[];$w2=1;$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$w0,&$w1,&$w2){$f=$GLOBALS['f0'];return $f(...[&$v0,&$v1,&$v2,&$v3,'c'=>&$w0,'b'=>&$w1,'a'=>&$w2]);})();return $r;});
t(function(){$v0=0;$v1=1;$r=C7::m(...[$v0,$v1],...[]);return $r;});
t(function(){$r=(function(){$f='C7::m';return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f=[new C4,'m'];return $f(...[]);})();return $r;});
t(function(){$r=(function(){$f='C7::m';return $f(false,new ArrayObject([1]));})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(...[]);})();return $r;});
t(function(){$r=call_user_func('C7::m');return $r;});
t(function(){$w0=0;$w1=2.5;$r=(function()use(&$w0,&$w1){$f=[new C2,'m'];return $f(...['z'=>$w0,'a'=>$w1]);})();return $r;});
t(function(){$r=call_user_func_array('C7::m',[null]);return $r;});
t(function(){$r=(new C2)->m(...[],...[]);return $r;});
t(function(){$v0=2.5;$r=(function()use(&$v0){$f=$GLOBALS['f6'];return $f(...[$v0]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(...[7,'b'=>false]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f0'],[]);return $r;});
t(function(){$v0=0;$r=call_user_func_array('C7::m',[&$v0]);return $r;});
t(function(){$r=(function(){$f='C7::m';return $f('1.5',null);})();return $r;});
t(function(){$r=array_map($GLOBALS['f6'],[false]);return $r;});
t(function(){$r=(new C4)->m();return $r;});
t(function(){$r=call_user_func_array([new C4,'m'],[]);return $r;});
t(function(){$r=(new ReflectionClass('C1'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(null,null);})();return $r;});
t(function(){$v0=0;$w0='1.5';$w1=2.5;$w2='1.5';$w3=[1];$r=(new C3(...[$v0,'b'=>$w0,'d'=>$w1,'c'=>$w2,'a'=>$w3]))->v;return $r;});
t(function(){$r=call_user_func_array('C7::m',['5']);return $r;});
t(function(){$r=(new C1())->v;return $r;});
t(function(){$r=(function(){$f=[new C2,'m'];return $f(...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(...['5 apples'],...['a'=>false]);})();return $r;});
t(function(){$v0=[1];$w0=true;$r=(function()use(&$v0,&$w0){$f=$GLOBALS['f6'];return $f(...[$v0,'a'=>$w0]);})();return $r;});
t(function(){$r=(new C2)->m(...[]);return $r;});
