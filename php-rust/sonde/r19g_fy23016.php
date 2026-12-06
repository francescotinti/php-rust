<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

function f0(Traversable|array $a,float ...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}
$GLOBALS['f1']=function(?string $a=null,int|string $b=4,float|string $c,?string $d=null){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];};
class C2{function __invoke($a,float $b=2.5,$c,self|float ...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}}
class C3{function m(int $a,string ...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
class C4{public $v;function __construct(int|string $a,bool $b=false,mixed ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c];}}
function f5(...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}
class C6{function __invoke(int $a,string|float $b='d'){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
class C7{function m(?float ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}}
t(function(){$r=call_user_func_array(new C2,[new ArrayObject([1]),false,0,'b'=>'5','a'=>'5']);return $r;});
t(function(){$r=(new C3)->m(...['x']);return $r;});
t(function(){$r=f5(...[]);return $r;});
t(function(){$r=(function(){$f='f0';return $f(...['a'=>2.5]);})();return $r;});
t(function(){$r=(new C4(...[],...['y'=>2.5,'a'=>new ArrayObject([1]),'z'=>2.5,'b'=>'x']))->v;return $r;});
t(function(){$r=(function(){$f=new C2;return $f('1.5','5');})();return $r;});
t(function(){$r=(function(){$f=[new C7,'m'];return $f();})();return $r;});
t(function(){$w0=[1];$w1=1;$r=(new C4(...[],...['a'=>&$w0,'b'=>&$w1]))->v;return $r;});
t(function(){$r=call_user_func_array(new C2,[true,'1.5','c'=>[1]]);return $r;});
t(function(){$r=(function(){$f=new C2;return $f(7,false,[1],2.5,2.5);})();return $r;});
t(function(){$r=array_map(new C6,[7]);return $r;});
t(function(){$r=call_user_func_array(new C2,[7,new ArrayObject([1])]);return $r;});
t(function(){$r=call_user_func($GLOBALS['f1'],1);return $r;});
t(function(){$r=(function(){$f='f5';return $f(...[]);})();return $r;});
t(function(){$r=(function(){$f=[new C3,'m'];return $f(new ArrayObject([1]));})();return $r;});
t(function(){$r=f5(...['y'=>null]);return $r;});
t(function(){$r=(new C7)->m(...[],...[]);return $r;});
t(function(){$r=(function(){$f='f0';return $f([1]);})();return $r;});
t(function(){$r=call_user_func_array(new C2,['1.5',new ArrayObject([1]),'x','5']);return $r;});
t(function(){$r=(function(){$f='f5';return $f(...[],...[]);})();return $r;});
t(function(){$v0=7;$v1='1.5';$v2='5';$v3=7;$w0='1.5';$r=call_user_func_array(new C2,[&$v0,&$v1,&$v2,&$v3,'a'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$w0];});
t(function(){$r=f5();return $r;});
t(function(){$r=(function(){$f=new C2;return $f(...[[]]);})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f1'],'x','1.5','1.5');return $r;});
t(function(){$w0=7;$r=f5(a:$w0);return $r;});
t(function(){$v0=2.5;$v1=7;$v2=[];$v3=true;$r=call_user_func_array(new C6,[$v0,$v1,$v2,$v3]);return $r;});
t(function(){$v1='1.5';$w0=1;$w1='5 apples';$r=call_user_func(new C6,new ArrayObject([1]),$v1);return $r;});
t(function(){$r=(function(){$f=[new C7,'m'];return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func(new C2);return $r;});
t(function(){$r=call_user_func(new C2,'1.5',false,new ArrayObject([1]));return $r;});
t(function(){$r=(new C4(...[],...['z'=>false,'b'=>true,'a'=>7]))->v;return $r;});
t(function(){$v0=1;$v1='x';$w0=[1];$w1=0;$r=(new ReflectionClass('C4'))->newInstanceArgs([&$v0,&$v1])->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$r=(function(){$f=new C2;return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func_array(new C2,['5 apples','5',null,'c'=>'x','b'=>true,'z'=>false,'a'=>'1.5']);return $r;});
t(function(){$r=(new C7)->m(...[]);return $r;});
t(function(){$r=call_user_func_array([new C7,'m'],[7,false]);return $r;});
t(function(){$r=(new C4('x'))->v;return $r;});
t(function(){$r=(function(){$f='f5';return $f(...[],...[]);})();return $r;});
t(function(){$v0=[1];$v1='5';$v2='5 apples';$r=(function()use(&$v0,&$v1,&$v2){$f=new C2;return $f(...[$v0,$v1,$v2]);})();return $r;});
t(function(){$v0=0;$v1=7;$v2=2.5;$r=(new ReflectionClass('C4'))->newInstanceArgs([$v0,$v1,$v2])->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
