<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

function f0(int|float $a=1,int ...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}
class C1{function m(float $a=2.5,$b,float ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
class C2{public $v;function __construct($a,int $b,string|float $c,?float ...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c,$d];}}
class C3{function m(bool &...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}}
class C4{public $v;function __construct(int $a,mixed $b=null,float ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c];}}
$GLOBALS['f5']=fn(string|float $a,&$b='d',string|float $c='d',int|float ...$d)=>[$a,$b,$c,$d];
function f6(float $a,$b,$c,mixed $d=null){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}
class C7{static function m(bool $a,$b,?int $c,array ...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}}
t(function(){$v0='x';$v1='x';$w0=0;$w1=0;$w2='5 apples';$r=f6(...[&$v0,&$v1,'b'=>&$w0,'d'=>&$w1,'a'=>&$w2]);return $r;});
t(function(){$r=(new C4(...[0,2.5],...[]))->v;return $r;});
t(function(){$w0=7;$r=f6(...)();return $r;});
t(function(){$v0=null;$v2='5 apples';$v3=true;$w1=2.5;$w2='1.5';$r=f6(...[&$v0,new ArrayObject([1]),&$v2,&$v3,'d'=>new ArrayObject([1]),'c'=>&$w1,'y'=>&$w2]);return $r;});
t(function(){$r=(new ReflectionClass('C4'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=(function(){$f=[new C3,'m'];return $f(...['z'=>new ArrayObject([1])]);})();return $r;});
t(function(){$r=(new C4(...[1,null,'a'=>'x','b'=>null,'z'=>null]))->v;return $r;});
t(function(){$r=(new C3)->m();return $r;});
t(function(){$r=(new ReflectionClass('C4'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=C7::m(null,a:1);return $r;});
t(function(){$w0=1;$r=(function()use(&$w0){$f=[new C3,'m'];return $f(...['a'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=call_user_func_array([new C3,'m'],[]);return $r;});
t(function(){$r=f0(...[],...[]);return $r;});
t(function(){$r=call_user_func_array('f0',[]);return $r;});
t(function(){$v0='1.5';$r=(new C4($v0))->v;return $r;});
t(function(){$r=f0();return $r;});
t(function(){$r=(new C2())->v;return $r;});
t(function(){$r=(function(){$f='f0';return $f(...[[]],...[]);})();return $r;});
t(function(){$v0=false;$r=f0(...[$v0],...[]);return $r;});
t(function(){$r=(function(){$f=[new C1,'m'];return $f(1,'1.5');})();return $r;});
t(function(){$r=call_user_func_array([new C1,'m'],['y'=>'x']);return $r;});
t(function(){$v0='1.5';$r=(function()use(&$v0){$f='f0';return $f(...[$v0]);})();return $r;});
t(function(){$r=array_map([new C1,'m'],[7]);return $r;});
t(function(){$w0=true;$w1=false;$r=(new ReflectionClass('C2'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=(new C2(...['x',1]))->v;return $r;});
t(function(){$v0=7;$v1='5 apples';$v2=null;$v3=[1];$r=C7::m($v0,$v1,$v2,$v3);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3];});
t(function(){$v0=[1];$w0='x';$w1='5 apples';$w2=true;$r=call_user_func('f6',$v0);return $r;});
t(function(){$r=(new C4(7,[1],a:true,b:true))->v;return $r;});
t(function(){$v0='x';$v1=1;$v2='5';$v3='5';$w0=true;$w1=1;$w2='5 apples';$w3=[1];$w4='5';$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$w0,&$w1,&$w2,&$w3,&$w4){$f='f6';return $f($v0,$v1,$v2,$v3);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$w0,$w1,$w2,$w3,$w4];});
t(function(){$v0='1.5';$r=f6(...[$v0]);return $r;});
t(function(){$v0=false;$r=call_user_func_array('f0',[$v0]);return $r;});
t(function(){$v0=[1];$v1=true;$w0=[];$w1='5';$r=(new ReflectionClass('C2'))->newInstanceArgs([$v0,$v1])->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$v0=7;$v1='5 apples';$v2=1;$r=C7::m(...[$v0,$v1,$v2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=(new C4(...[]))->v;return $r;});
t(function(){$r=(new C2('5 apples','1.5','5 apples',true,new ArrayObject([1]),a:null,b:'1.5',y:true,c:[1],z:new ArrayObject([1])))->v;return $r;});
t(function(){$r=(new ReflectionClass('C4'))->newInstanceArgs([])->v;return $r;});
t(function(){$v0=[];$w0='5 apples';$w1=0;$r=f0(...[&$v0,'z'=>&$w0,'a'=>&$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$r=(function(){$f='C7::m';return $f(...[],...['c'=>[],'b'=>2.5]);})();return $r;});
t(function(){$r=call_user_func([new C1,'m']);return $r;});
t(function(){$r=(new C2('x',false))->v;return $r;});
