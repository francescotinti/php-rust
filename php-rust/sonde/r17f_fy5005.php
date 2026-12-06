<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

class C0{function m(mixed $a=null,...$b){return [$a,$b];}}
function f1(float $a,?int $b){return [$a,$b];}
class C2{function __invoke(string $a,float $b,array ...$c){return [$a,$b,$c];}}
class C3{function m(int|string $a,string $b='s',string $c,int $d){return [$a,$b,$c,$d];}}
class C4{public $v;function __construct(?float $a,int|float $b=1,?string $c,int ...$d){$this->v=[$a,$b,$c,$d];}}
class C5{public $v;function __construct(array &$a=[9],mixed $b,$c='d',int &...$d){$this->v=[$a,$b,$c,$d];}}
class C6{public $v;function __construct(float|string $a,array &$b,int|float $c,string $d='s'){$this->v=[$a,$b,$c,$d];}}
$GLOBALS['f7']=fn($a='d',string|float $b,$c,?int $d=null)=>[$a,$b,$c,$d];
t(function(){$v0=false;$v1='1.5';$v2=null;$w0='5 apples';$w1=[];$w2=false;$w3=0;$w4='5 apples';$r=(new ReflectionClass('C6'))->newInstanceArgs([&$v0,&$v1,&$v2])->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1,$w2,$w3,$w4];});
t(function(){$v0=[1];$v1=0;$r=(function()use(&$v0,&$v1){$f=$GLOBALS['f7'];return $f(...[&$v0,&$v1],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0=null;$v1=7;$w0=null;$w1=[];$w2=false;$r=(new C4(...[$v0,$v1,'a'=>$w0,'c'=>$w1,'b'=>$w2]))->v;return $r;});
t(function(){$r=(new C4(...['1.5','x',true,2.5,'c'=>0]))->v;return $r;});
t(function(){$w0=1;$w1=false;$r=(new C6(...['b'=>&$w0,'d'=>&$w1]))->v;return $r;});
t(function(){$r=(new C4(...[],...[]))->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f('5 apples','5','1.5');})();return $r;});
t(function(){$r=(new C6(...[[],false]))->v;return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f7'],[true,true,'b'=>new ArrayObject([1]),'a'=>0,'d'=>[],'c'=>'1.5','a'=>0]);return $r;});
t(function(){$r=(new C6(1,'x',1))->v;return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f7'],[2.5,'5','d'=>[],'c'=>null,'a'=>true]);return $r;});
t(function(){$r=(new C4())->v;return $r;});
t(function(){$v1=[1];$r=(new ReflectionClass('C5'))->newInstanceArgs([new ArrayObject([1]),$v1])->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1];});
t(function(){$r=(function(){$f=[new C0,'m'];return $f(false,'5',true);})();return $r;});
t(function(){$r=call_user_func('f1');return $r;});
t(function(){$r=(new C6())->v;return $r;});
t(function(){$r=f1(...)(7);return $r;});
t(function(){$r=(new C3)->m(...[new ArrayObject([1])]);return $r;});
t(function(){$r=(function(){$f=new C2;return $f(...['5',2.5]);})();return $r;});
t(function(){$v0=1;$v1=[1];$v2='5 apples';$w0=2.5;$w1=[1];$w2=0;$w3='5 apples';$r=call_user_func_array([new C3,'m'],[&$v0,&$v1,&$v2,'a'=>&$w0,'d'=>&$w1,'b'=>&$w2,'c'=>&$w3]);return $r;});
t(function(){$v0=1;$v1=0;$v2=[1];$r=call_user_func($GLOBALS['f7'],$v0,$v1,$v2);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$v0='5';$v1='5';$v2=7;$w0=[1];$r=call_user_func_array($GLOBALS['f7'],[$v0,$v1,$v2,'c'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0];});
t(function(){$v0=2.5;$v1=2.5;$v2=0;$w0=[1];$w1=true;$w2=false;$r=(new C6(...[&$v0,&$v1,&$v2],...['d'=>&$w0,'a'=>&$w1,'c'=>&$w2]))->v;return $r;});
t(function(){$r=(new C4('1.5',a:'5',b:[1]))->v;return $r;});
t(function(){$r=call_user_func_array(new C2,[]);return $r;});
t(function(){$r=(function(){$f=new C2;return $f(...[]);})();return $r;});
t(function(){$v0=[];$v1=2.5;$w0='5 apples';$w1='5';$r=call_user_func([new C3,'m'],$v0,$v1,new ArrayObject([1]));return $r;});
t(function(){$r=(new C5(false,'5 apples'))->v;return $r;});
t(function(){$v0=0;$v1=2.5;$v2=1;$v3=[1];$w0=7;$w1=false;$r=(new ReflectionClass('C4'))->newInstanceArgs([&$v0,&$v1,&$v2,&$v3])->v;return $r;});
t(function(){$r=(new ReflectionClass('C6'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=(new C5(...[],...[]))->v;return $r;});
t(function(){$v0=false;$v1='5';$v2='5';$v3=[1];$w1='5 apples';$w2='5 apples';$r=call_user_func([new C3,'m'],$v0,$v1,$v2,$v3);return $r;});
t(function(){$v0=0;$v1='5';$v2=2.5;$w0=true;$r=(new C6($v0,$v1,$v2,b:$w0))->v;return $r;});
t(function(){$v0='5';$v1='1.5';$v2=true;$v3='5 apples';$w0=7;$r=(new C6(...[$v0,$v1,$v2,$v3],...['z'=>$w0]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$w0];});
t(function(){$v0=0;$v1=7;$v2='x';$v3=true;$r=(function()use(&$v0,&$v1,&$v2,&$v3){$f=$GLOBALS['f7'];return $f(...[$v0,$v1,$v2,$v3],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3];});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(...[[],false]);})();return $r;});
t(function(){$r=(new C4(...['5 apples']))->v;return $r;});
t(function(){$r=call_user_func_array('f1',[]);return $r;});
t(function(){$r=(new C5())->v;return $r;});
t(function(){$r=(function(){$f=new C2;return $f();})();return $r;});
