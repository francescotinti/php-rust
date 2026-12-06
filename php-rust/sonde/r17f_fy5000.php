<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

class C0{function m(mixed &$a,string|float $b='d',?string $c){return [$a,$b,$c];}}
class C1{static function m(bool $a,$b,bool $c){yield [$a,$b,$c];}}
function f2(int|string $a){return [$a];}
class C3{function __invoke(int $a,int|float $b){return [$a,$b];}}
class C4{function m(string $a,?int $b,float|string $c){yield [$a,$b,$c];}}
function f5(array $a=[9],string $b='s'){return [$a,$b];}
class C6{public $v;function __construct(?string $a,int|float $b,string &$c){$this->v=[$a,$b,$c];}}
$GLOBALS['f7']=fn(?int &$a,array $b=[9],?float $c)=>[$a,$b,$c];
t(function(){$r=C1::m(...[1],...['b'=>7,'a'=>[],'c'=>false]);return $r;});
t(function(){$r=(function(){$f='f5';return $f('5 apples',1);})();return $r;});
t(function(){$r=call_user_func('f5');return $r;});
t(function(){$r=(new C6(...[]))->v;return $r;});
t(function(){$v0=7;$v1='5 apples';$v2='5';$r=f5(...[$v0,$v1,$v2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=(function(){$f=[new C4,'m'];return $f(...[],...[]);})();return $r;});
t(function(){$v0=[1];$v1=7;$v2=7;$w0=null;$w1=2.5;$r=(new C0)->m($v0,$v1,$v2,c:$w0,b:$w1);return $r;});
t(function(){$v0=null;$v1=0;$w0='1.5';$w1=1;$r=(function()use(&$v0,&$v1,&$w0,&$w1){$f='C1::m';return $f(...[$v0,$v1,'a'=>$w0,'b'=>$w1]);})();return $r;});
t(function(){$v0=[1];$r=call_user_func_array([new C4,'m'],[$v0]);return $r;});
t(function(){$w0='5';$r=(new ReflectionClass('C6'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=(function(){$f='f5';return $f(...[],...[]);})();return $r;});
t(function(){$r=(new C6(1,null,7))->v;return $r;});
t(function(){$r=(function(){$f='f5';return $f(...[]);})();return $r;});
t(function(){$r=(new C0)->m(...[new ArrayObject([1]),false]);return $r;});
t(function(){$r=call_user_func_array('f5',[1]);return $r;});
t(function(){$v0=1;$v1=1;$v2=null;$v3=2.5;$v4=[];$w0=7;$w1='5';$r=call_user_func_array($GLOBALS['f7'],[$v0,$v1,$v2,$v3,$v4,'b'=>$w0,'c'=>$w1]);return $r;});
t(function(){$v0=false;$w0=1;$w1=7;$w2=2.5;$r=(function()use(&$v0,&$w0,&$w1,&$w2){$f='C1::m';return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2];});
t(function(){$v0=1;$r=(new C6(...[$v0]))->v;return $r;});
t(function(){$v0='5 apples';$w0='5 apples';$r=f2(...)($v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=(function(){$f=[new C0,'m'];return $f(...[],...['b'=>null,'a'=>'5','c'=>[1]]);})();return $r;});
t(function(){$r=C1::m(...[null],...[]);return $r;});
t(function(){$r=f2('5 apples');return $r;});
t(function(){$r=array_map('f5',[false]);return $r;});
t(function(){$v0=true;$v1='x';$v2=1;$r=(function()use(&$v0,&$v1,&$v2){$f=[new C4,'m'];return $f(...[$v0,$v1,$v2]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$v0=0;$v1=true;$r=(new ReflectionClass('C6'))->newInstanceArgs([$v0,$v1])->v;return $r;});
t(function(){$v0=1;$v1=7;$r=call_user_func_array($GLOBALS['f7'],[$v0,$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=C1::m();return $r;});
t(function(){$r=(new C6(...[1,true],...[]))->v;return $r;});
t(function(){$r=f2(null);return $r;});
t(function(){$v0=true;$v1=false;$r=C1::m(...[&$v0,&$v1]);return $r;});
t(function(){$r=(function(){$f=[new C0,'m'];return $f();})();return $r;});
t(function(){$r=call_user_func_array([new C0,'m'],[false,'a'=>2.5,'b'=>'5 apples']);return $r;});
t(function(){$r=(function(){$f=new C3;return $f('x',[]);})();return $r;});
t(function(){$v0='5 apples';$v1='x';$v2=7;$r=(function()use(&$v0,&$v1,&$v2){$f=new C3;return $f(...[$v0,$v1,$v2]);})();return $r;});
t(function(){$r=call_user_func_array(new C3,[]);return $r;});
t(function(){$v0='x';$v1=null;$r=call_user_func_array($GLOBALS['f7'],[$v0,$v1]);return $r;});
t(function(){$v0='x';$v1=7;$v2=1;$r=(function()use(&$v0,&$v1,&$v2){$f=[new C0,'m'];return $f(...[&$v0,&$v1,&$v2],...[]);})();return $r;});
t(function(){$v0='5 apples';$r=f2(...[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func_array(new C3,[7,true,'a'=>[1],'b'=>[1]]);return $r;});
t(function(){$v1='1.5';$w0=[1];$r=(new C6(...[new ArrayObject([1]),$v1,new ArrayObject([1]),'b'=>$w0]))->v;return $r;});
