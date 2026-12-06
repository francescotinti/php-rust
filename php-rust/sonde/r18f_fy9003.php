<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

function f0(int|float $a){return [$a];}
class C1{function __invoke(string $a,&$b,Traversable|array $c=[],?float $d){return [$a,$b,$c,$d];}}
class C2{static function m(bool $a=false,int|float ...$b){return [$a,$b];}}
class C3{function m(mixed $a){yield [$a];}}
$GLOBALS['f4']=function($a='d',string &$b='s'){return [$a,$b];};
function f5(bool $a){return [$a];}
#[\Deprecated("d6")] function f6(?float $a,?int &$b,string $c='s',string $d='s'){return [$a,$b,$c,$d];}
$GLOBALS['f7']=function(float $a,$b,$c,?float $d=null){yield [$a,$b,$c,$d];};
t(function(){$v0=true;$v1='1.5';$w0=0;$w1=false;$w2=null;$r=call_user_func_array($GLOBALS['f4'],[$v0,$v1,'b'=>$w0,'z'=>$w1,'a'=>$w2]);return $r;});
t(function(){$r=call_user_func_array('f0',[]);return $r;});
t(function(){$r=f5(...[[1]]);return $r;});
t(function(){$v1=7;$w0=null;$w1=7;$w2=true;$r=call_user_func(new C1,new ArrayObject([1]),$v1);return $r;});
t(function(){$r=call_user_func_array(new C1,[new ArrayObject([1]),0,'a'=>new ArrayObject([1]),'d'=>null,'a'=>'5']);return $r;});
t(function(){$r=(function(){$f='f0';return $f(7);})();return $r;});
t(function(){$v0=[];$v1=[];$r=call_user_func_array($GLOBALS['f4'],[&$v0,&$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0=1;$v2=[];$v3=7;$r=(function()use(&$v0,&$v2,&$v3){$f='f6';return $f(...[$v0,new ArrayObject([1]),$v2,$v3,'c'=>new ArrayObject([1])]);})();return $r;});
t(function(){$r=array_map([new C3,'m'],[[]]);return $r;});
t(function(){$r=call_user_func_array('f5',[]);return $r;});
t(function(){$v0='5';$v1=1;$v2=1;$v3=null;$r=(function()use(&$v0,&$v1,&$v2,&$v3){$f=$GLOBALS['f4'];return $f($v0,$v1,$v2,$v3);})();return $r;});
t(function(){$r=(function(){$f='f6';return $f(...[]);})();return $r;});
t(function(){$r=call_user_func_array('f6',[new ArrayObject([1]),2.5,'b'=>7,'c'=>'5','a'=>[]]);return $r;});
t(function(){$r=C2::m(...[0],...['a'=>false]);return $r;});
t(function(){$r=call_user_func_array('C2::m',[[1]]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func_array('f0',[]);return $r;});
t(function(){$r=(function(){$f=new C1;return $f(...[null,0,2.5,'5'],...['c'=>'x','a'=>0,'d'=>null,'b'=>true]);})();return $r;});
t(function(){$w0='5';$r=(new C3)->m(a:$w0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$v0=1;$w0=2.5;$w1='x';$w2=7;$w3='1.5';$r=(function()use(&$v0,&$w0,&$w1,&$w2,&$w3){$f=$GLOBALS['f7'];return $f(...[$v0],...['c'=>$w0,'a'=>$w1,'b'=>$w2,'d'=>$w3]);})();return $r;});
t(function(){$r=(function(){$f=[new C3,'m'];return $f(...[2.5],...[]);})();return $r;});
t(function(){$v0=1;$r=f0(...[$v0],...[]);return $r;});
t(function(){$v0=2.5;$r=f5(...[&$v0],...[]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=null;$r=(new C3)->m(...[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f='f6';return $f(...[false,'5 apples',7,'1.5']);})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f4'],'1.5','x');return $r;});
t(function(){$v0=2.5;$w0='5';$w1='1.5';$r=call_user_func_array($GLOBALS['f4'],[&$v0,'a'=>&$w0,'b'=>&$w1]);return $r;});
t(function(){$r=C2::m(...[]);return $r;});
t(function(){$v0=null;$w0='5';$r=array_map('C2::m',[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=f6(...)();return $r;});
t(function(){$r=C2::m(2.5,a:new ArrayObject([1]));return $r;});
t(function(){$v0='1.5';$r=call_user_func('C2::m',$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func($GLOBALS['f7'],[1],false);return $r;});
t(function(){$w0=true;$w1='1.5';$w2=true;$w3=null;$r=call_user_func_array('f6',['a'=>$w0,'c'=>$w1,'b'=>$w2,'d'=>$w3]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2,$w3];});
t(function(){$r=array_map(new C1,[new ArrayObject([1])]);return $r;});
t(function(){$r=call_user_func_array([new C3,'m'],[2.5,'x','a'=>[]]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f4'],[]);return $r;});
t(function(){$v0=[1];$r=call_user_func('f0',$v0);return $r;});
t(function(){$v0=[1];$r=f5(...[&$v0]);return $r;});
t(function(){$v0=7;$w0=[1];$r=array_map([new C3,'m'],[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
