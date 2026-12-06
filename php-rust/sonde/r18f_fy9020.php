<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

class C0{function __invoke(string $a){return [$a];}}
$GLOBALS['f1']=function(string|float $a,?string &$b=null,int $c,mixed &...$d){return [$a,$b,$c,$d];};
class C2{function m(string|float $a,array &$b,&$c,$d){return [$a,$b,$c,$d];}}
class C3{function m(int|float &$a,int $b){return [$a,$b];}}
class C4{function m(int $a,$b,$c){return [$a,$b,$c];}}
class C5{public $v;function __construct(?int $a=null,array $b,int|string $c=4,Traversable|array $d){$this->v=[$a,$b,$c,$d];}}
class C6{function m($a,int $b){return [$a,$b];}}
class C7{public $v;function __construct(?float &$a,$b='d'){$this->v=[$a,$b];}}
t(function(){$w0=7;$r=(new C3)->m(b:$w0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$v0=true;$v1=2.5;$v2=[1];$r=(function()use(&$v0,&$v1,&$v2){$f=[new C3,'m'];return $f(...[$v0,$v1,$v2]);})();return $r;});
t(function(){$r=(function(){$f=new C0;return $f();})();return $r;});
t(function(){$r=call_user_func_array(new C0,[]);return $r;});
t(function(){$r=(new C5(...[0,'x',0]))->v;return $r;});
t(function(){$w0=1;$r=(function()use(&$w0){$f=new C0;return $f(...[new ArrayObject([1])],...['a'=>$w0]);})();return $r;});
t(function(){$v0=7;$r=call_user_func_array([new C2,'m'],[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f=[new C6,'m'];return $f(...['x','b'=>new ArrayObject([1])]);})();return $r;});
t(function(){$r=(function(){$f=[new C6,'m'];return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f=[new C3,'m'];return $f();})();return $r;});
t(function(){$r=(function(){$f=[new C3,'m'];return $f(...[false],...['b'=>'1.5','a'=>null]);})();return $r;});
t(function(){$r=call_user_func([new C3,'m']);return $r;});
t(function(){$r=call_user_func_array([new C6,'m'],[]);return $r;});
t(function(){$v0=null;$v1=7;$v2='1.5';$w0=[1];$w1=[];$r=(function()use(&$v0,&$v1,&$v2,&$w0,&$w1){$f=[new C4,'m'];return $f(...[$v0,$v1,$v2],...['a'=>$w0,'b'=>$w1]);})();return $r;});
t(function(){$r=(function(){$f=new C0;return $f(...['1.5'],...[]);})();return $r;});
t(function(){$r=array_map([new C4,'m'],[7]);return $r;});
t(function(){$r=(new C6)->m(...[]);return $r;});
t(function(){$v0='1.5';$v1=7;$v2=false;$w0=[];$w1=1;$w2=true;$r=call_user_func_array([new C2,'m'],[$v0,$v1,$v2,'c'=>$w0,'a'=>$w1,'d'=>$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1,$w2];});
t(function(){$v0=null;$v1='5 apples';$v2=[];$w1=1;$r=(function()use(&$v0,&$v1,&$v2,&$w1){$f=$GLOBALS['f1'];return $f($v0,$v1,$v2);})();return $r;});
t(function(){$r=(new C7(...[],...[]))->v;return $r;});
t(function(){$r=call_user_func(new C0);return $r;});
t(function(){$r=call_user_func_array(new C0,[2.5,'a'=>7]);return $r;});
t(function(){$r=(function(){$f=[new C2,'m'];return $f(...[null,false,false,true,'a'=>true,'b'=>[],'d'=>[]]);})();return $r;});
t(function(){$r=(new C5(new ArrayObject([1]),'x','5 apples',0,d:'5 apples'))->v;return $r;});
t(function(){$v1=1;$w0=7;$w1=[];$w2=2.5;$w3=false;$r=(new C5(new ArrayObject([1]),$v1,c:$w0,a:$w1,b:$w2,d:$w3))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1,$w0,$w1,$w2,$w3];});
t(function(){$v0=[];$v1='1.5';$r=call_user_func_array($GLOBALS['f1'],[&$v0,&$v1]);return $r;});
t(function(){$v0='5';$v1=0;$r=(new C3)->m(...[$v0,$v1],...[]);return $r;});
t(function(){$v0=false;$v1=true;$v2=7;$w0=[1];$r=(new C4)->m(...[$v0,$v1,$v2,'a'=>$w0]);return $r;});
t(function(){$v0=true;$v1='x';$w0='5';$r=(new ReflectionClass('C5'))->newInstanceArgs([&$v0,&$v1])->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$r=(function(){$f=new C0;return $f();})();return $r;});
t(function(){$r=(function(){$f=new C0;return $f('5','1.5',false);})();return $r;});
t(function(){$v0=false;$v1=[];$r=call_user_func_array([new C3,'m'],[$v0,$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0=1;$v1='x';$w0=7;$w1=false;$w2=null;$r=(new C5($v0,$v1,c:$w0,b:$w1,a:$w2))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1,$w2];});
t(function(){$r=(new C3)->m(...[]);return $r;});
t(function(){$w0=0;$w1=[1];$w2=false;$r=call_user_func([new C2,'m']);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2];});
t(function(){$r=(new C2)->m(...['1.5','1.5',0,'1.5',[1],new ArrayObject([1]),'c'=>'5 apples','a'=>false,'b'=>'5 apples']);return $r;});
t(function(){$r=(new C7(...['5 apples',[]],...['a'=>'x']))->v;return $r;});
t(function(){$v1=[];$v2='5';$w1=[];$w2=[];$r=(new C5(new ArrayObject([1]),$v1,$v2,new ArrayObject([1]),c:new ArrayObject([1]),a:$w1,d:$w2))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1,$v2,$w1,$w2];});
t(function(){$v0=2.5;$v1=1;$v2=1;$v3=null;$w0='1.5';$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$w0){$f=[new C2,'m'];return $f($v0,$v1,$v2,$v3);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$w0];});
t(function(){$r=(new C2)->m(...[0,0,null,0]);return $r;});
