<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

$GLOBALS['f0']=fn(?int $a,string &$b,$c,Traversable|array ...$d)=>[$a,$b,$c,$d];
class C1{static function m(int|string $a,?int ...$b){$b['k']=5;$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
$GLOBALS['f2']=fn(?string $a,...$b)=>[$a,$b];
$GLOBALS['f3']=function(mixed $a=null,float|string $b=1.5,string|float ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];};
class C4{#[\Deprecated("d4")] static function m(string $a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a];}}
class C5{public $v;function __construct(mixed $a,int|float $b,int|string ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c];}}
class C6{function m(string|float $a='d',float $b=2.5,int|string ...$c){$c+=['z'=>2];$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b,$c];}}
function f7($a,array $b,$c='d',float|string ...$d){$d['k']=5;$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);throw new Exception('b');return [$a,$b,$c,$d];}
t(function(){$r=f7(...['x'],...['b'=>7,'c'=>'x','a'=>false,'y'=>0]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(...[],...[]);})();return $r;});
t(function(){$v0=1;$v1=[1];$r=call_user_func([new C6,'m'],$v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=call_user_func_array($GLOBALS['f3'],['x']);return $r;});
t(function(){$r=(new C5(new ArrayObject([1]),z:'5',b:'5 apples',a:false))->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(false,0);})();return $r;});
t(function(){$r=(function(){$f='C1::m';return $f(...[[]],...['a'=>'1.5','z'=>[1]]);})();return $r;});
t(function(){$v0=0;$r=(function()use(&$v0){$f=[new C6,'m'];return $f(...[$v0]);})();return $r;});
t(function(){$r=C4::m(...[],...[]);return $r;});
t(function(){$r=(new C5('x'))->v;return $r;});
t(function(){$v0=null;$r=(function()use(&$v0){$f='C4::m';return $f(...[$v0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f='C1::m';return $f(...[new ArrayObject([1])]);})();return $r;});
t(function(){$r=array_map($GLOBALS['f2'],[[]]);return $r;});
t(function(){$r=call_user_func($GLOBALS['f2']);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...['5',new ArrayObject([1]),[]]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(...[[1]],...['b'=>false,'c'=>false]);})();return $r;});
t(function(){$r=call_user_func('f7','5',null,false);return $r;});
t(function(){$v0=1;$r=(function()use(&$v0){$f=[new C6,'m'];return $f(...[$v0],...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(...[],...['a'=>1,'a'=>1]);})();return $r;});
t(function(){$v0='1.5';$v1='5';$r=(function()use(&$v0,&$v1){$f=$GLOBALS['f2'];return $f($v0,$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=call_user_func($GLOBALS['f3'],null);return $r;});
t(function(){$r=(function(){$f='f7';return $f(...[[],2.5,7,'1.5',[1]],...[]);})();return $r;});
t(function(){$v0=[];$v1=true;$w0=true;$w1=0;$r=call_user_func_array([new C6,'m'],[$v0,$v1,'b'=>$w0,'z'=>$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$r=C1::m(...[],...['a'=>false,'z'=>[1]]);return $r;});
t(function(){$w0=[1];$r=call_user_func([new C6,'m']);return $r;});
t(function(){$r=(function(){$f='C4::m';return $f(true);})();return $r;});
t(function(){$v0=7;$r=call_user_func_array($GLOBALS['f2'],[$v0]);return $r;});
t(function(){$r=(function(){$f='C4::m';return $f(...[null],...[]);})();return $r;});
t(function(){$r=(function(){$f='C4::m';return $f(...[],...['a'=>2.5,'z'=>'1.5']);})();return $r;});
t(function(){$v0='x';$v1=1;$w0=[1];$w1=null;$r=call_user_func($GLOBALS['f3'],$v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$r=(new C6)->m(...[]);return $r;});
t(function(){$v0='x';$w0=2.5;$w1=[1];$r=call_user_func_array($GLOBALS['f2'],[$v0,'z'=>$w0,'a'=>$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$r=(new C5('5 apples',2.5))->v;return $r;});
t(function(){$r=array_map($GLOBALS['f3'],[1]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...[],...['b'=>false,'z'=>false]);})();return $r;});
t(function(){$r=call_user_func('C4::m',false,[]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f0'],[true,'c'=>0,'b'=>false,'a'=>[]]);return $r;});
t(function(){$v0=0;$r=C1::m($v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0='5';$v1=[];$v2=false;$r=C1::m($v0,$v1,$v2);return $r;});
t(function(){$w0=false;$r=f7(...)();return $r;});
