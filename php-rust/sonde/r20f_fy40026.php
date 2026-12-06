<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

$GLOBALS['f0']=fn(...$a)=>[$a];
class C1{static function m(?float $a,bool $b,?float $c=null,bool ...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}}
function f2($a='d',$b,int|float $c,...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b,$c,$d];}
$GLOBALS['f3']=fn(int $a=3,int|string $b=4,bool ...$c)=>[$a,$b,$c];
class C4{public $v;function __construct(?int &$a,$b,$c='d',float ...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c,$d];}}
$GLOBALS['f5']=function(int|string $a=4,...$b){$b+=['z'=>2];$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);throw new Exception('b');return [$a,$b];};
class C6{function __invoke(string|float &$a,?string ...$b){$b['k']=5;$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b];}}
$GLOBALS['f7']=fn(string|float $a,Traversable|array $b=[],float &...$c)=>[$a,$b,$c];
t(function(){$r=call_user_func($GLOBALS['f0'],'x');return $r;});
t(function(){$r=array_map($GLOBALS['f5'],[0]);return $r;});
t(function(){$r=array_map(new C6,['x']);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(...[new ArrayObject([1])]);})();return $r;});
t(function(){$v0=[1];$r=(function()use(&$v0){$f=new C6;return $f(...[$v0]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f0'],[]);return $r;});
t(function(){$r=call_user_func($GLOBALS['f7'],2.5);return $r;});
t(function(){$r=call_user_func_array(new C6,[]);return $r;});
t(function(){$v0=1;$r=call_user_func_array($GLOBALS['f7'],[&$v0]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(...[],...[]);})();return $r;});
t(function(){$v0=2.5;$v1=0;$v2=true;$r=(function()use(&$v0,&$v1,&$v2){$f='f2';return $f(...[&$v0,&$v1,&$v2]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f7'],[]);return $r;});
t(function(){$w0=null;$r=call_user_func_array($GLOBALS['f3'],['b'=>$w0,'a'=>new ArrayObject([1])]);return $r;});
t(function(){$v0=0;$v1=1;$r=(function()use(&$v0,&$v1){$f=$GLOBALS['f3'];return $f($v0,$v1);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f3'],['1.5']);return $r;});
t(function(){$r=(new C4(...[[],'5',new ArrayObject([1])],...['a'=>1,'b'=>false]))->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f7']);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...[1,'a'=>new ArrayObject([1])]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(...[],...[]);})();return $r;});
t(function(){$v0='x';$r=(function()use(&$v0){$f=new C6;return $f(...[$v0]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f7'],[]);return $r;});
t(function(){$w0=[1];$w1=2.5;$r=(function()use(&$w0,&$w1){$f=$GLOBALS['f7'];return $f(...[],...['a'=>$w0,'b'=>$w1]);})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f3'],0,true,0,'5 apples');return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f('5 apples',true);})();return $r;});
t(function(){$v0=false;$v1=0;$r=call_user_func(new C6,$v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$w0='x';$r=call_user_func_array('f2',['b'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$w0=null;$w1=false;$r=(function()use(&$w0,&$w1){$f=new C6;return $f(...[],...['a'=>$w0,'z'=>$w1]);})();return $r;});
t(function(){$v0='5';$v1=1;$v2=false;$w0=false;$r=call_user_func(new C6,$v0,$v1,$v2);return $r;});
t(function(){$r=(function(){$f=new C6;return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func_array('f2',[[1],'b'=>true]);return $r;});
t(function(){$r=(function(){$f='f2';return $f(...[1],...[]);})();return $r;});
t(function(){$r=(function(){$f='f2';return $f(...['1.5',null,'5 apples'],...[]);})();return $r;});
t(function(){$r=call_user_func_array('C1::m',['a'=>'x','b'=>0,'c'=>false]);return $r;});
t(function(){$r=call_user_func($GLOBALS['f0']);return $r;});
t(function(){$w0=[1];$r=call_user_func('C1::m');return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$v0=[1];$v1='5';$v2='1.5';$w0=2.5;$w1=true;$r=(function()use(&$v0,&$v1,&$v2,&$w0,&$w1){$f='C1::m';return $f(...[$v0,$v1,$v2],...['b'=>$w0,'a'=>$w1]);})();return $r;});
t(function(){$r=f2(...[],...[]);return $r;});
t(function(){$r=C1::m(a:new ArrayObject([1]),c:7,b:'5 apples');return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f0'],[]);return $r;});
