<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

class C0{function m(string|float $a='d',float $b,string $c='s'){return [$a,$b,$c];}}
class C1{public $v;function __construct(string &$a='s'){$this->v=[$a];}}
class C2{function __invoke(float &$a=2.5){$a='M';return [$a];}}
$GLOBALS['f3']=fn(bool $a=false,int|float &$b,float|string $c,bool $d)=>[$a,$b,$c,$d];
function f4(float $a,?int $b,array $c){yield [$a,$b,$c];}
class C5{public $v;function __construct(?float $a=null,mixed $b=null,float|string $c=1.5,float|string ...$d){$this->v=[$a,$b,$c,$d];}}
class C6{static function m(?int $a=null,string|float $b,mixed $c){return [$a,$b,$c];}}
class C7{static function m(int|float $a){return [$a];}}
t(function(){$w0=0;$w2='5';$r=f4(...)();return $r;});
t(function(){$v0=[];$w0=1;$r=(new C5(...[&$v0,'b'=>&$w0]))->v;return $r;});
t(function(){$r=call_user_func('C7::m');return $r;});
t(function(){$v0='1.5';$v1='5 apples';$r=call_user_func_array('f4',[&$v0,&$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=call_user_func_array($GLOBALS['f3'],[[],new ArrayObject([1]),1]);return $r;});
t(function(){$v0=[1];$v1=false;$w0=1;$r=(function()use(&$v0,&$v1,&$w0){$f='f4';return $f(...[$v0,$v1],...['b'=>$w0]);})();return $r;});
t(function(){$r=(new C1())->v;return $r;});
t(function(){$r=(function(){$f=[new C0,'m'];return $f();})();return $r;});
t(function(){$r=C7::m(...[[]]);return $r;});
t(function(){$v0=true;$v1=false;$r=(new C5(...[&$v0,&$v1],...[]))->v;return $r;});
t(function(){$r=(new C5(1))->v;return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f3'],['z'=>7,'d'=>'5','c'=>7,'a'=>'1.5']);return $r;});
t(function(){$r=call_user_func_array(new C2,['a'=>[]]);return $r;});
t(function(){$r=(function(){$f=new C2;return $f();})();return $r;});
t(function(){$r=(function(){$f=new C2;return $f(1);})();return $r;});
t(function(){$v0='5 apples';$v1=1;$r=(new C5($v0,$v1))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(new C5(b:[],a:[1],c:new ArrayObject([1])))->v;return $r;});
t(function(){$v0=[];$v1='5';$r=C6::m(...[&$v0,&$v1]);return $r;});
t(function(){$r=f4(...['1.5',true],...['a'=>false]);return $r;});
t(function(){$r=call_user_func_array(new C2,[null,[],'5 apples','a'=>new ArrayObject([1])]);return $r;});
t(function(){$r=(function(){$f='C6::m';return $f(...['1.5',new ArrayObject([1])],...[]);})();return $r;});
t(function(){$w0=1;$r=C6::m(...[],...['b'=>$w0]);return $r;});
t(function(){$v0=2.5;$v1='1.5';$w0=true;$w1='5';$r=call_user_func_array($GLOBALS['f3'],[$v0,$v1,'c'=>$w0,'d'=>$w1]);return $r;});
t(function(){$w0=true;$w1=1;$r=(function()use(&$w0,&$w1){$f=$GLOBALS['f3'];return $f(...['a'=>$w0,'c'=>$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$v0='5 apples';$v1=false;$v2='5';$v3='5 apples';$r=(function()use(&$v0,&$v1,&$v2,&$v3){$f=$GLOBALS['f3'];return $f(...[$v0,$v1,$v2,$v3],...[]);})();return $r;});
t(function(){$v0='5';$r=(new C5(...[&$v0,new ArrayObject([1])],...[]))->v;return $r;});
t(function(){$r=(function(){$f='C6::m';return $f(1,'5 apples','5');})();return $r;});
t(function(){$v0='5 apples';$v1='5';$v2=null;$w0='1.5';$r=(new C5(...[&$v0,&$v1,&$v2,'c'=>&$w0]))->v;return $r;});
t(function(){$r=(function(){$f='C7::m';return $f();})();return $r;});
t(function(){$v0=1;$r=array_map('C6::m',[$v0]);return $r;});
t(function(){$r=(function(){$f=new C2;return $f();})();return $r;});
t(function(){$w0=1;$r=(function()use(&$w0){$f='C7::m';return $f();})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=f4(...[[1],'1.5',[1],'b'=>new ArrayObject([1])]);return $r;});
t(function(){$r=f4();return $r;});
t(function(){$r=call_user_func_array(new C2,[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...[[1],2.5],...[]);})();return $r;});
t(function(){$r=(new C1('1.5',[1],z:true,a:1))->v;return $r;});
t(function(){$r=(new ReflectionClass('C1'))->newInstanceArgs([])->v;return $r;});
t(function(){$v0=1;$w0=0;$w1=2.5;$r=(new C0)->m(...[&$v0],...['b'=>&$w0,'c'=>&$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$v0=[1];$v1=0;$w0='5';$w1='5 apples';$r=call_user_func($GLOBALS['f3'],$v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
