<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

function f0(float $a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}
class C1{static function m(int|float $a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}}
class C2{#[\Deprecated("d2")] function m(string|float $a='d',?int $b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
class C3{public $v;function __construct($a,&$b,float $c,?int $d=null){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c,$d];}}
$GLOBALS['f4']=function(?string &$a,string $b,int|float &$c=1){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$a='M';$c='M';return [$a,$b,$c];};
class C5{function m(float $a,$b,array $c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
$GLOBALS['f6']=fn(&$a='d',bool $b,float|string ...$c)=>[$a,$b,$c];
function f7(float|string $a,array $b=[9]){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b];}
t(function(){$v0=2.5;$w0='5 apples';$r=(new C3(...[$v0,'c'=>$w0]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=call_user_func_array([new C2,'m'],[]);return $r;});
t(function(){$r=(new C3(...[1,new ArrayObject([1])],...['y'=>'1.5','a'=>null,'b'=>'1.5','c'=>7]))->v;return $r;});
t(function(){$r=(function(){$f='f0';return $f('1.5');})();return $r;});
t(function(){$r=call_user_func('f7',7);return $r;});
t(function(){$v0=[1];$v1=false;$r=(function()use(&$v0,&$v1){$f=$GLOBALS['f6'];return $f($v0,$v1);})();return $r;});
t(function(){$v0=7;$v1=true;$r=(function()use(&$v0,&$v1){$f=$GLOBALS['f6'];return $f(...[$v0,$v1]);})();return $r;});
t(function(){$r=(function(){$f='f0';return $f(...[]);})();return $r;});
t(function(){$v0=[];$v1='5 apples';$r=f0(...[&$v0,&$v1],...[]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0=1;$w0='5';$w1=1;$w2='5';$r=(new ReflectionClass('C3'))->newInstanceArgs([&$v0])->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2];});
t(function(){$r=call_user_func_array($GLOBALS['f4'],[new ArrayObject([1])]);return $r;});
t(function(){$r=C1::m(false);return $r;});
t(function(){$r=call_user_func([new C2,'m'],new ArrayObject([1]),'1.5');return $r;});
t(function(){$r=(new C3(...[new ArrayObject([1])],...[]))->v;return $r;});
t(function(){$r=call_user_func('f7',new ArrayObject([1]),null);return $r;});
t(function(){$v0=7;$r=call_user_func('f7',$v0);return $r;});
t(function(){$v0='x';$v1=true;$r=(function()use(&$v0,&$v1){$f='f7';return $f($v0,$v1);})();return $r;});
t(function(){$r=(new C2)->m(...['1.5']);return $r;});
t(function(){$v0=null;$r=(function()use(&$v0){$f='f7';return $f(...[$v0],...[]);})();return $r;});
t(function(){$r=call_user_func([new C2,'m']);return $r;});
t(function(){$w0=2.5;$r=call_user_func_array('C1::m',['a'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$v0=true;$v1=7;$r=f7($v0,$v1);return $r;});
t(function(){$r=call_user_func('f7',7);return $r;});
t(function(){$r=(function(){$f=[new C2,'m'];return $f('1.5',1);})();return $r;});
t(function(){$w0=true;$w1=[];$r=f7(...[],...['b'=>$w0,'a'=>$w1]);return $r;});
t(function(){$v0=false;$v1=[1];$v2=2.5;$r=(function()use(&$v0,&$v1,&$v2){$f=$GLOBALS['f6'];return $f($v0,$v1,$v2);})();return $r;});
t(function(){$r=C1::m(...[null,true,null],...[]);return $r;});
t(function(){$r=(new C5)->m(new ArrayObject([1]),[1],[],null,2.5,c:null);return $r;});
t(function(){$r=call_user_func_array([new C5,'m'],['5 apples',0,true,2.5]);return $r;});
t(function(){$v0='1.5';$r=(new C5)->m(...[$v0,new ArrayObject([1])]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$w0='5';$w1=[];$r=(new C2)->m(z:$w0,a:$w1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$r=(new C3(...[],...['c'=>'x','d'=>true,'a'=>2.5,'b'=>7]))->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f();})();return $r;});
t(function(){$r=(new C3(...[],...['c'=>'5']))->v;return $r;});
t(function(){$v0='x';$v1='5 apples';$w0=7;$r=(function()use(&$v0,&$v1,&$w0){$f='f7';return $f(...[$v0,$v1,'b'=>$w0]);})();return $r;});
t(function(){$r=(new C3(...[[],false]))->v;return $r;});
t(function(){$v0='1.5';$v1=[1];$r=f7(...)($v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0=[];$v1=2.5;$v2='1.5';$r=f7(...)($v0,$v1,$v2);return $r;});
t(function(){$v0=null;$r=(function()use(&$v0){$f='f7';return $f($v0);})();return $r;});
t(function(){$v0=false;$v1='5 apples';$v2=1;$r=call_user_func([new C2,'m'],$v0,$v1,$v2);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
