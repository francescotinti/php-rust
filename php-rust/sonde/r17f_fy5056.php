<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

$GLOBALS['f0']=fn(float $a)=>[$a];
class C1{public $v;function __construct(int|float $a=1,mixed $b){$this->v=[$a,$b];}}
class C2{function m(?string ...$a){return [$a];}}
class C3{function m(string $a,self|float &$b=2.5,$c='d'){return [$a,$b,$c];}}
function f4(...$a){return [$a];}
class C5{function m(Traversable|array $a=[],$b='d'){yield [$a,$b];}}
class C6{static function m(?float $a){return [$a];}}
class C7{function m(?string $a,int $b,?int $c=null,?int ...$d){return [$a,$b,$c,$d];}}
t(function(){$r=call_user_func_array('C6::m',[]);return $r;});
t(function(){$r=(function(){$f=[new C2,'m'];return $f(...[]);})();return $r;});
t(function(){$r=call_user_func_array([new C5,'m'],[new ArrayObject([1])]);return $r;});
t(function(){$r=(new C2)->m();return $r;});
t(function(){$r=call_user_func_array('f4',[]);return $r;});
t(function(){$v0=true;$v1=2.5;$r=(function()use(&$v0,&$v1){$f=[new C5,'m'];return $f(...[$v0,$v1],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(function(){$f=[new C5,'m'];return $f(0,'x');})();return $r;});
t(function(){$r=call_user_func_array([new C2,'m'],[]);return $r;});
t(function(){$v1=null;$v2='x';$r=(new C1(new ArrayObject([1]),$v1,$v2))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1,$v2];});
t(function(){$r=(new C7)->m(null,2.5,false);return $r;});
t(function(){$r=(new ReflectionClass('C1'))->newInstanceArgs(['5 apples'])->v;return $r;});
t(function(){$r=(new C7)->m('x',7,'5','1.5','5 apples',b:true,c:'1.5',a:2.5);return $r;});
t(function(){$r=(function(){$f='C6::m';return $f('5');})();return $r;});
t(function(){$w0=null;$w1=[];$r=(new C1(...[],...['b'=>&$w0,'z'=>&$w1]))->v;return $r;});
t(function(){$r=call_user_func('f4');return $r;});
t(function(){$r=(new C1(...[new ArrayObject([1]),'b'=>2.5]))->v;return $r;});
t(function(){$v0=[1];$v1='5 apples';$v2='x';$w0='x';$w1='5 apples';$r=call_user_func_array([new C7,'m'],[$v0,$v1,$v2,'b'=>$w0,'a'=>$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1];});
t(function(){$r=(function(){$f='f4';return $f(...[],...[]);})();return $r;});
t(function(){$v0='1.5';$r=(new C1(...[$v0]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func_array([new C2,'m'],[]);return $r;});
t(function(){$r=(function(){$f=[new C5,'m'];return $f('5');})();return $r;});
t(function(){$v0=true;$v1=1;$v2=1;$v3=2.5;$r=(new C5)->m(...[&$v0,&$v1,&$v2,&$v3],...[]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3];});
t(function(){$v0='x';$v1=7;$r=(new C1(...[&$v0,&$v1],...[]))->v;return $r;});
t(function(){$r=(function(){$f='f4';return $f();})();return $r;});
t(function(){$r=(new C7)->m(...[[1]],...[]);return $r;});
t(function(){$r=f4();return $r;});
t(function(){$v0=false;$v1=1;$v2='5 apples';$v3=7;$r=call_user_func_array([new C3,'m'],[$v0,$v1,$v2,$v3]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3];});
t(function(){$r=f4(...[]);return $r;});
t(function(){$r=(new C1(...[]))->v;return $r;});
t(function(){$v0=false;$r=(function()use(&$v0){$f=$GLOBALS['f0'];return $f(...[&$v0],...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(...[[],'a'=>[]]);})();return $r;});
t(function(){$r=f4('5');return $r;});
t(function(){$r=call_user_func_array([new C2,'m'],[]);return $r;});
t(function(){$v0=null;$w0=0;$w1=7;$r=C6::m(...[$v0],...['a'=>$w0,'z'=>$w1]);return $r;});
t(function(){$r=(new C7)->m(...[0,'5','5']);return $r;});
t(function(){$v0='1.5';$v1=true;$r=(new C3)->m(...[$v0,$v1],...[]);return $r;});
t(function(){$w0=true;$w1='5';$r=call_user_func_array([new C7,'m'],[new ArrayObject([1]),'a'=>$w0,'b'=>$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$v0=[1];$w0=[1];$r=call_user_func('C6::m',$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=(function(){$f=[new C3,'m'];return $f(...[[],true],...['b'=>'x','a'=>false,'c'=>0]);})();return $r;});
t(function(){$r=(new C2)->m(...[],...[]);return $r;});
