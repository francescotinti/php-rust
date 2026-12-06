<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

$GLOBALS['f0']=function(int|float $a=1,bool $b,array $c){return [$a,$b,$c];};
$GLOBALS['f1']=fn(array $a,$b)=>[$a,$b];
class C2{public $v;function __construct(bool $a=false){$this->v=[$a];}}
class C3{static function m(string $a,$b){return [$a,$b];}}
class C4{public $v;function __construct(int|float $a){$this->v=[$a];}}
$GLOBALS['f5']=function(mixed $a,...$b){return [$a,$b];};
#[\Deprecated("d6")] function f6(&$a,?float &$b,int|float $c){$a='M';$b='M';return [$a,$b,$c];}
function f7(?float $a){return [$a];}
t(function(){$r=(function(){$f='f7';return $f(...[],...['a'=>new ArrayObject([1])]);})();return $r;});
t(function(){$v0=[1];$w0=7;$w1=false;$r=call_user_func_array($GLOBALS['f0'],[&$v0,'b'=>&$w0,'a'=>&$w1]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f1'],['1.5',[]]);return $r;});
t(function(){$r=(new C4(...[],...[]))->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f();})();return $r;});
t(function(){$r=(new C4(...[],...[]))->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(...[1,new ArrayObject([1]),'b'=>'5']);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f1'],[new ArrayObject([1])]);return $r;});
t(function(){$v0=true;$r=(function()use(&$v0){$f=$GLOBALS['f5'];return $f(...[$v0],...[]);})();return $r;});
t(function(){$r=(new C4(...[],...[]))->v;return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f1'],[true,'b'=>new ArrayObject([1])]);return $r;});
t(function(){$r=f7(...)(2.5,2.5,'5');return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f1'],['b'=>'1.5']);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f0'],[false,false,'5']);return $r;});
t(function(){$v0='5';$v1=null;$v2=1;$w0=2.5;$w1=[];$w2=[];$r=call_user_func($GLOBALS['f0'],$v0,$v1,$v2);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1,$w2];});
t(function(){$w0=false;$r=(new ReflectionClass('C2'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=(new C2(...[],...[]))->v;return $r;});
t(function(){$w0='x';$r=(function()use(&$w0){$f='f7';return $f();})();return $r;});
t(function(){$v0=7;$v1=0;$r=(function()use(&$v0,&$v1){$f='f6';return $f($v0,$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0=7;$w0=true;$w1=[];$r=call_user_func_array('C3::m',[$v0,'b'=>$w0,'a'=>$w1]);return $r;});
t(function(){$v0=1;$w0=2.5;$r=call_user_func('f7',$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=(new C4('x','5',a:'x'))->v;return $r;});
t(function(){$v0='1.5';$w0=null;$r=(new C2(...[$v0,'a'=>$w0]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=(new C4(...[],...['a'=>true,'a'=>'1.5']))->v;return $r;});
t(function(){$r=(new C4())->v;return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f1'],[0,[1]]);return $r;});
t(function(){$v0=2.5;$r=call_user_func_array($GLOBALS['f0'],[&$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0='1.5';$v1='5 apples';$w0=[];$w1='x';$r=(function()use(&$v0,&$v1,&$w0,&$w1){$f='f6';return $f(...[&$v0,&$v1,'c'=>&$w0,'b'=>&$w1]);})();return $r;});
t(function(){$r=(new C2())->v;return $r;});
t(function(){$w0=true;$r=f6(...['b'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=call_user_func_array($GLOBALS['f0'],[[]]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f1'],['b'=>2.5,'a'=>true,'z'=>null]);return $r;});
t(function(){$r=(new C4(null,a:[1]))->v;return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f0'],[0,1,'a'=>'5','b'=>'5 apples']);return $r;});
t(function(){$r=array_map('C3::m',['5']);return $r;});
t(function(){$r=call_user_func($GLOBALS['f1'],null,'1.5');return $r;});
t(function(){$v1='x';$w0=[];$w1=[];$r=(function()use(&$v1,&$w0,&$w1){$f=$GLOBALS['f1'];return $f(...[new ArrayObject([1]),&$v1],...['a'=>&$w0,'b'=>&$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1,$w0,$w1];});
t(function(){$r=C3::m(...[true,'5','b'=>'5 apples','z'=>'5','a'=>[]]);return $r;});
t(function(){$r=(new C2(...['a'=>0]))->v;return $r;});
t(function(){$v0=null;$r=C3::m($v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
