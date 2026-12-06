<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

class C0{function __invoke(?float $a){yield [$a];}}
function f1(bool $a,?int $b,Traversable|array $c=[],array $d){yield [$a,$b,$c,$d];}
class C2{function m(bool $a=false,int|float ...$b){return [$a,$b];}}
class C3{function m(&$a,?int $b,$c,int|string $d=4){$a='M';return [$a,$b,$c,$d];}}
class C4{public $v;function __construct($a,?string &...$b){$this->v=[$a,$b];}}
class C5{function m(int|float $a=1,int|string $b,?int $c){return [$a,$b,$c];}}
class C6{public $v;function __construct(float $a){$this->v=[$a];}}
class C7{static function m(bool $a=false){return [$a];}}
t(function(){$w0=null;$w1='5';$w2=false;$r=f1(...['b'=>&$w0,'c'=>&$w1,'a'=>&$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2];});
t(function(){$r=C7::m(false,false,a:'x',z:[]);return $r;});
t(function(){$r=(new C4(...['a'=>'5']))->v;return $r;});
t(function(){$r=(new ReflectionClass('C6'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=call_user_func([new C2,'m']);return $r;});
t(function(){$r=(function(){$f=new C0;return $f(...[2.5],...['a'=>'5']);})();return $r;});
t(function(){$v0=true;$w0=1;$r=call_user_func_array([new C2,'m'],[&$v0,'a'=>&$w0]);return $r;});
t(function(){$v0=7;$r=call_user_func_array([new C3,'m'],[$v0]);return $r;});
t(function(){$r=call_user_func('f1');return $r;});
t(function(){$w0='5 apples';$w1=0;$r=(new C5)->m(...['c'=>$w0,'b'=>$w1,'a'=>new ArrayObject([1])]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$r=array_map([new C3,'m'],['x']);return $r;});
t(function(){$r=f1(...[new ArrayObject([1])]);return $r;});
t(function(){$r=(new C6(...[],...['a'=>new ArrayObject([1])]))->v;return $r;});
t(function(){$v0=[1];$v1=1;$v2=7;$v3=[1];$w0=0;$w1='5 apples';$w2=1;$r=f1($v0,$v1,$v2,$v3,b:$w0,a:$w1,c:$w2);return $r;});
t(function(){$v0=[];$r=call_user_func([new C2,'m'],$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=f1(...[],...['b'=>'5 apples','c'=>1]);return $r;});
t(function(){$r=f1(null,'5',0);return $r;});
t(function(){$r=(new ReflectionClass('C6'))->newInstanceArgs([true])->v;return $r;});
t(function(){$r=(new C2)->m();return $r;});
t(function(){$r=call_user_func(new C0);return $r;});
t(function(){$v1=1;$v2='x';$v3=[1];$w0=1;$w1=true;$w2=null;$w3=null;$r=call_user_func('f1',new ArrayObject([1]),$v1,$v2,$v3);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1,$v2,$v3,$w0,$w1,$w2,$w3];});
t(function(){$r=(new C4(...[[],[]]))->v;return $r;});
t(function(){$r=call_user_func_array([new C2,'m'],['a'=>true,'a'=>'5 apples']);return $r;});
t(function(){$r=(new C4(...[],...[]))->v;return $r;});
t(function(){$r=(new C2)->m(...[false]);return $r;});
t(function(){$r=(function(){$f=new C0;return $f(...[true],...[]);})();return $r;});
t(function(){$r=f1(...[[1],true,'c'=>[],'d'=>null,'b'=>7]);return $r;});
t(function(){$v0=false;$v1='1.5';$v2=0;$v3=0;$v4=0;$v5='5 apples';$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$v4,&$v5){$f=[new C3,'m'];return $f($v0,$v1,$v2,$v3,$v4,$v5);})();return $r;});
t(function(){$v0=1;$v1=false;$v2=1;$v3=false;$v4=7;$r=(new C3)->m($v0,$v1,$v2,$v3,$v4);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$v4];});
t(function(){$r=call_user_func_array([new C2,'m'],['a'=>false]);return $r;});
t(function(){$r=(function(){$f=[new C5,'m'];return $f(...['1.5',false,'a'=>false,'b'=>[1]]);})();return $r;});
t(function(){$v0=0;$v1='x';$r=call_user_func('C7::m',$v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(new C6(...[]))->v;return $r;});
t(function(){$v0='1.5';$v1='5 apples';$v2='1.5';$r=(new C5)->m(...[$v0,$v1,$v2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=(new ReflectionClass('C4'))->newInstanceArgs([])->v;return $r;});
t(function(){$v0=1;$v1=2.5;$v2='5';$v3=[];$w0=false;$w1=0;$r=call_user_func_array([new C3,'m'],[$v0,$v1,$v2,$v3,'d'=>$w0,'b'=>$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$w0,$w1];});
t(function(){$r=(function(){$f='C7::m';return $f(...[7]);})();return $r;});
t(function(){$v0=7;$w0=2.5;$r=(function()use(&$v0,&$w0){$f=[new C2,'m'];return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$v0='5';$v1=2.5;$v2=true;$w0='5';$r=(new C3)->m(...[&$v0,&$v1,&$v2,'a'=>&$w0]);return $r;});
t(function(){$w0=[1];$r=(new C4(z:$w0))->v;return $r;});
