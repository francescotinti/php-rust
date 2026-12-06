<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

class C0{static function m(int|float $a,mixed $b){return [$a,$b];}}
class C1{function m(string|float $a,int $b=3,Traversable|array $c=[],$d){yield [$a,$b,$c,$d];}}
$GLOBALS['f2']=fn(float $a,?int $b,float|string $c)=>[$a,$b,$c];
class C3{public $v;function __construct(?float &$a,string|float &...$b){$this->v=[$a,$b];}}
function f4(bool $a){return [$a];}
class C5{static function m(array $a=[9],?int $b){return [$a,$b];}}
function f6(int &$a){return [$a];}
class C7{public $v;function __construct(int|string &$a){$this->v=[$a];}}
t(function(){$v0='5 apples';$v1='1.5';$v2=null;$w0=false;$w1=2.5;$w2='5 apples';$w3=[];$r=(function()use(&$v0,&$v1,&$v2,&$w0,&$w1,&$w2,&$w3){$f=[new C1,'m'];return $f(...[$v0,$v1,$v2],...['c'=>$w0,'b'=>$w1,'a'=>$w2,'d'=>$w3]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1,$w2,$w3];});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(...['5']);})();return $r;});
t(function(){$v0=2.5;$v1=7;$v2=7;$w1=0;$r=call_user_func([new C1,'m'],$v0,$v1,$v2);return $r;});
t(function(){$r=(function(){$f='f4';return $f(...[]);})();return $r;});
t(function(){$r=call_user_func_array('C0::m',[1,'b'=>'1.5']);return $r;});
t(function(){$v0='x';$r=(new C7(...[$v0],...[]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$w0=true;$r=(new C7(...['a'=>&$w0]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$w0=[];$r=(new C7(...['a'=>&$w0]))->v;return $r;});
t(function(){$r=f6(...['1.5','x','1.5'],...[]);return $r;});
t(function(){$w0=true;$r=(new C3(a:$w0))->v;return $r;});
t(function(){$r=(new C7(new ArrayObject([1]),a:1))->v;return $r;});
t(function(){$r=(new C3(...[true],...[]))->v;return $r;});
t(function(){$r=(function(){$f='f6';return $f(...[new ArrayObject([1])],...[]);})();return $r;});
t(function(){$r=f6(...[new ArrayObject([1])],...['a'=>'x']);return $r;});
t(function(){$r=f4();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(...[new ArrayObject([1]),[]]);})();return $r;});
t(function(){$r=(function(){$f='f4';return $f(...[],...[]);})();return $r;});
t(function(){$v0=0;$w0=null;$r=(function()use(&$v0,&$w0){$f=[new C1,'m'];return $f(...[&$v0,'d'=>&$w0]);})();return $r;});
t(function(){$w0=false;$w1=true;$w2='5 apples';$r=call_user_func_array($GLOBALS['f2'],['a'=>$w0,'b'=>$w1,'c'=>$w2]);return $r;});
t(function(){$r=f6();return $r;});
t(function(){$v0=0;$r=(new C7(...[$v0]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0='x';$v1=true;$v2='5 apples';$w0=false;$w1=[1];$r=(function()use(&$v0,&$v1,&$v2,&$w0,&$w1){$f='C5::m';return $f(...[&$v0,&$v1,&$v2],...['b'=>&$w0,'a'=>&$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1];});
t(function(){$v0=1;$v1='5';$r=C0::m($v0,$v1);return $r;});
t(function(){$v0='5 apples';$r=(new C3(...[$v0],...[]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=7;$r=(function()use(&$v0){$f='f6';return $f(...[&$v0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func('f6');return $r;});
t(function(){$r=(new ReflectionClass('C7'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=call_user_func($GLOBALS['f2']);return $r;});
t(function(){$r=call_user_func_array('f6',[]);return $r;});
t(function(){$r=C5::m(...[],...[]);return $r;});
t(function(){$v0=0;$v1=0;$r=C5::m(...[$v0,$v1]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f2'],[true,'x','c'=>1,'b'=>2.5]);return $r;});
t(function(){$v0='5';$v1=null;$v2=7;$w0='5';$r=(new ReflectionClass('C7'))->newInstanceArgs([$v0,$v1,$v2])->v;return $r;});
t(function(){$v0='1.5';$v1=7;$r=call_user_func($GLOBALS['f2'],$v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0=[];$r=call_user_func('f6',$v0);return $r;});
t(function(){$r=(function(){$f='C5::m';return $f([],false);})();return $r;});
t(function(){$r=(new ReflectionClass('C3'))->newInstanceArgs(['x'])->v;return $r;});
t(function(){$r=(new C3(...['1.5']))->v;return $r;});
t(function(){$v0='5';$r=call_user_func_array($GLOBALS['f2'],[&$v0]);return $r;});
t(function(){$r=(function(){$f='C5::m';return $f(...[],...['b'=>null]);})();return $r;});
