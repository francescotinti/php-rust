<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

class C0{function m(int ...$a){return [$a];}}
function f1(array $a,?int $b=null,string ...$c){return [$a,$b,$c];}
class C2{function __invoke(int|float $a,?string $b=null,bool $c){return [$a,$b,$c];}}
class C3{function m($a='d',float|string &...$b){return [$a,$b];}}
function f4(int $a,float $b=2.5){return [$a,$b];}
class C5{function m(float|string $a,$b,float|string $c,...$d){return [$a,$b,$c,$d];}}
class C6{function m(?string $a,Traversable|array $b=[]){return [$a,$b];}}
class C7{function m(float|string $a,?int $b,?int ...$c){return [$a,$b,$c];}}
t(function(){$r=(function(){$f=[new C0,'m'];return $f();})();return $r;});
t(function(){$r=call_user_func([new C0,'m']);return $r;});
t(function(){$r=(function(){$f=[new C3,'m'];return $f('x');})();return $r;});
t(function(){$v0='5 apples';$v1='5 apples';$w0='1.5';$r=(function()use(&$v0,&$v1,&$w0){$f='f1';return $f(...[$v0,$v1],...['b'=>$w0]);})();return $r;});
t(function(){$r=(function(){$f=[new C0,'m'];return $f(...[]);})();return $r;});
t(function(){$r=(function(){$f=new C2;return $f(7);})();return $r;});
t(function(){$r=(function(){$f=[new C5,'m'];return $f(...[[1],0],...['b'=>'1.5']);})();return $r;});
t(function(){$r=(new C0)->m(...[[1],1],...[]);return $r;});
t(function(){$r=(function(){$f=[new C5,'m'];return $f(...[1,0,'a'=>0,'c'=>null]);})();return $r;});
t(function(){$r=(function(){$f=[new C7,'m'];return $f(false);})();return $r;});
t(function(){$r=(function(){$f=[new C0,'m'];return $f(...[]);})();return $r;});
t(function(){$r=call_user_func_array([new C0,'m'],[]);return $r;});
t(function(){$v0=null;$v1='5';$w0='1.5';$w1=true;$w2=null;$r=call_user_func(new C2,$v0,$v1);return $r;});
t(function(){$r=(new C5)->m(...[[1],false,'b'=>'x','c'=>null,'a'=>[]]);return $r;});
t(function(){$r=call_user_func([new C0,'m']);return $r;});
t(function(){$w1='5';$w2='1.5';$r=call_user_func([new C5,'m']);return $r;});
t(function(){$r=(new C3)->m(...[0],...[]);return $r;});
t(function(){$v0=[];$r=(new C6)->m($v0,new ArrayObject([1]));return $r;});
t(function(){$r=call_user_func_array([new C3,'m'],[null,'5 apples','a'=>true]);return $r;});
t(function(){$r=(new C0)->m(...[]);return $r;});
t(function(){$w0=[];$r=call_user_func_array(new C2,[new ArrayObject([1]),'b'=>&$w0]);return $r;});
t(function(){$r=call_user_func_array([new C5,'m'],[[],new ArrayObject([1]),'1.5']);return $r;});
t(function(){$v0=[];$v1='5 apples';$w0='5 apples';$w1=false;$r=f1(...)($v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$r=(function(){$f=[new C0,'m'];return $f();})();return $r;});
t(function(){$r=call_user_func([new C6,'m']);return $r;});
t(function(){$r=(function(){$f=[new C7,'m'];return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func(new C2,'5',7,'x');return $r;});
t(function(){$w0=[1];$r=(new C6)->m(...['b'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$v0=true;$r=(function()use(&$v0){$f=[new C3,'m'];return $f($v0);})();return $r;});
t(function(){$r=(function(){$f=[new C6,'m'];return $f(...[],...['b'=>[]]);})();return $r;});
t(function(){$v0=0;$v1='x';$r=(function()use(&$v0,&$v1){$f='f4';return $f($v0,$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(function(){$f=[new C0,'m'];return $f();})();return $r;});
t(function(){$v0=2.5;$w0=1;$w1=true;$w2=[1];$r=call_user_func_array([new C5,'m'],[$v0,'c'=>$w0,'b'=>$w1,'a'=>$w2]);return $r;});
t(function(){$r=call_user_func_array('f1',['5',0,'a'=>2.5,'b'=>[]]);return $r;});
t(function(){$r=(new C6)->m(false,[]);return $r;});
t(function(){$r=call_user_func_array('f1',[]);return $r;});
t(function(){$v0='1.5';$r=call_user_func_array('f1',[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(new C3)->m(a:true);return $r;});
t(function(){$v0=[];$r=f4(...[$v0]);return $r;});
t(function(){$r=(function(){$f=[new C6,'m'];return $f();})();return $r;});
