<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

class C0{#[\Deprecated("d0")] static function m(self|float &$a=2.5,int|string $b=4,float|string ...$c){return [$a,$b,$c];}}
class C1{function m(mixed $a,string|float ...$b){return [$a,$b];}}
class C2{public $v;function __construct(int ...$a){$this->v=[$a];}}
class C3{public $v;function __construct(int &$a,?float $b,self|float &...$c){$this->v=[$a,$b,$c];}}
class C4{static function m(float|string &$a){return [$a];}}
class C5{#[\Deprecated("d5")] function m(int|float &$a=1,mixed $b,int $c=3,string|float &...$d){yield [$a,$b,$c,$d];}}
function f6(string|float &$a='d',?int $b,array &...$c){yield [$a,$b,$c];}
class C7{static function m(?string &$a=null,float|string &$b,mixed ...$c){return [$a,$b,$c];}}
t(function(){$r=call_user_func_array('C0::m',['a'=>'x','b'=>1,'a'=>[]]);return $r;});
t(function(){$r=(new C2(...[]))->v;return $r;});
t(function(){$r=(new C2(1))->v;return $r;});
t(function(){$r=(new ReflectionClass('C2'))->newInstanceArgs([])->v;return $r;});
t(function(){$w0=[1];$r=C0::m(z:$w0);return $r;});
t(function(){$r=(new C2(...[]))->v;return $r;});
t(function(){$v0='5';$w0=2.5;$r=(function()use(&$v0,&$w0){$f=[new C1,'m'];return $f(...[$v0,'z'=>$w0]);})();return $r;});
t(function(){$r=array_map('C4::m',[true]);return $r;});
t(function(){$r=(new C2(...[]))->v;return $r;});
t(function(){$v0=[];$r=f6(...[$v0],...[]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=null;$v1=[];$v2=[1];$w1='x';$r=f6($v0,$v1,$v2,a:new ArrayObject([1]),b:$w1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w1];});
t(function(){$w0='5 apples';$r=(function()use(&$w0){$f=[new C1,'m'];return $f();})();return $r;});
t(function(){$v0=false;$r=array_map('C7::m',[$v0]);return $r;});
t(function(){$r=(new C3('x',true,[],b:[]))->v;return $r;});
t(function(){$w0=1;$r=f6(b:$w0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=(function(){$f=[new C1,'m'];return $f(...[]);})();return $r;});
t(function(){$r=(new C3(...['b'=>false,'a'=>'1.5']))->v;return $r;});
t(function(){$r=(new C3(...[new ArrayObject([1])],...[]))->v;return $r;});
t(function(){$r=(function(){$f='C7::m';return $f(null,null);})();return $r;});
t(function(){$r=call_user_func_array([new C1,'m'],[]);return $r;});
t(function(){$v0='1.5';$r=(new ReflectionClass('C3'))->newInstanceArgs([&$v0])->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(new C3(new ArrayObject([1]),7))->v;return $r;});
t(function(){$r=(new C3(...[false,0,'z'=>new ArrayObject([1]),'b'=>'1.5','a'=>1]))->v;return $r;});
t(function(){$r=f6(...)(false);return $r;});
t(function(){$r=call_user_func_array('C0::m',[null,'b'=>null,'a'=>7]);return $r;});
t(function(){$r=(function(){$f=[new C1,'m'];return $f(...[],...[]);})();return $r;});
t(function(){$w0=2.5;$w1='x';$r=(function()use(&$w0,&$w1){$f='f6';return $f();})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$r=(new C3(...[[]]))->v;return $r;});
t(function(){$v0=2.5;$v1='x';$v2=[];$w0=[];$w1='1.5';$r=(new C3($v0,$v1,$v2,a:$w0,b:$w1))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1];});
t(function(){$v0='1.5';$w1='x';$r=call_user_func_array('C0::m',[$v0,'a'=>new ArrayObject([1]),'b'=>$w1]);return $r;});
t(function(){$r=call_user_func_array([new C5,'m'],[[],'c'=>0,'a'=>false]);return $r;});
t(function(){$v0=0;$w0=2.5;$w1=null;$r=(new ReflectionClass('C3'))->newInstanceArgs([&$v0])->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$v0='1.5';$v1=1;$w0=1;$r=call_user_func('f6',$v0,$v1);return $r;});
t(function(){$v0=[];$r=array_map('C4::m',[$v0]);return $r;});
t(function(){$v0='5 apples';$w0='1.5';$r=(function()use(&$v0,&$w0){$f='C4::m';return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=(new C1)->m(...[[1]],...[]);return $r;});
t(function(){$r=(new C2())->v;return $r;});
t(function(){$v0=1;$v1='5';$v2=true;$w0='x';$w1='5';$w2=[];$r=call_user_func('C0::m',$v0,$v1,$v2);return $r;});
t(function(){$w0=7;$w1=false;$r=call_user_func('f6');return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$r=(new C3(...[null,'1.5']))->v;return $r;});
