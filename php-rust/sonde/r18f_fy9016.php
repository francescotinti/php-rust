<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

class C0{public $v;function __construct(float $a,...$b){$this->v=[$a,$b];}}
class C1{function __invoke(&$a,string|float &$b){yield [$a,$b];}}
class C2{public $v;function __construct(int $a,&$b){$this->v=[$a,$b];}}
function f3(array $a,?string $b,?float $c=null,float $d=2.5){return [$a,$b,$c,$d];}
$GLOBALS['f4']=function(?int $a=null,bool $b=false,&$c='d',string $d='s'){return [$a,$b,$c,$d];};
function f5(float|string $a=1.5){return [$a];}
$GLOBALS['f6']=fn(string $a,mixed $b,Traversable|array $c)=>[$a,$b,$c];
function f7(bool ...$a){yield [$a];}
t(function(){$w0=true;$w1=[1];$w2='x';$w3=0;$r=(function()use(&$w0,&$w1,&$w2,&$w3){$f=$GLOBALS['f6'];return $f();})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2,$w3];});
t(function(){$r=f5(...)(null);return $r;});
t(function(){$v0=0;$v1=0;$v2=[1];$v3=0;$r=call_user_func_array('f3',[&$v0,&$v1,&$v2,&$v3]);return $r;});
t(function(){$r=(function(){$f='f3';return $f('5 apples',new ArrayObject([1]),2.5);})();return $r;});
t(function(){$w0='5';$r=f5(a:$w0);return $r;});
t(function(){$r=(new ReflectionClass('C0'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=(function(){$f='f5';return $f();})();return $r;});
t(function(){$r=(function(){$f='f7';return $f(...[],...[]);})();return $r;});
t(function(){$v0=0;$v2='5 apples';$v3=7;$w0=null;$w1=true;$w2=1;$r=(function()use(&$v0,&$v2,&$v3,&$w0,&$w1,&$w2){$f='f3';return $f($v0,new ArrayObject([1]),$v2,$v3);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v2,$v3,$w0,$w1,$w2];});
t(function(){$v0='5 apples';$v1=7;$w0=2.5;$w1=0;$w2=false;$r=(function()use(&$v0,&$v1,&$w0,&$w1,&$w2){$f=$GLOBALS['f6'];return $f($v0,$v1);})();return $r;});
t(function(){$r=(new C0(...[],...[]))->v;return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f4'],[[],'5 apples',1,[1],null,'a'=>0,'b'=>[],'c'=>'1.5','d'=>true]);return $r;});
t(function(){$v0='5';$v2=null;$r=call_user_func_array('f3',[&$v0,new ArrayObject([1]),&$v2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v2];});
t(function(){$r=call_user_func_array($GLOBALS['f6'],['c'=>true]);return $r;});
t(function(){$r=call_user_func_array(new C1,['a'=>1,'b'=>'1.5','a'=>2.5]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f4'],[[1],false,[1],1,null]);return $r;});
t(function(){$v0=null;$v1=true;$v2=true;$w0=false;$w1='5 apples';$r=(function()use(&$v0,&$v1,&$v2,&$w0,&$w1){$f=$GLOBALS['f4'];return $f($v0,$v1,$v2);})();return $r;});
t(function(){$v0=1;$r=(new C0(...[$v0],...[]))->v;return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f6'],['x','5','c'=>false]);return $r;});
t(function(){$v0='x';$w0=null;$r=array_map('f5',[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$v0='5';$r=(function()use(&$v0){$f='f5';return $f(...[&$v0]);})();return $r;});
t(function(){$r=f5();return $r;});
t(function(){$r=call_user_func_array(new C1,['b'=>[]]);return $r;});
t(function(){$r=(new C2(...[[1],'5'],...[]))->v;return $r;});
t(function(){$v0=[];$v1=7;$r=f3(...)($v0,$v1);return $r;});
t(function(){$r=f5(null,a:[1],z:false);return $r;});
t(function(){$v0=null;$v1='5';$v2=false;$v3=false;$r=(function()use(&$v0,&$v1,&$v2,&$v3){$f=$GLOBALS['f6'];return $f($v0,$v1,$v2,$v3);})();return $r;});
t(function(){$v0=1;$r=(function()use(&$v0){$f='f3';return $f(...[$v0]);})();return $r;});
t(function(){$r=f5(...[null],...[]);return $r;});
t(function(){$v0=[];$v1=[1];$v2=[];$w0=[1];$w1='5';$w2=0;$w3='5 apples';$r=call_user_func_array($GLOBALS['f6'],[$v0,$v1,$v2,'a'=>$w0,'z'=>$w1,'b'=>$w2,'c'=>$w3]);return $r;});
t(function(){$r=f7(...)();return $r;});
t(function(){$r=call_user_func($GLOBALS['f6']);return $r;});
t(function(){$r=(function(){$f='f3';return $f(1,'5');})();return $r;});
t(function(){$r=(new ReflectionClass('C0'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=(new C0('5 apples',null,new ArrayObject([1]),a:false))->v;return $r;});
t(function(){$r=(new C2(...['x'],...[]))->v;return $r;});
t(function(){$r=(new C0(...[],...[]))->v;return $r;});
t(function(){$v0='5 apples';$v1='x';$r=f7(...[&$v0,&$v1],...[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(...[7,[1],false,7]);})();return $r;});
t(function(){$r=f5(false);return $r;});
