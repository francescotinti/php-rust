<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

class C0{static function m(?int $a,float|string $b,?float $c,&...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b,$c,$d];}}
function f1(&$a='d',array ...$b){$b[]=7;$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$a='M';return [$a,$b];}
class C2{static function m(mixed &$a,int|float ...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
$GLOBALS['f3']=fn($a,Traversable|array $b,Traversable|array &$c)=>[$a,$b,$c];
class C4{static function m(Traversable|array $a=[],bool $b,?string ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b,$c];}}
class C5{public $v;function __construct(mixed $a,float $b=2.5,mixed &$c,int|string ...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c,$d];}}
class C6{public $v;function __construct(?float $a,array $b,int|string $c,array ...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c,$d];}}
class C7{public $v;function __construct($a,$b='d',string|float $c='d'){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c];}}
t(function(){$r=(function(){$f='C2::m';return $f(...[[1]],...['a'=>'5']);})();return $r;});
t(function(){$v0=2.5;$v1='x';$w0=7;$w1=[1];$r=(new C6(...[$v0,$v1],...['b'=>$w0,'c'=>$w1]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$v0=0;$r=call_user_func_array('C2::m',[&$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func_array('C4::m',['1.5','a'=>true,'b'=>2.5,'y'=>[1],'z'=>2.5]);return $r;});
t(function(){$r=C0::m(...[[1]]);return $r;});
t(function(){$v0='1.5';$v1=7;$v2=[1];$r=(new C7(...[&$v0,&$v1,&$v2]))->v;return $r;});
t(function(){$v0=2.5;$v1=[];$r=call_user_func('C0::m',$v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=C2::m(...['a'=>true]);return $r;});
t(function(){$r=(function(){$f='C4::m';return $f(...['z'=>[],'a'=>null,'b'=>1]);})();return $r;});
t(function(){$v0='5';$r=(function()use(&$v0){$f='C2::m';return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(new C6(...[]))->v;return $r;});
t(function(){$r=(function(){$f='C4::m';return $f(...[],...['b'=>2.5,'a'=>'5']);})();return $r;});
t(function(){$w0=[1];$w1='5';$r=(new C5(c:$w0,b:$w1))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$r=(new C7(...[],...['a'=>2.5,'z'=>true]))->v;return $r;});
t(function(){$v0=true;$v1='5';$w0='x';$w2=false;$r=(new C7(...[$v0,$v1,'a'=>$w0,'c'=>new ArrayObject([1]),'b'=>$w2]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w2];});
t(function(){$r=f1(...[],...[]);return $r;});
t(function(){$r=(new C6(...[],...['c'=>new ArrayObject([1])]))->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f();})();return $r;});
t(function(){$v0='x';$v1=1;$r=call_user_func('C4::m',$v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0=1;$v1=null;$w0=true;$w1=false;$r=C4::m($v0,$v1,z:$w0,a:$w1);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f3'],[true,'c'=>true,'b'=>7,'a'=>2.5]);return $r;});
t(function(){$v0='1.5';$r=(function()use(&$v0){$f='C2::m';return $f(...[$v0]);})();return $r;});
t(function(){$v0='1.5';$r=array_map('C2::m',[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=0;$r=(function()use(&$v0){$f=$GLOBALS['f3'];return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func_array('C2::m',['x']);return $r;});
t(function(){$v0='5 apples';$v1=1;$v2=false;$r=(function()use(&$v0,&$v1,&$v2){$f=$GLOBALS['f3'];return $f(...[&$v0,&$v1,&$v2]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$v0=true;$r=f1($v0);return $r;});
t(function(){$v0=7;$r=call_user_func_array('C2::m',[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0='5';$r=(new C5(...[$v0],...[]))->v;return $r;});
t(function(){$r=(function(){$f='f1';return $f(...['1.5'],...['a'=>7,'z'=>7,'y'=>1]);})();return $r;});
t(function(){$r=(new C6(...['1.5','1.5'],...['c'=>0,'a'=>2.5]))->v;return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f3'],['x','x','a'=>'5','z'=>false,'b'=>0,'c'=>true]);return $r;});
t(function(){$v0=2.5;$v1='1.5';$v2=false;$r=(new ReflectionClass('C6'))->newInstanceArgs([&$v0,&$v1,&$v2])->v;return $r;});
t(function(){$r=(new C6(...['5','5 apples',new ArrayObject([1])]))->v;return $r;});
t(function(){$v2=[];$r=(new C5(...[new ArrayObject([1]),new ArrayObject([1]),$v2],...[]))->v;return $r;});
t(function(){$v0=7;$w1=[];$w2=2.5;$r=(function()use(&$v0,&$w1,&$w2){$f='C4::m';return $f($v0);})();return $r;});
t(function(){$v0=false;$w0=0;$w1='x';$r=(function()use(&$v0,&$w0,&$w1){$f=$GLOBALS['f3'];return $f(...[&$v0],...['c'=>&$w0,'a'=>&$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$r=(new C6(2.5,y:[],c:1))->v;return $r;});
t(function(){$r=f1(false,1,[]);return $r;});
t(function(){$v1=true;$w0=true;$w1='5 apples';$w2=2.5;$r=(new C7(...[new ArrayObject([1]),&$v1],...['z'=>&$w0,'c'=>&$w1,'b'=>&$w2]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1,$w0,$w1,$w2];});
