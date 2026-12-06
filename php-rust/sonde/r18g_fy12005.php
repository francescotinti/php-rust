<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

function f0($a='d',?float $b=null){yield [$a,$b];}
class C1{public $v;function __construct(&$a='d',?string $b=null,?int $c,float $d){$this->v=[$a,$b,$c,$d];}}
class C2{static function m(string $a='s',int|float $b,?string $c=null,&...$d){yield [$a,$b,$c,$d];}}
function f3(float|string $a=1.5,$b,mixed $c,int|float ...$d){return [$a,$b,$c,$d];}
function f4(int|float &$a,?float $b=null,Traversable|array $c,?int &...$d){$a='M';yield [$a,$b,$c,$d];}
function f5(?string &$a,float $b,bool &$c,int|float &...$d){$a='M';$c='M';yield [$a,$b,$c,$d];}
function f6(int|string &...$a){return [$a];}
class C7{public $v;function __construct(?float $a=null,float $b,?float $c,float|string $d=1.5){$this->v=[$a,$b,$c,$d];}}
t(function(){$v0=true;$v1=false;$v2=0;$v3=0;$v4=false;$w0='5';$r=(new C7(...[&$v0,&$v1,&$v2,&$v3,&$v4],...['b'=>&$w0]))->v;return $r;});
t(function(){$r=(function(){$f='C2::m';return $f(...[]);})();return $r;});
t(function(){$r=(new ReflectionClass('C7'))->newInstanceArgs([null,'1.5'])->v;return $r;});
t(function(){$v0=null;$v1=null;$r=f5(...)($v0,$v1,new ArrayObject([1]));return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0='x';$v1=0;$w0=false;$r=(new C7(...[&$v0,&$v1,'b'=>&$w0]))->v;return $r;});
t(function(){$v0=0;$v1='5';$r=(function()use(&$v0,&$v1){$f='f0';return $f($v0,$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(function(){$f='C2::m';return $f('5',new ArrayObject([1]));})();return $r;});
t(function(){$r=f6();return $r;});
t(function(){$r=(function(){$f='C2::m';return $f([1],'x',false);})();return $r;});
t(function(){$r=(function(){$f='f4';return $f(...[]);})();return $r;});
t(function(){$r=f6();return $r;});
t(function(){$v0=null;$v1=0;$v2=2.5;$r=f0(...[$v0,$v1,$v2,'b'=>new ArrayObject([1]),'a'=>new ArrayObject([1])]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$v0='x';$v1='5';$v2=true;$r=call_user_func_array('f4',[&$v0,&$v1,&$v2]);return $r;});
t(function(){$v0=true;$w0='5';$w2=false;$r=array_map('f3',[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w2];});
t(function(){$v1=true;$r=f6(...)(new ArrayObject([1]),$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1];});
t(function(){$v0='x';$v1='x';$w0=null;$w1='5';$r=f3(...)($v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$v0=7;$v1='1.5';$r=(function()use(&$v0,&$v1){$f='f0';return $f(...[$v0,$v1],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$w0='5 apples';$w1=7;$r=(new C1(...['a'=>$w0,'d'=>$w1]))->v;return $r;});
t(function(){$r=f6(...[]);return $r;});
t(function(){$r=(function(){$f='C2::m';return $f(...[null,true,[]],...['c'=>'5 apples']);})();return $r;});
t(function(){$v0=false;$r=array_map('C2::m',[$v0]);return $r;});
t(function(){$v0=1;$v1=null;$w0=1;$w1=false;$r=(function()use(&$v0,&$v1,&$w0,&$w1){$f='f3';return $f($v0,$v1);})();return $r;});
t(function(){$r=(new C7(7,'x'))->v;return $r;});
t(function(){$r=(function(){$f='f0';return $f();})();return $r;});
t(function(){$v0='5 apples';$r=(new C7(...[&$v0]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(new C7(...[false,false,7],...[]))->v;return $r;});
t(function(){$v0=[1];$w0=1;$r=C2::m(...[$v0,'a'=>$w0]);return $r;});
t(function(){$r=f6(...[]);return $r;});
t(function(){$r=(function(){$f='f0';return $f();})();return $r;});
t(function(){$v0=2.5;$v1=1;$v2='5';$r=(new ReflectionClass('C1'))->newInstanceArgs([$v0,$v1,$v2])->v;return $r;});
t(function(){$r=(function(){$f='f6';return $f(...[]);})();return $r;});
t(function(){$v0='1.5';$v1=1;$v2='5 apples';$w0=[1];$w1=7;$r=(new C1($v0,$v1,$v2,d:$w0,b:$w1))->v;return $r;});
t(function(){$v0=[];$v1=2.5;$w0=[1];$w1=null;$w2=7;$w3='5';$r=f5(...[$v0,$v1,'b'=>$w0,'a'=>$w1,'z'=>$w2,'c'=>$w3]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1,$w2,$w3];});
t(function(){$v0=7;$w0=7;$w1=0;$r=call_user_func('f5',$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$v0=[];$v1=false;$w0=2.5;$r=(function()use(&$v0,&$v1,&$w0){$f='f5';return $f(...[$v0,$v1,'c'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$r=call_user_func('f6');return $r;});
t(function(){$r=(new C1(...[1,1,2.5,7]))->v;return $r;});
t(function(){$v0='x';$v1=1;$v2='x';$v3='5';$w0=[];$w1=false;$w2=1;$w3='x';$w4=true;$r=(new C7(...[$v0,$v1,$v2,$v3],...['a'=>$w0,'c'=>$w1,'d'=>$w2,'z'=>$w3,'b'=>$w4]))->v;return $r;});
t(function(){$r=call_user_func_array('f3',[]);return $r;});
t(function(){$v0=2.5;$v1='x';$w0='1.5';$w1='x';$r=C2::m(...[$v0,$v1,'a'=>$w0,'c'=>$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
