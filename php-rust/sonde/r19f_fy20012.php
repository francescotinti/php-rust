<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

class C0{function m(string|float $a,$b='d',float|string $c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
function f1(float|string &$a,?int $b,float $c=2.5){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$a='M';return [$a,$b,$c];}
function f2(int $a,$b,string $c,int|string $d=4){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}
$GLOBALS['f3']=function(array &$a=[9],Traversable|array $b=[],$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$a='M';return [$a,$b,$c];};
class C4{function __invoke(?int $a,int $b,int|float ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
function f5(Traversable|array $a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a];}
class C6{public $v;function __construct(array $a=[9]){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a];}}
class C7{function m($a,int $b=3){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
t(function(){$v0=1;$w0=0;$w1=false;$r=(function()use(&$v0,&$w0,&$w1){$f=$GLOBALS['f3'];return $f(...[$v0],...['b'=>$w0,'c'=>$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$r=array_map([new C7,'m'],[new ArrayObject([1])]);return $r;});
t(function(){$w0=7;$w1=1;$r=call_user_func_array([new C0,'m'],['b'=>&$w0,'c'=>&$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$v0=false;$r=array_map(new C4,[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=0;$w0='5 apples';$r=(function()use(&$v0,&$w0){$f=$GLOBALS['f3'];return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=(function(){$f='f5';return $f(...[]);})();return $r;});
t(function(){$v0=[1];$v1=[1];$w0=true;$w1=false;$r=call_user_func('f1',$v0,$v1);return $r;});
t(function(){$r=call_user_func(new C4,null);return $r;});
t(function(){$v0=1;$v1=[1];$v2=2.5;$r=call_user_func_array($GLOBALS['f3'],[&$v0,&$v1,&$v2]);return $r;});
t(function(){$r=call_user_func(new C4);return $r;});
t(function(){$r=f5(...)(7);return $r;});
t(function(){$v0='5';$v1=false;$v2=[];$v3=7;$v4=1;$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$v4){$f=$GLOBALS['f3'];return $f($v0,$v1,$v2,$v3,$v4);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$v4];});
t(function(){$r=(new C7)->m(...[0,'1.5',2.5],...[]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f3'],['5',7]);return $r;});
t(function(){$v0=7;$v1=null;$r=f1(...)($v0,$v1);return $r;});
t(function(){$w0='x';$w1=7;$r=call_user_func(new C4);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$v0='x';$v1=7;$v2=0;$v3=null;$v4=1;$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$v4){$f=[new C0,'m'];return $f(...[&$v0,&$v1,&$v2,&$v3,&$v4]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$v4];});
t(function(){$v0=false;$v1='5 apples';$w0=null;$w1=null;$w2=[1];$w3='5';$r=f2(...)($v0,$v1);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f3'],[]);return $r;});
t(function(){$w0=[];$r=(new C6(...[],...['a'=>$w0]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=call_user_func_array('f2',[[1],1,false,true]);return $r;});
t(function(){$v0=2.5;$v1=[];$r=(function()use(&$v0,&$v1){$f='f1';return $f(...[&$v0,&$v1],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0=1;$v1=7;$r=f5(...)($v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(new C0)->m(...['c'=>'1.5','b'=>7,'a'=>'x']);return $r;});
t(function(){$r=f5(...[]);return $r;});
t(function(){$r=(new C6(...[]))->v;return $r;});
t(function(){$v0=0;$v1=[1];$w0=null;$r=(function()use(&$v0,&$v1,&$w0){$f=new C4;return $f(...[$v0,$v1],...['a'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$v0=2.5;$v1=[];$v2='5';$v3=true;$r=f2(...)($v0,$v1,$v2,$v3);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3];});
t(function(){$r=(new C7)->m('5 apples',z:new ArrayObject([1]),a:2.5,b:false);return $r;});
t(function(){$r=(function(){$f=[new C0,'m'];return $f(...['c'=>1]);})();return $r;});
t(function(){$r=(function(){$f='f1';return $f(...[],...['a'=>0,'b'=>0,'c'=>[]]);})();return $r;});
t(function(){$r=call_user_func_array('f1',[1,'x',new ArrayObject([1])]);return $r;});
t(function(){$r=(new C6(...[],...[]))->v;return $r;});
t(function(){$r=f1(null);return $r;});
t(function(){$r=f2(...[[],7]);return $r;});
t(function(){$r=(new C6(false,0,'5 apples',a:[1]))->v;return $r;});
t(function(){$w0='5';$r=(function()use(&$w0){$f=[new C7,'m'];return $f(...[],...['b'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=call_user_func_array($GLOBALS['f3'],[7,'a'=>true,'a'=>false]);return $r;});
t(function(){$r=(function(){$f='f5';return $f(...[],...[]);})();return $r;});
t(function(){$v0='x';$v1=0;$v2=0;$w0='5 apples';$w1=0;$r=(function()use(&$v0,&$v1,&$v2,&$w0,&$w1){$f='f2';return $f(...[&$v0,&$v1,&$v2,'c'=>&$w0,'b'=>&$w1]);})();return $r;});
