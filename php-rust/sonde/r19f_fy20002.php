<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

class C0{static function m(string|float $a='d',float $b=2.5,Traversable|array $c,?string ...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b,$c,$d];}}
class C1{function m(mixed $a,mixed $b,int $c,float|string &$d=1.5){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}}
class C2{static function m(array &$a,&$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
$GLOBALS['f3']=function(float &$a,$b='d',float $c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$a='M';return [$a,$b,$c];};
class C4{function __invoke(mixed $a=null,bool $b,mixed $c=null){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
class C5{function __invoke(&$a='d',float|string $b=1.5,array $c,float $d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}}
function f6($a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}
class C7{public $v;function __construct(string|float $a='d',Traversable|array $b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b];}}
t(function(){$r=(new C1)->m(...[]);return $r;});
t(function(){$r=call_user_func(new C4,'5','x');return $r;});
t(function(){$r=call_user_func_array(new C5,[1,1,false,7,'b'=>'5 apples','a'=>true,'c'=>7]);return $r;});
t(function(){$v0=[1];$w0='5';$w1='5';$r=(new C1)->m($v0,c:$w0,b:$w1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$v0=[];$v1=7;$r=(function()use(&$v0,&$v1){$f='C2::m';return $f($v0,$v1);})();return $r;});
t(function(){$r=(new C1)->m(...[null,'1.5',null]);return $r;});
t(function(){$r=(new C7(...['b'=>'5 apples','a'=>'x']))->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...[7,0]);})();return $r;});
t(function(){$r=C2::m(...[false]);return $r;});
t(function(){$v0=2.5;$r=f6(...[$v0],...[]);return $r;});
t(function(){$r=(function(){$f='f6';return $f(...[],...[]);})();return $r;});
t(function(){$w0='1.5';$w1='5';$w2=null;$r=C2::m(...[],...['a'=>$w0,'z'=>$w1,'b'=>$w2]);return $r;});
t(function(){$w0=false;$w1='5';$r=call_user_func_array($GLOBALS['f3'],['c'=>$w0,'b'=>$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$r=C2::m(...['b'=>[1]]);return $r;});
t(function(){$r=(function(){$f='f6';return $f('1.5');})();return $r;});
t(function(){$r=call_user_func('C0::m',1,2.5,[],2.5,0);return $r;});
t(function(){$r=(function(){$f=[new C1,'m'];return $f(...[new ArrayObject([1])],...[]);})();return $r;});
t(function(){$v0='x';$w0=0;$w1=false;$w2='x';$r=C2::m(...[$v0],...['b'=>$w0,'a'=>$w1,'a'=>$w2]);return $r;});
t(function(){$v0=[];$v1='5 apples';$w0=[1];$w1=[1];$w2=2.5;$r=call_user_func_array($GLOBALS['f3'],[$v0,$v1,'c'=>$w0,'y'=>$w1,'b'=>$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1,$w2];});
t(function(){$v0=2.5;$w0=1;$w1=7;$r=call_user_func(new C4,$v0,new ArrayObject([1]));return $r;});
t(function(){$v0=false;$v1=1;$v2='5';$r=call_user_func_array([new C1,'m'],[&$v0,&$v1,&$v2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=call_user_func_array($GLOBALS['f3'],[[],true,'b'=>7,'y'=>[],'c'=>1,'a'=>7]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...['b'=>[1]]);})();return $r;});
t(function(){$v0=[1];$v1='1.5';$w0=[];$w1=[1];$r=C2::m(...[$v0,$v1],...['a'=>$w0,'b'=>$w1]);return $r;});
t(function(){$v0=0;$w0=null;$w1=true;$r=(function()use(&$v0,&$w0,&$w1){$f='C2::m';return $f(...[&$v0],...['b'=>&$w0,'a'=>&$w1]);})();return $r;});
t(function(){$w0=7;$w1='5';$r=(function()use(&$w0,&$w1){$f=$GLOBALS['f3'];return $f(...[],...['c'=>$w0,'a'=>$w1]);})();return $r;});
t(function(){$v0=7;$v1=false;$v2='x';$v3=0;$r=C0::m($v0,$v1,$v2,$v3);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3];});
t(function(){$r=call_user_func_array('C2::m',['5 apples']);return $r;});
t(function(){$r=(new C7(...[]))->v;return $r;});
t(function(){$r=(new C7(...['x'],...[]))->v;return $r;});
t(function(){$r=(new C1)->m('5',false,a:[1],c:new ArrayObject([1]),d:7);return $r;});
t(function(){$v0=null;$v1=false;$v2=1;$v3='5';$r=(function()use(&$v0,&$v1,&$v2,&$v3){$f=new C5;return $f(...[$v0,$v1,$v2,$v3]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3];});
t(function(){$v0=7;$v1='5 apples';$r=call_user_func_array('C2::m',[&$v0,&$v1]);return $r;});
t(function(){$w0=null;$w1='x';$w2=null;$r=(function()use(&$w0,&$w1,&$w2){$f=[new C1,'m'];return $f();})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2];});
t(function(){$v0=false;$v1='5';$v2=1;$r=call_user_func(new C5,$v0,$v1,$v2);return $r;});
t(function(){$r=(function(){$f='C0::m';return $f();})();return $r;});
t(function(){$v0=[];$v1=0;$w0=[];$r=(function()use(&$v0,&$v1,&$w0){$f=$GLOBALS['f3'];return $f(...[$v0,$v1],...['b'=>$w0]);})();return $r;});
t(function(){$r=(function(){$f=new C5;return $f(...[],...['c'=>false,'b'=>'x','z'=>[1],'d'=>'x']);})();return $r;});
t(function(){$v0=1;$v1=1;$v2=1;$w0=0;$r=f6(...)($v0,$v1,$v2);return $r;});
t(function(){$v0=null;$v1=7;$r=(new C7($v0,$v1))->v;return $r;});
