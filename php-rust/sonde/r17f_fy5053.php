<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

$GLOBALS['f0']=function($a,mixed &$b,array &$c=[9],float ...$d){return [$a,$b,$c,$d];};
$GLOBALS['f1']=function($a='d'){return [$a];};
class C2{static function m(string $a='s',float|string $b=1.5,int|string $c,int $d=3){return [$a,$b,$c,$d];}}
class C3{static function m(array ...$a){return [$a];}}
function f4($a,?float ...$b){yield [$a,$b];}
$GLOBALS['f5']=function(string|float $a,int|float $b){yield [$a,$b];};
class C6{public $v;function __construct(string|float $a='d',mixed $b,$c,Traversable|array $d=[]){$this->v=[$a,$b,$c,$d];}}
$GLOBALS['f7']=function(string $a='s',array $b,string $c,array $d=[9]){return [$a,$b,$c,$d];};
t(function(){$r=(new C6(0,c:null,a:'5',d:new ArrayObject([1]),b:new ArrayObject([1])))->v;return $r;});
t(function(){$r=(new ReflectionClass('C6'))->newInstanceArgs([])->v;return $r;});
t(function(){$v0='5 apples';$v1='x';$r=call_user_func_array('C2::m',[$v0,$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0='5 apples';$r=(function()use(&$v0){$f='f4';return $f(...[&$v0],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0='5';$v1=0;$v2='1.5';$w0=2.5;$w1='5 apples';$w2=null;$r=(function()use(&$v0,&$v1,&$v2,&$w0,&$w1,&$w2){$f='C2::m';return $f(...[$v0,$v1,$v2],...['b'=>$w0,'d'=>$w1,'a'=>$w2]);})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f7'],0,'5',false,7);return $r;});
t(function(){$r=C2::m(...[],...[]);return $r;});
t(function(){$r=call_user_func($GLOBALS['f1']);return $r;});
t(function(){$v0='1.5';$r=(function()use(&$v0){$f=$GLOBALS['f7'];return $f($v0,new ArrayObject([1]),new ArrayObject([1]));})();return $r;});
t(function(){$r=call_user_func_array('C3::m',[]);return $r;});
t(function(){$r=call_user_func($GLOBALS['f7'],new ArrayObject([1]),7,'x',2.5);return $r;});
t(function(){$v0='x';$r=call_user_func_array($GLOBALS['f5'],[$v0,new ArrayObject([1])]);return $r;});
t(function(){$r=call_user_func($GLOBALS['f7']);return $r;});
t(function(){$r=(new C6(...['x',null,false,[1],new ArrayObject([1])],...['a'=>'5','b'=>[1],'c'=>null,'d'=>1,'a'=>new ArrayObject([1])]))->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(...[[1]],...['a'=>'5','a'=>7]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(...[2.5,'a'=>[1]]);})();return $r;});
t(function(){$w0=false;$r=(function()use(&$w0){$f=$GLOBALS['f1'];return $f(...[],...['a'=>&$w0]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f1'],[]);return $r;});
t(function(){$r=call_user_func('f4',0);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f1'],[7,'a'=>'5']);return $r;});
t(function(){$r=(function(){$f='f4';return $f();})();return $r;});
t(function(){$r=call_user_func('C2::m',7,[1],true,'x','x');return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f0'],[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(...[true,[],'5'],...[]);})();return $r;});
t(function(){$r=(new C6(...['5 apples',null,2.5],...[]))->v;return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f0'],['5',1,'5']);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f();})();return $r;});
t(function(){$r=call_user_func_array('C3::m',[]);return $r;});
t(function(){$r=(function(){$f='f4';return $f(...[]);})();return $r;});
t(function(){$r=C3::m();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f0'],[],false);return $r;});
t(function(){$r=(new ReflectionClass('C6'))->newInstanceArgs([[1],true,new ArrayObject([1])])->v;return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f7'],[1,true,'1.5']);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(...[],...['a'=>'x']);})();return $r;});
t(function(){$r=f4();return $r;});
t(function(){$r=array_map('f4',[new ArrayObject([1])]);return $r;});
t(function(){$v0=[1];$r=(function()use(&$v0){$f='f4';return $f(...[&$v0],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func($GLOBALS['f5'],[]);return $r;});
