<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

#[\Deprecated("d0")] function f0(float $a,float|string &...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}
class C1{public $v;function __construct(int|string $a=4,?string $b,mixed $c,?string &$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c,$d];}}
class C2{static function m(?int $a,bool $b=false){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
class C3{static function m(float|string $a=1.5,int|string ...$b){$b+=['z'=>2];$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b];}}
class C4{function __invoke(bool $a,$b,string $c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
class C5{static function m(mixed ...$a){$a['k']=5;$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);throw new Exception('b');return [$a];}}
class C6{public $v;function __construct(bool $a,?int $b=null,string|float ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c];}}
class C7{function __invoke(int|float $a=1,bool &...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
t(function(){$r=call_user_func('C2::m');return $r;});
t(function(){$r=(function(){$f='C5::m';return $f(...[]);})();return $r;});
t(function(){$r=C3::m();return $r;});
t(function(){$w0='5 apples';$w1=1;$r=(function()use(&$w0,&$w1){$f=new C7;return $f(...['a'=>$w0,'z'=>$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$v0=7;$w0=1;$w1=[1];$r=C3::m(...[$v0,'z'=>$w0,'a'=>$w1]);return $r;});
t(function(){$v0='1.5';$v1=1;$v2=0;$w0='x';$w1=null;$w2=true;$r=(function()use(&$v0,&$v1,&$v2,&$w0,&$w1,&$w2){$f=new C7;return $f(...[$v0,$v1,$v2],...['y'=>$w0,'a'=>$w1,'z'=>$w2]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1,$w2];});
t(function(){$w0=false;$r=call_user_func_array('C5::m',['y'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$w0=[];$r=C3::m(a:$w0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=call_user_func('C5::m');return $r;});
t(function(){$w0=0;$r=C2::m(...[],...['b'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$w0=[1];$r=(function()use(&$w0){$f='C3::m';return $f();})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=call_user_func('f0');return $r;});
t(function(){$r=(new C6(...[[1],'1.5',new ArrayObject([1]),'a'=>'5 apples']))->v;return $r;});
t(function(){$r=call_user_func_array('C3::m',[]);return $r;});
t(function(){$r=call_user_func_array(new C7,[]);return $r;});
t(function(){$r=call_user_func_array('C3::m',['1.5']);return $r;});
t(function(){$w0='x';$w1='1.5';$r=(function()use(&$w0,&$w1){$f='C3::m';return $f(...[new ArrayObject([1]),'a'=>&$w0,'z'=>&$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$r=(new C6(...[1,'5 apples']))->v;return $r;});
t(function(){$v0=[1];$r=call_user_func('C3::m',$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=2.5;$v1=[1];$r=(function()use(&$v0,&$v1){$f='C3::m';return $f(...[$v0,$v1],...[]);})();return $r;});
t(function(){$r=array_map(new C4,['5 apples']);return $r;});
t(function(){$v0=2.5;$r=call_user_func_array(new C4,[&$v0,new ArrayObject([1])]);return $r;});
t(function(){$r=call_user_func_array(new C7,[]);return $r;});
t(function(){$w0=1;$r=(function()use(&$w0){$f='C3::m';return $f();})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=(new C1(...[new ArrayObject([1])]))->v;return $r;});
t(function(){$r=C5::m(...[],...[]);return $r;});
t(function(){$v0='5';$r=C3::m($v0);return $r;});
t(function(){$v0='5';$v1=7;$r=(new ReflectionClass('C6'))->newInstanceArgs([$v0,$v1])->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v1=null;$r=(new C6(...[new ArrayObject([1]),$v1]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1];});
t(function(){$r=f0(...)();return $r;});
t(function(){$r=(function(){$f=new C7;return $f(...['z'=>'1.5']);})();return $r;});
t(function(){$r=(function(){$f='C5::m';return $f(...[]);})();return $r;});
t(function(){$r=(new C6('5 apples','x'))->v;return $r;});
t(function(){$v0='5';$w0=false;$w1=2.5;$w2='1.5';$r=(function()use(&$v0,&$w0,&$w1,&$w2){$f='C3::m';return $f($v0);})();return $r;});
t(function(){$r=(function(){$f=new C7;return $f(...[false,new ArrayObject([1])],...['y'=>'5']);})();return $r;});
t(function(){$r=(new ReflectionClass('C6'))->newInstanceArgs(['1.5','x'])->v;return $r;});
t(function(){$r=(function(){$f='C5::m';return $f(...[]);})();return $r;});
t(function(){$r=call_user_func_array(new C4,[]);return $r;});
t(function(){$r=(new C1(...[false,1,'5'],...['b'=>2.5,'d'=>7,'c'=>0,'a'=>new ArrayObject([1])]))->v;return $r;});
t(function(){$w0=2.5;$r=call_user_func('C3::m');return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
