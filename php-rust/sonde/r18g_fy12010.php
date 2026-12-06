<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

class C0{function __invoke(int &$a,?float $b,int|float &...$c){return [$a,$b,$c];}}
class C1{static function m(float|string $a,float &$b=2.5,float|string $c=1.5,mixed &...$d){return [$a,$b,$c,$d];}}
class C2{public $v;function __construct($a,mixed &...$b){$this->v=[$a,$b];}}
$GLOBALS['f3']=function(float|string $a,int &$b,?int ...$c){$b='M';return [$a,$b,$c];};
class C4{public $v;function __construct(string $a='s',float $b,int|float &$c){$this->v=[$a,$b,$c];}}
function f5(?int ...$a){return [$a];}
class C6{public $v;function __construct(&...$a){$this->v=[$a];}}
class C7{static function m(&$a,array $b){$a='M';return [$a,$b];}}
t(function(){$v0=1;$r=(new C4(...[&$v0],...[]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f='C7::m';return $f();})();return $r;});
t(function(){$r=(function(){$f='f5';return $f(...[],...[]);})();return $r;});
t(function(){$r=(new C6())->v;return $r;});
t(function(){$r=C7::m([],2.5);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(true);})();return $r;});
t(function(){$v0=2.5;$r=(new C6(...[$v0]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(new ReflectionClass('C4'))->newInstanceArgs(['5','1.5'])->v;return $r;});
t(function(){$w0=false;$w1=true;$r=(function()use(&$w0,&$w1){$f=$GLOBALS['f3'];return $f();})();return $r;});
t(function(){$r=(new C4())->v;return $r;});
t(function(){$v0=2.5;$v1=[1];$v2='x';$r=(new C4(...[$v0,$v1,$v2]))->v;return $r;});
t(function(){$r=(function(){$f='C1::m';return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f='f5';return $f();})();return $r;});
t(function(){$v0='5 apples';$w0=true;$r=array_map('C1::m',[$v0]);return $r;});
t(function(){$r=(new C6(...[],...[]))->v;return $r;});
t(function(){$r=call_user_func_array(new C0,[]);return $r;});
t(function(){$r=(new ReflectionClass('C4'))->newInstanceArgs([])->v;return $r;});
t(function(){$w0=1;$w1=true;$w2='5 apples';$r=(new C4(...['b'=>&$w0,'a'=>&$w1,'c'=>&$w2]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2];});
t(function(){$r=(new C6(...[]))->v;return $r;});
t(function(){$r=(new C6(...[]))->v;return $r;});
t(function(){$r=(new C6())->v;return $r;});
t(function(){$r=(new C2(...[7],...['a'=>true]))->v;return $r;});
t(function(){$v0=null;$w0=true;$r=(new C2(...[$v0,'a'=>$w0]))->v;return $r;});
t(function(){$v0=2.5;$r=(new ReflectionClass('C4'))->newInstanceArgs([&$v0])->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func_array($GLOBALS['f3'],[]);return $r;});
t(function(){$r=(new C6(...[],...[]))->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(2.5,[]);})();return $r;});
t(function(){$v0='5 apples';$v1=0;$r=(function()use(&$v0,&$v1){$f='C1::m';return $f(...[$v0,$v1],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0=null;$v1=0;$w1=[1];$w2=7;$r=call_user_func_array(new C0,[$v0,$v1,'a'=>new ArrayObject([1]),'b'=>$w1,'a'=>$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w1,$w2];});
t(function(){$r=(new C2(...['x'],...['a'=>1]))->v;return $r;});
t(function(){$v0='5 apples';$r=(function()use(&$v0){$f=new C0;return $f($v0);})();return $r;});
t(function(){$r=(new C4(...[null,[],'c'=>false,'b'=>1]))->v;return $r;});
t(function(){$v0='5 apples';$r=C1::m(...[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=false;$r=(function()use(&$v0){$f='C1::m';return $f(...[$v0]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...[],...['b'=>[]]);})();return $r;});
t(function(){$r=C7::m(...[]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f3'],[]);return $r;});
t(function(){$r=(function(){$f='f5';return $f();})();return $r;});
t(function(){$v0=false;$w0=2.5;$r=(function()use(&$v0,&$w0){$f=new C0;return $f($v0,new ArrayObject([1]));})();return $r;});
t(function(){$r=f5(...)();return $r;});
