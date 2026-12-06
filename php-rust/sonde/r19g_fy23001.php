<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

class C0{function m(string ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}}
class C1{static function m(int|float $a,?float $b,mixed ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
$GLOBALS['f2']=fn(string|float ...$a)=>[$a];
$GLOBALS['f3']=function(array ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];};
class C4{#[\Deprecated("d4")] function m(int|float ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}}
class C5{static function m(self|float &$a,int ...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
$GLOBALS['f6']=fn(float $a,float $b=2.5,$c)=>[$a,$b,$c];
class C7{public $v;function __construct(string ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a];}}
t(function(){$r=(new C7(...[],...[]))->v;return $r;});
t(function(){$r=(new C0)->m(...[7]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f3'],[null,'a'=>'5 apples']);return $r;});
t(function(){$r=(new C4)->m(...[],...['y'=>7]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f2'],[]);return $r;});
t(function(){$r=(function(){$f='C1::m';return $f(...['1.5',false,1,'a'=>'5 apples','b'=>'x']);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...[],...[]);})();return $r;});
t(function(){$r=(new C4)->m();return $r;});
t(function(){$v1=7;$r=call_user_func_array('C1::m',[new ArrayObject([1]),$v1]);return $r;});
t(function(){$w0=7;$r=(new C0)->m(...['z'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=(new C7(...[],...[]))->v;return $r;});
t(function(){$r=call_user_func_array('C5::m',[]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f2'],['z'=>'x']);return $r;});
t(function(){$r=(new C0)->m(...[]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f2'],['5 apples']);return $r;});
t(function(){$r=C1::m(...[7,'5','z'=>'x','b'=>'1.5']);return $r;});
t(function(){$v0=[];$v1=2.5;$r=(new C7(...[&$v0,&$v1]))->v;return $r;});
t(function(){$r=C5::m(...[],...[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f=[new C4,'m'];return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(...['a'=>0,'b'=>true,'z'=>1,'c'=>new ArrayObject([1])]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(...[]);})();return $r;});
t(function(){$v0=7;$r=call_user_func($GLOBALS['f6'],$v0);return $r;});
t(function(){$v0=7;$v1=[];$w0='1.5';$w1=7;$w2=0;$r=(function()use(&$v0,&$v1,&$w0,&$w1,&$w2){$f=$GLOBALS['f6'];return $f($v0,$v1);})();return $r;});
t(function(){$r=(new C0)->m(...[],...[]);return $r;});
t(function(){$r=(new C4)->m();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f3'],[]);return $r;});
t(function(){$w0=null;$r=call_user_func_array([new C0,'m'],['y'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=(new C7(...[]))->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f('5 apples',[],7);})();return $r;});
t(function(){$r=(function(){$f=[new C0,'m'];return $f();})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...[]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f6'],['5 apples',[1],'c'=>'5']);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f=[new C4,'m'];return $f(...[],...['y'=>[1],'z'=>null]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f();})();return $r;});
t(function(){$r=call_user_func_array('C1::m',[false,'1.5','a'=>new ArrayObject([1]),'b'=>0,'z'=>true]);return $r;});
t(function(){$v0=7;$r=C1::m(...[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func('C5::m');return $r;});
