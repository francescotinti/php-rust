<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

class C0{function m(int $a=3,&$b){$b='M';return [$a,$b];}}
function f1(&$a){$a='M';return [$a];}
$GLOBALS['f2']=fn($a,string|float $b,$c,$d)=>[$a,$b,$c,$d];
class C3{static function m(float|string $a,string|float $b='d'){return [$a,$b];}}
class C4{public $v;function __construct(float $a,$b='d'){$this->v=[$a,$b];}}
function f5(Traversable|array &$a=[],int &$b,Traversable|array $c,?float $d){return [$a,$b,$c,$d];}
function f6($a='d',?string $b=null,bool $c,Traversable|array $d){return [$a,$b,$c,$d];}
class C7{public $v;function __construct(int|float $a){$this->v=[$a];}}
t(function(){$v0=[1];$v1=false;$v2=2.5;$v3=2.5;$v4=[];$r=call_user_func_array($GLOBALS['f2'],[&$v0,&$v1,&$v2,&$v3,&$v4]);return $r;});
t(function(){$r=(function(){$f='f1';return $f(...[false,new ArrayObject([1]),new ArrayObject([1])]);})();return $r;});
t(function(){$v0='5 apples';$v1=[1];$r=(function()use(&$v0,&$v1){$f='C3::m';return $f($v0,$v1);})();return $r;});
t(function(){$r=call_user_func_array('C3::m',[[1],null,7,'5 apples','b'=>new ArrayObject([1]),'a'=>[1]]);return $r;});
t(function(){$r=array_map('C3::m',[7]);return $r;});
t(function(){$v0=0;$w0=7;$r=f5(...[&$v0],...['b'=>&$w0]);return $r;});
t(function(){$v0='x';$w0=1;$r=(new C7(...[$v0],...['a'=>$w0]))->v;return $r;});
t(function(){$r=f5(...[0,true,1,new ArrayObject([1]),1,1,'a'=>'5 apples']);return $r;});
t(function(){$r=(new C4(...[2.5,'5']))->v;return $r;});
t(function(){$v0=[];$v1=2.5;$v2=false;$v3=7;$r=f6(...[$v0,$v1,$v2,$v3],...[]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3];});
t(function(){$r=f1(...[[1]]);return $r;});
t(function(){$r=(new C4(0,'x',true,a:'5 apples'))->v;return $r;});
t(function(){$r=(new ReflectionClass('C4'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f2'],[]);return $r;});
t(function(){$v0='1.5';$v1=2.5;$v2='x';$v3=1;$r=(function()use(&$v0,&$v1,&$v2,&$v3){$f='f6';return $f($v0,$v1,$v2,$v3);})();return $r;});
t(function(){$r=(new ReflectionClass('C4'))->newInstanceArgs([])->v;return $r;});
t(function(){$v0=7;$v1=[1];$r=(new C4($v0,$v1))->v;return $r;});
t(function(){$v0=null;$w0='1.5';$r=(new C7(...[&$v0],...['a'=>&$w0]))->v;return $r;});
t(function(){$r=(function(){$f='f5';return $f(new ArrayObject([1]),'x',false,7);})();return $r;});
t(function(){$r=(new C7(...[],...[]))->v;return $r;});
t(function(){$r=array_map('C3::m',[[]]);return $r;});
t(function(){$r=call_user_func_array('f5',[]);return $r;});
t(function(){$v0='1.5';$v1='5 apples';$w0=7;$w1=[];$r=(function()use(&$v0,&$v1,&$w0,&$w1){$f='C3::m';return $f($v0,$v1);})();return $r;});
t(function(){$v0='5';$v1=2.5;$r=(function()use(&$v0,&$v1){$f='C3::m';return $f($v0,$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=f6(...['a'=>'x','d'=>[]]);return $r;});
t(function(){$r=(new C7(...[],...[]))->v;return $r;});
t(function(){$v0=false;$v1=0;$v2=7;$v3=7;$r=(function()use(&$v0,&$v1,&$v2,&$v3){$f=$GLOBALS['f2'];return $f($v0,$v1,$v2,$v3);})();return $r;});
t(function(){$v0='5';$v1=[];$w0=1;$w1=1;$r=(function()use(&$v0,&$v1,&$w0,&$w1){$f=$GLOBALS['f2'];return $f(...[$v0,$v1],...['b'=>$w0,'c'=>$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$v0=null;$r=f1(...[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=7;$v1=1;$v2=1;$r=call_user_func($GLOBALS['f2'],$v0,$v1,$v2);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=call_user_func_array($GLOBALS['f2'],[true,[1],'a'=>0]);return $r;});
t(function(){$v0=false;$v1=false;$w0=[1];$r=call_user_func_array('C3::m',[$v0,$v1,'z'=>$w0]);return $r;});
t(function(){$r=(new C7(...[null,'a'=>0]))->v;return $r;});
t(function(){$r=(function(){$f='C3::m';return $f(1,new ArrayObject([1]));})();return $r;});
t(function(){$v0=0;$r=(function()use(&$v0){$f='f1';return $f(...[$v0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func_array('f6',[2.5,'5',true,2.5,'c'=>true,'a'=>'1.5','d'=>[1]]);return $r;});
t(function(){$r=C3::m(...['1.5',1]);return $r;});
t(function(){$v0=7;$v1='x';$w0=[1];$r=call_user_func('C3::m',$v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$r=f1(a:2.5);return $r;});
t(function(){$r=(new ReflectionClass('C7'))->newInstanceArgs([[1]])->v;return $r;});
