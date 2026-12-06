<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

function f0(?float $a,$b){return [$a,$b];}
class C1{public $v;function __construct(float $a=2.5,?int $b,float $c,int|string $d=4){$this->v=[$a,$b,$c,$d];}}
function f2(float $a,int $b=3){return [$a,$b];}
function f3(bool $a,Traversable|array $b){return [$a,$b];}
class C4{function __invoke(?string $a=null,float $b,mixed $c){return [$a,$b,$c];}}
$GLOBALS['f5']=function(string|float $a,$b,int|float $c=1,mixed $d){return [$a,$b,$c,$d];};
class C6{public $v;function __construct(int $a,string $b='s'){$this->v=[$a,$b];}}
class C7{public $v;function __construct(string|float $a,?string $b,$c,...$d){$this->v=[$a,$b,$c,$d];}}
t(function(){$r=f2(...[],...[]);return $r;});
t(function(){$v0='1.5';$w0=0;$w1=[1];$r=(new C6(...[$v0,'z'=>$w0,'b'=>$w1]))->v;return $r;});
t(function(){$v0=[1];$v1=true;$r=(new C7(...[&$v0,&$v1]))->v;return $r;});
t(function(){$v0=2.5;$w0='5';$r=(function()use(&$v0,&$w0){$f='f3';return $f($v0);})();return $r;});
t(function(){$v0=[];$v1=true;$r=(new C6(...[$v0,$v1,'a'=>new ArrayObject([1]),'b'=>new ArrayObject([1])]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=call_user_func_array('f0',[2.5,'a'=>'1.5','b'=>new ArrayObject([1])]);return $r;});
t(function(){$v1=false;$w0=7;$r=call_user_func_array(new C4,[new ArrayObject([1]),$v1,'b'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1,$w0];});
t(function(){$v0='5 apples';$v1=true;$v2=0;$v3='5';$r=(new C1(...[&$v0,&$v1,&$v2,&$v3],...[]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3];});
t(function(){$v0='1.5';$r=call_user_func_array('f3',[$v0,new ArrayObject([1])]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(new C7(...['c'=>true,'z'=>[1],'b'=>true,'a'=>7]))->v;return $r;});
t(function(){$v0=1;$v1=[1];$v2=[];$v3=2.5;$v4=true;$r=call_user_func_array(new C4,[&$v0,&$v1,&$v2,&$v3,&$v4]);return $r;});
t(function(){$v0=true;$v1=2.5;$v2='5';$v3=0;$w0=2.5;$r=(new C1(...[$v0,$v1,$v2,$v3,'c'=>$w0]))->v;return $r;});
t(function(){$r=call_user_func_array('f2',[1]);return $r;});
t(function(){$v0=[];$r=(new C7(...[$v0,new ArrayObject([1])],...[]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=7;$v1=null;$r=(function()use(&$v0,&$v1){$f='f0';return $f(...[$v0,$v1],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0=false;$v1=false;$v2=false;$w0=7;$w1=7;$r=call_user_func_array($GLOBALS['f5'],[$v0,$v1,$v2,'d'=>$w0,'a'=>$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1];});
t(function(){$v0='x';$v1='x';$v2='x';$v3=true;$w0='5';$w1=1;$w2='1.5';$r=(new C1($v0,$v1,$v2,$v3,c:$w0,d:$w1,a:$w2))->v;return $r;});
t(function(){$r=(new C6())->v;return $r;});
t(function(){$v0=7;$v1='5 apples';$w0=7;$r=(new ReflectionClass('C7'))->newInstanceArgs([&$v0,&$v1])->v;return $r;});
t(function(){$r=call_user_func_array('f2',[]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f5'],['5','d'=>'1.5','c'=>[],'a'=>true,'b'=>false]);return $r;});
t(function(){$r=(new ReflectionClass('C7'))->newInstanceArgs([7,null])->v;return $r;});
t(function(){$v0=7;$w0=[1];$r=(new C6(...[&$v0,new ArrayObject([1])],...['b'=>&$w0]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=f3(...)(2.5,new ArrayObject([1]));return $r;});
t(function(){$r=(function(){$f=new C4;return $f();})();return $r;});
t(function(){$r=f3('x','1.5',7,new ArrayObject([1]),a:0);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f5'],[[1],'c'=>2.5,'a'=>'1.5']);return $r;});
t(function(){$r=call_user_func(new C4,[1],false,'1.5');return $r;});
t(function(){$v0=[];$v1='5';$v3=[1];$v4='5 apples';$w0='5';$r=call_user_func($GLOBALS['f5'],$v0,$v1,new ArrayObject([1]),$v3,$v4);return $r;});
t(function(){$v0=7;$v1='x';$v3=2.5;$w0='5';$w1=0;$r=(new C1(...[$v0,$v1,new ArrayObject([1]),$v3],...['b'=>$w0,'c'=>$w1]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v3,$w0,$w1];});
t(function(){$r=(new C7(...[null],...[]))->v;return $r;});
t(function(){$r=(new ReflectionClass('C6'))->newInstanceArgs([0,'5 apples'])->v;return $r;});
t(function(){$v0=[];$v1=1;$v2=1;$v3=true;$r=f0(...[$v0,$v1,$v2,$v3],...[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(7,'1.5',0);})();return $r;});
t(function(){$r=(new C7(...[[1],false,0],...['a'=>false,'c'=>7,'b'=>7]))->v;return $r;});
t(function(){$r=(new C7(7,[],new ArrayObject([1])))->v;return $r;});
t(function(){$r=(new C7(...[new ArrayObject([1]),'x']))->v;return $r;});
t(function(){$w0='x';$w1='5 apples';$r=(function()use(&$w0,&$w1){$f='f3';return $f(...['b'=>&$w0,'a'=>&$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$r=(new C6(...['1.5','b'=>[]]))->v;return $r;});
t(function(){$v0=1;$v1=null;$v2=0;$v3='1.5';$v4=1;$w0=[];$r=call_user_func(new C4,$v0,$v1,$v2,$v3,$v4);return $r;});
