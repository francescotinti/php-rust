<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

$GLOBALS['f0']=fn(float $a=2.5,?float &$b,float|string $c)=>[$a,$b,$c];
class C1{public $v;function __construct(float|string $a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a];}}
$GLOBALS['f2']=fn(array $a,mixed $b,bool $c=false,int|string $d)=>[$a,$b,$c,$d];
class C3{function __invoke($a='d',string|float &$b='d'){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
function f4(Traversable|array $a=[]){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}
class C5{public $v;function __construct(string $a,int|float $b,Traversable|array $c,float $d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c,$d];}}
$GLOBALS['f6']=fn(array $a,mixed $b,?float $c=null,string $d)=>[$a,$b,$c,$d];
class C7{static function m(Traversable|array $a,int|float $b,array $c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
t(function(){$r=(new ReflectionClass('C5'))->newInstanceArgs([[1],7])->v;return $r;});
t(function(){$v0=null;$v1=[1];$v2=0;$v4=[1];$w0=1;$w1='5 apples';$w2='5 apples';$r=(function()use(&$v0,&$v1,&$v2,&$v4,&$w0,&$w1,&$w2){$f=$GLOBALS['f2'];return $f(...[$v0,$v1,$v2,new ArrayObject([1]),$v4,'d'=>$w0,'b'=>$w1,'c'=>$w2]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v4,$w0,$w1,$w2];});
t(function(){$v0=2.5;$r=(function()use(&$v0){$f='C7::m';return $f(...[&$v0],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f([],7,0,'5 apples');})();return $r;});
t(function(){$w0=1;$r=(function()use(&$w0){$f=$GLOBALS['f6'];return $f();})();return $r;});
t(function(){$r=call_user_func_array('f4',[true]);return $r;});
t(function(){$v0=false;$v1='1.5';$w0=true;$w1='5';$w2=2.5;$r=call_user_func($GLOBALS['f2'],$v0,$v1);return $r;});
t(function(){$r=(function(){$f=new C3;return $f(2.5,'x');})();return $r;});
t(function(){$v0=7;$v1=[1];$r=(function()use(&$v0,&$v1){$f=$GLOBALS['f2'];return $f(...[&$v0,&$v1]);})();return $r;});
t(function(){$v0=[1];$v1=true;$v2=null;$v3='1.5';$r=(function()use(&$v0,&$v1,&$v2,&$v3){$f='C7::m';return $f(...[$v0,$v1,$v2,$v3,new ArrayObject([1])]);})();return $r;});
t(function(){$v0='5';$w0=[1];$w1=null;$w2=true;$r=(function()use(&$v0,&$w0,&$w1,&$w2){$f=$GLOBALS['f6'];return $f(...[&$v0,'c'=>&$w0,'b'=>&$w1,'a'=>&$w2]);})();return $r;});
t(function(){$r=C7::m(...[false,1]);return $r;});
t(function(){$v1='5 apples';$v2=[1];$w0=2.5;$w1=[];$w2=[1];$r=call_user_func($GLOBALS['f2'],new ArrayObject([1]),$v1,$v2);return $r;});
t(function(){$r=(function(){$f=new C3;return $f(...[]);})();return $r;});
t(function(){$r=(new C1([],2.5))->v;return $r;});
t(function(){$r=C7::m(...['5 apples']);return $r;});
t(function(){$v0=2.5;$w0=2.5;$r=f4(...[&$v0],...['a'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=(function(){$f=new C3;return $f(...[]);})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f0'],[1],'5');return $r;});
t(function(){$r=call_user_func($GLOBALS['f2'],null,new ArrayObject([1]),1);return $r;});
t(function(){$v0=true;$v1=[1];$r=call_user_func(new C3,$v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0=0;$r=C7::m(...[&$v0]);return $r;});
t(function(){$r=(function(){$f=new C3;return $f(true,new ArrayObject([1]));})();return $r;});
t(function(){$r=(function(){$f=new C3;return $f(...[[1],'5 apples']);})();return $r;});
t(function(){$r=f4(...)();return $r;});
t(function(){$v0=0;$v1=[];$w0='x';$r=call_user_func_array(new C3,[&$v0,&$v1,'a'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$r=call_user_func($GLOBALS['f0']);return $r;});
t(function(){$v0='5 apples';$v1='1.5';$w0=[];$w1='5 apples';$r=(function()use(&$v0,&$v1,&$w0,&$w1){$f=$GLOBALS['f0'];return $f(...[$v0,$v1,'b'=>$w0,'z'=>$w1,'a'=>new ArrayObject([1])]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$r=(new ReflectionClass('C5'))->newInstanceArgs([])->v;return $r;});
t(function(){$v0=null;$w0='1.5';$r=(new ReflectionClass('C1'))->newInstanceArgs([&$v0])->v;return $r;});
t(function(){$r=f4(...[2.5],...['a'=>7]);return $r;});
t(function(){$v0=0;$v1='1.5';$v2=7;$w0=[1];$w1=null;$w2=7;$r=(function()use(&$v0,&$v1,&$v2,&$w0,&$w1,&$w2){$f=$GLOBALS['f2'];return $f(...[$v0,$v1,$v2],...['a'=>$w0,'c'=>$w1,'d'=>$w2]);})();return $r;});
t(function(){$r=(function(){$f=new C3;return $f();})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(false,false,null,[]);})();return $r;});
t(function(){$r=call_user_func_array(new C3,['x','x','1.5','b'=>'5 apples']);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f0'],[[],true,'5 apples',true,[1],'z'=>'5 apples','a'=>'x']);return $r;});
t(function(){$r=(function(){$f=new C3;return $f(...[true,true,1,'1.5','b'=>'x']);})();return $r;});
t(function(){$v0=[1];$v1=false;$v2=2.5;$v3='5';$r=(new C5(...[$v0,$v1,$v2,$v3],...[]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3];});
t(function(){$r=call_user_func_array('C7::m',[]);return $r;});
t(function(){$v0=2.5;$v1=0;$r=(function()use(&$v0,&$v1){$f=$GLOBALS['f2'];return $f(...[&$v0,&$v1]);})();return $r;});
