<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

class C0{function __invoke(&$a='d'){$a='M';return [$a];}}
class C1{static function m(string|float $a='d',array &...$b){return [$a,$b];}}
class C2{function m($a='d'){return [$a];}}
class C3{static function m(?string $a,float &$b,mixed $c,float &$d){$b='M';$d='M';yield [$a,$b,$c,$d];}}
$GLOBALS['f4']=fn(&$a)=>[$a];
function f5(array $a,Traversable|array $b,&...$c){return [$a,$b,$c];}
function f6(float $a,int|float &...$b){yield [$a,$b];}
function f7(?int $a,float|string &$b,float &$c,int &$d){return [$a,$b,$c,$d];}
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f();})();return $r;});
t(function(){$v1=2.5;$w0=false;$w1=7;$r=call_user_func('f7',new ArrayObject([1]),$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1,$w0,$w1];});
t(function(){$r=call_user_func_array('f5',[[1],2.5]);return $r;});
t(function(){$r=C1::m(...[],...[]);return $r;});
t(function(){$r=call_user_func_array([new C2,'m'],[]);return $r;});
t(function(){$v0=false;$w0=null;$w1='5';$w2=1;$r=f7(...[$v0,'d'=>$w0,'b'=>$w1,'a'=>$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2];});
t(function(){$r=call_user_func_array('f6',['1.5']);return $r;});
t(function(){$w0=[1];$r=(function()use(&$w0){$f=[new C2,'m'];return $f(...['a'=>$w0]);})();return $r;});
t(function(){$r=(function(){$f='f5';return $f(0,[]);})();return $r;});
t(function(){$r=f6(...)();return $r;});
t(function(){$v0=true;$w0='5';$r=(new C2)->m($v0,a:$w0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...['5 apples']);})();return $r;});
t(function(){$r=array_map('C3::m',[null]);return $r;});
t(function(){$r=(function(){$f='f7';return $f(0,'1.5',true);})();return $r;});
t(function(){$r=(new C2)->m();return $r;});
t(function(){$r=call_user_func_array('C3::m',[null]);return $r;});
t(function(){$r=call_user_func_array('f7',[false,true,'d'=>'5']);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[]);})();return $r;});
t(function(){$r=(function(){$f='f6';return $f(...[7],...['a'=>'x']);})();return $r;});
t(function(){$v0=1;$w0=2.5;$r=call_user_func_array('C1::m',[$v0,'z'=>$w0]);return $r;});
t(function(){$v0='5';$r=C1::m($v0);return $r;});
t(function(){$v0=null;$r=C1::m(...[$v0],...['a'=>new ArrayObject([1])]);return $r;});
t(function(){$r=(function(){$f='C3::m';return $f([]);})();return $r;});
t(function(){$r=f7(true,0,[1],a:'1.5',d:1,c:true,b:[1]);return $r;});
t(function(){$v0=0;$v1=0;$v2=0;$r=C3::m(...[$v0,$v1,$v2],...[]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=f5(a:1);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func_array([new C2,'m'],[false,'a'=>0,'a'=>[1]]);return $r;});
t(function(){$r=(new C2)->m(...[false,'a'=>2.5]);return $r;});
t(function(){$r=array_map(new C0,[[1]]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f4'],[7,'a'=>'5 apples']);return $r;});
t(function(){$r=f6(...[false],...[]);return $r;});
t(function(){$r=(function(){$f=new C0;return $f(...[null,'a'=>'1.5']);})();return $r;});
t(function(){$v0='5';$r=call_user_func_array('f6',[$v0]);return $r;});
t(function(){$r=(function(){$f='f6';return $f(...[]);})();return $r;});
t(function(){$r=(function(){$f=new C0;return $f(...['x',true],...[]);})();return $r;});
t(function(){$r=call_user_func_array(new C0,[]);return $r;});
t(function(){$r=call_user_func_array('f6',['a'=>7]);return $r;});
t(function(){$r=(function(){$f=new C0;return $f(...[],...[]);})();return $r;});
t(function(){$w0=[1];$r=(new C2)->m(...['a'=>$w0]);return $r;});
