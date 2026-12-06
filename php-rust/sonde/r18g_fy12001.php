<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

$GLOBALS['f0']=function(&$a,string $b,array &$c,int &$d=3){$a='M';$c='M';$d='M';return [$a,$b,$c,$d];};
class C1{public $v;function __construct(array &...$a){$this->v=[$a];}}
function f2($a='d'){return [$a];}
function f3(string|float $a,mixed $b,int &$c=3,$d){$c='M';return [$a,$b,$c,$d];}
class C4{public $v;function __construct(int &$a,?int $b=null,mixed $c=null){$this->v=[$a,$b,$c];}}
$GLOBALS['f5']=function(int|float $a=1,float &$b,mixed ...$c){return [$a,$b,$c];};
$GLOBALS['f6']=function(string $a='s',mixed &$b,string|float &$c){return [$a,$b,$c];};
class C7{public $v;function __construct(array $a,int|string &...$b){$this->v=[$a,$b];}}
t(function(){$r=f2();return $r;});
t(function(){$r=f3(7,'x',b:true,a:true);return $r;});
t(function(){$v0=1;$v1=false;$v2=false;$w0=2.5;$r=call_user_func($GLOBALS['f5'],$v0,$v1,$v2);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(...['1.5'],...['b'=>0,'c'=>null]);})();return $r;});
t(function(){$v0='x';$v1='x';$r=(function()use(&$v0,&$v1){$f=$GLOBALS['f0'];return $f(...[$v0,$v1],...[]);})();return $r;});
t(function(){$w0=null;$r=(new C1(...['a'=>$w0]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=f3();return $r;});
t(function(){$r=(new C7(...[]))->v;return $r;});
t(function(){$v0=2.5;$v1=null;$v2=[1];$r=call_user_func_array($GLOBALS['f6'],[$v0,$v1,$v2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=f2(...[new ArrayObject([1]),false]);return $r;});
t(function(){$v0=[];$w0=true;$w1='1.5';$r=call_user_func($GLOBALS['f6'],$v0);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(0,'5 apples',true,'5 apples');})();return $r;});
t(function(){$r=array_map($GLOBALS['f5'],[new ArrayObject([1])]);return $r;});
t(function(){$r=(new C4(...[]))->v;return $r;});
t(function(){$r=(new ReflectionClass('C4'))->newInstanceArgs([[1],false])->v;return $r;});
t(function(){$v1=2.5;$v2='x';$v3=true;$v4=7;$w0=2.5;$r=(new C4(...[new ArrayObject([1]),$v1,$v2,$v3,$v4],...['c'=>$w0]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1,$v2,$v3,$v4,$w0];});
t(function(){$v0=2.5;$r=(function()use(&$v0){$f=$GLOBALS['f5'];return $f(...[$v0],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=1;$v1=null;$v2=7;$v3=[];$r=f3($v0,$v1,$v2,$v3);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3];});
t(function(){$v0='5';$v1=[1];$v2=[];$r=(function()use(&$v0,&$v1,&$v2){$f=$GLOBALS['f0'];return $f(...[&$v0,&$v1,&$v2],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$v0=null;$r=call_user_func_array('f2',[$v0]);return $r;});
t(function(){$v0='x';$r=(new C7(...[$v0]))->v;return $r;});
t(function(){$r=(new ReflectionClass('C7'))->newInstanceArgs([7])->v;return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f5'],[false]);return $r;});
t(function(){$r=(new ReflectionClass('C7'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=f2(...[0,'5',[1]],...['a'=>false]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(...[7,[],'5 apples','c'=>'5','b'=>'x','a'=>true]);})();return $r;});
t(function(){$r=call_user_func_array('f2',['a'=>true]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(...[]);})();return $r;});
t(function(){$v0=[1];$v1='1.5';$r=call_user_func_array($GLOBALS['f5'],[&$v0,&$v1]);return $r;});
t(function(){$r=(new C4())->v;return $r;});
t(function(){$r=(new ReflectionClass('C1'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=f3(null,true,a:7,d:[1]);return $r;});
t(function(){$v0=false;$r=(function()use(&$v0){$f='f2';return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(...['5 apples',false]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f6'],[null,false,false]);return $r;});
t(function(){$v0='1.5';$v1=[];$v2=7;$r=(function()use(&$v0,&$v1,&$v2){$f=$GLOBALS['f6'];return $f(...[$v0,$v1,$v2],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$v0=[1];$w0='x';$r=(new C7(...[$v0],...['a'=>$w0]))->v;return $r;});
t(function(){$v0=false;$v1='5 apples';$v2=7;$w1=true;$r=(function()use(&$v0,&$v1,&$v2,&$w1){$f=$GLOBALS['f6'];return $f($v0,$v1,$v2);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w1];});
t(function(){$v0=true;$w1=7;$r=(function()use(&$v0,&$w1){$f=$GLOBALS['f5'];return $f(...[$v0],...['b'=>new ArrayObject([1]),'a'=>$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w1];});
t(function(){$r=f2();return $r;});
