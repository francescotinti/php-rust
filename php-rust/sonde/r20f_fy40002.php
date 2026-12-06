<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

class C0{static function m(float|string $a,string|float &$b,int|float ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
class C1{public $v;function __construct(?int $a=null,float|string ...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b];}}
class C2{function m(string|float $a='d',int|float $b,int|float ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
function f3(?string $a=null,mixed $b=null,?float ...$c){$c=['s'=>1];$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);throw new Exception('b');return [$a,$b,$c];}
class C4{function m(bool $a,...$b){$b=['s'=>1];$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
function f5(int|float $a,Traversable|array $b=[],float $c=2.5,...$d){$d+=['z'=>2];$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b,$c,$d];}
function f6(Traversable|array ...$a){$a=['s'=>1];$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);throw new Exception('b');return [$a];}
$GLOBALS['f7']=function(string $a='s',bool $b,?float $c=null){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];};
t(function(){$r=(new C1(...[]))->v;return $r;});
t(function(){$r=call_user_func('f3');return $r;});
t(function(){$r=(function(){$f=[new C2,'m'];return $f(...[]);})();return $r;});
t(function(){$r=call_user_func_array('C0::m',['b'=>new ArrayObject([1])]);return $r;});
t(function(){$w0=false;$w1='x';$r=f3(...[],...['a'=>&$w0,'b'=>&$w1]);return $r;});
t(function(){$v0='1.5';$w0='5';$w1=0;$w2=false;$r=call_user_func_array([new C4,'m'],[&$v0,'y'=>&$w0,'z'=>&$w1,'a'=>&$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2];});
t(function(){$r=(function(){$f=[new C2,'m'];return $f(false,true);})();return $r;});
t(function(){$v0=2.5;$r=(new ReflectionClass('C1'))->newInstanceArgs([$v0])->v;return $r;});
t(function(){$v0=true;$r=(new C1(...[$v0],...[]))->v;return $r;});
t(function(){$r=(function(){$f=[new C4,'m'];return $f();})();return $r;});
t(function(){$v0=0;$v1=1;$w0=2.5;$r=(function()use(&$v0,&$v1,&$w0){$f=[new C2,'m'];return $f($v0,$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$w0=true;$r=call_user_func('f6',new ArrayObject([1]));return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=f6();return $r;});
t(function(){$v0='5 apples';$w0=2.5;$r=(new C4)->m(...[$v0],...['a'=>$w0]);return $r;});
t(function(){$v0=false;$r=f6(...[$v0],...[]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=f6();return $r;});
t(function(){$r=(new C1(...[],...[]))->v;return $r;});
t(function(){$v1=true;$w0=[1];$r=f6(...[new ArrayObject([1]),$v1],...['y'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1,$w0];});
t(function(){$r=(new C2)->m(...[],...[]);return $r;});
t(function(){$r=(function(){$f='f6';return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func_array('f5',['c'=>false,'z'=>7]);return $r;});
t(function(){$r=(function(){$f='f5';return $f();})();return $r;});
t(function(){$v0='5';$r=(new C1(...[&$v0]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0='5';$v1=null;$v2=7;$v3=null;$w0=2.5;$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$w0){$f='C0::m';return $f($v0,$v1,$v2,$v3);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$w0];});
t(function(){$r=(new ReflectionClass('C1'))->newInstanceArgs([])->v;return $r;});
t(function(){$v0=true;$v1=0;$w0=[1];$w1='5 apples';$r=C0::m($v0,$v1,b:$w0,a:$w1);return $r;});
t(function(){$v0='5 apples';$v1=0;$w0=[1];$w1=[];$r=(function()use(&$v0,&$v1,&$w0,&$w1){$f='C0::m';return $f(...[$v0,$v1,'z'=>$w0,'b'=>$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$v0=7;$w0=[];$r=(new C4)->m(...[$v0,'a'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=f5(...[7,[],1],...[]);return $r;});
t(function(){$r=call_user_func($GLOBALS['f7']);return $r;});
t(function(){$v0='5';$v1=[];$w0=false;$w1=7;$r=call_user_func_array([new C4,'m'],[&$v0,&$v1,new ArrayObject([1]),'z'=>&$w0,'a'=>&$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$r=(new C2)->m(new ArrayObject([1]),b:false,a:new ArrayObject([1]));return $r;});
t(function(){$r=f5(...[]);return $r;});
t(function(){$w0=null;$r=call_user_func('C0::m');return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=call_user_func_array($GLOBALS['f7'],[false,true,true]);return $r;});
t(function(){$r=C0::m(...[[],1]);return $r;});
t(function(){$r=call_user_func_array('f3',['x',true,'a'=>'5 apples','b'=>'x']);return $r;});
t(function(){$r=(new C1(...[],...[]))->v;return $r;});
t(function(){$w0=7;$w1='1.5';$w2='5';$r=(function()use(&$w0,&$w1,&$w2){$f=$GLOBALS['f7'];return $f();})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2];});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(...[]);})();return $r;});
