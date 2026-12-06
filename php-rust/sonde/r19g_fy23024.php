<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

class C0{function m($a,int|float $b=1,float|string $c=1.5,...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}}
$GLOBALS['f1']=fn(mixed $a,?string $b,string &...$c)=>[$a,$b,$c];
class C2{function m(int|string $a=4,int|string ...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
$GLOBALS['f3']=function(?float &$a=null,string $b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];};
class C4{#[\Deprecated("d4")] function m(...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}}
class C5{function __invoke(float $a=2.5,mixed ...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
class C6{public $v;function __construct(?float $a=null,...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b];}}
$GLOBALS['f7']=fn(int|float $a,Traversable|array &$b,$c)=>[$a,$b,$c];
t(function(){$v0='1.5';$v1=7;$v2=[];$r=(new C0)->m(...[&$v0,&$v1,&$v2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=(new C0)->m(...[],...['b'=>'5 apples','a'=>2.5]);return $r;});
t(function(){$v0='x';$r=(new ReflectionClass('C6'))->newInstanceArgs([$v0])->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0='1.5';$v1='5 apples';$r=call_user_func_array($GLOBALS['f1'],[$v0,$v1]);return $r;});
t(function(){$r=(new C4)->m(...[false,0],...['z'=>new ArrayObject([1])]);return $r;});
t(function(){$v0=7;$r=array_map([new C0,'m'],[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(new C6(...[],...[]))->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f();})();return $r;});
t(function(){$r=(function(){$f=new C5;return $f(...['1.5']);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f();})();return $r;});
t(function(){$r=(function(){$f=[new C4,'m'];return $f(...[]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f1'],[[],new ArrayObject([1]),'z'=>'5','a'=>false]);return $r;});
t(function(){$r=array_map(new C5,[false]);return $r;});
t(function(){$v0='x';$r=(new C0)->m($v0);return $r;});
t(function(){$v0='1.5';$r=call_user_func([new C2,'m'],$v0);return $r;});
t(function(){$w0=[1];$w1=2.5;$r=call_user_func_array(new C5,['a'=>&$w0,'y'=>&$w1]);return $r;});
t(function(){$v0=2.5;$r=call_user_func([new C2,'m'],$v0);return $r;});
t(function(){$r=call_user_func([new C0,'m'],'5',7,1,[1],'5');return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f1'],[]);return $r;});
t(function(){$v0=true;$w0=[1];$w1=false;$r=(new C2)->m(...[$v0],...['a'=>$w0,'a'=>$w1]);return $r;});
t(function(){$w0=7;$w1=7;$w2=1;$r=call_user_func($GLOBALS['f7']);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2];});
t(function(){$r=call_user_func_array(new C5,[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f();})();return $r;});
t(function(){$r=(new C4)->m(...[],...[]);return $r;});
t(function(){$v1=null;$r=call_user_func_array($GLOBALS['f7'],[new ArrayObject([1]),&$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1];});
t(function(){$r=(new C6())->v;return $r;});
t(function(){$r=call_user_func($GLOBALS['f3']);return $r;});
t(function(){$r=(function(){$f=new C5;return $f(...[0]);})();return $r;});
t(function(){$r=(function(){$f=[new C0,'m'];return $f(...['5 apples','5 apples'],...[]);})();return $r;});
t(function(){$r=(new C4)->m();return $r;});
t(function(){$v0=null;$v1=false;$r=(function()use(&$v0,&$v1){$f=$GLOBALS['f7'];return $f(...[$v0,$v1],...[]);})();return $r;});
t(function(){$v0=false;$w0=true;$r=(new C0)->m($v0,a:$w0);return $r;});
t(function(){$w0=2.5;$w1='5';$w2=7;$w3=2.5;$r=call_user_func_array([new C0,'m'],['z'=>&$w0,'b'=>&$w1,'c'=>&$w2,'a'=>&$w3]);return $r;});
t(function(){$r=call_user_func($GLOBALS['f1']);return $r;});
t(function(){$r=(new ReflectionClass('C6'))->newInstanceArgs([[]])->v;return $r;});
t(function(){$r=(function(){$f=[new C0,'m'];return $f(...[]);})();return $r;});
t(function(){$v0=1;$v1=0;$v2=1;$w0=7;$w1=null;$r=(function()use(&$v0,&$v1,&$v2,&$w0,&$w1){$f=[new C0,'m'];return $f(...[$v0,$v1,$v2],...['b'=>$w0,'a'=>$w1]);})();return $r;});
t(function(){$r=(function(){$f=[new C2,'m'];return $f(...[]);})();return $r;});
t(function(){$v0=true;$w0=0;$w1='1.5';$r=(function()use(&$v0,&$w0,&$w1){$f=$GLOBALS['f1'];return $f($v0);})();return $r;});
t(function(){$v0=1;$v1=null;$r=(function()use(&$v0,&$v1){$f=[new C2,'m'];return $f($v0,$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
