<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

class C0{public $v;function __construct(bool $a=false){$this->v=[$a];}}
function f1(bool $a){return [$a];}
class C2{static function m(mixed $a){yield [$a];}}
#[\Deprecated("d3")] function f3(float &$a=2.5,?int $b=null,&$c='d',?int $d=null){$a='M';$c='M';return [$a,$b,$c,$d];}
class C4{public $v;function __construct(float|string $a=1.5,float $b=2.5,...$c){$this->v=[$a,$b,$c];}}
class C5{function __invoke(self|float $a=2.5,Traversable|array $b){return [$a,$b];}}
class C6{static function m(?int $a=null,int|float $b,&$c,?string ...$d){return [$a,$b,$c,$d];}}
class C7{function __invoke(float $a,?string $b,&$c){$c='M';return [$a,$b,$c];}}
t(function(){$r=(function(){$f=new C7;return $f();})();return $r;});
t(function(){$r=C2::m();return $r;});
t(function(){$r=(function(){$f=new C5;return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func_array(new C7,[null,1,[1],'a'=>'5']);return $r;});
t(function(){$w0=false;$w1=0;$w2='1.5';$w3=7;$r=call_user_func_array('f3',['a'=>&$w0,'d'=>&$w1,'b'=>&$w2,'c'=>&$w3]);return $r;});
t(function(){$v0='x';$w0=1;$r=(function()use(&$v0,&$w0){$f=new C5;return $f(...[&$v0,'b'=>&$w0]);})();return $r;});
t(function(){$v0=7;$v1='1.5';$v2='1.5';$v3=0;$v4='x';$r=call_user_func('C6::m',$v0,$v1,$v2,$v3,$v4);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$v4];});
t(function(){$r=f1(...)();return $r;});
t(function(){$v0='5';$v1=7;$r=(function()use(&$v0,&$v1){$f=new C7;return $f(...[$v0,$v1]);})();return $r;});
t(function(){$r=call_user_func_array(new C7,[]);return $r;});
t(function(){$r=call_user_func('f1');return $r;});
t(function(){$v0='1.5';$r=call_user_func_array('f3',[&$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(new C0(...[]))->v;return $r;});
t(function(){$v0=1;$v1=false;$w0=[];$w1=7;$r=f3(...[$v0,$v1,'c'=>$w0,'b'=>$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$w0=true;$r=call_user_func_array('f1',['a'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=call_user_func_array(new C5,[[],2.5]);return $r;});
t(function(){$r=(function(){$f=new C5;return $f(...['a'=>2.5]);})();return $r;});
t(function(){$v0='5';$r=(function()use(&$v0){$f=new C7;return $f(...[$v0],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=7;$r=(new C0(...[$v0],...[]))->v;return $r;});
t(function(){$r=call_user_func_array('f1',['x',false,true]);return $r;});
t(function(){$v0='1.5';$r=(new C0(...[&$v0],...[]))->v;return $r;});
t(function(){$r=call_user_func_array('C2::m',[]);return $r;});
t(function(){$r=(function(){$f='f1';return $f();})();return $r;});
t(function(){$r=(function(){$f=new C7;return $f(...[new ArrayObject([1])]);})();return $r;});
t(function(){$v0=null;$w0=0;$r=(new C0(...[$v0],...['a'=>$w0]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=call_user_func(new C7,2.5,2.5,0);return $r;});
t(function(){$v0=7;$v1=0;$r=call_user_func_array(new C7,[&$v0,&$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0=false;$r=(function()use(&$v0){$f='f1';return $f(...[$v0],...[]);})();return $r;});
t(function(){$v0='x';$v1=true;$v2=false;$w0=1;$w1=0;$r=(function()use(&$v0,&$v1,&$v2,&$w0,&$w1){$f='C6::m';return $f(...[&$v0,&$v1,&$v2],...['a'=>&$w0,'c'=>&$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1];});
t(function(){$r=(function(){$f='C6::m';return $f([1]);})();return $r;});
t(function(){$v0=true;$w0=7;$w1=false;$r=(new C0($v0,a:$w0,a:$w1))->v;return $r;});
t(function(){$r=C6::m(...[7,true,'1.5','1.5',new ArrayObject([1])],...['a'=>'1.5']);return $r;});
t(function(){$v0='5';$r=(function()use(&$v0){$f=new C7;return $f(...[&$v0],...[]);})();return $r;});
t(function(){$v0=2.5;$r=array_map('f1',[$v0]);return $r;});
t(function(){$r=call_user_func_array(new C5,[7]);return $r;});
t(function(){$r=call_user_func(new C5);return $r;});
t(function(){$v1=[1];$v2='x';$r=f3(...[new ArrayObject([1]),$v1,$v2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1,$v2];});
t(function(){$r=(new C0(...[]))->v;return $r;});
t(function(){$v0='5';$v1=2.5;$v2=1;$w0=2.5;$r=(function()use(&$v0,&$v1,&$v2,&$w0){$f=new C7;return $f($v0,$v1,$v2);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0];});
t(function(){$r=call_user_func_array('C6::m',[null,[1]]);return $r;});
