<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

function f0(array $a,&$b,?float ...$c){unset($c);$c=[];$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}
class C1{static function m(string|float $a,float|string $b,Traversable|array $c=[]){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
class C2{public $v;function __construct(int ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a];}}
class C3{public $v;function __construct(&$a,int $b,?string $c,?int &$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c,$d];}}
$GLOBALS['f4']=fn(int|float $a=1,?string $b,?int $c=null,?float &...$d)=>[$a,$b,$c,$d];
function f5(bool $a,?float $b=null,?float ...$c){array_pop($c);$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}
$GLOBALS['f6']=fn(Traversable|array $a,...$b)=>[$a,$b];
class C7{function __invoke(?string ...$a){array_pop($a);$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}}
t(function(){$r=call_user_func_array(new C7,[]);return $r;});
t(function(){$v0=true;$v1='1.5';$r=(function()use(&$v0,&$v1){$f='f0';return $f(...[&$v0,&$v1],...[]);})();return $r;});
t(function(){$r=(function(){$f='C1::m';return $f(...[false]);})();return $r;});
t(function(){$v0='5 apples';$v1=false;$v2=false;$w0='1.5';$w1='1.5';$w2=7;$r=call_user_func('C1::m',$v0,$v1,$v2);return $r;});
t(function(){$r=(new ReflectionClass('C2'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func_array(new C7,[]);return $r;});
t(function(){$r=(new C2(...['z'=>new ArrayObject([1]),'y'=>new ArrayObject([1])]))->v;return $r;});
t(function(){$r=(new C3(...[[],7,'b'=>1]))->v;return $r;});
t(function(){$r=call_user_func('f5',7,'1.5');return $r;});
t(function(){$r=(function(){$f='f0';return $f(...[],...[]);})();return $r;});
t(function(){$v0=2.5;$r=array_map('f5',[$v0]);return $r;});
t(function(){$r=(function(){$f='f5';return $f(...['b'=>7,'y'=>1,'a'=>new ArrayObject([1])]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[]);})();return $r;});
t(function(){$w0='x';$w1=null;$r=call_user_func($GLOBALS['f6']);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$v0=false;$v1=[];$w0=null;$w1=1;$r=(function()use(&$v0,&$v1,&$w0,&$w1){$f='f0';return $f(...[&$v0,&$v1,'b'=>&$w0,'a'=>&$w1]);})();return $r;});
t(function(){$r=(new C2(...[]))->v;return $r;});
t(function(){$r=f5('x',a:new ArrayObject([1]),b:'1.5');return $r;});
t(function(){$v0='5';$v1='x';$w0='5';$w1=2.5;$r=call_user_func_array('f0',[$v0,$v1,'z'=>$w0,'b'=>$w1]);return $r;});
t(function(){$w0='1.5';$r=f5(...[],...['a'=>$w0]);return $r;});
t(function(){$r=(new C2(z:[]))->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(...[],...['a'=>'5 apples']);})();return $r;});
t(function(){$v0=null;$v1='x';$w0='x';$r=(function()use(&$v0,&$v1,&$w0){$f=$GLOBALS['f6'];return $f(...[$v0,$v1,'y'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$r=(function(){$f='f5';return $f(...['b'=>'5','z'=>'5 apples']);})();return $r;});
t(function(){$r=(function(){$f='f0';return $f(...[]);})();return $r;});
t(function(){$r=(new C2(...[],...[]))->v;return $r;});
t(function(){$r=(new ReflectionClass('C3'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=(function(){$f='f0';return $f(...[]);})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f4']);return $r;});
t(function(){$r=(function(){$f=new C7;return $f(...[],...[]);})();return $r;});
t(function(){$r=f0('5 apples',b:'1.5',a:[1]);return $r;});
t(function(){$r=call_user_func($GLOBALS['f4'],[]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f6'],['1.5','z'=>'5','a'=>'5 apples']);return $r;});
t(function(){$r=array_map(new C7,[new ArrayObject([1])]);return $r;});
t(function(){$r=(new C2(...[]))->v;return $r;});
t(function(){$r=(function(){$f='C1::m';return $f(...['5',2.5,'1.5']);})();return $r;});
t(function(){$v0=true;$r=(new C2(...[$v0],...[]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0='x';$w0='x';$w1='5';$r=(function()use(&$v0,&$w0,&$w1){$f='f0';return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$r=(function(){$f='f5';return $f(...['a'=>[1],'z'=>new ArrayObject([1])]);})();return $r;});
t(function(){$v0='1.5';$w0=1;$r=(function()use(&$v0,&$w0){$f=$GLOBALS['f6'];return $f(...[$v0],...['z'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
