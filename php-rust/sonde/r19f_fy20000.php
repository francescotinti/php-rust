<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

class C0{public $v;function __construct(float|string $a,int $b,Traversable|array $c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c];}}
class C1{static function m(?int $a=null,int|string $b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
$GLOBALS['f2']=fn(float $a)=>[$a];
$GLOBALS['f3']=fn(string $a,array $b=[9],$c='d',array $d=[9])=>[$a,$b,$c,$d];
$GLOBALS['f4']=fn(float $a,int|string $b,$c='d')=>[$a,$b,$c];
class C5{public $v;function __construct($a='d'){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a];}}
class C6{public $v;function __construct(array $a,int $b=3){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b];}}
$GLOBALS['f7']=fn(string|float $a,$b='d',?string $c,?string $d=null)=>[$a,$b,$c,$d];
t(function(){$v1=true;$w0=[1];$w1='5';$w2=true;$r=(new C0(new ArrayObject([1]),$v1,c:$w0,b:$w1,a:$w2))->v;return $r;});
t(function(){$v0=[];$v1='5';$v2=true;$r=(function()use(&$v0,&$v1,&$v2){$f=$GLOBALS['f4'];return $f(...[$v0,$v1,$v2],...[]);})();return $r;});
t(function(){$r=(new C6(...[true,1,'a'=>'1.5']))->v;return $r;});
t(function(){$r=call_user_func_array('C1::m',[1,[]]);return $r;});
t(function(){$r=(new C0(...['5 apples','x',null],...[]))->v;return $r;});
t(function(){$r=(new C6([1],b:0))->v;return $r;});
t(function(){$r=(new ReflectionClass('C6'))->newInstanceArgs(['5 apples'])->v;return $r;});
t(function(){$v0=0;$w0=[1];$w1=7;$r=array_map($GLOBALS['f4'],[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$v0=[];$w0=[];$w1='5 apples';$w2=7;$r=(new C6(...[$v0,'y'=>$w0,'b'=>$w1,'a'=>$w2]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2];});
t(function(){$r=(new C5(...[],...[]))->v;return $r;});
t(function(){$v0=null;$v1=[];$v2=1;$v3=true;$r=call_user_func_array($GLOBALS['f7'],[$v0,$v1,$v2,$v3]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3];});
t(function(){$r=(new ReflectionClass('C5'))->newInstanceArgs([null])->v;return $r;});
t(function(){$v0=[1];$v1=2.5;$v2=7;$w0=true;$w1='5 apples';$r=(function()use(&$v0,&$v1,&$v2,&$w0,&$w1){$f=$GLOBALS['f7'];return $f($v0,$v1,$v2);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1];});
t(function(){$v0=false;$v1=0;$r=call_user_func($GLOBALS['f7'],$v0,$v1);return $r;});
t(function(){$r=(new C5(...[],...['a'=>null,'y'=>true,'z'=>false]))->v;return $r;});
t(function(){$w0=7;$r=C1::m(...['b'=>$w0]);return $r;});
t(function(){$r=call_user_func($GLOBALS['f4'],[],false);return $r;});
t(function(){$r=C1::m(...[false],...[]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f2'],[0,new ArrayObject([1])]);return $r;});
t(function(){$v0=[];$v1=7;$v2='1.5';$v3=7;$w0=[1];$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$w0){$f=$GLOBALS['f7'];return $f($v0,$v1,$v2,$v3);})();return $r;});
t(function(){$v1='x';$v2=false;$v3=[];$w0='5';$w1='5';$r=(function()use(&$v1,&$v2,&$v3,&$w0,&$w1){$f=$GLOBALS['f7'];return $f(...[new ArrayObject([1]),&$v1,&$v2,&$v3],...['c'=>&$w0,'b'=>&$w1]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f7'],[0,new ArrayObject([1])]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(...[new ArrayObject([1])],...['a'=>1]);})();return $r;});
t(function(){$r=(new C5(y:'5 apples',a:[]))->v;return $r;});
t(function(){$w0=false;$w1=[1];$r=(function()use(&$w0,&$w1){$f=$GLOBALS['f7'];return $f(...['a'=>$w0,'z'=>$w1]);})();return $r;});
t(function(){$v0=true;$v1='5';$v2=[];$w0='5';$r=call_user_func_array($GLOBALS['f3'],[$v0,$v1,$v2,'a'=>$w0]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f3'],[new ArrayObject([1]),'x',false,'5 apples','d'=>'5','c'=>2.5]);return $r;});
t(function(){$v0=1;$v1=false;$r=(function()use(&$v0,&$v1){$f=$GLOBALS['f4'];return $f(...[$v0,$v1],...[]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f2'],[]);return $r;});
t(function(){$v0='5 apples';$v1='1.5';$v2=2.5;$r=(new C0(...[$v0,$v1,$v2]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=call_user_func_array('C1::m',[1,true,'a'=>[1]]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(...[false,new ArrayObject([1]),'1.5',[1]]);})();return $r;});
t(function(){$r=(new C0(...['c'=>null]))->v;return $r;});
t(function(){$v0=null;$r=array_map($GLOBALS['f2'],[$v0]);return $r;});
t(function(){$r=call_user_func($GLOBALS['f3'],false);return $r;});
t(function(){$v0='x';$v1='5';$r=(function()use(&$v0,&$v1){$f=$GLOBALS['f7'];return $f($v0,$v1);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f7'],['1.5']);return $r;});
t(function(){$r=(new C6(7,null))->v;return $r;});
t(function(){$r=(new C5(new ArrayObject([1])))->v;return $r;});
t(function(){$r=call_user_func($GLOBALS['f3'],0,7,0,new ArrayObject([1]),'5 apples',new ArrayObject([1]));return $r;});
