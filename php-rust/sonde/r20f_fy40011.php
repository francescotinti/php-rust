<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

#[\Deprecated("d0")] function f0(float|string $a,?string $b,int|string ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}
class C1{function __invoke(bool $a,int $b,string $c,?string ...$d){$d=['s'=>1];$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}}
class C2{function m(string $a,?float $b=null,float ...$c){$c[]=7;$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
class C3{public $v;function __construct(float|string $a,int|float &$b,?int $c,...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c,$d];}}
class C4{function m(mixed $a,&$b='d',$c,?string $d=null){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}}
function f5(?float $a,int $b,string|float $c='d',...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}
class C6{public $v;function __construct(array $a,mixed $b=null,$c,int|string $d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c,$d];}}
class C7{function m(float|string $a=1.5,string ...$b){$b=['s'=>1];$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);throw new Exception('b');return [$a,$b];}}
t(function(){$v0=[];$w0='5';$w1=true;$w2='x';$r=(new C3(...[$v0,'c'=>$w0,'b'=>$w1,'a'=>$w2]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2];});
t(function(){$r=(new ReflectionClass('C6'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=call_user_func_array([new C7,'m'],[[],'a'=>[1]]);return $r;});
t(function(){$r=call_user_func(new C1,'5 apples',1,[]);return $r;});
t(function(){$r=(new ReflectionClass('C6'))->newInstanceArgs([new ArrayObject([1])])->v;return $r;});
t(function(){$r=(new C3(...[]))->v;return $r;});
t(function(){$r=(new C6(...[]))->v;return $r;});
t(function(){$v0=0;$v1='5 apples';$v2=true;$v3=true;$w0=2.5;$w2=true;$w3=2.5;$r=(new C6(...[$v0,$v1,$v2,$v3,'b'=>$w0,'y'=>new ArrayObject([1]),'d'=>$w2,'a'=>$w3]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$w0,$w2,$w3];});
t(function(){$v0=null;$r=call_user_func_array(new C1,[$v0]);return $r;});
t(function(){$r=(new ReflectionClass('C3'))->newInstanceArgs([[1],7,7])->v;return $r;});
t(function(){$r=(new C7)->m(...[]);return $r;});
t(function(){$r=(new C3(...[7,'5 apples','y'=>0]))->v;return $r;});
t(function(){$r=(new C6(...[true,true,2.5,'b'=>'1.5']))->v;return $r;});
t(function(){$r=call_user_func('f5',true);return $r;});
t(function(){$r=f5(...[],...[]);return $r;});
t(function(){$v0=true;$r=(new C7)->m(...[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f='f0';return $f(...[7,'b'=>'1.5','a'=>'x']);})();return $r;});
t(function(){$r=(new ReflectionClass('C3'))->newInstanceArgs([new ArrayObject([1])])->v;return $r;});
t(function(){$r=(new C3(...[]))->v;return $r;});
t(function(){$v0=2.5;$v2=false;$r=f5($v0,new ArrayObject([1]),$v2);return $r;});
t(function(){$r=call_user_func(new C1);return $r;});
t(function(){$v0=true;$v1=false;$v2=null;$r=call_user_func(new C1,$v0,$v1,$v2);return $r;});
t(function(){$r=(function(){$f=[new C4,'m'];return $f(2.5);})();return $r;});
t(function(){$r=(new C3(...[7,7,'c'=>'5','z'=>7]))->v;return $r;});
t(function(){$r=(function(){$f=[new C4,'m'];return $f(...['x',[1],'d'=>1,'b'=>'x','c'=>true,'a'=>'1.5']);})();return $r;});
t(function(){$r=call_user_func([new C4,'m']);return $r;});
t(function(){$v0='5 apples';$v1='5';$v2=null;$v3='1.5';$w0=1;$w1='1.5';$r=call_user_func_array('f5',[$v0,$v1,$v2,$v3,'b'=>$w0,'a'=>$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$w0,$w1];});
t(function(){$r=(new C2)->m(...[],...[]);return $r;});
t(function(){$r=(function(){$f='f5';return $f();})();return $r;});
t(function(){$v0=true;$r=call_user_func([new C7,'m'],$v0);return $r;});
t(function(){$v0=[1];$w0='1.5';$r=array_map([new C7,'m'],[$v0]);return $r;});
t(function(){$r=(function(){$f=[new C7,'m'];return $f();})();return $r;});
t(function(){$r=(new C3(...[],...[]))->v;return $r;});
t(function(){$v0='1.5';$w0=2.5;$w1='x';$r=(function()use(&$v0,&$w0,&$w1){$f=new C1;return $f(...[&$v0],...['a'=>&$w0,'b'=>&$w1]);})();return $r;});
t(function(){$r=(new C3(new ArrayObject([1])))->v;return $r;});
t(function(){$v0=[];$v1='x';$w0=[1];$w1=1;$w2=2.5;$w3=false;$w4=[1];$r=call_user_func_array([new C4,'m'],[$v0,$v1,new ArrayObject([1]),'a'=>$w0,'b'=>$w1,'c'=>$w2,'d'=>$w3,'z'=>$w4]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1,$w2,$w3,$w4];});
t(function(){$r=call_user_func_array([new C4,'m'],['5 apples',[],'a'=>1,'c'=>true,'b'=>'1.5']);return $r;});
t(function(){$v0=true;$v1=null;$w0=null;$w1='x';$w2=true;$w3='5 apples';$r=(function()use(&$v0,&$v1,&$w0,&$w1,&$w2,&$w3){$f=new C1;return $f($v0,$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1,$w2,$w3];});
t(function(){$r=(function(){$f=[new C7,'m'];return $f(...[],...[]);})();return $r;});
t(function(){$w0=true;$w1=[];$r=call_user_func_array('f0',['z'=>&$w0,'a'=>&$w1]);return $r;});
