<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

function f0(int|string $a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}
class C1{static function m(int &...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}}
class C2{public $v;function __construct(string|float $a,int $b,float $c=2.5){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c];}}
function f3(?string $a=null,string|float $b,$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b,$c];}
class C4{function m(float $a=2.5,?float &...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
function f5(mixed $a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}
class C6{function __invoke(mixed $a,&$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
class C7{static function m(Traversable|array $a=[],?int ...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
t(function(){$w0=null;$r=call_user_func_array('C1::m',['a'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=array_map('f3',[7]);return $r;});
t(function(){$r=f5(...[7],...[]);return $r;});
t(function(){$v0=0;$v1=[];$r=(new ReflectionClass('C2'))->newInstanceArgs([&$v0,&$v1])->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=call_user_func_array([new C4,'m'],[]);return $r;});
t(function(){$r=(function(){$f=new C6;return $f(...[false,'1.5'],...['a'=>2.5]);})();return $r;});
t(function(){$r=call_user_func_array('C7::m',[false]);return $r;});
t(function(){$r=C1::m();return $r;});
t(function(){$r=f5(...)('1.5');return $r;});
t(function(){$v0='1.5';$v1='5';$v2=null;$r=(function()use(&$v0,&$v1,&$v2){$f=[new C4,'m'];return $f($v0,$v1,$v2);})();return $r;});
t(function(){$r=call_user_func_array('C7::m',[null,'a'=>[]]);return $r;});
t(function(){$v0='5 apples';$w0=[];$r=array_map('f5',[$v0]);return $r;});
t(function(){$r=C1::m(...[],...[]);return $r;});
t(function(){$v0=[];$r=(function()use(&$v0){$f=new C6;return $f(...[$v0],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=[1];$v1=0;$v2=0;$w0='5 apples';$r=(new C4)->m(...[$v0,$v1,$v2,'a'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0];});
t(function(){$w0=null;$w1=1;$r=array_map('f3',[new ArrayObject([1])]);return $r;});
t(function(){$r=call_user_func('C7::m','5 apples','x');return $r;});
t(function(){$r=call_user_func(new C6,[1],'1.5');return $r;});
t(function(){$r=f0(...[2.5,[],null]);return $r;});
t(function(){$r=C7::m(...[],...[]);return $r;});
t(function(){$w0=null;$r=(function()use(&$w0){$f='C7::m';return $f();})();return $r;});
t(function(){$w0=0;$r=C1::m(z:$w0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=(new ReflectionClass('C2'))->newInstanceArgs([true,'1.5','5 apples'])->v;return $r;});
t(function(){$r=(new C2(...['1.5'],...['a'=>7,'b'=>1]))->v;return $r;});
t(function(){$w0=7;$r=(function()use(&$w0){$f='C1::m';return $f(...[new ArrayObject([1])],...['z'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=(new C2(...[],...[]))->v;return $r;});
t(function(){$r=call_user_func([new C4,'m'],new ArrayObject([1]));return $r;});
t(function(){$r=f5(...[],...['a'=>[]]);return $r;});
t(function(){$r=C1::m(...[],...[]);return $r;});
t(function(){$r=(new C2(...[[],0]))->v;return $r;});
t(function(){$r=(function(){$f='f3';return $f(...[0]);})();return $r;});
t(function(){$r=call_user_func_array([new C4,'m'],[[1]]);return $r;});
t(function(){$v0=false;$v1=true;$v2=false;$w0='x';$w1=7;$r=(function()use(&$v0,&$v1,&$v2,&$w0,&$w1){$f=new C6;return $f(...[&$v0,&$v1,&$v2,new ArrayObject([1]),'a'=>&$w0,'b'=>&$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1];});
t(function(){$r=(new C4)->m(...[1],...[]);return $r;});
t(function(){$r=call_user_func_array(new C6,[]);return $r;});
t(function(){$r=call_user_func(new C6);return $r;});
t(function(){$r=(new C4)->m();return $r;});
t(function(){$r=call_user_func(new C6,[],'x');return $r;});
t(function(){$v0='5';$w0=0;$r=(function()use(&$v0,&$w0){$f='C7::m';return $f(...[$v0,'a'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=call_user_func_array('C7::m',[0,'a'=>7]);return $r;});
