<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

class C0{public $v;function __construct(bool $a,$b='d',float $c=2.5,&...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c,$d];}}
class C1{function m(string $a='s',bool $b,mixed $c=null,int|float ...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}}
class C2{static function m(Traversable|array $a,int|string $b,Traversable|array $c=[],&$d='d'){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}}
class C3{static function m(?float $a,$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
$GLOBALS['f4']=fn(?string ...$a)=>[$a];
class C5{function m(bool $a,Traversable|array $b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
function f6(string &$a,int|float $b,string|float $c,float $d=2.5){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}
class C7{function m(?string ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}}
t(function(){$r=C2::m(...[false,0,7]);return $r;});
t(function(){$r=(new C0(c:null,a:7))->v;return $r;});
t(function(){$v0=7;$w0=false;$r=(function()use(&$v0,&$w0){$f='C3::m';return $f(...[&$v0],...['b'=>&$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=(function(){$f='C3::m';return $f(...[],...[]);})();return $r;});
t(function(){$v0='x';$r=C3::m($v0);return $r;});
t(function(){$v0=null;$w0='1.5';$w1=[];$w2=[];$w3=7;$w4='5 apples';$r=(new C0(...[$v0,'a'=>$w0,'z'=>$w1,'b'=>$w2,'y'=>$w3,'c'=>$w4]))->v;return $r;});
t(function(){$r=(function(){$f='C2::m';return $f(...['1.5',[],true]);})();return $r;});
t(function(){$w0='5';$w1=null;$w2='x';$r=(new ReflectionClass('C0'))->newInstanceArgs([])->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2];});
t(function(){$v0='x';$v1='5 apples';$v2='5 apples';$v3='5';$r=(function()use(&$v0,&$v1,&$v2,&$v3){$f=[new C1,'m'];return $f(...[$v0,$v1,$v2,$v3]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3];});
t(function(){$w0=[];$r=call_user_func_array([new C7,'m'],['z'=>$w0]);return $r;});
t(function(){$v0='x';$v1='5';$r=(new C5)->m(...[$v0,$v1]);return $r;});
t(function(){$v0='x';$w0=[];$w1=2.5;$r=(new C0(...[&$v0],...['z'=>&$w0,'a'=>&$w1]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$r=call_user_func_array('C2::m',[]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f4'],[]);return $r;});
t(function(){$r=(new C0(0,[]))->v;return $r;});
t(function(){$r=(new ReflectionClass('C0'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=call_user_func_array([new C1,'m'],[]);return $r;});
t(function(){$v0='5';$v1=[];$v2=true;$v3='1.5';$r=(function()use(&$v0,&$v1,&$v2,&$v3){$f='C2::m';return $f(...[$v0,$v1,$v2,$v3]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3];});
t(function(){$v0=7;$w1=[];$w2=true;$w3='1.5';$r=call_user_func_array('C2::m',[$v0,new ArrayObject([1]),'y'=>new ArrayObject([1]),'d'=>$w1,'b'=>$w2,'a'=>$w3]);return $r;});
t(function(){$r=f6(...)([],[]);return $r;});
t(function(){$r=C3::m(...[],...[]);return $r;});
t(function(){$v0=1;$v1='5';$v2=1;$w0='x';$r=(new C0(...[$v0,$v1,$v2],...['z'=>$w0]))->v;return $r;});
t(function(){$r=f6(...)('1.5',true);return $r;});
t(function(){$v0='1.5';$v1=null;$v2='x';$w0=[];$r=call_user_func_array('C3::m',[$v0,$v1,$v2,'a'=>$w0]);return $r;});
t(function(){$v0=[];$r=(function()use(&$v0){$f=[new C7,'m'];return $f(...[$v0]);})();return $r;});
t(function(){$r=(new C0(...['a'=>false,'b'=>0]))->v;return $r;});
t(function(){$v0=[1];$v1=[];$r=call_user_func('C2::m',$v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v1=[];$v2='5 apples';$r=call_user_func_array('C3::m',[new ArrayObject([1]),&$v1,&$v2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1,$v2];});
t(function(){$r=call_user_func_array([new C7,'m'],['z'=>false]);return $r;});
t(function(){$v0='5';$v1='1.5';$r=(new C0(...[$v0,$v1]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=call_user_func_array([new C7,'m'],[]);return $r;});
t(function(){$r=C3::m([]);return $r;});
t(function(){$v0=1;$r=array_map([new C5,'m'],[$v0]);return $r;});
t(function(){$r=(new C7)->m();return $r;});
t(function(){$r=(function(){$f=[new C7,'m'];return $f([]);})();return $r;});
t(function(){$r=(function(){$f='C2::m';return $f(...[null,'1.5','5 apples']);})();return $r;});
t(function(){$v0=1;$v1='5 apples';$r=C3::m(...[&$v0,&$v1],...[]);return $r;});
t(function(){$w0='x';$w2='1.5';$w3=7;$r=(function()use(&$w0,&$w2,&$w3){$f='C2::m';return $f(...[],...['b'=>$w0,'d'=>new ArrayObject([1]),'z'=>$w2,'a'=>$w3]);})();return $r;});
t(function(){$r=C3::m(...[7,0],...['z'=>'x','a'=>null]);return $r;});
t(function(){$r=(new ReflectionClass('C0'))->newInstanceArgs(['x',1])->v;return $r;});
