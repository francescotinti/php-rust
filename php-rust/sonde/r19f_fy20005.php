<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

function f0(mixed $a,int|float $b,?int $c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}
$GLOBALS['f1']=function(int &$a=3){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$a='M';yield [$a];};
class C2{static function m($a,string $b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
class C3{function m(float|string $a,?string $b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b];}}
class C4{public $v;function __construct(bool $a=false,Traversable|array $b=[],int|string $c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c];}}
function f5(?float $a=null){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}
class C6{static function m($a='d'){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}}
class C7{function m($a,float|string $b=1.5,$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
t(function(){$v0=2.5;$v1='5';$w0=0;$r=C2::m(...[$v0,$v1],...['b'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$r=(new C4(...[],...['z'=>'5','c'=>'5 apples']))->v;return $r;});
t(function(){$r=(function(){$f='C2::m';return $f();})();return $r;});
t(function(){$w0=false;$w1='5';$r=C2::m(...['b'=>&$w0,'a'=>&$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$r=(function(){$f='C6::m';return $f(...[]);})();return $r;});
t(function(){$r=(function(){$f=[new C3,'m'];return $f(...[0],...['b'=>'5']);})();return $r;});
t(function(){$r=(new C4(a:false))->v;return $r;});
t(function(){$r=(function(){$f='C2::m';return $f(...[]);})();return $r;});
t(function(){$r=C6::m(...['5','a'=>false]);return $r;});
t(function(){$v0=0;$v1=1;$v2='5';$r=(new ReflectionClass('C4'))->newInstanceArgs([&$v0,&$v1,&$v2])->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$v0='5';$v1=7;$w0=true;$w1=[];$w2=[];$w3=0;$r=(function()use(&$v0,&$v1,&$w0,&$w1,&$w2,&$w3){$f='C2::m';return $f($v0,$v1);})();return $r;});
t(function(){$v1=1;$v2=null;$w0='1.5';$w1=2.5;$w2=null;$w3=[];$r=f0(...[new ArrayObject([1]),&$v1,&$v2,'c'=>&$w0,'y'=>&$w1,'a'=>&$w2,'b'=>&$w3]);return $r;});
t(function(){$v0=[];$v1='5 apples';$v2=[1];$r=(function()use(&$v0,&$v1,&$v2){$f=[new C3,'m'];return $f(...[$v0,$v1,$v2]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(...[]);})();return $r;});
t(function(){$r=C2::m(...[1,true],...[]);return $r;});
t(function(){$v0=[];$r=array_map('f5',[$v0]);return $r;});
t(function(){$r=(function(){$f='C2::m';return $f();})();return $r;});
t(function(){$r=(function(){$f='C2::m';return $f(...[]);})();return $r;});
t(function(){$r=(function(){$f='f0';return $f(1,'x',2.5);})();return $r;});
t(function(){$v0=[1];$v1='x';$v2='1.5';$v3=2.5;$r=(function()use(&$v0,&$v1,&$v2,&$v3){$f=[new C3,'m'];return $f($v0,$v1,$v2,$v3);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3];});
t(function(){$r=(function(){$f=[new C3,'m'];return $f(false);})();return $r;});
t(function(){$r=C2::m(new ArrayObject([1]),'x');return $r;});
t(function(){$r=call_user_func_array([new C7,'m'],[false,0]);return $r;});
t(function(){$v0='5';$w0='5';$r=C6::m(...[$v0],...['a'=>$w0]);return $r;});
t(function(){$v0=true;$r=(new C7)->m(...[&$v0]);return $r;});
t(function(){$v0=7;$r=(function()use(&$v0){$f=[new C3,'m'];return $f(...[&$v0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(new C4(...[],...[]))->v;return $r;});
t(function(){$v0='5 apples';$v1='x';$v2='5';$w0=1;$r=(new C7)->m(...[$v0,$v1,$v2,'c'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0];});
t(function(){$r=call_user_func_array('C6::m',[]);return $r;});
t(function(){$r=call_user_func_array('C2::m',[]);return $r;});
t(function(){$r=f5(...)();return $r;});
t(function(){$r=(function(){$f=[new C7,'m'];return $f(...[],...[]);})();return $r;});
t(function(){$v0=7;$v1=null;$w0=2.5;$r=call_user_func('C2::m',$v0,$v1);return $r;});
t(function(){$r=f0(...[true,new ArrayObject([1]),'5','a'=>'5 apples','a'=>false]);return $r;});
t(function(){$v0='5';$v1=[1];$r=(new C7)->m(...[$v0,$v1]);return $r;});
t(function(){$r=call_user_func_array([new C3,'m'],[]);return $r;});
t(function(){$r=call_user_func([new C3,'m']);return $r;});
t(function(){$r=f0(...[null,1,'b'=>new ArrayObject([1]),'z'=>'1.5']);return $r;});
t(function(){$r=(new C4(...[]))->v;return $r;});
t(function(){$r=(new C4(...[[1],'5 apples',null,'a'=>7,'c'=>true,'b'=>[]]))->v;return $r;});
