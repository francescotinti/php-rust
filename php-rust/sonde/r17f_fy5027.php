<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

$GLOBALS['f0']=function(?float &$a=null,?string $b=null,int|string ...$c){$a='M';return [$a,$b,$c];};
function f1($a,bool $b,array &$c,string $d){return [$a,$b,$c,$d];}
class C2{static function m(?float $a,array $b=[9]){return [$a,$b];}}
function f3($a){return [$a];}
class C4{public $v;function __construct(int|float $a=1,bool $b=false,float|string $c=1.5,int|string $d){$this->v=[$a,$b,$c,$d];}}
class C5{function m(Traversable|array &$a){return [$a];}}
$GLOBALS['f6']=fn($a='d')=>[$a];
function f7(?int $a=null,$b,int $c=3){return [$a,$b,$c];}
t(function(){$r=call_user_func_array('f1',[]);return $r;});
t(function(){$v0=[];$v1=null;$v2=false;$w0='5 apples';$r=call_user_func_array('f7',[&$v0,&$v1,&$v2,'a'=>&$w0,'b'=>new ArrayObject([1])]);return $r;});
t(function(){$v0=[];$v1='x';$r=C2::m(...[$v0,$v1],...[]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=f7(...)();return $r;});
t(function(){$r=array_map($GLOBALS['f0'],[0]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(false);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(...[]);})();return $r;});
t(function(){$r=call_user_func_array('C2::m',[2.5,'a'=>2.5]);return $r;});
t(function(){$v0=1;$r=call_user_func($GLOBALS['f6'],$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f='f1';return $f(...[],...['c'=>0]);})();return $r;});
t(function(){$v0=7;$v1=[1];$r=(new ReflectionClass('C4'))->newInstanceArgs([$v0,$v1])->v;return $r;});
t(function(){$v0=[];$v1='x';$w0=7;$w1='x';$r=(new C4($v0,$v1,c:$w0,a:$w1))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(...[7]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f0'],['1.5']);return $r;});
t(function(){$v0='x';$r=(function()use(&$v0){$f=[new C5,'m'];return $f(...[&$v0],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(new C4(2.5,null,a:new ArrayObject([1]),c:true,d:'x',b:'x'))->v;return $r;});
t(function(){$v0='1.5';$r=call_user_func_array($GLOBALS['f6'],[&$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0='5';$w0='x';$w1=0;$w2=7;$r=(function()use(&$v0,&$w0,&$w1,&$w2){$f='f1';return $f(...[&$v0],...['d'=>&$w0,'a'=>&$w1,'b'=>&$w2]);})();return $r;});
t(function(){$v0=true;$w0='x';$r=f3($v0,a:$w0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$v0=2.5;$r=(function()use(&$v0){$f='f3';return $f($v0);})();return $r;});
t(function(){$r=call_user_func_array('f1',[]);return $r;});
t(function(){$r=call_user_func_array('f7',[]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f0'],['b'=>'1.5']);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f0'],['b'=>'5','a'=>1]);return $r;});
t(function(){$r=(new C4(...[null,'a'=>'5 apples','c'=>new ArrayObject([1])]))->v;return $r;});
t(function(){$r=array_map($GLOBALS['f0'],[null]);return $r;});
t(function(){$v0=[];$v1='5 apples';$v2=null;$v3=[1];$w0=[];$w1=null;$w2='1.5';$w3=0;$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$w0,&$w1,&$w2,&$w3){$f='f1';return $f(...[$v0,$v1,$v2,$v3,'c'=>$w0,'a'=>$w1,'b'=>$w2,'d'=>$w3]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$w0,$w1,$w2,$w3];});
t(function(){$v0='5';$v1='5 apples';$w0='1.5';$r=(function()use(&$v0,&$v1,&$w0){$f=$GLOBALS['f6'];return $f($v0,$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$r=(function(){$f=[new C5,'m'];return $f('5');})();return $r;});
t(function(){$r=call_user_func('f7',0,[]);return $r;});
t(function(){$r=f1(...)('5');return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f6'],['a'=>[1]]);return $r;});
t(function(){$v0='1.5';$v2=2.5;$r=(new C4(...[$v0,new ArrayObject([1]),$v2],...[]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v2];});
t(function(){$v1='5';$r=call_user_func_array($GLOBALS['f0'],[new ArrayObject([1]),$v1]);return $r;});
t(function(){$r=f7(...)(false);return $r;});
t(function(){$r=(function(){$f='C2::m';return $f(...[],...['b'=>'5 apples']);})();return $r;});
t(function(){$r=C2::m('x',[1]);return $r;});
t(function(){$r=f7(new ArrayObject([1]),'5',b:[1],a:null,a:2.5);return $r;});
t(function(){$v0=true;$v1='5';$r=(new C4($v0,$v1))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0=2.5;$v1=7;$r=call_user_func_array($GLOBALS['f0'],[$v0,$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
