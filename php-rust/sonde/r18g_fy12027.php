<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

class C0{static function m(?int &$a,int|string $b,?string $c){return [$a,$b,$c];}}
class C1{static function m(&$a,array &$b=[9]){$a='M';$b='M';return [$a,$b];}}
function f2(...$a){return [$a];}
class C3{function __invoke(mixed $a=null,int ...$b){yield [$a,$b];}}
function f4(string|float &...$a){return [$a];}
$GLOBALS['f5']=function(int|string &$a=4,?float $b=null,&$c,?float &...$d){return [$a,$b,$c,$d];};
class C6{public $v;function __construct(int|float $a,$b='d',?int ...$c){$this->v=[$a,$b,$c];}}
class C7{public $v;function __construct(int|float &$a){$this->v=[$a];}}
t(function(){$r=(function(){$f='f2';return $f();})();return $r;});
t(function(){$v0='1.5';$r=f4(...[$v0],...[]);return $r;});
t(function(){$v0=0;$r=array_map('C1::m',[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0='5 apples';$w0=[1];$r=call_user_func_array('C1::m',[&$v0,new ArrayObject([1]),'a'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=call_user_func('f2');return $r;});
t(function(){$r=(new C7(...[true]))->v;return $r;});
t(function(){$w0=[1];$r=(function()use(&$w0){$f='C1::m';return $f(new ArrayObject([1]));})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=(function(){$f='f4';return $f(...[],...[]);})();return $r;});
t(function(){$r=C0::m(...['x',1],...[]);return $r;});
t(function(){$r=(new C6(...['b'=>'5 apples']))->v;return $r;});
t(function(){$w0='5 apples';$w1=0;$w2=false;$r=call_user_func($GLOBALS['f5']);return $r;});
t(function(){$r=(function(){$f='f4';return $f(...[]);})();return $r;});
t(function(){$r=(new ReflectionClass('C6'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=(new C7())->v;return $r;});
t(function(){$v1='1.5';$r=(new C7(new ArrayObject([1]),$v1))->v;return $r;});
t(function(){$v0=1;$w0=[1];$w1=null;$r=(new C6($v0,new ArrayObject([1]),a:$w0,z:$w1))->v;return $r;});
t(function(){$r=(function(){$f='f2';return $f(...[],...[]);})();return $r;});
t(function(){$r=(new ReflectionClass('C7'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=f2(...)();return $r;});
t(function(){$r=C0::m(...['5 apples']);return $r;});
t(function(){$r=f2(z:'5');return $r;});
t(function(){$r=(function(){$f='C0::m';return $f();})();return $r;});
t(function(){$r=(new ReflectionClass('C6'))->newInstanceArgs([[]])->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f();})();return $r;});
t(function(){$r=(new C6('1.5',1,b:'5 apples',a:new ArrayObject([1])))->v;return $r;});
t(function(){$r=f2(...[]);return $r;});
t(function(){$r=C1::m(...[false,true],...['a'=>'1.5']);return $r;});
t(function(){$r=(function(){$f='C1::m';return $f();})();return $r;});
t(function(){$v0='5';$v1=true;$v2='5 apples';$w0=[];$w1=null;$r=call_user_func_array('C0::m',[&$v0,&$v1,&$v2,'c'=>&$w0,'a'=>&$w1]);return $r;});
t(function(){$r=(new ReflectionClass('C6'))->newInstanceArgs([])->v;return $r;});
t(function(){$v0=1;$r=(function()use(&$v0){$f='C1::m';return $f($v0);})();return $r;});
t(function(){$v0=1;$v1=[];$v2=[];$w0=2.5;$r=(function()use(&$v0,&$v1,&$v2,&$w0){$f=$GLOBALS['f5'];return $f(...[&$v0,&$v1,&$v2],...['z'=>&$w0]);})();return $r;});
t(function(){$r=call_user_func('C0::m',null,null,1);return $r;});
t(function(){$w0='5 apples';$r=call_user_func_array(new C3,['z'=>$w0]);return $r;});
t(function(){$v0=[1];$w0='5';$r=(new C7(...[$v0],...['a'=>$w0]))->v;return $r;});
t(function(){$r=(new C6(...[[1],'b'=>'5']))->v;return $r;});
t(function(){$r=f4();return $r;});
t(function(){$r=call_user_func('C1::m',true,new ArrayObject([1]));return $r;});
t(function(){$r=call_user_func_array('f2',[]);return $r;});
t(function(){$r=(new ReflectionClass('C6'))->newInstanceArgs([[1],null])->v;return $r;});
