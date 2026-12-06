<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

class C0{#[\Deprecated("d0")] static function m(?float $a,?string $b,array $c,mixed $d=null){return [$a,$b,$c,$d];}}
function f1(float|string $a,bool $b,array $c=[9]){return [$a,$b,$c];}
class C2{static function m(array $a,$b='d',float $c,$d){return [$a,$b,$c,$d];}}
class C3{function __invoke(string $a){return [$a];}}
function f4(int $a,float|string $b=1.5,?int $c,string ...$d){return [$a,$b,$c,$d];}
class C5{public $v;function __construct(string $a,bool ...$b){$this->v=[$a,$b];}}
function f6(int|float $a=1,$b,$c){return [$a,$b,$c];}
class C7{public $v;function __construct($a='d',?int $b=null,string|float $c='d',$d){$this->v=[$a,$b,$c,$d];}}
t(function(){$v0=true;$v1=2.5;$v2=false;$w0=0;$w1=2.5;$r=C2::m($v0,$v1,$v2,d:$w0,a:$w1);return $r;});
t(function(){$v0=[1];$w0='x';$w1=null;$w2=0;$w3='5 apples';$r=C0::m(...[$v0,'c'=>$w0,'b'=>$w1,'a'=>$w2,'d'=>$w3]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2,$w3];});
t(function(){$v0=7;$v1=false;$r=(function()use(&$v0,&$v1){$f='C0::m';return $f(...[$v0,$v1],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=f4(...)(false,true);return $r;});
t(function(){$r=array_map('C2::m',[new ArrayObject([1])]);return $r;});
t(function(){$r=(new C7())->v;return $r;});
t(function(){$r=(function(){$f='C2::m';return $f(true);})();return $r;});
t(function(){$v0=[1];$v1=1;$v2=[1];$r=f6($v0,$v1,$v2);return $r;});
t(function(){$r=f4(...)(2.5);return $r;});
t(function(){$r=call_user_func(new C3);return $r;});
t(function(){$r=(new ReflectionClass('C5'))->newInstanceArgs([])->v;return $r;});
t(function(){$v0='1.5';$v1=[];$v2=0;$v3='x';$w0=[];$w1=2.5;$w2=7;$r=call_user_func_array('C2::m',[$v0,$v1,$v2,$v3,'b'=>$w0,'d'=>$w1,'c'=>$w2]);return $r;});
t(function(){$r=(function(){$f='f6';return $f(...[],...['b'=>null,'z'=>new ArrayObject([1])]);})();return $r;});
t(function(){$v0=true;$v1=1;$v2='5';$v3='1.5';$v4=null;$v5=false;$w0=0;$w1=0;$w2='1.5';$r=C0::m($v0,$v1,$v2,$v3,$v4,$v5,d:$w0,b:$w1,a:$w2);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$v4,$v5,$w0,$w1,$w2];});
t(function(){$r=(function(){$f='f4';return $f(...[2.5,[1],[]]);})();return $r;});
t(function(){$r=(new C5('5 apples'))->v;return $r;});
t(function(){$r=(function(){$f='f4';return $f(...[1,1],...[]);})();return $r;});
t(function(){$r=(function(){$f='C2::m';return $f(...[null,'a'=>[],'b'=>7]);})();return $r;});
t(function(){$v0=[1];$w2='x';$r=(new C7($v0,b:new ArrayObject([1]),d:new ArrayObject([1]),a:$w2))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w2];});
t(function(){$r=(function(){$f='f1';return $f(...[true,'x',true,new ArrayObject([1])],...['b'=>2.5,'c'=>false]);})();return $r;});
t(function(){$v0='5';$v1=[1];$v2='5';$w0='x';$w1=0;$r=f6(...[&$v0,&$v1,&$v2],...['b'=>&$w0,'c'=>&$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1];});
t(function(){$r=call_user_func_array(new C3,['a'=>false]);return $r;});
t(function(){$r=(new C5(new ArrayObject([1])))->v;return $r;});
t(function(){$v0=7;$r=call_user_func(new C3,$v0);return $r;});
t(function(){$v0='5';$v1=[1];$r=(function()use(&$v0,&$v1){$f='f6';return $f(...[$v0,$v1],...[]);})();return $r;});
t(function(){$r=call_user_func_array('f6',['c'=>new ArrayObject([1]),'a'=>0,'a'=>false,'b'=>7]);return $r;});
t(function(){$r=call_user_func_array('f1',['5 apples','5 apples']);return $r;});
t(function(){$r=f6(...)(new ArrayObject([1]),1,7);return $r;});
t(function(){$v0='5 apples';$r=call_user_func_array(new C3,[$v0,'a'=>new ArrayObject([1])]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0='5';$r=(function()use(&$v0){$f='f1';return $f($v0);})();return $r;});
t(function(){$r=call_user_func_array('C2::m',[2.5,1,[],false,'d'=>[],'a'=>'5','c'=>7,'b'=>0]);return $r;});
t(function(){$v0='5';$v1=null;$v2=[];$r=(function()use(&$v0,&$v1,&$v2){$f='f1';return $f(...[&$v0,&$v1,&$v2]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=(function(){$f='C2::m';return $f(...[true,1,2.5,new ArrayObject([1]),'c'=>'5','a'=>[1],'a'=>2.5]);})();return $r;});
t(function(){$r=f1(...)(new ArrayObject([1]),'x',0);return $r;});
t(function(){$r=(new ReflectionClass('C5'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=(function(){$f='f4';return $f();})();return $r;});
t(function(){$r=f1(...)();return $r;});
t(function(){$v0='1.5';$r=f4(...)($v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$w0=7;$r=call_user_func_array(new C3,['a'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=call_user_func_array('f6',[]);return $r;});
