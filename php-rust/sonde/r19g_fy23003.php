<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

$GLOBALS['f0']=function(string $a,?string ...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];};
class C1{function m(int|float &$a,float|string $b=1.5){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
class C2{function __invoke(...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}}
$GLOBALS['f3']=function(int $a=3,&...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b];};
function f4($a='d',?float $b=null,$c,float|string ...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}
class C5{public $v;function __construct(float $a,?int ...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b];}}
class C6{public $v;function __construct(bool $a,string|float $b,float $c=2.5){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c];}}
function f7(mixed ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a];}
t(function(){$r=call_user_func(new C2);return $r;});
t(function(){$r=call_user_func($GLOBALS['f3'],2.5);return $r;});
t(function(){$w0=[1];$r=(function()use(&$w0){$f=new C2;return $f(...['y'=>&$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=call_user_func_array([new C1,'m'],[]);return $r;});
t(function(){$r=call_user_func_array('f4',[]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f0'],[null,7,false,'a'=>false,'a'=>'x']);return $r;});
t(function(){$r=f4(...[1],...['z'=>0,'c'=>'5 apples','b'=>1]);return $r;});
t(function(){$w0=[];$w1='x';$r=call_user_func_array($GLOBALS['f3'],['a'=>&$w0,'z'=>&$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$r=(new C5(...['x']))->v;return $r;});
t(function(){$r=(new C1)->m(...['b'=>0,'a'=>'5 apples']);return $r;});
t(function(){$v0=true;$r=(function()use(&$v0){$f=$GLOBALS['f3'];return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...[]);})();return $r;});
t(function(){$r=(function(){$f='f4';return $f(...[[1],1],...[]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f3'],[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...['a'=>[]]);})();return $r;});
t(function(){$w0='x';$r=(function()use(&$w0){$f=$GLOBALS['f3'];return $f(...[],...['a'=>&$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=call_user_func([new C1,'m']);return $r;});
t(function(){$r=(function(){$f=[new C1,'m'];return $f(...[0,'1.5',0,false],...['b'=>true,'a'=>1,'z'=>'x']);})();return $r;});
t(function(){$w0='5 apples';$r=(function()use(&$w0){$f=[new C1,'m'];return $f(...['y'=>&$w0]);})();return $r;});
t(function(){$v0=0;$w0=null;$w1=7;$w2=2.5;$w3='x';$r=(new C6($v0,a:$w0,z:$w1,c:$w2,b:$w3))->v;return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f3'],[]);return $r;});
t(function(){$r=f4(...['5',[],2.5,'c'=>2.5,'y'=>'5','z'=>'5']);return $r;});
t(function(){$r=(function(){$f='f7';return $f(...['z'=>7]);})();return $r;});
t(function(){$v0=2.5;$v1=1;$r=call_user_func_array([new C1,'m'],[$v0,$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(function(){$f='f4';return $f();})();return $r;});
t(function(){$v0=[];$w0=[1];$r=call_user_func_array('f4',[$v0,new ArrayObject([1]),'c'=>$w0]);return $r;});
t(function(){$r=call_user_func_array(new C2,[]);return $r;});
t(function(){$r=(function(){$f=new C2;return $f(...['z'=>false]);})();return $r;});
t(function(){$v0=0;$v1=0;$w0=[1];$r=f7($v0,$v1,z:$w0);return $r;});
t(function(){$r=(new C5(...['a'=>[]]))->v;return $r;});
t(function(){$w0=[];$w1=false;$w2=false;$r=(new C5(...[],...['y'=>$w0,'a'=>$w1,'z'=>$w2]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2];});
t(function(){$r=(new C5(...[]))->v;return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f0'],[0,'a'=>'5','z'=>'x']);return $r;});
t(function(){$r=f4(7,null,false,'1.5',7,c:0,b:7,a:null);return $r;});
t(function(){$w0='5';$r=(function()use(&$w0){$f=$GLOBALS['f0'];return $f();})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=(new ReflectionClass('C5'))->newInstanceArgs([1])->v;return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f0'],['1.5','a'=>7]);return $r;});
t(function(){$r=(new C6(...[]))->v;return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f0'],[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(2.5);})();return $r;});
