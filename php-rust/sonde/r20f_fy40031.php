<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

class C0{function m(...$a){$a[]=7;$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);throw new Exception('b');return [$a];}}
class C1{public $v;function __construct(int|float $a,mixed &$b=null,?int &$c,string ...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c,$d];}}
class C2{function __invoke(?float $a,int|string $b,&...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
function f3(int $a=3,string|float $b='d',?int $c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}
$GLOBALS['f4']=function(int $a,array $b=[9],int|float $c,bool ...$d){$d['k']=5;$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];};
$GLOBALS['f5']=function(Traversable|array $a,$b='d',float ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];};
class C6{static function m($a,bool $b,...$c){$c=array_merge($c,['q'=>3]);$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
$GLOBALS['f7']=function(?int ...$a){array_pop($a);$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];};
t(function(){$v1=1;$r=(function()use(&$v1){$f='f3';return $f(...[new ArrayObject([1]),$v1],...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(...[null,[1],'x','5']);})();return $r;});
t(function(){$r=(new ReflectionClass('C1'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=C6::m(...[2.5,null,'b'=>'5']);return $r;});
t(function(){$r=(function(){$f='f3';return $f(...['b'=>new ArrayObject([1]),'c'=>false]);})();return $r;});
t(function(){$r=C6::m(...['x']);return $r;});
t(function(){$r=(new C0)->m(...[]);return $r;});
t(function(){$r=(function(){$f=new C2;return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(true,true,'5 apples');})();return $r;});
t(function(){$r=(new C0)->m();return $r;});
t(function(){$r=(function(){$f=new C2;return $f(...[]);})();return $r;});
t(function(){$v0='5 apples';$v1=[];$r=(function()use(&$v0,&$v1){$f='C6::m';return $f(...[$v0,$v1],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=call_user_func($GLOBALS['f7']);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f7'],[]);return $r;});
t(function(){$v0=false;$r=(function()use(&$v0){$f=$GLOBALS['f4'];return $f(...[$v0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$w0='1.5';$r=call_user_func_array($GLOBALS['f5'],['z'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=call_user_func_array($GLOBALS['f7'],[]);return $r;});
t(function(){$r=C6::m(...[0],...[]);return $r;});
t(function(){$r=C6::m(...['x',0],...[]);return $r;});
t(function(){$r=(function(){$f=new C2;return $f();})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f7'],[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(...[]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f7'],[]);return $r;});
t(function(){$r=call_user_func(new C2);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f4'],['a'=>1,'a'=>false]);return $r;});
t(function(){$w0=1;$w1=false;$w2='x';$r=(function()use(&$w0,&$w1,&$w2){$f='C6::m';return $f(...['a'=>$w0,'b'=>$w1,'y'=>$w2]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2];});
t(function(){$v0=0;$v1=[];$w1='5';$r=(function()use(&$v0,&$v1,&$w1){$f=$GLOBALS['f5'];return $f(...[&$v0,&$v1,'z'=>new ArrayObject([1]),'b'=>&$w1]);})();return $r;});
t(function(){$r=(new ReflectionClass('C1'))->newInstanceArgs([0,[1]])->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(...[]);})();return $r;});
t(function(){$r=(new C1(...['1.5','1.5',7],...['a'=>[1],'c'=>'x']))->v;return $r;});
t(function(){$r=call_user_func(new C2);return $r;});
t(function(){$r=(function(){$f='f3';return $f(...[]);})();return $r;});
t(function(){$r=(function(){$f=[new C0,'m'];return $f(...[]);})();return $r;});
t(function(){$r=(new C0)->m();return $r;});
t(function(){$v0=[];$r=(new C1(...[&$v0]))->v;return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f7'],[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(...[],...[]);})();return $r;});
t(function(){$w0=2.5;$w1=false;$w2=[];$r=f3(...[],...['b'=>&$w0,'a'=>&$w1,'c'=>&$w2]);return $r;});
t(function(){$v0=1;$v1='x';$v2='1.5';$w0=0;$w1=2.5;$w2=2.5;$r=call_user_func_array('f3',[$v0,$v1,$v2,'a'=>$w0,'c'=>$w1,'a'=>$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1,$w2];});
t(function(){$v0='x';$v1=null;$r=(function()use(&$v0,&$v1){$f='f3';return $f(...[$v0,$v1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
