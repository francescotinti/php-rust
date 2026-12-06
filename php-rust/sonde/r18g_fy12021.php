<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

class C0{function m($a='d',mixed $b,float|string ...$c){return [$a,$b,$c];}}
$GLOBALS['f1']=fn($a,Traversable|array $b,int $c=3,$d)=>[$a,$b,$c,$d];
class C2{static function m($a='d',int|string $b,float &$c,string ...$d){return [$a,$b,$c,$d];}}
function f3(?int &$a=null,int|string $b){return [$a,$b];}
class C4{function m(string|float $a){return [$a];}}
$GLOBALS['f5']=fn(int &$a=3,int &...$b)=>[$a,$b];
class C6{public $v;function __construct(float|string $a=1.5,?float &$b,int $c,&...$d){$this->v=[$a,$b,$c,$d];}}
function f7(Traversable|array &$a=[],&$b='d',Traversable|array &...$c){yield [$a,$b,$c];}
t(function(){$r=(function(){$f='f7';return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f='C2::m';return $f(null);})();return $r;});
t(function(){$v0=0;$w0='5 apples';$r=(function()use(&$v0,&$w0){$f=[new C0,'m'];return $f(...[&$v0],...['b'=>&$w0]);})();return $r;});
t(function(){$r=call_user_func_array('f7',['b'=>'x','a'=>'1.5']);return $r;});
t(function(){$r=f3();return $r;});
t(function(){$r=call_user_func_array('f3',['x']);return $r;});
t(function(){$r=call_user_func_array('C2::m',[]);return $r;});
t(function(){$r=C2::m(...['5','b'=>7]);return $r;});
t(function(){$v0=false;$v1=1;$r=call_user_func_array('f3',[$v0,$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0=1;$v1='5';$v2='x';$w0=false;$w1=null;$r=(new ReflectionClass('C6'))->newInstanceArgs([&$v0,&$v1,&$v2])->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1];});
t(function(){$v0='x';$w0=[];$r=array_map([new C0,'m'],[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$v0=false;$v1='1.5';$v2='1.5';$v3='1.5';$v4=false;$v5='5';$r=call_user_func_array($GLOBALS['f1'],[$v0,$v1,$v2,$v3,$v4,$v5]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$v4,$v5];});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f();})();return $r;});
t(function(){$r=call_user_func_array('f3',[]);return $r;});
t(function(){$r=(new C6('1.5'))->v;return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f5'],[]);return $r;});
t(function(){$r=array_map([new C0,'m'],[0]);return $r;});
t(function(){$r=(new C4)->m(...[]);return $r;});
t(function(){$r=(new ReflectionClass('C6'))->newInstanceArgs([1,7,0])->v;return $r;});
t(function(){$w0='1.5';$r=call_user_func([new C4,'m']);return $r;});
t(function(){$r=call_user_func_array([new C0,'m'],[]);return $r;});
t(function(){$r=(new ReflectionClass('C6'))->newInstanceArgs([])->v;return $r;});
t(function(){$v0=[1];$r=(function()use(&$v0){$f='C2::m';return $f(...[$v0]);})();return $r;});
t(function(){$r=(new C0)->m(...[],...['a'=>2.5,'b'=>'x']);return $r;});
t(function(){$r=f3(...['1.5','5 apples','5']);return $r;});
t(function(){$v0='5';$r=(new ReflectionClass('C6'))->newInstanceArgs([$v0])->v;return $r;});
t(function(){$r=call_user_func($GLOBALS['f1']);return $r;});
t(function(){$r=(new C6(...['a'=>'5 apples']))->v;return $r;});
t(function(){$r=(function(){$f='f3';return $f();})();return $r;});
t(function(){$v0=null;$v1=1;$r=f3($v0,$v1);return $r;});
t(function(){$r=(new C4)->m(...[],...[]);return $r;});
t(function(){$r=(new C6(...['a'=>new ArrayObject([1]),'c'=>1]))->v;return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f5'],[]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f1'],[[1],[],1,1,'x',[1]]);return $r;});
t(function(){$v0=0;$v2=true;$w0=1;$w1='5 apples';$r=call_user_func_array($GLOBALS['f1'],[$v0,new ArrayObject([1]),$v2,'c'=>$w0,'d'=>$w1]);return $r;});
t(function(){$v0=[1];$r=call_user_func_array($GLOBALS['f1'],[&$v0,new ArrayObject([1])]);return $r;});
t(function(){$v2='5';$w0='1.5';$w1=1;$w2=2.5;$w3=7;$r=call_user_func($GLOBALS['f1'],new ArrayObject([1]),new ArrayObject([1]),$v2);return $r;});
t(function(){$v0=7;$v1=2.5;$w0=2.5;$w1=1;$r=(function()use(&$v0,&$v1,&$w0,&$w1){$f=$GLOBALS['f1'];return $f($v0,$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$r=(new C4)->m(...[]);return $r;});
t(function(){$r=f7(...)('5 apples',[1]);return $r;});
