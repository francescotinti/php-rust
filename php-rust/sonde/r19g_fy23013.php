<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

class C0{function m(?int $a,?float $b,array ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
function f1($a,mixed $b,$c,string|float $d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}
function f2(mixed $a=null,int $b=3){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}
class C3{function __invoke(...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}}
$GLOBALS['f4']=fn(?int $a,$b='d',?float ...$c)=>[$a,$b,$c];
class C5{public $v;function __construct(bool ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a];}}
class C6{function m(array $a=[9]){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}}
class C7{function m(?string $a=null,...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
t(function(){$r=(function(){$f=[new C7,'m'];return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func_array([new C7,'m'],[]);return $r;});
t(function(){$r=call_user_func_array('f1',[[],new ArrayObject([1])]);return $r;});
t(function(){$r=(new C0)->m(...[],...['b'=>1]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[],...[]);})();return $r;});
t(function(){$v0=true;$r=(function()use(&$v0){$f=[new C6,'m'];return $f(...[$v0],...[]);})();return $r;});
t(function(){$r=(new C5())->v;return $r;});
t(function(){$r=call_user_func([new C7,'m']);return $r;});
t(function(){$v0=2.5;$v1=[];$r=(function()use(&$v0,&$v1){$f='f2';return $f(...[$v0,$v1]);})();return $r;});
t(function(){$r=call_user_func_array([new C0,'m'],[[],[]]);return $r;});
t(function(){$w0=[];$r=f2(...['b'=>$w0]);return $r;});
t(function(){$v0=0;$r=call_user_func_array([new C6,'m'],[&$v0]);return $r;});
t(function(){$v0=false;$v1=true;$w0=2.5;$w1='5';$w2=1;$r=(function()use(&$v0,&$v1,&$w0,&$w1,&$w2){$f=$GLOBALS['f4'];return $f(...[$v0,$v1,'z'=>$w0,'b'=>$w1,'a'=>$w2]);})();return $r;});
t(function(){$r=(new C7)->m();return $r;});
t(function(){$r=call_user_func_array([new C7,'m'],['a'=>0]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f4'],[]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f4'],[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...['x',new ArrayObject([1]),false,new ArrayObject([1]),'a'=>'x']);})();return $r;});
t(function(){$v0='5 apples';$w0='1.5';$w1=false;$w2='1.5';$r=call_user_func_array([new C7,'m'],[$v0,'y'=>$w0,'z'=>$w1,'a'=>$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2];});
t(function(){$r=(new C6)->m('x');return $r;});
t(function(){$v0=false;$v1=1;$r=call_user_func_array($GLOBALS['f4'],[$v0,$v1]);return $r;});
t(function(){$r=(function(){$f='f2';return $f(...[new ArrayObject([1]),[]]);})();return $r;});
t(function(){$v0=1;$r=(function()use(&$v0){$f=new C3;return $f($v0);})();return $r;});
t(function(){$w0='5 apples';$r=(new C5(...['z'=>$w0]))->v;return $r;});
t(function(){$w0=[];$r=call_user_func([new C6,'m']);return $r;});
t(function(){$v0='5';$v1=false;$v2=1;$w0=[1];$r=call_user_func_array('f2',[$v0,$v1,$v2,'b'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0];});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f('1.5');})();return $r;});
t(function(){$r=call_user_func_array('f2',[]);return $r;});
t(function(){$r=(function(){$f='f2';return $f(2.5,false,0,'5');})();return $r;});
t(function(){$r=(new C5(...['y'=>new ArrayObject([1])]))->v;return $r;});
t(function(){$r=call_user_func(new C3);return $r;});
t(function(){$r=(function(){$f=new C3;return $f();})();return $r;});
t(function(){$r=call_user_func(new C3);return $r;});
t(function(){$v0='5';$r=(function()use(&$v0){$f=$GLOBALS['f4'];return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$w0=true;$r=(function()use(&$w0){$f=[new C7,'m'];return $f();})();return $r;});
t(function(){$r=(new ReflectionClass('C5'))->newInstanceArgs([])->v;return $r;});
t(function(){$v0=2.5;$w0='5 apples';$w1=true;$r=f1($v0,c:$w0,z:$w1);return $r;});
t(function(){$r=call_user_func_array(new C3,[]);return $r;});
t(function(){$r=call_user_func('f2');return $r;});
t(function(){$r=(function(){$f=[new C6,'m'];return $f(...[]);})();return $r;});
