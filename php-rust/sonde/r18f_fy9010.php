<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

function f0(bool $a,string $b='s'){return [$a,$b];}
$GLOBALS['f1']=function(int $a,$b='d'){return [$a,$b];};
$GLOBALS['f2']=fn(mixed $a,mixed $b=null,int|string $c=4,Traversable|array $d)=>[$a,$b,$c,$d];
class C3{function __invoke(string ...$a){return [$a];}}
class C4{public $v;function __construct($a,$b,mixed $c=null,string $d){$this->v=[$a,$b,$c,$d];}}
function f5(?float $a=null,int|float $b){return [$a,$b];}
class C6{function m(?string $a=null,bool $b=false,bool $c,?string $d=null){return [$a,$b,$c,$d];}}
class C7{function __invoke(float &$a){return [$a];}}
t(function(){$v0=7;$w0=[];$r=array_map('f0',[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$v0=0;$w1=0;$w2=true;$r=call_user_func($GLOBALS['f2'],$v0);return $r;});
t(function(){$v1=7;$v2='5';$v3=2.5;$w0='1.5';$r=(new C4(...[new ArrayObject([1]),$v1,$v2,$v3,new ArrayObject([1])],...['d'=>$w0]))->v;return $r;});
t(function(){$v0=false;$v1=2.5;$r=(function()use(&$v0,&$v1){$f=$GLOBALS['f1'];return $f(...[&$v0,&$v1]);})();return $r;});
t(function(){$r=call_user_func_array('f0',['5 apples',[1],'b'=>[1],'a'=>'5 apples']);return $r;});
t(function(){$v0=0;$w0='1.5';$r=(function()use(&$v0,&$w0){$f='f5';return $f(...[$v0],...['b'=>$w0]);})();return $r;});
t(function(){$r=(new C4(...[]))->v;return $r;});
t(function(){$r=(function(){$f=[new C6,'m'];return $f(...[7]);})();return $r;});
t(function(){$r=(function(){$f='f5';return $f([],2.5);})();return $r;});
t(function(){$r=call_user_func(new C7,null);return $r;});
t(function(){$r=call_user_func_array([new C6,'m'],[[1],2.5]);return $r;});
t(function(){$w0=null;$r=(function()use(&$w0){$f='f5';return $f();})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f();})();return $r;});
t(function(){$r=call_user_func_array(new C7,[]);return $r;});
t(function(){$v1='5';$v2=false;$w0='x';$r=(function()use(&$v1,&$v2,&$w0){$f=$GLOBALS['f2'];return $f(...[new ArrayObject([1]),$v1,$v2,'b'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1,$v2,$w0];});
t(function(){$r=(new C4([],d:0,a:7))->v;return $r;});
t(function(){$r=call_user_func_array('f5',['5 apples','5 apples','b'=>[],'z'=>7]);return $r;});
t(function(){$v0='5 apples';$v2='5 apples';$v3='5 apples';$v4=[];$v5=7;$r=(function()use(&$v0,&$v2,&$v3,&$v4,&$v5){$f=$GLOBALS['f2'];return $f($v0,new ArrayObject([1]),$v2,$v3,$v4,$v5);})();return $r;});
t(function(){$v0=[];$v1='5';$v2=true;$r=(function()use(&$v0,&$v1,&$v2){$f=[new C6,'m'];return $f(...[$v0,$v1,$v2]);})();return $r;});
t(function(){$v0=1;$v1=[1];$w0=2.5;$w1=0;$r=(function()use(&$v0,&$v1,&$w0,&$w1){$f=$GLOBALS['f1'];return $f(...[&$v0,&$v1,'a'=>&$w0,'b'=>&$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$v1='5';$r=(new C4(...[new ArrayObject([1]),$v1],...[]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1];});
t(function(){$r=(function(){$f='f5';return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func([new C6,'m'],[1],'1.5');return $r;});
t(function(){$w0='5 apples';$r=(function()use(&$w0){$f=new C7;return $f();})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f();})();return $r;});
t(function(){$v0='5';$v1=[1];$r=call_user_func_array(new C3,[$v0,$v1]);return $r;});
t(function(){$r=call_user_func_array(new C3,[]);return $r;});
t(function(){$r=(function(){$f=new C3;return $f(...[]);})();return $r;});
t(function(){$v0='5 apples';$v1=true;$w0=7;$r=(function()use(&$v0,&$v1,&$w0){$f=$GLOBALS['f2'];return $f(...[&$v0,&$v1],...['c'=>&$w0]);})();return $r;});
t(function(){$v0=2.5;$v1=[1];$w0=[];$r=(new C4(...[$v0,$v1],...['c'=>$w0]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$r=call_user_func_array('f0',[true]);return $r;});
t(function(){$v0=null;$w0=[];$w1=null;$r=(new C4(...[&$v0],...['b'=>&$w0,'a'=>&$w1,'d'=>new ArrayObject([1])]))->v;return $r;});
t(function(){$v0='5';$v1='x';$v2='5 apples';$r=(new C4($v0,$v1,$v2))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$v0='5 apples';$r=f5($v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(...['1.5',[]]);})();return $r;});
t(function(){$r=(function(){$f=new C7;return $f(...[],...[]);})();return $r;});
t(function(){$r=(new ReflectionClass('C4'))->newInstanceArgs([true,'5 apples','5'])->v;return $r;});
t(function(){$v0=1;$r=call_user_func(new C7,$v0);return $r;});
t(function(){$v0='5';$r=f5(...)($v0);return $r;});
t(function(){$v0='1.5';$r=(function()use(&$v0){$f=new C7;return $f(...[$v0]);})();return $r;});
