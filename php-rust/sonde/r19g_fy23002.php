<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

class C0{function m($a,bool $b,mixed $c=null,?string $d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}}
class C1{function m(Traversable|array $a,string $b,Traversable|array $c,$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}}
class C2{public $v;function __construct(float $a=2.5,string|float ...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b];}}
function f3(float|string $a,$b='d',float $c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b,$c];}
class C4{static function m(float ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}}
function f5(...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}
class C6{#[\Deprecated("d6")] function m(self|float $a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}}
class C7{public $v;function __construct(mixed $a,mixed $b,string ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c];}}
t(function(){$v0=false;$v1=0;$r=(new ReflectionClass('C2'))->newInstanceArgs([&$v0,&$v1])->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(new C0)->m(...[true,'1.5',new ArrayObject([1])],...['b'=>false]);return $r;});
t(function(){$r=call_user_func_array([new C6,'m'],['5']);return $r;});
t(function(){$w0=false;$w1='x';$r=(new C2(y:$w0,a:$w1))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$r=(function(){$f='f5';return $f(...[],...[]);})();return $r;});
t(function(){$w0=false;$r=f5(...)();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=(function(){$f='f5';return $f(...[0]);})();return $r;});
t(function(){$v0='1.5';$v2=0;$w0=7;$w1='x';$w2='1.5';$w3=[];$w4=[1];$r=(function()use(&$v0,&$v2,&$w0,&$w1,&$w2,&$w3,&$w4){$f=[new C0,'m'];return $f(...[$v0,new ArrayObject([1]),$v2,new ArrayObject([1])],...['c'=>$w0,'d'=>$w1,'b'=>$w2,'a'=>$w3,'z'=>$w4]);})();return $r;});
t(function(){$r=(function(){$f=[new C1,'m'];return $f(...[7,'b'=>[1],'c'=>1,'d'=>null]);})();return $r;});
t(function(){$v0=[1];$r=(new C2(...[&$v0],...[]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$w0='5 apples';$w1=[1];$r=(new ReflectionClass('C2'))->newInstanceArgs([])->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$r=(new C7(...[true],...[]))->v;return $r;});
t(function(){$v0='x';$v1='5';$r=call_user_func_array([new C1,'m'],[$v0,$v1]);return $r;});
t(function(){$v0=false;$v2=null;$r=(new C7(...[&$v0,new ArrayObject([1]),&$v2]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v2];});
t(function(){$r=f3();return $r;});
t(function(){$r=(function(){$f=[new C6,'m'];return $f(...[],...[]);})();return $r;});
t(function(){$r=(new C1)->m(...[0],...[]);return $r;});
t(function(){$w0='5 apples';$r=(function()use(&$w0){$f='f5';return $f(...[],...['z'=>&$w0]);})();return $r;});
t(function(){$r=call_user_func('f5');return $r;});
t(function(){$r=(new C2(...[],...[]))->v;return $r;});
t(function(){$v0='5';$v1=[];$v2=false;$v3='1.5';$v4='5 apples';$w0=false;$w1=true;$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$v4,&$w0,&$w1){$f=[new C0,'m'];return $f($v0,$v1,$v2,$v3,$v4);})();return $r;});
t(function(){$v0=7;$v1=1;$v2=7;$r=(function()use(&$v0,&$v1,&$v2){$f=[new C6,'m'];return $f(...[&$v0,&$v1,&$v2]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$w0=null;$w1=0;$r=call_user_func_array('f5',['z'=>$w0,'y'=>$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$v0=0;$v1='1.5';$w0=1;$r=f3(...)($v0,$v1);return $r;});
t(function(){$r=(function(){$f=[new C0,'m'];return $f(...[[]],...[]);})();return $r;});
t(function(){$v0=1;$r=(function()use(&$v0){$f='C4::m';return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(new C1)->m(...[],...[]);return $r;});
t(function(){$v0='1.5';$r=array_map([new C6,'m'],[$v0]);return $r;});
t(function(){$r=call_user_func('f3',0,[],7);return $r;});
t(function(){$r=(new C0)->m(7,true,1);return $r;});
t(function(){$r=(function(){$f=[new C6,'m'];return $f(...[],...['y'=>'5 apples','z'=>7,'a'=>7]);})();return $r;});
t(function(){$w0='x';$r=f5(z:$w0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=f3(false,0,7,false,a:1,b:[1]);return $r;});
t(function(){$v0=7;$r=(new C6)->m(...[$v0],...[]);return $r;});
t(function(){$v0=2.5;$v1=[1];$w1=2.5;$r=call_user_func_array([new C1,'m'],[&$v0,&$v1,'b'=>new ArrayObject([1]),'c'=>&$w1,'a'=>new ArrayObject([1])]);return $r;});
t(function(){$v0='5';$w0='5 apples';$w2='5 apples';$w4=0;$w5=7;$r=(new C1)->m($v0,a:$w0,c:new ArrayObject([1]),z:$w2,a:new ArrayObject([1]),d:$w4,y:$w5);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w2,$w4,$w5];});
t(function(){$r=(function(){$f='f5';return $f(...[]);})();return $r;});
t(function(){$w0='5';$w1='1.5';$r=call_user_func_array('f3',['b'=>&$w0,'a'=>&$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$r=(new C2(false))->v;return $r;});
t(function(){$r=call_user_func_array('f5',[]);return $r;});
