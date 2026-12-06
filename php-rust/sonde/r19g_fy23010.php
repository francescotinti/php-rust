<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

class C0{public $v;function __construct(?float ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a];}}
function f1($a,float|string &$b,?float $c,string|float ...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$b='M';return [$a,$b,$c,$d];}
class C2{static function m(float|string $a,?string $b,string ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
$GLOBALS['f3']=function(string|float $a='d',Traversable|array ...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];};
class C4{function m(string|float $a='d',int|string $b,float ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
#[\Deprecated("d5")] function f5(array ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}
class C6{function m(?string ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}}
class C7{public $v;function __construct(float ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a];}}
t(function(){$r=(function(){$f='f5';return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f=[new C4,'m'];return $f(...['a'=>1,'b'=>false,'z'=>[1]]);})();return $r;});
t(function(){$v0=[1];$r=call_user_func_array('f1',[$v0]);return $r;});
t(function(){$v0=0;$w0='5';$r=call_user_func('C2::m',$v0,new ArrayObject([1]));return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=f1(...['1.5','1.5','c'=>'x']);return $r;});
t(function(){$r=(new C4)->m(...[new ArrayObject([1])]);return $r;});
t(function(){$r=call_user_func([new C4,'m'],7);return $r;});
t(function(){$r=call_user_func_array('f5',[]);return $r;});
t(function(){$w0=false;$r=(new C6)->m(z:$w0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=call_user_func([new C6,'m']);return $r;});
t(function(){$w0='5';$r=(function()use(&$w0){$f=[new C6,'m'];return $f(...['z'=>$w0]);})();return $r;});
t(function(){$r=f1('1.5',0,7,a:'1.5',b:[1],c:[1],z:true);return $r;});
t(function(){$r=(new C0(...[]))->v;return $r;});
t(function(){$r=(new C4)->m('5','x');return $r;});
t(function(){$v0='x';$w0=[];$w1='1.5';$w2=false;$r=call_user_func('C2::m',$v0,new ArrayObject([1]));return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2];});
t(function(){$r=f1(...[]);return $r;});
t(function(){$r=(new C7(...[],...[]))->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...[0,'1.5',new ArrayObject([1])],...[]);})();return $r;});
t(function(){$r=(new C7())->v;return $r;});
t(function(){$r=(function(){$f='f1';return $f(7);})();return $r;});
t(function(){$r=f5();return $r;});
t(function(){$w0=7;$w1=true;$w2=false;$r=f1(b:$w0,c:$w1,a:$w2);return $r;});
t(function(){$r=(function(){$f='f5';return $f(...[]);})();return $r;});
t(function(){$r=array_map('f1',[null]);return $r;});
t(function(){$r=f5(a:2.5);return $r;});
t(function(){$v0='5 apples';$w0=1;$r=(new C0(...[&$v0],...['z'=>&$w0]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=(function(){$f='f1';return $f(...[0,new ArrayObject([1]),'x']);})();return $r;});
t(function(){$r=f5(...)();return $r;});
t(function(){$r=f5(...[],...[]);return $r;});
t(function(){$r=(new ReflectionClass('C0'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=(new C6)->m(...[],...[]);return $r;});
t(function(){$v0=0;$v1=[1];$w0='x';$r=call_user_func('C2::m',$v0,$v1);return $r;});
t(function(){$r=(new C0(...[]))->v;return $r;});
t(function(){$r=f1(...[[1],'c'=>1]);return $r;});
t(function(){$r=(function(){$f='f5';return $f(...[]);})();return $r;});
t(function(){$r=call_user_func_array('f5',[]);return $r;});
t(function(){$r=call_user_func('f1',[1],'5 apples');return $r;});
t(function(){$r=(function(){$f='C2::m';return $f('5 apples','5 apples');})();return $r;});
t(function(){$r=f5();return $r;});
t(function(){$r=(new C0(z:[1]))->v;return $r;});
