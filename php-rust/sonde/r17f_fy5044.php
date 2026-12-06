<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

class C0{function m(float $a,string &$b,array $c,int|float &$d=1){return [$a,$b,$c,$d];}}
class C1{function __invoke(?float &$a=null){return [$a];}}
class C2{public $v;function __construct(&$a,string|float $b){$this->v=[$a,$b];}}
class C3{public $v;function __construct($a,?float $b,string|float ...$c){$this->v=[$a,$b,$c];}}
function f4(int $a,$b){return [$a,$b];}
function f5(?int $a,int|float $b=1,?int $c){return [$a,$b,$c];}
class C6{static function m(string|float &$a='d',int|string &$b,float $c,int $d){return [$a,$b,$c,$d];}}
class C7{public $v;function __construct(&$a,mixed $b,string $c,?int &...$d){$this->v=[$a,$b,$c,$d];}}
t(function(){$v1=0;$v2='1.5';$r=(function()use(&$v1,&$v2){$f=new C1;return $f(new ArrayObject([1]),$v1,$v2);})();return $r;});
t(function(){$r=call_user_func('C6::m',true,1,false,1);return $r;});
t(function(){$r=(function(){$f='f4';return $f(...['b'=>7]);})();return $r;});
t(function(){$v0=[1];$v1=[];$r=f5(...[$v0,$v1],...[]);return $r;});
t(function(){$v0=1;$v1=[1];$w0='1.5';$r=(new C7(...[$v0,$v1],...['a'=>$w0]))->v;return $r;});
t(function(){$r=(new C3(b:[]))->v;return $r;});
t(function(){$r=(new C0)->m(...[[1],[1],2.5],...[]);return $r;});
t(function(){$r=(new C3(1,false,a:false,b:'5 apples'))->v;return $r;});
t(function(){$v0='x';$r=(function()use(&$v0){$f=new C1;return $f(...[$v0]);})();return $r;});
t(function(){$r=call_user_func_array(new C1,['a'=>2.5]);return $r;});
t(function(){$v0=true;$v1=1;$v2=[];$v3=1;$w0=1;$w1=2.5;$r=call_user_func_array('C6::m',[$v0,$v1,$v2,$v3,'a'=>$w0,'b'=>$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$w0,$w1];});
t(function(){$r=(new ReflectionClass('C2'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=call_user_func('f4',true,'5');return $r;});
t(function(){$r=(new C2(...[new ArrayObject([1])]))->v;return $r;});
t(function(){$v0='5 apples';$v1='5 apples';$v2=true;$r=C6::m($v0,$v1,$v2);return $r;});
t(function(){$v0='x';$w0=1;$w1=[];$r=(new ReflectionClass('C3'))->newInstanceArgs([$v0])->v;return $r;});
t(function(){$r=(function(){$f='f5';return $f([1],null,'5 apples');})();return $r;});
t(function(){$r=(new C7(...[new ArrayObject([1]),'a'=>'1.5']))->v;return $r;});
t(function(){$v0=1;$w0='x';$w1=1;$w2=[];$r=array_map('f5',[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2];});
t(function(){$r=(function(){$f='f5';return $f(...['5 apples','b'=>7,'c'=>7,'a'=>2.5]);})();return $r;});
t(function(){$v0=2.5;$r=(new C7(...[&$v0],...[]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=false;$r=(new C0)->m(...[$v0],...[]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$w0='x';$r=(new C3(...['b'=>$w0]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$v0='1.5';$v1='5';$v2=[1];$w0=2.5;$w1=[];$w3=null;$w4=[];$r=call_user_func([new C0,'m'],$v0,$v1,$v2);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1,$w3,$w4];});
t(function(){$r=(new C2(...['1.5',false],...[]))->v;return $r;});
t(function(){$r=(function(){$f=new C1;return $f(...[],...[]);})();return $r;});
t(function(){$v0=1;$v1='x';$r=(new C2(...[&$v0,&$v1]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(function(){$f=[new C0,'m'];return $f(...[],...[]);})();return $r;});
t(function(){$w0=false;$r=(function()use(&$w0){$f='f5';return $f();})();return $r;});
t(function(){$r=(new ReflectionClass('C7'))->newInstanceArgs(['1.5','1.5',true])->v;return $r;});
t(function(){$r=(new C3(null,[],b:[1],a:[1]))->v;return $r;});
t(function(){$v0=false;$r=(function()use(&$v0){$f=[new C0,'m'];return $f(...[$v0,'b'=>new ArrayObject([1]),'d'=>new ArrayObject([1])]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=C6::m(...[0,true,2.5,'c'=>null,'b'=>'1.5','a'=>new ArrayObject([1]),'d'=>1]);return $r;});
t(function(){$r=(new C7([1],7,'1.5','1.5'))->v;return $r;});
t(function(){$r=(new C2(...['a'=>null]))->v;return $r;});
t(function(){$r=call_user_func_array('f4',[1,'b'=>'x','a'=>false]);return $r;});
t(function(){$v0='5 apples';$v1=false;$r=(new C7(...[$v0,$v1]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0='5 apples';$v1=true;$r=(new C7($v0,$v1,new ArrayObject([1])))->v;return $r;});
t(function(){$r=(new C7(true,0,c:'1.5'))->v;return $r;});
t(function(){$r=(new C2(b:'x',a:new ArrayObject([1])))->v;return $r;});
