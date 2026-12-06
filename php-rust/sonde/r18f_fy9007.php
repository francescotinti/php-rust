<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

class C0{function __invoke(bool ...$a){return [$a];}}
class C1{function m($a='d',?string $b,int|string $c=4){return [$a,$b,$c];}}
class C2{static function m(int|float $a=1,?float &$b){$b='M';return [$a,$b];}}
$GLOBALS['f3']=function(int|string $a,int|float $b=1,float $c,float|string $d){return [$a,$b,$c,$d];};
$GLOBALS['f4']=fn(Traversable|array $a,?string $b,?string $c=null,mixed $d)=>[$a,$b,$c,$d];
function f5(float $a,?string $b){yield [$a,$b];}
class C6{function __invoke(?int $a=null){return [$a];}}
class C7{function m(int $a=3){return [$a];}}
t(function(){$r=call_user_func_array(new C0,['a'=>'1.5']);return $r;});
t(function(){$r=call_user_func($GLOBALS['f3'],1,new ArrayObject([1]),7,false,[1]);return $r;});
t(function(){$r=call_user_func($GLOBALS['f4'],true,[1]);return $r;});
t(function(){$r=call_user_func_array(new C6,[]);return $r;});
t(function(){$r=call_user_func_array('C2::m',['1.5','5','a'=>false]);return $r;});
t(function(){$r=(function(){$f=new C6;return $f(...[]);})();return $r;});
t(function(){$r=call_user_func_array(new C6,['1.5']);return $r;});
t(function(){$w0=true;$r=(function()use(&$w0){$f=[new C7,'m'];return $f();})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[]);})();return $r;});
t(function(){$v0=[];$v1='5';$w0=true;$w1=null;$r=C2::m(...[$v0,$v1,'a'=>$w0,'b'=>$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$r=call_user_func_array(new C6,[]);return $r;});
t(function(){$v0='x';$v1='5';$r=call_user_func_array($GLOBALS['f3'],[$v0,$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=call_user_func('C2::m',0);return $r;});
t(function(){$v0=null;$v1='5 apples';$w0=null;$r=(function()use(&$v0,&$v1,&$w0){$f=[new C1,'m'];return $f(...[$v0,$v1,'b'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$r=(function(){$f=new C6;return $f(...[],...[]);})();return $r;});
t(function(){$v0='1.5';$r=(function()use(&$v0){$f=new C6;return $f(...[$v0],...[]);})();return $r;});
t(function(){$r=C2::m();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...[7,new ArrayObject([1]),[1]],...[]);})();return $r;});
t(function(){$v0=0;$r=call_user_func_array([new C7,'m'],[&$v0]);return $r;});
t(function(){$r=call_user_func_array(new C0,[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...[new ArrayObject([1]),null,new ArrayObject([1]),7,'d'=>[]]);})();return $r;});
t(function(){$r=(function(){$f=[new C7,'m'];return $f(...['a'=>false]);})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f4'],[],[1],true);return $r;});
t(function(){$r=call_user_func_array(new C0,['5 apples']);return $r;});
t(function(){$r=call_user_func_array(new C6,[]);return $r;});
t(function(){$r=(new C7)->m(...[null],...['a'=>'5']);return $r;});
t(function(){$r=call_user_func_array(new C0,[]);return $r;});
t(function(){$r=(function(){$f=[new C1,'m'];return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func_array('f5',['a'=>false]);return $r;});
t(function(){$r=(function(){$f=new C0;return $f();})();return $r;});
t(function(){$r=call_user_func([new C7,'m']);return $r;});
t(function(){$r=(function(){$f='C2::m';return $f(...['5 apples',false],...['a'=>[],'b'=>7]);})();return $r;});
t(function(){$v0=7;$r=call_user_func_array($GLOBALS['f3'],[&$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(new C7)->m();return $r;});
t(function(){$r=call_user_func('C2::m');return $r;});
t(function(){$r=call_user_func(new C6);return $r;});
t(function(){$v0='x';$v1=[1];$v2=true;$r=(function()use(&$v0,&$v1,&$v2){$f=[new C1,'m'];return $f($v0,$v1,$v2);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=(function(){$f='f5';return $f([],7,true);})();return $r;});
t(function(){$v0='x';$r=(function()use(&$v0){$f='f5';return $f(...[&$v0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0='5';$v2=true;$w0='5 apples';$w1='5 apples';$w2=null;$r=(function()use(&$v0,&$v2,&$w0,&$w1,&$w2){$f=$GLOBALS['f3'];return $f($v0,new ArrayObject([1]),$v2);})();return $r;});
