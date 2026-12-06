<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

class C0{function __invoke(?string &$a,string|float $b,float|string $c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
class C1{public $v;function __construct(bool &$a,?string &$b,?int ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c];}}
class C2{function __invoke(?float $a,float $b,$c='d'){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
class C3{function __invoke(float &$a=2.5,float $b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$a='M';return [$a,$b];}}
function f4($a,float $b,array &$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}
function f5(?int $a=null){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}
class C6{function m(?string $a,string|float &$b,?string $c,mixed $d=null){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}}
function f7($a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}
t(function(){$w0='5 apples';$r=f5(...['a'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=(function(){$f=new C3;return $f(...[0],...['b'=>[1],'a'=>'1.5']);})();return $r;});
t(function(){$r=f4('x','1.5',[1],a:[],c:'5',b:'5');return $r;});
t(function(){$r=call_user_func_array('f5',[new ArrayObject([1]),new ArrayObject([1]),[],'a'=>0,'a'=>false]);return $r;});
t(function(){$w0=[1];$r=call_user_func(new C2);return $r;});
t(function(){$v0=[1];$r=array_map(new C2,[$v0]);return $r;});
t(function(){$r=(function(){$f='f7';return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func_array(new C0,['y'=>'x','a'=>'x']);return $r;});
t(function(){$r=call_user_func('f7');return $r;});
t(function(){$r=call_user_func_array(new C3,[]);return $r;});
t(function(){$v0=false;$r=(function()use(&$v0){$f='f7';return $f(...[$v0],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$w0='x';$r=f5(...)();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=f7(0,a:[1]);return $r;});
t(function(){$r=call_user_func_array([new C6,'m'],[]);return $r;});
t(function(){$r=(function(){$f=new C2;return $f(...['5',[]],...[]);})();return $r;});
t(function(){$r=call_user_func_array(new C2,[new ArrayObject([1]),'x',true]);return $r;});
t(function(){$r=(function(){$f=new C0;return $f([],'5',[]);})();return $r;});
t(function(){$v0=2.5;$v1=[];$v2=null;$w0=null;$w1=1;$w2=2.5;$w3=[1];$r=f4(...[$v0,$v1,$v2],...['c'=>$w0,'z'=>$w1,'b'=>$w2,'a'=>$w3]);return $r;});
t(function(){$r=(new C1(a:'1.5'))->v;return $r;});
t(function(){$v0=[1];$v1='5 apples';$w0=[1];$w1=null;$w2=2.5;$r=call_user_func_array(new C2,[$v0,$v1,'b'=>$w0,'c'=>$w1,'a'=>$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1,$w2];});
t(function(){$r=(new C1(null,b:'5',a:[1]))->v;return $r;});
t(function(){$v1=false;$r=(function()use(&$v1){$f=new C0;return $f(...[new ArrayObject([1]),&$v1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1];});
t(function(){$r=(function(){$f=new C2;return $f(...[]);})();return $r;});
t(function(){$v0='x';$v1=2.5;$w0=1;$w1=null;$r=(function()use(&$v0,&$v1,&$w0,&$w1){$f=new C0;return $f(...[&$v0,&$v1],...['a'=>&$w0,'c'=>&$w1]);})();return $r;});
t(function(){$r=(new ReflectionClass('C1'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=(function(){$f=new C0;return $f();})();return $r;});
t(function(){$v0=2.5;$r=(function()use(&$v0){$f=new C0;return $f(...[$v0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=f5(...[1]);return $r;});
t(function(){$r=(new C6)->m(...[true,null,[1],'5 apples','d'=>7,'b'=>1,'c'=>2.5,'a'=>null]);return $r;});
t(function(){$r=(function(){$f='f5';return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f=new C0;return $f(0,null);})();return $r;});
t(function(){$r=f7(...[],...['a'=>null]);return $r;});
t(function(){$r=call_user_func_array('f7',[[]]);return $r;});
t(function(){$v0='x';$w0=1;$w1=2.5;$r=call_user_func('f4',$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$v0='5 apples';$v1=false;$w0='x';$r=(function()use(&$v0,&$v1,&$w0){$f=new C3;return $f($v0,$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$r=(function(){$f='f5';return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func_array('f4',[]);return $r;});
t(function(){$r=(new C6)->m([],true,2.5,null,d:'5 apples',a:0,c:[]);return $r;});
t(function(){$v0=[];$v1=7;$w0=0;$r=call_user_func(new C3,$v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$v0=0;$v1='5 apples';$v2=false;$v3=true;$w0='5';$r=(new C1(...[$v0,$v1,$v2,$v3,'a'=>$w0]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$w0];});
