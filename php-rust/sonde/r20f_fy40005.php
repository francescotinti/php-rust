<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

class C0{public $v;function __construct($a,Traversable|array $b,...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c];}}
function f1(Traversable|array $a,$b,string|float $c,int|float ...$d){array_pop($d);$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);throw new Exception('b');return [$a,$b,$c,$d];}
$GLOBALS['f2']=function(mixed $a,bool $b,Traversable|array $c,float ...$d){array_pop($d);$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];};
function f3(?string ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}
$GLOBALS['f4']=function(float $a,...$b){$b=['s'=>1];$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);throw new Exception('b');return [$a,$b];};
$GLOBALS['f5']=function(...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];};
$GLOBALS['f6']=fn(?string $a,array $b)=>[$a,$b];
class C7{public $v;function __construct(array $a=[9],array $b,mixed $c,?string ...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c,$d];}}
t(function(){$r=f3(...[]);return $r;});
t(function(){$r=array_map($GLOBALS['f2'],[2.5]);return $r;});
t(function(){$r=(new C7(...[7]))->v;return $r;});
t(function(){$r=call_user_func($GLOBALS['f2'],2.5,'x',1);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f5'],[]);return $r;});
t(function(){$v1=[1];$r=f1(new ArrayObject([1]),$v1);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f('1.5','1.5');})();return $r;});
t(function(){$r=f3(...)();return $r;});
t(function(){$r=(new ReflectionClass('C0'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=f1(...[[],2.5]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f([],0,'1.5');})();return $r;});
t(function(){$v0=7;$v1='1.5';$v2=7;$r=(new ReflectionClass('C7'))->newInstanceArgs([&$v0,&$v1,&$v2])->v;return $r;});
t(function(){$v0=1;$r=(function()use(&$v0){$f=$GLOBALS['f4'];return $f($v0);})();return $r;});
t(function(){$r=(new ReflectionClass('C0'))->newInstanceArgs(['x'])->v;return $r;});
t(function(){$r=(new C7(...['5',false,[],'x'],...[]))->v;return $r;});
t(function(){$r=call_user_func($GLOBALS['f2']);return $r;});
t(function(){$r=(new C0(...[]))->v;return $r;});
t(function(){$v0=7;$w0=null;$r=(function()use(&$v0,&$w0){$f=$GLOBALS['f4'];return $f($v0);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(...[],...['z'=>2.5]);})();return $r;});
t(function(){$r=f3(...[]);return $r;});
t(function(){$v0=[];$v2=true;$r=(new C7(...[&$v0,new ArrayObject([1]),&$v2]))->v;return $r;});
t(function(){$w0=1;$w1=7;$w2=true;$w3=false;$r=(new ReflectionClass('C7'))->newInstanceArgs([])->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2,$w3];});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(...[],...[]);})();return $r;});
t(function(){$v0=null;$w0=1;$r=(function()use(&$v0,&$w0){$f='f1';return $f(...[$v0,'c'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$v0=1;$v1=7;$w0=null;$r=call_user_func_array('f3',[$v0,$v1,'y'=>$w0]);return $r;});
t(function(){$w0=[1];$w1=null;$r=call_user_func_array('f3',['z'=>$w0,'y'=>$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[],...['y'=>true,'a'=>'5 apples']);})();return $r;});
t(function(){$w0='5';$w1=2.5;$r=(new ReflectionClass('C0'))->newInstanceArgs([])->v;return $r;});
t(function(){$v0=1;$w0=false;$w1=false;$w2=2.5;$r=f1(...[&$v0,'b'=>&$w0,'c'=>&$w1,'a'=>&$w2]);return $r;});
t(function(){$r=call_user_func($GLOBALS['f4']);return $r;});
t(function(){$r=call_user_func_array('f3',[[],null]);return $r;});
t(function(){$v0='5';$r=(function()use(&$v0){$f=$GLOBALS['f6'];return $f(...[$v0]);})();return $r;});
t(function(){$r=(new C7(...[[1],[],7],...['z'=>null,'b'=>1,'a'=>new ArrayObject([1])]))->v;return $r;});
t(function(){$r=(new ReflectionClass('C7'))->newInstanceArgs(['5'])->v;return $r;});
t(function(){$r=(function(){$f='f1';return $f(...[new ArrayObject([1]),[1]],...['b'=>1]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(true);})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f5']);return $r;});
t(function(){$v0=true;$v1='x';$r=call_user_func_array($GLOBALS['f4'],[$v0,$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0='1.5';$r=call_user_func_array('f1',[$v0,new ArrayObject([1]),new ArrayObject([1])]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func_array($GLOBALS['f5'],[]);return $r;});
