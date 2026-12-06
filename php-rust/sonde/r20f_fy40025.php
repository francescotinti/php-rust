<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

class C0{public $v;function __construct(?int ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a];}}
class C1{public $v;function __construct(float|string ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a];}}
function f2(mixed $a,mixed ...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}
class C3{public $v;function __construct(...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a];}}
$GLOBALS['f4']=function(float|string ...$a){unset($a);$a=[];$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];};
function f5(string ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}
class C6{function m(?string ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a];}}
class C7{public $v;function __construct(bool $a,int|float ...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b];}}
t(function(){$r=(new C6)->m(...[],...[]);return $r;});
t(function(){$r=f5(...[]);return $r;});
t(function(){$r=(new C3(...[],...[]))->v;return $r;});
t(function(){$w0=2.5;$r=(function()use(&$w0){$f=$GLOBALS['f4'];return $f(...['z'=>&$w0]);})();return $r;});
t(function(){$r=(new ReflectionClass('C7'))->newInstanceArgs(['5 apples'])->v;return $r;});
t(function(){$r=(new C7([]))->v;return $r;});
t(function(){$v0=7;$r=(new C7(...[&$v0]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(new ReflectionClass('C7'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=(new C3(...[],...[]))->v;return $r;});
t(function(){$r=call_user_func_array('f2',[7]);return $r;});
t(function(){$r=(function(){$f=[new C6,'m'];return $f(...[]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f4'],[]);return $r;});
t(function(){$r=(new ReflectionClass('C0'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=(new C6)->m(...[]);return $r;});
t(function(){$r=call_user_func($GLOBALS['f4']);return $r;});
t(function(){$v0='x';$r=(new C7(...[$v0],...[]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f='f5';return $f();})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[]);})();return $r;});
t(function(){$v0='5';$v1='x';$r=(new C0(...[$v0,$v1],...[]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=f2();return $r;});
t(function(){$r=array_map('f2',[false]);return $r;});
t(function(){$r=(function(){$f='f5';return $f(...[0]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[]);})();return $r;});
t(function(){$r=(new C0(...[]))->v;return $r;});
t(function(){$w0='1.5';$r=(new C6)->m(...[],...['z'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=(new C0())->v;return $r;});
t(function(){$r=(new C1(...[],...[]))->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[]);})();return $r;});
t(function(){$r=(new C7(...[[]]))->v;return $r;});
t(function(){$r=(new C0(...[],...[]))->v;return $r;});
t(function(){$r=(new ReflectionClass('C1'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=call_user_func_array([new C6,'m'],[]);return $r;});
t(function(){$r=(new C7(...[7]))->v;return $r;});
t(function(){$r=array_map('f2',['x']);return $r;});
t(function(){$r=call_user_func_array([new C6,'m'],[]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f4'],[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[]);})();return $r;});
t(function(){$r=call_user_func([new C6,'m']);return $r;});
t(function(){$r=call_user_func([new C6,'m'],1);return $r;});
t(function(){$v0='5';$r=call_user_func_array('f2',[&$v0]);return $r;});
