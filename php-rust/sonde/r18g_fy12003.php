<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

$GLOBALS['f0']=fn($a,Traversable|array $b)=>[$a,$b];
class C1{static function m(?int $a=null,$b='d',float &$c=2.5,string|float ...$d){return [$a,$b,$c,$d];}}
function f2(int|string $a=4,float &$b){return [$a,$b];}
$GLOBALS['f3']=fn(?float $a)=>[$a];
class C4{static function m(?int $a=null,array ...$b){return [$a,$b];}}
function f5(Traversable|array &$a=[],Traversable|array $b=[]){return [$a,$b];}
class C6{function m(bool $a,mixed $b,bool &$c=false,self|float ...$d){return [$a,$b,$c,$d];}}
$GLOBALS['f7']=function(?int $a=null,array &...$b){return [$a,$b];};
t(function(){$v0=0;$v1=[1];$w0='x';$r=call_user_func('C1::m',$v0,$v1);return $r;});
t(function(){$r=array_map('C4::m',['1.5']);return $r;});
t(function(){$v0='5';$w0='x';$w1=1;$w2=[];$r=(new C6)->m(...[&$v0],...['a'=>&$w0,'b'=>&$w1,'c'=>&$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2];});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f();})();return $r;});
t(function(){$v0=null;$v1=true;$v2='5';$r=call_user_func_array('C1::m',[&$v0,&$v1,&$v2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=C1::m(...[[]],...[]);return $r;});
t(function(){$r=C1::m(...[2.5]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f3'],[0,'a'=>7]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(...[],...['a'=>'1.5']);})();return $r;});
t(function(){$v0=[1];$r=(function()use(&$v0){$f=[new C6,'m'];return $f($v0);})();return $r;});
t(function(){$r=call_user_func([new C6,'m']);return $r;});
t(function(){$r=(function(){$f=[new C6,'m'];return $f(...[7,'c'=>0,'b'=>[],'a'=>true]);})();return $r;});
t(function(){$v0=null;$r=array_map('f2',[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=C4::m(...[],...[]);return $r;});
t(function(){$r=(function(){$f='f2';return $f(1);})();return $r;});
t(function(){$v0='5';$r=call_user_func_array('f2',[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func_array($GLOBALS['f3'],[]);return $r;});
t(function(){$w0=[];$r=(function()use(&$w0){$f='C4::m';return $f(...[],...['a'=>$w0]);})();return $r;});
t(function(){$r=C4::m(...[]);return $r;});
t(function(){$v0='x';$v1=1;$v2=true;$r=(function()use(&$v0,&$v1,&$v2){$f=[new C6,'m'];return $f($v0,$v1,$v2);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=C4::m(...[]);return $r;});
t(function(){$r=call_user_func($GLOBALS['f3']);return $r;});
t(function(){$v0='5 apples';$r=f2(...)($v0);return $r;});
t(function(){$v0=false;$w0='1.5';$w1=true;$w2='5 apples';$r=f5(...[&$v0,new ArrayObject([1])],...['b'=>&$w0,'z'=>&$w1,'a'=>&$w2]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(...[false,7],...['b'=>0]);})();return $r;});
t(function(){$r=C4::m(...[]);return $r;});
t(function(){$v0=true;$r=(function()use(&$v0){$f='C1::m';return $f(...[$v0,new ArrayObject([1])],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func($GLOBALS['f3']);return $r;});
t(function(){$r=(function(){$f='f2';return $f(...['5'],...[]);})();return $r;});
t(function(){$v0=null;$r=call_user_func_array('C1::m',[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=false;$v1=[1];$r=call_user_func_array('f2',[&$v0,&$v1]);return $r;});
t(function(){$r=call_user_func($GLOBALS['f0']);return $r;});
t(function(){$v0=[];$v1='1.5';$w0=false;$r=(function()use(&$v0,&$v1,&$w0){$f=[new C6,'m'];return $f($v0,$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$r=call_user_func_array($GLOBALS['f0'],[2.5]);return $r;});
t(function(){$v0=1;$w0='5';$r=(function()use(&$v0,&$w0){$f=[new C6,'m'];return $f(...[$v0,'b'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$v0=[1];$v1=[];$v2=7;$r=(function()use(&$v0,&$v1,&$v2){$f=[new C6,'m'];return $f(...[&$v0,&$v1,&$v2],...[]);})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f0'],7);return $r;});
t(function(){$r=call_user_func_array([new C6,'m'],[7,0,'c'=>1]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f7'],[7]);return $r;});
t(function(){$r=C1::m(...[2.5,'x',[]],...[]);return $r;});
