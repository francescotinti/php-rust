<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

class C0{public $v;function __construct(float|string $a=1.5,$b,array $c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c];}}
class C1{static function m(&$a,Traversable|array ...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
class C2{public $v;function __construct(int $a,int|float $b=1,bool $c,?string $d=null){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c,$d];}}
$GLOBALS['f3']=fn($a,?string $b=null)=>[$a,$b];
class C4{function m(int|string ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}}
$GLOBALS['f5']=function(float $a,int|string $b,string $c,...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b,$c,$d];};
function f6(&...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}
class C7{function __invoke(float $a,bool $b=false){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
t(function(){$r=call_user_func($GLOBALS['f5']);return $r;});
t(function(){$v0='5 apples';$r=(new C0($v0))->v;return $r;});
t(function(){$r=(new ReflectionClass('C2'))->newInstanceArgs([true,'x',0,1,'1.5',[]])->v;return $r;});
t(function(){$r=(function(){$f=[new C4,'m'];return $f(...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(...['5 apples','b'=>'5 apples','c'=>'x']);})();return $r;});
t(function(){$r=(new ReflectionClass('C0'))->newInstanceArgs([new ArrayObject([1]),2.5,'x'])->v;return $r;});
t(function(){$r=(function(){$f='C1::m';return $f(...[]);})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f5'],2.5,'5 apples');return $r;});
t(function(){$v0=1;$v1=2.5;$v2=false;$v3='x';$r=(new C2(...[$v0,$v1,$v2,$v3],...[]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3];});
t(function(){$r=call_user_func([new C4,'m']);return $r;});
t(function(){$r=(new C2(...[[1],7,[1],2.5,0]))->v;return $r;});
t(function(){$r=(new ReflectionClass('C2'))->newInstanceArgs([0])->v;return $r;});
t(function(){$v0=1;$v1=[1];$r=(function()use(&$v0,&$v1){$f=$GLOBALS['f5'];return $f(...[$v0,$v1],...[]);})();return $r;});
t(function(){$v0=false;$r=(new C2(...[&$v0]))->v;return $r;});
t(function(){$w0=1;$r=(new C4)->m(...[],...['z'=>&$w0]);return $r;});
t(function(){$w0=0;$r=(function()use(&$w0){$f=[new C4,'m'];return $f(...[],...['y'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$w0=true;$r=call_user_func_array([new C4,'m'],['z'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f();})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(0,'1.5');})();return $r;});
t(function(){$r=(function(){$f='f6';return $f();})();return $r;});
t(function(){$r=call_user_func_array(new C7,[null,[1],'z'=>'x','a'=>'x']);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(...[[1],'5',new ArrayObject([1]),0],...[]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f3'],['5 apples',[1]]);return $r;});
t(function(){$r=(new C0(...['5 apples',true,new ArrayObject([1]),'a'=>[1],'b'=>null,'z'=>1]))->v;return $r;});
t(function(){$w0=0;$r=call_user_func_array(new C7,['b'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=(new ReflectionClass('C0'))->newInstanceArgs([true,[],[1]])->v;return $r;});
t(function(){$v0=0;$v1=null;$w0=null;$w1='x';$w3='5';$w4='5';$r=(new ReflectionClass('C2'))->newInstanceArgs([&$v0,&$v1])->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1,$w3,$w4];});
t(function(){$v0=[1];$v1='1.5';$v2=0;$r=C1::m($v0,$v1,$v2);return $r;});
t(function(){$r=call_user_func_array(new C7,['5 apples']);return $r;});
t(function(){$v0=2.5;$r=(new ReflectionClass('C2'))->newInstanceArgs([&$v0])->v;return $r;});
t(function(){$r=call_user_func(new C7);return $r;});
t(function(){$r=call_user_func(new C7,'5','1.5');return $r;});
t(function(){$r=call_user_func_array(new C7,[new ArrayObject([1]),'1.5','a'=>0]);return $r;});
t(function(){$r=(new ReflectionClass('C2'))->newInstanceArgs([])->v;return $r;});
t(function(){$v0='5';$v1='5';$v2=2.5;$w0='5';$r=(new ReflectionClass('C0'))->newInstanceArgs([&$v0,&$v1,&$v2])->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0];});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f();})();return $r;});
t(function(){$w0=0;$r=call_user_func_array('f6',['z'=>$w0]);return $r;});
t(function(){$r=(function(){$f=new C7;return $f(...[1,'5 apples']);})();return $r;});
t(function(){$r=(function(){$f='C1::m';return $f();})();return $r;});
