<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

$GLOBALS['f0']=fn(int|float $a,?int $b,mixed $c=null)=>[$a,$b,$c];
$GLOBALS['f1']=fn(float $a,float|string $b,float|string &$c,?float ...$d)=>[$a,$b,$c,$d];
$GLOBALS['f2']=fn(float $a,$b='d',array $c)=>[$a,$b,$c];
class C3{public $v;function __construct(float ...$a){$this->v=[$a];}}
$GLOBALS['f4']=fn(?float $a=null,?string $b,int|string ...$c)=>[$a,$b,$c];
class C5{static function m(&$a){return [$a];}}
class C6{public $v;function __construct(?string $a=null){$this->v=[$a];}}
$GLOBALS['f7']=fn(bool $a,int|float &$b=1,$c)=>[$a,$b,$c];
t(function(){$r=(new C3(a:new ArrayObject([1])))->v;return $r;});
t(function(){$r=(new ReflectionClass('C6'))->newInstanceArgs([new ArrayObject([1])])->v;return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f1'],[new ArrayObject([1]),false,'b'=>'x','c'=>[]]);return $r;});
t(function(){$v0='x';$v1=1;$v2=true;$w0=[1];$w1='x';$r=(function()use(&$v0,&$v1,&$v2,&$w0,&$w1){$f=$GLOBALS['f2'];return $f($v0,$v1,$v2);})();return $r;});
t(function(){$r=(new C3())->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[0,'1.5'],...['a'=>'5 apples','b'=>'5']);})();return $r;});
t(function(){$r=(new C3())->v;return $r;});
t(function(){$v0=1;$v1=true;$v2=1;$r=call_user_func_array($GLOBALS['f1'],[&$v0,&$v1,&$v2]);return $r;});
t(function(){$r=call_user_func_array('C5::m',[new ArrayObject([1])]);return $r;});
t(function(){$v0=2.5;$r=call_user_func_array($GLOBALS['f2'],[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0='5';$v1='5';$r=(function()use(&$v0,&$v1){$f=$GLOBALS['f7'];return $f(...[&$v0,&$v1,new ArrayObject([1])]);})();return $r;});
t(function(){$v0='5 apples';$v1=null;$w0=true;$r=(function()use(&$v0,&$v1,&$w0){$f=$GLOBALS['f2'];return $f(...[$v0,$v1,'a'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$v0=2.5;$r=array_map('C5::m',[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0='5';$v1=[];$v2=2.5;$w0=[];$w1='5';$r=(function()use(&$v0,&$v1,&$v2,&$w0,&$w1){$f=$GLOBALS['f7'];return $f($v0,$v1,$v2);})();return $r;});
t(function(){$v0=7;$r=(new C6(...[$v0],...[]))->v;return $r;});
t(function(){$v0=[1];$v1=true;$v2=7;$w0=true;$r=(function()use(&$v0,&$v1,&$v2,&$w0){$f='C5::m';return $f($v0,$v1,$v2);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0];});
t(function(){$r=call_user_func_array($GLOBALS['f4'],[true]);return $r;});
t(function(){$r=(new C3(...[]))->v;return $r;});
t(function(){$w0=7;$r=call_user_func($GLOBALS['f4']);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=(new C6(...[],...['a'=>new ArrayObject([1])]))->v;return $r;});
t(function(){$r=(new C3(...[]))->v;return $r;});
t(function(){$v0=1;$w0=[];$w1='1.5';$w2=0;$r=(function()use(&$v0,&$w0,&$w1,&$w2){$f=$GLOBALS['f0'];return $f($v0);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f7'],[[1],[],7,'a'=>false]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(true,new ArrayObject([1]));})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(...[]);})();return $r;});
t(function(){$r=(new C6(...[],...[]))->v;return $r;});
t(function(){$r=(new C3())->v;return $r;});
t(function(){$r=(function(){$f='C5::m';return $f(...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(false,'5 apples');})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f2'],[]);return $r;});
t(function(){$r=C5::m(...[new ArrayObject([1]),'a'=>'5 apples']);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[]);})();return $r;});
t(function(){$v0=null;$v1=[1];$w0='x';$w1='5 apples';$r=call_user_func_array($GLOBALS['f0'],[$v0,$v1,'b'=>$w0,'a'=>$w1]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[true],...['z'=>false]);})();return $r;});
t(function(){$v0='1.5';$r=(function()use(&$v0){$f='C5::m';return $f(...[&$v0]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f7'],[new ArrayObject([1])]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f4'],[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(...['c'=>'1.5']);})();return $r;});
t(function(){$r=C5::m(...[],...[]);return $r;});
t(function(){$r=(function(){$f='C5::m';return $f();})();return $r;});
