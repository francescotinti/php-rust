<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

class C0{public $v;function __construct(float|string ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a];}}
class C1{public $v;function __construct(int|float $a=1,int|float $b=1,array $c,?string ...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c,$d];}}
function f2(mixed ...$a){$a=array_merge($a,['q'=>3]);$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);throw new Exception('b');return [$a];}
function f3(float $a,?int $b,string|float $c,?int ...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}
class C4{function m(int $a,?string $b,string $c,float ...$d){$d+=['z'=>2];$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);throw new Exception('b');return [$a,$b,$c,$d];}}
$GLOBALS['f5']=fn(?string ...$a)=>[$a];
$GLOBALS['f6']=fn($a='d',?float $b=null,?string ...$c)=>[$a,$b,$c];
class C7{function m(array $a=[9],float $b,int $c,int|float ...$d){unset($d);$d=[];$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}}
t(function(){$v0=null;$v1=1;$r=(new C0(...[$v0,$v1],...[]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=call_user_func_array('f3',[new ArrayObject([1]),new ArrayObject([1]),[],'c'=>false,'b'=>false,'a'=>1]);return $r;});
t(function(){$r=(new C7)->m(...[0,new ArrayObject([1])]);return $r;});
t(function(){$r=f2(...[]);return $r;});
t(function(){$r=call_user_func($GLOBALS['f5']);return $r;});
t(function(){$r=call_user_func_array([new C4,'m'],[]);return $r;});
t(function(){$r=call_user_func_array('f2',[]);return $r;});
t(function(){$v0=2.5;$v1=2.5;$v2=7;$r=(function()use(&$v0,&$v1,&$v2){$f=$GLOBALS['f6'];return $f(...[$v0,$v1,$v2]);})();return $r;});
t(function(){$v0=1;$v1=7;$v2=1;$v3=[1];$r=(function()use(&$v0,&$v1,&$v2,&$v3){$f=[new C7,'m'];return $f(...[&$v0,&$v1,&$v2,&$v3]);})();return $r;});
t(function(){$r=call_user_func_array('f3',['5']);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f6'],[true,'1.5']);return $r;});
t(function(){$r=f2();return $r;});
t(function(){$r=call_user_func($GLOBALS['f5']);return $r;});
t(function(){$v0='1.5';$v1='5';$w0='x';$w1=0;$w2=[];$w3=0;$r=call_user_func([new C4,'m'],$v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1,$w2,$w3];});
t(function(){$r=(new C0(...[],...[]))->v;return $r;});
t(function(){$v0=7;$r=array_map($GLOBALS['f6'],[$v0]);return $r;});
t(function(){$r=(new C0(...['5','1.5'],...[]))->v;return $r;});
t(function(){$v0='5';$v1=null;$r=(function()use(&$v0,&$v1){$f=$GLOBALS['f6'];return $f(...[$v0,$v1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=call_user_func_array('f3',[true,2.5,'5']);return $r;});
t(function(){$r=(new C0(...[]))->v;return $r;});
t(function(){$r=f2(...)();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f6'],[]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f6'],['5',true]);return $r;});
t(function(){$w0=7;$r=(new C0(...[],...['z'=>&$w0]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$w0='1.5';$w1=[];$r=call_user_func_array($GLOBALS['f5'],['z'=>$w0,'y'=>$w1]);return $r;});
t(function(){$r=(new C0())->v;return $r;});
t(function(){$r=(function(){$f='f3';return $f(...[null,'x']);})();return $r;});
t(function(){$r=(new ReflectionClass('C0'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(...[],...[]);})();return $r;});
t(function(){$v0=1;$v1=1;$r=(new C4)->m(...[$v0,$v1],...[]);return $r;});
t(function(){$w0=true;$w1=null;$w2='5';$w3=2.5;$r=call_user_func_array($GLOBALS['f6'],['y'=>&$w0,'z'=>&$w1,'a'=>&$w2,'b'=>&$w3]);return $r;});
t(function(){$v1=1;$v2='5';$w0=false;$w1='1.5';$w2=false;$w3='5';$r=(function()use(&$v1,&$v2,&$w0,&$w1,&$w2,&$w3){$f=[new C7,'m'];return $f(...[new ArrayObject([1]),$v1,$v2,'a'=>$w0,'c'=>$w1,'b'=>$w2,'z'=>$w3]);})();return $r;});
t(function(){$r=(function(){$f=[new C7,'m'];return $f(...[],...['c'=>[],'b'=>'x']);})();return $r;});
t(function(){$r=(function(){$f='f2';return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f=[new C4,'m'];return $f(1);})();return $r;});
t(function(){$r=(new C7)->m(...[]);return $r;});
t(function(){$r=(new C7)->m(2.5,1);return $r;});
t(function(){$r=f2(...)();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f();})();return $r;});
t(function(){$r=(function(){$f=[new C7,'m'];return $f();})();return $r;});
