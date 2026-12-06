<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

function f0($a,int ...$b){return [$a,$b];}
class C1{static function m(int|float $a=1,?string $b,int|string ...$c){return [$a,$b,$c];}}
class C2{static function m($a,float $b=2.5,mixed $c=null){return [$a,$b,$c];}}
class C3{static function m(array &$a=[9],?int &$b=null,?float $c=null){$a='M';$b='M';return [$a,$b,$c];}}
function f4($a='d',$b){return [$a,$b];}
class C5{static function m(int|string $a=4,?int &$b=null,bool $c,float|string $d){return [$a,$b,$c,$d];}}
class C6{function m(?string $a,string|float $b,?string $c=null){return [$a,$b,$c];}}
class C7{public $v;function __construct(string ...$a){$this->v=[$a];}}
t(function(){$r=(new ReflectionClass('C7'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=call_user_func_array('f4',[]);return $r;});
t(function(){$r=f0(...[]);return $r;});
t(function(){$r=call_user_func_array('f0',[]);return $r;});
t(function(){$v0=true;$v1=true;$w0=[];$r=C1::m($v0,$v1,a:$w0);return $r;});
t(function(){$r=(new ReflectionClass('C7'))->newInstanceArgs([])->v;return $r;});
t(function(){$v0=7;$v1=null;$w0=0;$w1=2.5;$w3=1;$r=call_user_func_array('C3::m',[&$v0,&$v1,'b'=>&$w0,'a'=>&$w1,'a'=>new ArrayObject([1]),'c'=>&$w3]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1,$w3];});
t(function(){$r=f0([1],a:[1]);return $r;});
t(function(){$v0=[];$w0=false;$w2=true;$w3=null;$r=C5::m($v0,a:$w0,d:new ArrayObject([1]),b:$w2,c:$w3);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w2,$w3];});
t(function(){$r=(function(){$f='C2::m';return $f(...[],...['a'=>'x','c'=>'1.5']);})();return $r;});
t(function(){$r=(new C7(...[],...[]))->v;return $r;});
t(function(){$r=C5::m('5 apples',new ArrayObject([1]),[],'1.5',b:null,d:'x',a:false,z:null);return $r;});
t(function(){$r=call_user_func_array([new C6,'m'],[7,'5 apples',true,'a'=>'1.5','b'=>false,'c'=>null]);return $r;});
t(function(){$r=(function(){$f='f0';return $f(...['5 apples'],...['a'=>[]]);})();return $r;});
t(function(){$v0=[1];$r=call_user_func('C1::m',$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func_array([new C6,'m'],[false,'a'=>'x']);return $r;});
t(function(){$v0=true;$r=(function()use(&$v0){$f='f0';return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func('f0');return $r;});
t(function(){$r=(function(){$f='C1::m';return $f(null);})();return $r;});
t(function(){$r=(function(){$f='C5::m';return $f(...[],...[]);})();return $r;});
t(function(){$w0='5';$w1=1;$w2='5';$r=C2::m(...['a'=>$w0,'c'=>$w1,'b'=>$w2]);return $r;});
t(function(){$w0=false;$w1=null;$w2=null;$r=call_user_func('C3::m');return $r;});
t(function(){$v1='x';$r=(function()use(&$v1){$f='C5::m';return $f(...[new ArrayObject([1]),&$v1],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1];});
t(function(){$v0=2.5;$v1=false;$v2=2.5;$r=(function()use(&$v0,&$v1,&$v2){$f='C2::m';return $f($v0,$v1,$v2);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$v0=0;$r=(function()use(&$v0){$f='C2::m';return $f($v0);})();return $r;});
t(function(){$r=call_user_func_array('C5::m',[]);return $r;});
t(function(){$r=call_user_func_array('C2::m',['1.5','b'=>1,'c'=>new ArrayObject([1])]);return $r;});
t(function(){$r=f4(...)();return $r;});
t(function(){$r=C2::m(0,'x',true);return $r;});
t(function(){$r=f0(...)('5');return $r;});
t(function(){$w0='5';$r=(new C7(...[],...['a'=>$w0]))->v;return $r;});
t(function(){$v0='5';$v1=true;$v2=2.5;$v3=7;$v4=true;$w0='5 apples';$w1=2.5;$w2=[];$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$v4,&$w0,&$w1,&$w2){$f=[new C6,'m'];return $f(...[&$v0,&$v1,&$v2,&$v3,&$v4,'a'=>&$w0,'b'=>&$w1,'c'=>&$w2]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$v4,$w0,$w1,$w2];});
t(function(){$v0=1;$v1=7;$r=call_user_func_array('C3::m',[$v0,$v1]);return $r;});
t(function(){$r=f0(...[],...[]);return $r;});
t(function(){$r=f0(...['a'=>0]);return $r;});
t(function(){$v0='x';$v1='5 apples';$r=call_user_func_array('C1::m',[&$v0,&$v1]);return $r;});
t(function(){$r=(new C7())->v;return $r;});
t(function(){$v1=null;$v2=7;$r=f4(...[new ArrayObject([1]),$v1,$v2]);return $r;});
t(function(){$v0=true;$w0=true;$r=(function()use(&$v0,&$w0){$f='C2::m';return $f(...[$v0,'a'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=(new C7())->v;return $r;});
