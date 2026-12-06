<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

class C0{static function m(int|string ...$a){$a=['s'=>1];$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);throw new Exception('b');return [$a];}}
$GLOBALS['f1']=function(int|float $a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];};
$GLOBALS['f2']=fn(string|float $a,int|float $b,...$c)=>[$a,$b,$c];
function f3($a,?int &$b=null){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$b='M';return [$a,$b];}
$GLOBALS['f4']=fn(?string $a)=>[$a];
class C5{static function m(int ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}}
class C6{function m(float|string $a,mixed $b=null,...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
class C7{public $v;function __construct(string $a,?int $b,int|float ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c];}}
t(function(){$r=call_user_func_array($GLOBALS['f2'],['a'=>[],'a'=>0]);return $r;});
t(function(){$r=(function(){$f='f3';return $f(...[[1],'x',true,'b'=>true]);})();return $r;});
t(function(){$v0=[1];$v1='1.5';$w0=7;$w1=false;$w2=false;$r=f3(...[$v0,$v1,'z'=>$w0,'a'=>$w1,'b'=>$w2]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f4'],[]);return $r;});
t(function(){$r=(function(){$f='C0::m';return $f();})();return $r;});
t(function(){$v0='1.5';$r=(new ReflectionClass('C7'))->newInstanceArgs([$v0])->v;return $r;});
t(function(){$v0=[1];$v1=[1];$r=(new ReflectionClass('C7'))->newInstanceArgs([&$v0,&$v1])->v;return $r;});
t(function(){$r=(function(){$f=[new C6,'m'];return $f();})();return $r;});
t(function(){$r=(new C6)->m(...['x']);return $r;});
t(function(){$r=C5::m();return $r;});
t(function(){$r=(new C6)->m(...[1,'5','b'=>[],'a'=>true,'z'=>1]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f();})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f4'],[]);return $r;});
t(function(){$r=(function(){$f=[new C6,'m'];return $f();})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f2'],[]);return $r;});
t(function(){$r=f3(...)();return $r;});
t(function(){$v0=2.5;$v2=null;$w0=[];$w1=2.5;$r=(new ReflectionClass('C7'))->newInstanceArgs([$v0,new ArrayObject([1]),$v2])->v;return $r;});
t(function(){$v0='x';$v1='5 apples';$r=call_user_func($GLOBALS['f2'],$v0,$v1);return $r;});
t(function(){$r=(new C7(...[7,'x'],...[]))->v;return $r;});
t(function(){$r=C5::m();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[7],...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(...[new ArrayObject([1])]);})();return $r;});
t(function(){$v0=null;$r=(function()use(&$v0){$f=[new C6,'m'];return $f(...[&$v0],...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(...[true,'x',2.5,null,'y'=>1,'b'=>7,'a'=>null]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(...[]);})();return $r;});
t(function(){$r=(function(){$f=[new C6,'m'];return $f(...[false],...['a'=>7]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(1,0);})();return $r;});
t(function(){$v0=0;$r=call_user_func_array($GLOBALS['f4'],[$v0]);return $r;});
t(function(){$r=call_user_func([new C6,'m'],'1.5',true,'x',true);return $r;});
t(function(){$w0=false;$r=call_user_func('f3');return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=(new ReflectionClass('C7'))->newInstanceArgs([])->v;return $r;});
t(function(){$v0=null;$w0='1.5';$r=(function()use(&$v0,&$w0){$f=$GLOBALS['f1'];return $f(...[&$v0,'a'=>&$w0]);})();return $r;});
t(function(){$v0=false;$v1=false;$w0=false;$w1=1;$r=(new C7(...[$v0,$v1,'a'=>$w0,'b'=>$w1]))->v;return $r;});
t(function(){$r=(function(){$f='f3';return $f(...[null,'1.5'],...[]);})();return $r;});
t(function(){$r=(new C7(...['x','5','b'=>[]]))->v;return $r;});
t(function(){$r=C0::m(...[],...[]);return $r;});
t(function(){$r=(function(){$f='C0::m';return $f();})();return $r;});
t(function(){$r=(function(){$f='C5::m';return $f(...[],...[]);})();return $r;});
t(function(){$w0=0;$w1=false;$r=call_user_func($GLOBALS['f4']);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$r=call_user_func('C5::m');return $r;});
