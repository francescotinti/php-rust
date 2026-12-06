<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

class C0{public $v;function __construct(float|string $a,?string $b=null,float &...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c];}}
function f1(bool ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a];}
function f2($a='d'){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}
$GLOBALS['f3']=fn(string ...$a)=>[$a];
class C4{function __invoke(int|string $a,?int $b,?string $c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
$GLOBALS['f5']=function(string $a,float $b=2.5,$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];};
$GLOBALS['f6']=function($a,$b='d'){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];};
class C7{function __invoke(int|float $a,bool &$b=false,int|float &...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
t(function(){$r=call_user_func_array('f2',[]);return $r;});
t(function(){$v0=[];$r=call_user_func_array($GLOBALS['f3'],[&$v0,new ArrayObject([1])]);return $r;});
t(function(){$r=(function(){$f=new C7;return $f();})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f5'],[false]);return $r;});
t(function(){$v0=0;$r=call_user_func_array(new C4,[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0='5';$v1='5';$v2=true;$r=call_user_func_array(new C4,[$v0,$v1,$v2]);return $r;});
t(function(){$r=(new C0())->v;return $r;});
t(function(){$v0='x';$w0=2.5;$w1='1.5';$r=(function()use(&$v0,&$w0,&$w1){$f=$GLOBALS['f6'];return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$r=call_user_func_array($GLOBALS['f3'],[]);return $r;});
t(function(){$w0=[];$w1='x';$r=call_user_func(new C7);return $r;});
t(function(){$r=f1('x',z:'5 apples');return $r;});
t(function(){$v0=null;$v1=false;$w0=false;$r=(function()use(&$v0,&$v1,&$w0){$f=$GLOBALS['f6'];return $f($v0,$v1);})();return $r;});
t(function(){$r=call_user_func_array(new C4,[new ArrayObject([1]),'1.5',false,0]);return $r;});
t(function(){$r=(function(){$f='f1';return $f(...[],...[]);})();return $r;});
t(function(){$w0=null;$r=(function()use(&$w0){$f=$GLOBALS['f3'];return $f();})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...[]);})();return $r;});
t(function(){$v0=null;$r=(new C0(...[$v0]))->v;return $r;});
t(function(){$v1=1;$r=(function()use(&$v1){$f='f1';return $f(new ArrayObject([1]),$v1);})();return $r;});
t(function(){$r=(new C0(...[],...[]))->v;return $r;});
t(function(){$v0=[];$v1=[1];$w0=[];$r=(new C0($v0,$v1,a:$w0))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$r=(function(){$f='f1';return $f();})();return $r;});
t(function(){$v0=7;$r=(function()use(&$v0){$f=$GLOBALS['f6'];return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v1=[];$v2=7;$v3=[1];$w0=1;$w1=[1];$r=call_user_func_array($GLOBALS['f5'],[new ArrayObject([1]),&$v1,&$v2,&$v3,'b'=>&$w0,'c'=>&$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1,$v2,$v3,$w0,$w1];});
t(function(){$v0=false;$v1='5';$v2=0;$w0=[1];$w1=[];$w2=0;$r=call_user_func($GLOBALS['f5'],$v0,$v1,$v2);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1,$w2];});
t(function(){$v0='5';$v1=null;$v2=1;$v3='x';$v4='x';$w0=0;$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$v4,&$w0){$f=$GLOBALS['f5'];return $f(...[&$v0,&$v1,&$v2,&$v3,&$v4],...['a'=>&$w0]);})();return $r;});
t(function(){$r=call_user_func_array('f1',[]);return $r;});
t(function(){$r=call_user_func('f1');return $r;});
t(function(){$r=(new ReflectionClass('C0'))->newInstanceArgs([1])->v;return $r;});
t(function(){$v0=1;$r=(function()use(&$v0){$f=$GLOBALS['f5'];return $f(...[&$v0],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$w0=1;$r=(function()use(&$w0){$f='f1';return $f(...['y'=>&$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=f1();return $r;});
t(function(){$v0=[1];$v1=false;$w0='x';$r=(new ReflectionClass('C0'))->newInstanceArgs([&$v0,&$v1])->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$r=f1(...[],...[]);return $r;});
t(function(){$w0=7;$w1=7;$w2=7;$r=call_user_func_array(new C7,['z'=>$w0,'b'=>$w1,'a'=>$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2];});
t(function(){$r=call_user_func($GLOBALS['f6'],'5 apples',new ArrayObject([1]));return $r;});
t(function(){$v0=null;$v2=1;$r=(function()use(&$v0,&$v2){$f=new C4;return $f(...[$v0,new ArrayObject([1]),$v2]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v2];});
t(function(){$w0=0;$r=call_user_func_array($GLOBALS['f6'],['a'=>$w0]);return $r;});
t(function(){$r=f2(a:'x');return $r;});
t(function(){$v0=true;$v1='x';$r=call_user_func(new C7,$v0,$v1);return $r;});
t(function(){$v0=false;$v2=7;$r=call_user_func($GLOBALS['f5'],$v0,new ArrayObject([1]),$v2);return $r;});
