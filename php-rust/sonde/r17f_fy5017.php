<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

class C0{function __invoke(int|string $a=4,float $b){yield [$a,$b];}}
class C1{function m(&$a,&$b,float|string $c){$a='M';$b='M';return [$a,$b,$c];}}
$GLOBALS['f2']=function(string $a,int|float $b,int $c=3){return [$a,$b,$c];};
$GLOBALS['f3']=fn(bool $a,string|float $b,int $c=3)=>[$a,$b,$c];
function f4(Traversable|array $a,Traversable|array $b){return [$a,$b];}
class C5{static function m(mixed $a=null,string|float $b){yield [$a,$b];}}
class C6{function __invoke(?float $a,?float &$b=null,$c){return [$a,$b,$c];}}
$GLOBALS['f7']=fn(bool $a,?int $b)=>[$a,$b];
t(function(){$r=call_user_func_array($GLOBALS['f7'],[]);return $r;});
t(function(){$v0=1;$v1=1;$v2='5';$w0=2.5;$w1=2.5;$r=(function()use(&$v0,&$v1,&$v2,&$w0,&$w1){$f=new C6;return $f($v0,$v1,$v2);})();return $r;});
t(function(){$v1='5';$w0=false;$w1='x';$r=call_user_func_array('f4',[new ArrayObject([1]),&$v1,'b'=>&$w0,'a'=>&$w1]);return $r;});
t(function(){$v0=1;$v1='x';$r=(function()use(&$v0,&$v1){$f='f4';return $f(...[$v0,$v1]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...[],...[]);})();return $r;});
t(function(){$w0='1.5';$r=(function()use(&$w0){$f='f4';return $f(...['a'=>&$w0]);})();return $r;});
t(function(){$r=(function(){$f=[new C1,'m'];return $f(...[new ArrayObject([1]),new ArrayObject([1])],...[]);})();return $r;});
t(function(){$r=call_user_func_array('C5::m',[]);return $r;});
t(function(){$v0=true;$v1=1;$v2=2.5;$w0=0;$r=call_user_func_array(new C6,[&$v0,&$v1,&$v2,'a'=>&$w0]);return $r;});
t(function(){$v0=[];$v1='5 apples';$v2='x';$r=(function()use(&$v0,&$v1,&$v2){$f=$GLOBALS['f2'];return $f(...[$v0,$v1,$v2]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=array_map($GLOBALS['f7'],[true]);return $r;});
t(function(){$r=call_user_func_array(new C0,['b'=>'1.5']);return $r;});
t(function(){$v0=null;$v1=false;$r=call_user_func_array(new C0,[&$v0,&$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=call_user_func($GLOBALS['f7'],new ArrayObject([1]),'x');return $r;});
t(function(){$v0=[1];$r=call_user_func_array($GLOBALS['f3'],[&$v0]);return $r;});
t(function(){$r=call_user_func($GLOBALS['f3'],'5');return $r;});
t(function(){$v1=7;$v2='x';$w0=7;$r=call_user_func($GLOBALS['f3'],new ArrayObject([1]),$v1,$v2);return $r;});
t(function(){$w0=0;$r=f4(...[],...['z'=>$w0]);return $r;});
t(function(){$r=call_user_func_array('f4',[true,'a'=>2.5,'b'=>'x']);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f([1],'5 apples');})();return $r;});
t(function(){$r=C5::m(1,'5');return $r;});
t(function(){$r=call_user_func($GLOBALS['f2'],[1],7);return $r;});
t(function(){$w0=2.5;$r=(function()use(&$w0){$f=new C0;return $f(...[],...['b'=>$w0]);})();return $r;});
t(function(){$v0=1;$v1='x';$w0=[1];$w1='5';$r=(function()use(&$v0,&$v1,&$w0,&$w1){$f=new C0;return $f(...[$v0,$v1],...['a'=>$w0,'z'=>$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$v0=null;$v1=[1];$v2=false;$r=call_user_func_array($GLOBALS['f3'],[&$v0,&$v1,&$v2]);return $r;});
t(function(){$v0=[];$v1=1;$w0=null;$r=(function()use(&$v0,&$v1,&$w0){$f='C5::m';return $f(...[$v0,$v1],...['b'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$r=call_user_func_array($GLOBALS['f3'],[[1],'b'=>1]);return $r;});
t(function(){$r=call_user_func(new C6,'x',1);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(2.5,7,new ArrayObject([1]));})();return $r;});
t(function(){$r=call_user_func_array([new C1,'m'],['5',0,'5']);return $r;});
t(function(){$r=(function(){$f='C5::m';return $f('5 apples');})();return $r;});
t(function(){$r=(function(){$f='f4';return $f(false);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(...[]);})();return $r;});
t(function(){$r=call_user_func_array(new C0,[]);return $r;});
t(function(){$w0=false;$w1=7;$r=f4(...['a'=>&$w0,'b'=>&$w1]);return $r;});
t(function(){$w0=false;$w1=[1];$r=(new C1)->m(...['c'=>$w0,'a'=>$w1]);return $r;});
t(function(){$r=call_user_func([new C1,'m']);return $r;});
t(function(){$r=(function(){$f=[new C1,'m'];return $f('5 apples');})();return $r;});
t(function(){$r=call_user_func_array([new C1,'m'],[]);return $r;});
t(function(){$v0=true;$r=call_user_func_array(new C0,[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
