<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

class C0{static function m(bool ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}}
class C1{function m(?string $a,$b,$c='d',array ...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b,$c,$d];}}
class C2{function m(float $a=2.5,Traversable|array ...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b];}}
class C3{public $v;function __construct(?string $a=null,$b,$c='d',bool $d=false){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c,$d];}}
class C4{public $v;function __construct(float $a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a];}}
$GLOBALS['f5']=fn(?float ...$a)=>[$a];
class C6{function __invoke(int|string $a=4){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}}
$GLOBALS['f7']=fn(bool ...$a)=>[$a];
t(function(){$r=(new ReflectionClass('C3'))->newInstanceArgs([])->v;return $r;});
t(function(){$w0=2.5;$w1='1.5';$r=(function()use(&$w0,&$w1){$f=[new C2,'m'];return $f();})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f5']);return $r;});
t(function(){$v0='1.5';$r=call_user_func([new C1,'m'],$v0);return $r;});
t(function(){$r=(new C4(...[],...[]))->v;return $r;});
t(function(){$r=call_user_func($GLOBALS['f5']);return $r;});
t(function(){$r=(new C4(...[7,'z'=>new ArrayObject([1])]))->v;return $r;});
t(function(){$r=(new C4(y:2.5,a:[]))->v;return $r;});
t(function(){$r=(new C4(...[],...[]))->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(...[],...[]);})();return $r;});
t(function(){$v0=0;$w0=[1];$r=(function()use(&$v0,&$w0){$f=new C6;return $f(...[$v0],...['z'=>$w0]);})();return $r;});
t(function(){$r=(new C3(...[true,'1.5','b'=>false,'d'=>false,'a'=>new ArrayObject([1]),'c'=>2.5,'y'=>1]))->v;return $r;});
t(function(){$r=(new C3(...['1.5']))->v;return $r;});
t(function(){$r=C0::m(...[],...[]);return $r;});
t(function(){$v0=2.5;$r=(new C1)->m(...[&$v0],...[]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func($GLOBALS['f5']);return $r;});
t(function(){$r=(new C4(...['a'=>null]))->v;return $r;});
t(function(){$v0=true;$r=call_user_func(new C6,$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(new C4(...[]))->v;return $r;});
t(function(){$v0=false;$v1=2.5;$v2=1;$r=(new ReflectionClass('C3'))->newInstanceArgs([&$v0,&$v1,&$v2])->v;return $r;});
t(function(){$v0='1.5';$v1=true;$v2=1;$r=(function()use(&$v0,&$v1,&$v2){$f=[new C1,'m'];return $f($v0,$v1,$v2);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(...['z'=>2.5]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f();})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f7'],[]);return $r;});
t(function(){$v0=1;$v1=[1];$r=call_user_func_array($GLOBALS['f7'],[$v0,$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(new C1)->m(...['x',0,'a'=>false,'z'=>[1],'c'=>null]);return $r;});
t(function(){$w0=false;$r=(function()use(&$w0){$f=[new C1,'m'];return $f(...[],...['a'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=call_user_func_array([new C1,'m'],[]);return $r;});
t(function(){$r=(function(){$f='C0::m';return $f(...[0,true]);})();return $r;});
t(function(){$r=call_user_func_array([new C2,'m'],[[1]]);return $r;});
t(function(){$r=C0::m(...[],...[]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f5'],[]);return $r;});
t(function(){$r=call_user_func_array(new C6,['1.5']);return $r;});
t(function(){$v0='1.5';$r=call_user_func(new C6,$v0);return $r;});
t(function(){$r=(function(){$f=new C6;return $f('5 apples',null);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f();})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f5'],[]);return $r;});
t(function(){$r=(new ReflectionClass('C3'))->newInstanceArgs([7,2.5])->v;return $r;});
t(function(){$v0=null;$v1=7;$v2=false;$w0=true;$r=(new C3(...[&$v0,&$v1,&$v2,'a'=>&$w0]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0];});
