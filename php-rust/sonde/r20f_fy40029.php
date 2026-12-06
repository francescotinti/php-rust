<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

class C0{function __invoke(mixed $a,...$b){$b=array_merge($b,['q'=>3]);$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);throw new Exception('b');return [$a,$b];}}
class C1{function __invoke(mixed $a,int &$b=3,$c,int|string ...$d){array_pop($d);$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$b='M';return [$a,$b,$c,$d];}}
$GLOBALS['f2']=function(mixed ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a];};
class C3{function __invoke($a,$b='d',int $c=3,int|string ...$d){$d=['s'=>1];$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);throw new Exception('b');return [$a,$b,$c,$d];}}
class C4{function m(float|string ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}}
class C5{function __invoke(?string $a=null,float $b,float $c=2.5){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b,$c];}}
$GLOBALS['f6']=function(Traversable|array $a=[],int|string $b,string $c,int|float $d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];};
class C7{public $v;function __construct(int $a=3,string|float $b,int|float ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c];}}
t(function(){$w0='5 apples';$r=call_user_func_array([new C4,'m'],['a'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=call_user_func(new C0);return $r;});
t(function(){$w0=7;$r=(function()use(&$w0){$f=new C0;return $f(...[],...['y'=>$w0]);})();return $r;});
t(function(){$v1='x';$v2=7;$r=call_user_func(new C1,new ArrayObject([1]),$v1,$v2);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1,$v2];});
t(function(){$v0=null;$v1=[1];$w0=null;$w1='1.5';$r=(function()use(&$v0,&$v1,&$w0,&$w1){$f=new C0;return $f(...[&$v0,&$v1],...['z'=>&$w0,'a'=>&$w1]);})();return $r;});
t(function(){$r=(function(){$f=new C5;return $f(...['a'=>1]);})();return $r;});
t(function(){$r=call_user_func(new C0);return $r;});
t(function(){$r=(function(){$f=new C3;return $f(...[2.5,[],'5','z'=>new ArrayObject([1]),'a'=>7,'y'=>'1.5']);})();return $r;});
t(function(){$v0=true;$w0='x';$r=(new C7($v0,b:$w0))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=(new C7(...['5 apples','b'=>new ArrayObject([1]),'a'=>1]))->v;return $r;});
t(function(){$v0=null;$r=call_user_func_array(new C1,[$v0]);return $r;});
t(function(){$r=call_user_func($GLOBALS['f2']);return $r;});
t(function(){$r=(function(){$f=new C5;return $f(...[0,'5','c'=>7,'b'=>'5','a'=>7]);})();return $r;});
t(function(){$v0=true;$r=call_user_func_array(new C0,[&$v0]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(...[[1]],...['z'=>true]);})();return $r;});
t(function(){$r=(new C7())->v;return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f2'],['z'=>'x']);return $r;});
t(function(){$v0='1.5';$v1='5 apples';$w0=7;$r=(function()use(&$v0,&$v1,&$w0){$f=new C1;return $f(...[$v0,$v1,new ArrayObject([1])],...['c'=>$w0]);})();return $r;});
t(function(){$r=(function(){$f=new C3;return $f(true,'x');})();return $r;});
t(function(){$v1=false;$w0='5';$r=(function()use(&$v1,&$w0){$f=new C1;return $f(...[new ArrayObject([1]),&$v1],...['a'=>&$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1,$w0];});
t(function(){$v0=false;$v1=7;$v2=false;$w0=0;$w1=[1];$r=call_user_func_array(new C1,[$v0,$v1,$v2,'b'=>$w0,'a'=>$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1];});
t(function(){$r=(new C7(...[false,false],...[]))->v;return $r;});
t(function(){$r=(function(){$f=new C1;return $f(...[1,0,0,[],'c'=>new ArrayObject([1]),'z'=>false,'y'=>'5','a'=>new ArrayObject([1])]);})();return $r;});
t(function(){$r=array_map($GLOBALS['f6'],[2.5]);return $r;});
t(function(){$r=call_user_func(new C1,0,[],'5','x');return $r;});
t(function(){$v0=7;$r=(function()use(&$v0){$f=$GLOBALS['f6'];return $f(...[$v0],...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f();})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f('5',false);})();return $r;});
t(function(){$w0=2.5;$r=(function()use(&$w0){$f=$GLOBALS['f2'];return $f(...[],...['z'=>$w0]);})();return $r;});
t(function(){$r=call_user_func(new C5);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f6'],[7,'5 apples','b'=>new ArrayObject([1]),'a'=>'x','d'=>true]);return $r;});
t(function(){$r=call_user_func_array(new C0,[]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f6'],[[],'c'=>false]);return $r;});
t(function(){$r=call_user_func_array([new C4,'m'],[]);return $r;});
t(function(){$r=(new C4)->m(...[]);return $r;});
t(function(){$v0=1;$v1='1.5';$r=(new C7(...[&$v0,&$v1],...[]))->v;return $r;});
t(function(){$r=call_user_func_array(new C0,[[],[1]]);return $r;});
t(function(){$r=call_user_func_array(new C5,[new ArrayObject([1]),null,true,[1],'z'=>2.5,'b'=>[1],'a'=>false,'c'=>[],'a'=>7]);return $r;});
t(function(){$v0=[1];$v1=0;$r=(function()use(&$v0,&$v1){$f=$GLOBALS['f6'];return $f(...[$v0,$v1],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0='1.5';$w0=0;$r=(function()use(&$v0,&$w0){$f=new C5;return $f($v0);})();return $r;});
