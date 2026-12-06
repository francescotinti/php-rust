<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

class C0{function __invoke($a='d',string ...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
class C1{function __invoke(Traversable|array ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}}
class C2{public $v;function __construct(int|float $a,string &...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b];}}
class C3{public $v;function __construct(int|string $a,?string $b,self|float $c,array ...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c,$d];}}
class C4{public $v;function __construct(array ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a];}}
class C5{public $v;function __construct($a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a];}}
class C6{function __invoke(float|string $a=1.5,Traversable|array $b,int $c=3,&$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}}
$GLOBALS['f7']=function(Traversable|array $a=[],?int $b,$c,...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];};
t(function(){$w0=0;$w1=[1];$w2=2.5;$r=call_user_func_array(new C6,['a'=>&$w0,'d'=>&$w1,'b'=>&$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2];});
t(function(){$r=(function(){$f=new C1;return $f(...[],...[]);})();return $r;});
t(function(){$r=(new ReflectionClass('C2'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=(function(){$f=new C1;return $f(...[]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f7'],[[],true,'5']);return $r;});
t(function(){$v0=0;$v1=null;$r=(new C4(...[&$v0,&$v1],...[]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(new ReflectionClass('C2'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=call_user_func_array(new C1,[]);return $r;});
t(function(){$v0=1;$r=call_user_func(new C0,$v0);return $r;});
t(function(){$r=(new ReflectionClass('C5'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=(new C4())->v;return $r;});
t(function(){$r=(function(){$f=new C1;return $f(...[]);})();return $r;});
t(function(){$r=(new ReflectionClass('C5'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=(function(){$f=new C6;return $f();})();return $r;});
t(function(){$v0='5 apples';$w0=null;$r=(new C4(...[$v0],...['z'=>$w0]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=(new C3(...[],...[]))->v;return $r;});
t(function(){$r=(new C5(...[]))->v;return $r;});
t(function(){$r=(new C4(...[]))->v;return $r;});
t(function(){$r=call_user_func_array(new C6,[]);return $r;});
t(function(){$r=(new C4(...[],...[]))->v;return $r;});
t(function(){$r=(function(){$f=new C0;return $f(...[new ArrayObject([1])]);})();return $r;});
t(function(){$v0=false;$w0=7;$r=(new C2(...[&$v0],...['a'=>&$w0]))->v;return $r;});
t(function(){$r=(function(){$f=new C6;return $f(...[],...[]);})();return $r;});
t(function(){$v0=0;$r=(new C5(...[$v0]))->v;return $r;});
t(function(){$r=(new ReflectionClass('C4'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=(new C5(...[]))->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(...['5'],...[]);})();return $r;});
t(function(){$r=call_user_func(new C1);return $r;});
t(function(){$r=(new C3([1],false,null))->v;return $r;});
t(function(){$r=(new ReflectionClass('C5'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=(new C2(...['1.5','a'=>1,'z'=>1]))->v;return $r;});
t(function(){$r=call_user_func_array(new C1,[]);return $r;});
t(function(){$v0=1;$v1=[];$v2='x';$v3=1;$r=call_user_func_array(new C6,[&$v0,&$v1,&$v2,&$v3]);return $r;});
t(function(){$r=call_user_func(new C0,false);return $r;});
t(function(){$r=(new C4(...['z'=>true]))->v;return $r;});
t(function(){$w0='5';$r=(function()use(&$w0){$f=new C0;return $f(...['a'=>&$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=(new C2(...[],...['a'=>1]))->v;return $r;});
t(function(){$v0='x';$w0=true;$r=array_map(new C6,[$v0]);return $r;});
t(function(){$r=call_user_func_array(new C1,[[1],'1.5']);return $r;});
t(function(){$r=(function(){$f=new C1;return $f(...[]);})();return $r;});
