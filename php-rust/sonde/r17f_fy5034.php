<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

$GLOBALS['f0']=fn(mixed $a)=>[$a];
class C1{public $v;function __construct(self|float &$a,array $b,?float $c,bool $d){$this->v=[$a,$b,$c,$d];}}
$GLOBALS['f2']=function($a,Traversable|array $b,string $c,string $d){return [$a,$b,$c,$d];};
class C3{function m(int|float $a,Traversable|array $b,$c='d',$d){return [$a,$b,$c,$d];}}
class C4{public $v;function __construct(?float $a){$this->v=[$a];}}
class C5{static function m(bool &$a=false){$a='M';return [$a];}}
class C6{public $v;function __construct(?string $a,int $b=3){$this->v=[$a,$b];}}
class C7{function m($a,string|float $b,array $c=[9],float $d){return [$a,$b,$c,$d];}}
t(function(){$v0='5';$v1=[];$v2='1.5';$w0='x';$w1='1.5';$r=(new C1(...[$v0,$v1,$v2],...['z'=>$w0,'b'=>$w1]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1];});
t(function(){$r=(new ReflectionClass('C6'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(...[[1],false]);})();return $r;});
t(function(){$r=(new C1(false,null,1))->v;return $r;});
t(function(){$w0=[1];$r=(function()use(&$w0){$f=$GLOBALS['f0'];return $f(...['a'=>$w0]);})();return $r;});
t(function(){$r=C5::m(...[]);return $r;});
t(function(){$r=C5::m(...[false]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(...['b'=>2.5,'d'=>new ArrayObject([1])]);})();return $r;});
t(function(){$v0='5';$r=(function()use(&$v0){$f=$GLOBALS['f2'];return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0='5 apples';$v1=7;$r=(new C6(...[&$v0,&$v1],...[]))->v;return $r;});
t(function(){$v0='5';$r=(function()use(&$v0){$f=$GLOBALS['f0'];return $f(...[$v0],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=C5::m(...[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(0);})();return $r;});
t(function(){$v0=0;$v1='x';$v2=7;$v3=2.5;$r=(function()use(&$v0,&$v1,&$v2,&$v3){$f=[new C7,'m'];return $f(...[$v0,$v1,$v2,$v3],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3];});
t(function(){$v1=2.5;$v2=true;$v3=[1];$v4=false;$r=(function()use(&$v1,&$v2,&$v3,&$v4){$f=$GLOBALS['f2'];return $f(...[new ArrayObject([1]),&$v1,&$v2,&$v3,&$v4]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1,$v2,$v3,$v4];});
t(function(){$r=C5::m(...[],...[]);return $r;});
t(function(){$r=C5::m(new ArrayObject([1]));return $r;});
t(function(){$v0=[];$v1=null;$v2=0;$r=C5::m(...[&$v0,&$v1,&$v2]);return $r;});
t(function(){$v0=[1];$v1=true;$v3=0;$w0=null;$w1=false;$w2=0;$w3=0;$r=(new ReflectionClass('C1'))->newInstanceArgs([$v0,$v1,new ArrayObject([1]),$v3])->v;return $r;});
t(function(){$r=call_user_func_array([new C7,'m'],[true]);return $r;});
t(function(){$w0=7;$r=(new C6(...['a'=>&$w0]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$w0='5 apples';$r=call_user_func_array($GLOBALS['f0'],['a'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$w0=false;$w1=0;$r=(new C6(b:$w0,a:$w1))->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(...['5','a'=>[1]]);})();return $r;});
t(function(){$w0=2.5;$r=(function()use(&$w0){$f=$GLOBALS['f0'];return $f(new ArrayObject([1]));})();return $r;});
t(function(){$r=(new C4(...['a'=>[]]))->v;return $r;});
t(function(){$w0=1;$r=(new ReflectionClass('C4'))->newInstanceArgs([])->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$v0='1.5';$v1=7;$w0=[];$w1=1;$r=call_user_func('C5::m',$v0,$v1);return $r;});
t(function(){$v0='5 apples';$r=call_user_func_array('C5::m',[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func_array($GLOBALS['f2'],[2.5,2.5,new ArrayObject([1]),'x','a'=>true]);return $r;});
t(function(){$r=(new C3)->m(...[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f([],'1.5');})();return $r;});
t(function(){$v0=7;$v1='5 apples';$v2='x';$r=(new C7)->m($v0,$v1,$v2);return $r;});
t(function(){$r=(new C4())->v;return $r;});
t(function(){$r=call_user_func('C5::m');return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(...[new ArrayObject([1])],...['a'=>true]);})();return $r;});
t(function(){$v0=0;$v1=null;$v2=1;$w0=1;$r=(new C1(...[&$v0,&$v1,&$v2,'d'=>&$w0]))->v;return $r;});
t(function(){$v0=2.5;$v1=0;$v2='x';$v3=[1];$r=(new ReflectionClass('C1'))->newInstanceArgs([$v0,$v1,$v2,$v3])->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3];});
t(function(){$v0=[];$v1=2.5;$r=(new C1(...[&$v0,&$v1,new ArrayObject([1])],...[]))->v;return $r;});
t(function(){$r=(function(){$f='C5::m';return $f();})();return $r;});
