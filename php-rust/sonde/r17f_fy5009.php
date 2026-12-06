<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

class C0{function __invoke(int|string $a=4,int ...$b){return [$a,$b];}}
class C1{public $v;function __construct(int|float $a,string|float $b,string|float &$c,?int ...$d){$this->v=[$a,$b,$c,$d];}}
class C2{function m(bool $a){return [$a];}}
class C3{public $v;function __construct(string|float &$a,int|string $b,Traversable|array $c){$this->v=[$a,$b,$c];}}
function f4($a='d',string|float &$b,?int $c,float|string $d=1.5){return [$a,$b,$c,$d];}
$GLOBALS['f5']=fn(mixed $a,...$b)=>[$a,$b];
class C6{public $v;function __construct(float|string $a){$this->v=[$a];}}
function f7(bool $a){return [$a];}
t(function(){$r=f7(...[new ArrayObject([1])]);return $r;});
t(function(){$r=call_user_func([new C2,'m']);return $r;});
t(function(){$r=call_user_func('f7');return $r;});
t(function(){$r=(function(){$f=[new C2,'m'];return $f(...[],...['a'=>[]]);})();return $r;});
t(function(){$v0='5 apples';$v1=7;$w0='5 apples';$r=(function()use(&$v0,&$v1,&$w0){$f=new C0;return $f(...[$v0,$v1,'a'=>$w0]);})();return $r;});
t(function(){$v2='5';$w1='x';$w2=1;$r=(new ReflectionClass('C3'))->newInstanceArgs([new ArrayObject([1]),new ArrayObject([1]),&$v2])->v;return $r;});
t(function(){$r=call_user_func_array([new C2,'m'],[]);return $r;});
t(function(){$w0=7;$w1=true;$r=(new C6(...[],...['z'=>$w0,'a'=>$w1]))->v;return $r;});
t(function(){$r=call_user_func_array([new C2,'m'],[2.5]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f=[new C2,'m'];return $f();})();return $r;});
t(function(){$v0=0;$r=call_user_func(new C0,$v0);return $r;});
t(function(){$v0=null;$r=(new C3(...[$v0]))->v;return $r;});
t(function(){$r=f4(...['1.5'],...[]);return $r;});
t(function(){$r=(function(){$f=new C0;return $f(...[]);})();return $r;});
t(function(){$v0=[1];$w0=2.5;$r=call_user_func_array(new C0,[&$v0,'a'=>&$w0]);return $r;});
t(function(){$v0='5';$w0='1.5';$r=call_user_func_array(new C0,[&$v0,'a'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$w0=[1];$w1=1;$r=(new C3(...['a'=>$w0,'c'=>$w1,'b'=>new ArrayObject([1])]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$r=(new ReflectionClass('C6'))->newInstanceArgs([1,'1.5',0])->v;return $r;});
t(function(){$v0=0;$r=(new C2)->m($v0);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f5'],[]);return $r;});
t(function(){$r=(new C3(...[[1],7,[1]],...[]))->v;return $r;});
t(function(){$r=call_user_func_array('f7',[1,'a'=>true,'a'=>false]);return $r;});
t(function(){$w0=false;$r=call_user_func_array('f7',['a'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$v0=2.5;$r=call_user_func_array($GLOBALS['f5'],[$v0]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f5'],[]);return $r;});
t(function(){$v0=null;$v1=[];$v2=false;$r=(new C3(...[&$v0,&$v1,&$v2],...[]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$w0=false;$w1=0;$r=(new C1(b:$w0,c:$w1))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$r=(new C2)->m(7,[1],0);return $r;});
t(function(){$r=call_user_func_array(new C0,[new ArrayObject([1])]);return $r;});
t(function(){$v0=7;$v1=null;$v2=null;$w0=1;$r=(function()use(&$v0,&$v1,&$v2,&$w0){$f=new C0;return $f(...[&$v0,&$v1,&$v2,'a'=>&$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0];});
t(function(){$v0=0;$v1=[1];$r=call_user_func_array($GLOBALS['f5'],[$v0,$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0=false;$v1=1;$v2=null;$v3='x';$r=f4(...)($v0,$v1,$v2,$v3);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3];});
t(function(){$v1=true;$v2='1.5';$w0='1.5';$r=call_user_func_array(new C0,[new ArrayObject([1]),&$v1,&$v2,'a'=>&$w0]);return $r;});
t(function(){$r=(function(){$f=[new C2,'m'];return $f(...[]);})();return $r;});
t(function(){$r=(function(){$f=[new C2,'m'];return $f();})();return $r;});
t(function(){$v0=true;$w0=true;$r=(new ReflectionClass('C6'))->newInstanceArgs([&$v0])->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=(new C1(...[],...[]))->v;return $r;});
t(function(){$v0=1;$r=call_user_func_array([new C2,'m'],[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=array_map('f4',[1]);return $r;});
