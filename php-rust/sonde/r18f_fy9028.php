<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

class C0{public $v;function __construct(int|float $a,string|float $b,?float ...$c){$this->v=[$a,$b,$c];}}
class C1{static function m(array $a,int $b,?string $c,mixed ...$d){return [$a,$b,$c,$d];}}
#[\Deprecated("d2")] function f2($a,bool $b=false,bool $c){return [$a,$b,$c];}
class C3{function __invoke(array $a){return [$a];}}
$GLOBALS['f4']=function(int|float $a=1){return [$a];};
class C5{function __invoke(?int &$a,$b,float|string $c,int $d){return [$a,$b,$c,$d];}}
class C6{static function m(?string $a=null,$b,?int $c=null,string $d){return [$a,$b,$c,$d];}}
class C7{function m($a='d',array $b,mixed ...$c){return [$a,$b,$c];}}
t(function(){$r=call_user_func_array([new C7,'m'],[]);return $r;});
t(function(){$r=(function(){$f=new C3;return $f(...[],...[]);})();return $r;});
t(function(){$w0='5';$w1=null;$w2=true;$r=call_user_func_array(new C5,['a'=>&$w0,'d'=>&$w1,'b'=>&$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2];});
t(function(){$w0=[];$r=call_user_func_array(new C3,['a'=>$w0]);return $r;});
t(function(){$r=C6::m(...[]);return $r;});
t(function(){$r=(new ReflectionClass('C0'))->newInstanceArgs([null,'x'])->v;return $r;});
t(function(){$r=(function(){$f=new C3;return $f(...[]);})();return $r;});
t(function(){$v0=0;$v1='5 apples';$w0=false;$w1='1.5';$r=(new C0(...[$v0,$v1,'a'=>$w0,'b'=>$w1]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$r=call_user_func(new C5,[],'5 apples','5',0,[]);return $r;});
t(function(){$r=(new C7)->m(...[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[],...[]);})();return $r;});
t(function(){$r=C6::m(...[null,[],[1],[],[]],...[]);return $r;});
t(function(){$r=call_user_func_array(new C5,[false,1,1,'b'=>null,'a'=>[]]);return $r;});
t(function(){$r=(function(){$f=new C5;return $f(...['5 apples'],...['a'=>false,'c'=>'5','d'=>false]);})();return $r;});
t(function(){$r=(function(){$f=new C5;return $f(...['1.5',2.5,true,'a'=>[1]]);})();return $r;});
t(function(){$w0=false;$r=(function()use(&$w0){$f=new C3;return $f(...['a'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[],...[]);})();return $r;});
t(function(){$v0='x';$r=(new C0($v0))->v;return $r;});
t(function(){$r=C1::m(...[],...['c'=>true,'b'=>null]);return $r;});
t(function(){$v0=0;$v1=true;$v2=true;$r=f2(...[$v0,$v1,$v2],...[]);return $r;});
t(function(){$w0=[];$r=call_user_func_array(new C5,['d'=>$w0]);return $r;});
t(function(){$r=(function(){$f=new C3;return $f([1]);})();return $r;});
t(function(){$v0=false;$v1='5';$w0=2.5;$w1=[1];$r=call_user_func_array('f2',[$v0,$v1,'c'=>$w0,'a'=>$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$v0='5';$v1='1.5';$v2=true;$r=(function()use(&$v0,&$v1,&$v2){$f='f2';return $f($v0,$v1,$v2);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$v0='5 apples';$v1='x';$v2=true;$v3='5 apples';$w0='5';$w1='5 apples';$w2='5';$w3=true;$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$w0,&$w1,&$w2,&$w3){$f=new C5;return $f(...[&$v0,&$v1,&$v2,&$v3,'d'=>&$w0,'c'=>&$w1,'a'=>&$w2,'z'=>&$w3]);})();return $r;});
t(function(){$r=C1::m(...['5 apples',7,'b'=>[1]]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[],...[]);})();return $r;});
t(function(){$v0=1;$w0='5 apples';$w1=null;$w2=0;$r=f2(...)($v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2];});
t(function(){$r=(function(){$f=new C3;return $f();})();return $r;});
t(function(){$r=C6::m(...[]);return $r;});
t(function(){$r=(function(){$f=new C3;return $f(new ArrayObject([1]),new ArrayObject([1]));})();return $r;});
t(function(){$r=call_user_func_array(new C3,[]);return $r;});
t(function(){$v0=2.5;$r=call_user_func_array(new C5,[&$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0='x';$r=(function()use(&$v0){$f=new C3;return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$w0=2.5;$w1=1;$r=(function()use(&$w0,&$w1){$f=new C5;return $f();})();return $r;});
t(function(){$r=call_user_func_array(new C5,[2.5,0,1,'b'=>'x','a'=>false]);return $r;});
t(function(){$v0=[1];$r=call_user_func_array([new C7,'m'],[&$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=C1::m(...['a'=>'x','z'=>false]);return $r;});
t(function(){$r=call_user_func_array('f2',['5',null,new ArrayObject([1]),'a'=>new ArrayObject([1]),'c'=>'x']);return $r;});
t(function(){$v0='5';$r=(function()use(&$v0){$f=new C5;return $f(...[$v0],...[]);})();return $r;});
