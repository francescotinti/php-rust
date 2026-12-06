<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

$GLOBALS['f0']=function(float|string ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];};
class C1{#[\Deprecated("d1")] static function m($a,Traversable|array $b,?int $c=null){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
class C2{public $v;function __construct(mixed $a,string|float $b,float|string ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c];}}
class C3{function m(float|string $a,float $b=2.5){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
$GLOBALS['f4']=fn(?int $a,int $b=3,int|string $c=4)=>[$a,$b,$c];
class C5{static function m(int|float $a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}}
class C6{static function m(int|float $a,?float $b=null,Traversable|array $c=[],mixed ...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b,$c,$d];}}
$GLOBALS['f7']=fn(?float $a,$b,float|string $c,...$d)=>[$a,$b,$c,$d];
t(function(){$w0=7;$w1='1.5';$r=C6::m(...['b'=>&$w0,'c'=>&$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$r=array_map('C5::m',[1]);return $r;});
t(function(){$w0='5';$w1=[];$w2='1.5';$r=(function()use(&$w0,&$w1,&$w2){$f=$GLOBALS['f4'];return $f(...[],...['b'=>$w0,'c'=>$w1,'a'=>$w2]);})();return $r;});
t(function(){$r=call_user_func_array('C6::m',['c'=>7,'b'=>false,'a'=>'1.5']);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(...[]);})();return $r;});
t(function(){$w0=0;$w1=7;$r=(function()use(&$w0,&$w1){$f=[new C3,'m'];return $f(...['a'=>$w0,'b'=>$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$r=array_map($GLOBALS['f4'],[new ArrayObject([1])]);return $r;});
t(function(){$v0=[1];$r=(function()use(&$v0){$f='C5::m';return $f(...[$v0]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(...[]);})();return $r;});
t(function(){$r=call_user_func_array([new C3,'m'],[]);return $r;});
t(function(){$v0=0;$r=array_map('C6::m',[$v0]);return $r;});
t(function(){$r=(function(){$f='C6::m';return $f(...['5 apples',0,'c'=>[1]]);})();return $r;});
t(function(){$v0=0;$w0=null;$r=(new C2($v0,a:$w0))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=(new C3)->m(...[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f('x','x');})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(...[],...[]);})();return $r;});
t(function(){$v0=false;$w0='1.5';$w1='5 apples';$r=call_user_func_array($GLOBALS['f4'],[$v0,new ArrayObject([1]),'a'=>$w0,'b'=>$w1]);return $r;});
t(function(){$r=call_user_func_array([new C3,'m'],[]);return $r;});
t(function(){$r=(function(){$f='C5::m';return $f(...['a'=>'5','z'=>null]);})();return $r;});
t(function(){$v0='x';$r=C5::m($v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=null;$r=call_user_func('C1::m',$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=1;$v1='x';$v2=null;$w0=[1];$w1=true;$r=(function()use(&$v0,&$v1,&$v2,&$w0,&$w1){$f='C6::m';return $f(...[$v0,$v1,$v2],...['c'=>$w0,'a'=>$w1]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[[1]]);})();return $r;});
t(function(){$r=C1::m(...[1,'b'=>new ArrayObject([1])]);return $r;});
t(function(){$v0=1;$w0=true;$r=(function()use(&$v0,&$w0){$f=[new C3,'m'];return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$v0='1.5';$w0=true;$w1=true;$w2='5 apples';$r=(function()use(&$v0,&$w0,&$w1,&$w2){$f='C1::m';return $f(...[&$v0],...['c'=>&$w0,'a'=>&$w1,'b'=>&$w2]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2];});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(...[]);})();return $r;});
t(function(){$r=(function(){$f=[new C3,'m'];return $f();})();return $r;});
t(function(){$r=C5::m(a:2.5);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f0']);return $r;});
t(function(){$r=(function(){$f='C5::m';return $f(...['5'],...['a'=>new ArrayObject([1])]);})();return $r;});
t(function(){$v0=null;$v1=[];$w0=true;$w1=null;$r=call_user_func([new C3,'m'],$v0,$v1);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(...[true,'1.5'],...['a'=>'x','b'=>new ArrayObject([1])]);})();return $r;});
t(function(){$r=C5::m(...[null]);return $r;});
t(function(){$w0=false;$w1=[1];$w2='5';$r=call_user_func_array('C6::m',['a'=>$w0,'b'=>$w1,'c'=>$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2];});
t(function(){$r=(new ReflectionClass('C2'))->newInstanceArgs([7])->v;return $r;});
t(function(){$v0='5 apples';$r=(new ReflectionClass('C2'))->newInstanceArgs([$v0])->v;return $r;});
t(function(){$r=(function(){$f='C5::m';return $f(...[],...[]);})();return $r;});
