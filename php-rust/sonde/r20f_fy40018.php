<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

function f0(float $a=2.5,int ...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}
$GLOBALS['f1']=fn(?int $a,int|string $b,float $c=2.5)=>[$a,$b,$c];
class C2{public $v;function __construct(string ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a];}}
class C3{public $v;function __construct(array $a,$b,&$c,...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c,$d];}}
$GLOBALS['f4']=function(int|float $a=1,mixed ...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];};
class C5{function __invoke(string $a,float|string ...$b){$b+=['z'=>2];$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);throw new Exception('b');return [$a,$b];}}
function f6($a,Traversable|array ...$b){$b[]=7;$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}
function f7(float $a=2.5,?float &$b,bool ...$c){$c=array_merge($c,['q'=>3]);$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}
t(function(){$w0=[];$w1='5 apples';$r=f6(z:$w0,y:$w1);return $r;});
t(function(){$w0=7;$r=(function()use(&$w0){$f=$GLOBALS['f4'];return $f(...['a'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(...[]);})();return $r;});
t(function(){$r=(function(){$f='f7';return $f();})();return $r;});
t(function(){$r=(new ReflectionClass('C3'))->newInstanceArgs([])->v;return $r;});
t(function(){$v0=[];$r=f7($v0);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f4'],['5 apples']);return $r;});
t(function(){$r=(new ReflectionClass('C2'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=(new C3(true,'1.5',new ArrayObject([1]),z:'5 apples',c:7,y:7,b:'1.5'))->v;return $r;});
t(function(){$r=f6(...)();return $r;});
t(function(){$r=(new C3())->v;return $r;});
t(function(){$r=(new C3(...['5 apples','5'],...[]))->v;return $r;});
t(function(){$v0=0;$r=(function()use(&$v0){$f='f7';return $f(...[$v0],...['a'=>new ArrayObject([1])]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f=new C5;return $f(...[]);})();return $r;});
t(function(){$r=(new C3('x',[1]))->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[]);})();return $r;});
t(function(){$r=(new ReflectionClass('C3'))->newInstanceArgs([[]])->v;return $r;});
t(function(){$r=(new C2(...[]))->v;return $r;});
t(function(){$v0=[1];$v1=[];$r=call_user_func_array($GLOBALS['f4'],[$v0,$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(new ReflectionClass('C2'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=f0();return $r;});
t(function(){$v0=1;$r=(new C3($v0))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(new ReflectionClass('C3'))->newInstanceArgs([[1],[]])->v;return $r;});
t(function(){$r=(new C2(...[],...[]))->v;return $r;});
t(function(){$r=(new C3(...[2.5,null,'c'=>false,'b'=>1]))->v;return $r;});
t(function(){$r=(new C3(...[false,[]],...[]))->v;return $r;});
t(function(){$v1=true;$r=call_user_func_array($GLOBALS['f1'],[new ArrayObject([1]),$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1];});
t(function(){$w0=0;$r=(new ReflectionClass('C2'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=(function(){$f=new C5;return $f(...[]);})();return $r;});
t(function(){$v0=false;$v1=null;$w0=false;$w1='x';$r=(new C3(...[$v0,$v1,'a'=>$w0,'z'=>$w1]))->v;return $r;});
t(function(){$r=f7(...[],...[]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f1'],[7,'1.5','x','z'=>true]);return $r;});
t(function(){$v0=1;$r=f0($v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func_array(new C5,[false]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[false],...[]);})();return $r;});
t(function(){$r=(function(){$f='f7';return $f(...[false,null,'a'=>'5']);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[false]);})();return $r;});
t(function(){$r=(function(){$f='f0';return $f(...[false]);})();return $r;});
t(function(){$r=(function(){$f='f6';return $f([]);})();return $r;});
t(function(){$r=(function(){$f=new C5;return $f();})();return $r;});
