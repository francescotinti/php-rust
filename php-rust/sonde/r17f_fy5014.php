<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

$GLOBALS['f0']=function(float|string $a,bool $b=false){return [$a,$b];};
$GLOBALS['f1']=function($a,mixed $b=null,?string $c){yield [$a,$b,$c];};
$GLOBALS['f2']=fn(string|float $a='d',bool &$b=false,?string $c)=>[$a,$b,$c];
class C3{function __invoke(int|float $a,$b='d'){return [$a,$b];}}
class C4{public $v;function __construct(bool $a=false,float|string $b,?string $c,bool $d){$this->v=[$a,$b,$c,$d];}}
class C5{public $v;function __construct(float|string $a,float|string &$b,bool ...$c){$this->v=[$a,$b,$c];}}
class C6{function __invoke(int|float $a,?string $b,array $c,mixed $d){return [$a,$b,$c,$d];}}
class C7{function m(self|float $a,float|string $b){return [$a,$b];}}
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(...[]);})();return $r;});
t(function(){$v0=1;$w0=true;$w1=1;$r=(new ReflectionClass('C5'))->newInstanceArgs([&$v0])->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$r=(new C7)->m(...[false],...[]);return $r;});
t(function(){$r=call_user_func($GLOBALS['f2']);return $r;});
t(function(){$v0=2.5;$v1=null;$r=(function()use(&$v0,&$v1){$f=new C6;return $f(...[$v0,$v1],...[]);})();return $r;});
t(function(){$r=(new C5())->v;return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f1'],[]);return $r;});
t(function(){$v0=7;$r=call_user_func([new C7,'m'],$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=array_map(new C3,[7]);return $r;});
t(function(){$v0='x';$v1='5 apples';$v2=2.5;$w0=2.5;$w1=[1];$w2=0;$w3=true;$r=call_user_func_array($GLOBALS['f1'],[&$v0,&$v1,&$v2,'z'=>&$w0,'b'=>&$w1,'a'=>&$w2,'c'=>&$w3]);return $r;});
t(function(){$r=call_user_func_array(new C3,[]);return $r;});
t(function(){$r=call_user_func(new C3);return $r;});
t(function(){$r=(new C4([],'x','x','5 apples'))->v;return $r;});
t(function(){$v0='1.5';$r=(new C4(...[&$v0]))->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f();})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f2'],[]);return $r;});
t(function(){$w0='1.5';$w1=[];$r=(new C5(...['b'=>&$w0,'a'=>&$w1]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$r=call_user_func_array($GLOBALS['f0'],['5 apples']);return $r;});
t(function(){$r=(new C7)->m(0,7,a:new ArrayObject([1]),b:7);return $r;});
t(function(){$r=(new C7)->m(...['1.5'],...[]);return $r;});
t(function(){$r=(new C5())->v;return $r;});
t(function(){$v0=7;$v1=false;$w0=true;$r=(new C4(...[&$v0,&$v1,'c'=>&$w0,'a'=>new ArrayObject([1])]))->v;return $r;});
t(function(){$w0=[1];$r=(function()use(&$w0){$f=$GLOBALS['f1'];return $f();})();return $r;});
t(function(){$r=(new C5(b:true))->v;return $r;});
t(function(){$r=(function(){$f=new C3;return $f('1.5','x');})();return $r;});
t(function(){$v0='5 apples';$v1='1.5';$r=(new C7)->m(...[$v0,$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0='5 apples';$v1=[];$v2=null;$w0=7;$w1=2.5;$r=call_user_func_array(new C3,[$v0,$v1,$v2,new ArrayObject([1]),'b'=>$w0,'a'=>$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1];});
t(function(){$r=(new C5())->v;return $r;});
t(function(){$r=(function(){$f=new C6;return $f(...[new ArrayObject([1]),null,1,1]);})();return $r;});
t(function(){$v0=0;$v1=true;$r=(function()use(&$v0,&$v1){$f=$GLOBALS['f1'];return $f($v0,$v1);})();return $r;});
t(function(){$r=call_user_func_array(new C3,[true,0]);return $r;});
t(function(){$v0=[1];$v1=[1];$r=(function()use(&$v0,&$v1){$f=[new C7,'m'];return $f($v0,$v1);})();return $r;});
t(function(){$w0=7;$r=call_user_func_array([new C7,'m'],['a'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(...[],...[]);})();return $r;});
t(function(){$r=(new C5(1,b:new ArrayObject([1])))->v;return $r;});
t(function(){$v0='1.5';$v1=false;$r=call_user_func_array($GLOBALS['f0'],[$v0,$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(...[],...['c'=>true,'z'=>'x']);})();return $r;});
t(function(){$r=(function(){$f=new C6;return $f(...['5 apples',false,'5 apples',null,true],...['d'=>[1],'b'=>'x','c'=>'1.5']);})();return $r;});
t(function(){$v0=7;$v1=2.5;$w0=7;$w1='5';$w2=2.5;$r=(function()use(&$v0,&$v1,&$w0,&$w1,&$w2){$f=$GLOBALS['f1'];return $f($v0,$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1,$w2];});
