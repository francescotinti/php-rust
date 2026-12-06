<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

class C0{function __invoke(float $a=2.5,string &$b,mixed $c){return [$a,$b,$c];}}
function f1(?float &$a,$b,...$c){return [$a,$b,$c];}
class C2{function m(bool $a=false,int|string $b=4,?string $c){yield [$a,$b,$c];}}
$GLOBALS['f3']=fn(int|string $a,int|string $b,?string $c=null)=>[$a,$b,$c];
class C4{function __invoke(int|float $a=1,?int $b=null,int $c=3,int $d=3){return [$a,$b,$c,$d];}}
function f5($a='d',float|string $b,&...$c){return [$a,$b,$c];}
$GLOBALS['f6']=fn(array $a,array ...$b)=>[$a,$b];
$GLOBALS['f7']=function(string $a='s',string|float $b,bool $c,int|float $d){return [$a,$b,$c,$d];};
t(function(){$r=call_user_func_array($GLOBALS['f6'],[]);return $r;});
t(function(){$v0='5';$w1='5';$r=(function()use(&$v0,&$w1){$f='f1';return $f(...[$v0],...['b'=>new ArrayObject([1]),'a'=>$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w1];});
t(function(){$r=call_user_func_array('f5',['1.5','1.5',1]);return $r;});
t(function(){$v0=0;$v1=[1];$w0='1.5';$w1=[];$w2=7;$w3=true;$r=(function()use(&$v0,&$v1,&$w0,&$w1,&$w2,&$w3){$f=new C4;return $f(...[&$v0,&$v1,'a'=>&$w0,'c'=>&$w1,'b'=>&$w2,'d'=>&$w3]);})();return $r;});
t(function(){$v0='5 apples';$v1=[];$v2=2.5;$r=(new C2)->m(...[&$v0,&$v1,&$v2],...['c'=>new ArrayObject([1])]);return $r;});
t(function(){$r=(function(){$f=new C0;return $f(...['a'=>null]);})();return $r;});
t(function(){$v0=false;$v1=[1];$v2=null;$w1=1;$r=call_user_func_array($GLOBALS['f3'],[&$v0,&$v1,&$v2,'c'=>new ArrayObject([1]),'a'=>&$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w1];});
t(function(){$r=call_user_func(new C0,'1.5',0,false);return $r;});
t(function(){$r=call_user_func_array([new C2,'m'],['b'=>'1.5']);return $r;});
t(function(){$v0='5 apples';$v1=[1];$w0=false;$r=(function()use(&$v0,&$v1,&$w0){$f='f5';return $f(...[&$v0,&$v1,'a'=>&$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$r=(new C2)->m(...[7,new ArrayObject([1])]);return $r;});
t(function(){$v0=1;$v1=false;$r=(function()use(&$v0,&$v1){$f=$GLOBALS['f3'];return $f(...[$v0,$v1]);})();return $r;});
t(function(){$r=f5(...[new ArrayObject([1])],...[]);return $r;});
t(function(){$w0=false;$r=call_user_func_array('f1',['a'=>$w0]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...[0]);})();return $r;});
t(function(){$v0='5';$v1=[1];$r=(function()use(&$v0,&$v1){$f=[new C2,'m'];return $f(...[&$v0,&$v1],...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...['x','5'],...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f('5','5','5 apples','5 apples');})();return $r;});
t(function(){$r=(function(){$f=new C4;return $f('1.5',2.5);})();return $r;});
t(function(){$v0='x';$v1=2.5;$v2=true;$r=call_user_func_array($GLOBALS['f7'],[$v0,$v1,$v2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=f1(...[]);return $r;});
t(function(){$r=(function(){$f='f5';return $f(...[]);})();return $r;});
t(function(){$w0=false;$w1=7;$w2='x';$r=(function()use(&$w0,&$w1,&$w2){$f=[new C2,'m'];return $f(...[],...['b'=>&$w0,'c'=>&$w1,'a'=>&$w2]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2];});
t(function(){$r=(function(){$f=new C4;return $f(...[7,0],...['d'=>'5 apples','b'=>7]);})();return $r;});
t(function(){$v0=2.5;$v1='5 apples';$r=f5(...[&$v0,&$v1,'b'=>new ArrayObject([1])]);return $r;});
t(function(){$v0=2.5;$w0='5';$r=call_user_func($GLOBALS['f6'],$v0);return $r;});
t(function(){$w0=null;$w1='1.5';$r=call_user_func_array(new C0,['a'=>&$w0,'b'=>&$w1]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(...[1]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f([1],[1]);})();return $r;});
t(function(){$r=call_user_func(new C4,false,'5',0,[1]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func_array(new C0,[]);return $r;});
t(function(){$r=call_user_func('f5');return $r;});
t(function(){$v0=false;$v1='5 apples';$v2=1;$v3=[];$v4=1;$w0=[];$w1=false;$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$v4,&$w0,&$w1){$f=new C0;return $f(...[&$v0,&$v1,&$v2,&$v3,&$v4],...['c'=>&$w0,'a'=>&$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$v4,$w0,$w1];});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(...[[1]],...['c'=>[],'d'=>'x','b'=>new ArrayObject([1])]);})();return $r;});
t(function(){$r=f1(...[[1],'5','z'=>false]);return $r;});
t(function(){$r=(function(){$f='f1';return $f(...['x',false],...['a'=>7,'a'=>7,'b'=>true]);})();return $r;});
t(function(){$v0='5 apples';$v1='1.5';$r=(function()use(&$v0,&$v1){$f=$GLOBALS['f7'];return $f(...[&$v0,&$v1],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=f1(a:7,b:7);return $r;});
t(function(){$r=(function(){$f=new C0;return $f('1.5');})();return $r;});
