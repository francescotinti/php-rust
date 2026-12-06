<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

class C0{public $v;function __construct(array $a,$b,float $c=2.5){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c];}}
$GLOBALS['f1']=fn(int|string ...$a)=>[$a];
class C2{public $v;function __construct(?string $a,float ...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b];}}
class C3{static function m(...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}}
class C4{public $v;function __construct(self|float &$a=2.5,float|string $b,bool $c,string ...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c,$d];}}
class C5{function __invoke(int|float $a=1,$b='d',$c='d',mixed ...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}}
class C6{function m(array &$a=[9]){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$a='M';return [$a];}}
class C7{function m(?string ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}}
t(function(){$r=(new C4(...[],...[]))->v;return $r;});
t(function(){$v0=null;$v1='5';$v2=2.5;$w0=0;$w1=null;$w2='x';$r=(function()use(&$v0,&$v1,&$v2,&$w0,&$w1,&$w2){$f=new C5;return $f(...[$v0,$v1,$v2],...['c'=>$w0,'a'=>$w1,'b'=>$w2]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1,$w2];});
t(function(){$v0=2.5;$w0='5 apples';$r=(new C2(...[$v0,'a'=>$w0]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=call_user_func(new C5,'x','x',7);return $r;});
t(function(){$r=C3::m(...[],...['y'=>false,'z'=>'5 apples']);return $r;});
t(function(){$r=array_map([new C6,'m'],[[1]]);return $r;});
t(function(){$r=(new ReflectionClass('C0'))->newInstanceArgs([true,[]])->v;return $r;});
t(function(){$r=(new ReflectionClass('C2'))->newInstanceArgs([])->v;return $r;});
t(function(){$w0='5 apples';$w1=0;$r=(new C7)->m(a:$w0,z:$w1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$r=(new C2(...[new ArrayObject([1])],...[]))->v;return $r;});
t(function(){$r=array_map([new C6,'m'],[2.5]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(...['z'=>[]]);})();return $r;});
t(function(){$r=(new ReflectionClass('C0'))->newInstanceArgs(['x'])->v;return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f1'],[]);return $r;});
t(function(){$r=(new C4(...[null,true,[],'y'=>1]))->v;return $r;});
t(function(){$r=(new C4(...['a'=>'5 apples','c'=>null,'a'=>new ArrayObject([1])]))->v;return $r;});
t(function(){$v0='5';$v2=0;$v3='1.5';$v4='1.5';$r=(new C4(...[$v0,new ArrayObject([1]),$v2,$v3,$v4]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v2,$v3,$v4];});
t(function(){$r=(new C4(a:true,c:[]))->v;return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f1'],[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func('C3::m');return $r;});
t(function(){$r=C3::m();return $r;});
t(function(){$r=(new C0(new ArrayObject([1]),new ArrayObject([1]),true))->v;return $r;});
t(function(){$w0='5';$w1=1;$w2=null;$r=call_user_func_array(new C5,['b'=>$w0,'a'=>$w1,'c'=>$w2]);return $r;});
t(function(){$r=call_user_func($GLOBALS['f1']);return $r;});
t(function(){$w0='x';$w1=[1];$r=call_user_func_array([new C6,'m'],['a'=>$w0,'z'=>$w1,'y'=>new ArrayObject([1])]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$v0=1;$v1=[1];$v2=1;$r=call_user_func_array(new C5,[$v0,$v1,$v2]);return $r;});
t(function(){$r=(new C2(...[null],...['y'=>true,'a'=>'x']))->v;return $r;});
t(function(){$r=(function(){$f=new C5;return $f(...['1.5','5','5',[],[]],...['b'=>'5']);})();return $r;});
t(function(){$r=call_user_func_array([new C6,'m'],[true]);return $r;});
t(function(){$r=call_user_func_array([new C6,'m'],[1,'a'=>1,'z'=>new ArrayObject([1])]);return $r;});
t(function(){$v0='x';$r=call_user_func([new C6,'m'],$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0='5 apples';$r=(new C6)->m(...[&$v0]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f1'],[0,'x','y'=>false]);return $r;});
t(function(){$r=(function(){$f=[new C7,'m'];return $f();})();return $r;});
t(function(){$r=call_user_func_array('C3::m',[0]);return $r;});
t(function(){$r=(function(){$f=[new C6,'m'];return $f(...[]);})();return $r;});
t(function(){$v0=true;$v1=7;$r=call_user_func_array(new C5,[&$v0,&$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$w0=[1];$r=(new C6)->m(a:$w0);return $r;});
t(function(){$v0=null;$w0=1;$r=(new ReflectionClass('C2'))->newInstanceArgs([$v0])->v;return $r;});
