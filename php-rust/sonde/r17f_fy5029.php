<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

$GLOBALS['f0']=function(?string $a,string $b,int|float $c,...$d){return [$a,$b,$c,$d];};
function f1(bool $a,float $b=2.5,int &$c){return [$a,$b,$c];}
$GLOBALS['f2']=fn(array $a,int|string $b,int $c=3,array $d)=>[$a,$b,$c,$d];
class C3{function m(?string $a=null,float $b,float|string $c=1.5,int|string $d=4){return [$a,$b,$c,$d];}}
class C4{function m(bool $a,$b){return [$a,$b];}}
class C5{function m($a='d',?float $b,bool $c,mixed $d=null){return [$a,$b,$c,$d];}}
function f6(string|float $a='d',int $b,$c,string ...$d){yield [$a,$b,$c,$d];}
function f7(float $a,float|string $b,int|string $c=4){yield [$a,$b,$c];}
t(function(){$r=(function(){$f='f1';return $f(...[[],true]);})();return $r;});
t(function(){$v0=true;$v1=1;$v2=2.5;$r=(function()use(&$v0,&$v1,&$v2){$f='f7';return $f(...[&$v0,&$v1,&$v2],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=call_user_func_array('f6',[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f([1],true,'x');})();return $r;});
t(function(){$v0='5 apples';$v1=false;$v2=false;$w0=true;$w1=true;$r=call_user_func_array($GLOBALS['f0'],[&$v0,&$v1,&$v2,'c'=>&$w0,'b'=>&$w1]);return $r;});
t(function(){$v0=1;$r=(new C4)->m(...[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(new C3)->m(...[null],...[]);return $r;});
t(function(){$v0=[1];$v1=false;$v3='5';$r=call_user_func($GLOBALS['f2'],$v0,$v1,new ArrayObject([1]),$v3);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v3];});
t(function(){$r=call_user_func_array($GLOBALS['f2'],[[],'x',[],'5 apples','d'=>'x','c'=>'5','a'=>false]);return $r;});
t(function(){$v0=2.5;$v1=[1];$v2=false;$v3=0;$w0=false;$r=(new C5)->m(...[$v0,$v1,$v2,$v3],...['c'=>$w0]);return $r;});
t(function(){$v0='x';$v1=[1];$v2=false;$v3=1;$r=(function()use(&$v0,&$v1,&$v2,&$v3){$f=$GLOBALS['f2'];return $f(...[$v0,$v1,$v2,$v3],...[]);})();return $r;});
t(function(){$r=call_user_func_array([new C5,'m'],[true,0,null,'1.5','5 apples']);return $r;});
t(function(){$r=(function(){$f=[new C3,'m'];return $f(...[new ArrayObject([1]),0,'a'=>1,'d'=>[],'z'=>'1.5','a'=>[],'c'=>[]]);})();return $r;});
t(function(){$v0=[];$v1=2.5;$r=call_user_func([new C4,'m'],$v0,$v1);return $r;});
t(function(){$v0='x';$v1=true;$r=call_user_func([new C4,'m'],$v0,$v1);return $r;});
t(function(){$r=(new C4)->m(...[2.5]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f0'],['5',7,7,'a'=>null,'c'=>new ArrayObject([1])]);return $r;});
t(function(){$v0='5';$v1='5';$w0=0;$w1='x';$w2=0;$r=(function()use(&$v0,&$v1,&$w0,&$w1,&$w2){$f=[new C5,'m'];return $f($v0,$v1);})();return $r;});
t(function(){$r=f7(...[]);return $r;});
t(function(){$r=(new C4)->m(a:0);return $r;});
t(function(){$r=array_map($GLOBALS['f2'],['5 apples']);return $r;});
t(function(){$r=(function(){$f='f6';return $f(...[0,2.5],...['c'=>0,'b'=>null]);})();return $r;});
t(function(){$r=(function(){$f='f7';return $f(...[],...[]);})();return $r;});
t(function(){$v0='5 apples';$v1=null;$r=call_user_func_array('f1',[&$v0,&$v1]);return $r;});
t(function(){$r=call_user_func_array([new C4,'m'],[2.5,1,'b'=>'1.5']);return $r;});
t(function(){$v0=7;$v1=null;$w1='1.5';$w2=[1];$r=f6(...[&$v0,&$v1,'b'=>new ArrayObject([1]),'c'=>&$w1,'a'=>&$w2]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f0'],[1,'5',0]);return $r;});
t(function(){$r=(new C4)->m(...['5','a'=>2.5]);return $r;});
t(function(){$v0=false;$v1='1.5';$v2=1;$v3=false;$w0=0;$w1='x';$w2=null;$w3=null;$r=(new C3)->m(...[&$v0,&$v1,&$v2,&$v3,'a'=>&$w0,'d'=>&$w1,'c'=>&$w2,'b'=>&$w3]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$w0,$w1,$w2,$w3];});
t(function(){$r=call_user_func_array([new C5,'m'],[]);return $r;});
t(function(){$v0=7;$v1='5';$v2=false;$r=call_user_func_array('f6',[$v0,$v1,$v2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$v0='1.5';$v1=[];$v2=true;$v3='1.5';$r=(function()use(&$v0,&$v1,&$v2,&$v3){$f=$GLOBALS['f2'];return $f(...[$v0,$v1,$v2,$v3],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3];});
t(function(){$r=call_user_func_array('f7',[]);return $r;});
t(function(){$r=call_user_func($GLOBALS['f2'],'5',false,7);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f();})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(...[new ArrayObject([1]),7,[]],...['c'=>new ArrayObject([1]),'a'=>false]);})();return $r;});
t(function(){$v0=null;$v1='5 apples';$r=(new C5)->m(...[$v0,$v1],...[]);return $r;});
t(function(){$v0='1.5';$v1=[1];$v2=null;$r=call_user_func([new C5,'m'],$v0,$v1,$v2);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$v0='x';$v1='5 apples';$v2=7;$r=call_user_func([new C5,'m'],$v0,$v1,$v2);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$v0='5';$v1=true;$v2=2.5;$r=(function()use(&$v0,&$v1,&$v2){$f='f1';return $f($v0,$v1,$v2);})();return $r;});
