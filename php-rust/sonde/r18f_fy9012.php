<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

class C0{function __invoke(string $a,float|string $b,int ...$c){return [$a,$b,$c];}}
class C1{static function m(mixed &$a,bool &$b=false){$a='M';$b='M';return [$a,$b];}}
class C2{function __invoke(Traversable|array $a=[],float &$b=2.5,int $c){return [$a,$b,$c];}}
class C3{function m(Traversable|array $a,string|float $b){return [$a,$b];}}
class C4{public $v;function __construct(bool $a=false,string|float $b='d'){$this->v=[$a,$b];}}
class C5{function m($a,array $b=[9]){return [$a,$b];}}
class C6{public $v;function __construct(?int $a,float &$b=2.5,int $c,string $d){$this->v=[$a,$b,$c,$d];}}
function f7(string $a='s'){return [$a];}
t(function(){$r=(function(){$f='f7';return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f=[new C5,'m'];return $f(null);})();return $r;});
t(function(){$w0='5';$w1='5 apples';$w2=null;$w3=null;$r=call_user_func_array(new C2,['c'=>&$w0,'b'=>&$w1,'a'=>&$w2,'a'=>&$w3]);return $r;});
t(function(){$v0=1;$w0=false;$r=(new C4($v0,a:$w0))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$v0='5';$v1=2.5;$r=(function()use(&$v0,&$v1){$f='C1::m';return $f(...[$v0,$v1]);})();return $r;});
t(function(){$r=call_user_func('C1::m',2.5,'x');return $r;});
t(function(){$w0=2.5;$r=f7(...['a'=>$w0]);return $r;});
t(function(){$w0='5';$w1=false;$r=C1::m(...[],...['b'=>$w0,'a'=>$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$v0='x';$v1=7;$r=(new C4(...[$v0,$v1]))->v;return $r;});
t(function(){$r=call_user_func_array('f7',[]);return $r;});
t(function(){$r=array_map([new C5,'m'],[null]);return $r;});
t(function(){$r=(new ReflectionClass('C4'))->newInstanceArgs([0])->v;return $r;});
t(function(){$v0=true;$w0=null;$w1=true;$r=(new C4(...[$v0,'a'=>$w0,'b'=>$w1]))->v;return $r;});
t(function(){$r=call_user_func([new C3,'m'],'1.5',7);return $r;});
t(function(){$v0=[1];$w0='1.5';$r=(new C6(...[$v0,'d'=>$w0]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$v0=[1];$v1=[];$r=call_user_func_array('C1::m',[&$v0,&$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0=7;$v1=true;$v2='5';$v3='5 apples';$w0=null;$w1=null;$r=call_user_func_array([new C5,'m'],[&$v0,&$v1,&$v2,&$v3,'b'=>&$w0,'a'=>&$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$w0,$w1];});
t(function(){$v0='5';$w0=1;$w1=null;$r=call_user_func_array([new C5,'m'],[&$v0,'b'=>&$w0,'a'=>&$w1]);return $r;});
t(function(){$v1='5';$w0=true;$w1=null;$r=call_user_func_array([new C3,'m'],[new ArrayObject([1]),$v1,'a'=>$w0,'b'=>$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1,$w0,$w1];});
t(function(){$r=(function(){$f='C1::m';return $f(...[[1],'1.5'],...[]);})();return $r;});
t(function(){$r=call_user_func_array([new C3,'m'],[2.5,'a'=>0]);return $r;});
t(function(){$r=(function(){$f=new C2;return $f(new ArrayObject([1]));})();return $r;});
t(function(){$r=(new ReflectionClass('C6'))->newInstanceArgs([null,'1.5','1.5',7])->v;return $r;});
t(function(){$v0=null;$v1=true;$w0=null;$w1=0;$r=f7($v0,$v1,new ArrayObject([1]),a:$w0,z:$w1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$v0=0;$v2=[];$w0=1;$r=f7(...[$v0,new ArrayObject([1]),$v2,'a'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v2,$w0];});
t(function(){$r=call_user_func_array(new C0,['a'=>0,'a'=>null,'b'=>'x']);return $r;});
t(function(){$w0=7;$r=(new C4(...['b'=>&$w0]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=(function(){$f=[new C3,'m'];return $f(...[],...['b'=>null,'z'=>1]);})();return $r;});
t(function(){$r=(function(){$f=[new C5,'m'];return $f(...[0,2.5],...['b'=>false,'z'=>'1.5']);})();return $r;});
t(function(){$r=(function(){$f='C1::m';return $f(...[[],'b'=>0,'a'=>[1],'z'=>'5']);})();return $r;});
t(function(){$v0=1;$v1=0;$v2='5';$w0='5';$w1=false;$w2=0;$r=(new ReflectionClass('C6'))->newInstanceArgs([$v0,$v1,$v2])->v;return $r;});
t(function(){$v0=null;$v1='x';$r=(new C4($v0,$v1))->v;return $r;});
t(function(){$r=call_user_func_array('f7',[1]);return $r;});
t(function(){$r=(function(){$f=[new C3,'m'];return $f(...[],...['b'=>'x']);})();return $r;});
t(function(){$v0='1.5';$v1=7;$v2=7;$r=call_user_func_array([new C5,'m'],[&$v0,&$v1,&$v2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$w0=1;$r=(new C3)->m(...[],...['b'=>$w0]);return $r;});
t(function(){$r=(function(){$f='C1::m';return $f(0,0);})();return $r;});
t(function(){$r=call_user_func_array([new C5,'m'],[]);return $r;});
t(function(){$r=(function(){$f='C1::m';return $f(...['a'=>false,'b'=>false]);})();return $r;});
t(function(){$r=(new C4(...['5 apples',0]))->v;return $r;});
