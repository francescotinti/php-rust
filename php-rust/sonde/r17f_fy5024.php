<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

$GLOBALS['f0']=fn(Traversable|array &$a,string $b='s',?string $c,bool $d=false)=>[$a,$b,$c,$d];
$GLOBALS['f1']=fn(float $a=2.5,string $b)=>[$a,$b];
#[\Deprecated("d2")] function f2(float &$a){return [$a];}
class C3{function __invoke(float $a=2.5,float|string $b=1.5,mixed $c=null,Traversable|array $d){return [$a,$b,$c,$d];}}
function f4(mixed $a){return [$a];}
$GLOBALS['f5']=fn(?float $a=null)=>[$a];
$GLOBALS['f6']=fn(Traversable|array ...$a)=>[$a];
class C7{function m(int|float $a,float|string $b,int|string $c=4,int $d=3){return [$a,$b,$c,$d];}}
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f();})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f0'],'1.5','1.5',1);return $r;});
t(function(){$v0=[1];$r=array_map($GLOBALS['f0'],[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f='f2';return $f(...[[],'5 apples',[],'a'=>7]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(...[]);})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f5'],new ArrayObject([1]));return $r;});
t(function(){$r=(function(){$f=new C3;return $f(...[false,'x',[1]],...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(...[]);})();return $r;});
t(function(){$v1=1;$w0=[1];$r=f2(...[new ArrayObject([1]),$v1,new ArrayObject([1])],...['a'=>$w0]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f6'],[]);return $r;});
t(function(){$r=call_user_func_array(new C3,['5 apples',7,'d'=>new ArrayObject([1]),'a'=>new ArrayObject([1]),'b'=>'5']);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f0'],7,'5 apples',[],null);return $r;});
t(function(){$v0=true;$w1=1;$r=(new C7)->m(...[&$v0],...['a'=>new ArrayObject([1]),'d'=>&$w1]);return $r;});
t(function(){$v0=[1];$w0=2.5;$r=call_user_func($GLOBALS['f5'],$v0);return $r;});
t(function(){$r=call_user_func([new C7,'m'],false);return $r;});
t(function(){$r=(function(){$f=new C3;return $f('1.5',[1],'x');})();return $r;});
t(function(){$r=f2(true);return $r;});
t(function(){$v0=2.5;$v1=true;$w0=[];$w1='x';$w4=2.5;$r=call_user_func_array(new C3,[&$v0,&$v1,'c'=>&$w0,'d'=>&$w1,'z'=>new ArrayObject([1]),'a'=>new ArrayObject([1]),'b'=>&$w4]);return $r;});
t(function(){$v0='x';$r=(function()use(&$v0){$f=new C3;return $f(...[$v0],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=f4(...)();return $r;});
t(function(){$r=f4();return $r;});
t(function(){$r=(function(){$f=[new C7,'m'];return $f([]);})();return $r;});
t(function(){$v0=false;$v1='1.5';$r=(function()use(&$v0,&$v1){$f='f4';return $f(...[$v0,$v1],...[]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f6'],[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(...[null,2.5]);})();return $r;});
t(function(){$v0=1;$v1=null;$v2=[];$v3=[1];$w0=[];$w1=true;$w2='5';$w3=[1];$w4='5';$r=call_user_func_array($GLOBALS['f0'],[&$v0,&$v1,&$v2,&$v3,'a'=>&$w0,'z'=>&$w1,'d'=>&$w2,'b'=>&$w3,'c'=>&$w4]);return $r;});
t(function(){$v0='5 apples';$v1='5 apples';$v2='5 apples';$w0=1;$w1='1.5';$r=(function()use(&$v0,&$v1,&$v2,&$w0,&$w1){$f=$GLOBALS['f0'];return $f($v0,$v1,$v2);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1];});
t(function(){$v0=0;$v1=null;$v2='5 apples';$v3='1.5';$w0=[1];$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$w0){$f=new C3;return $f(...[&$v0,&$v1,&$v2,&$v3,'d'=>&$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$w0];});
t(function(){$v0='1.5';$w0=true;$w1=1;$w2='5';$r=call_user_func_array($GLOBALS['f1'],[$v0,'a'=>$w0,'b'=>$w1,'z'=>$w2]);return $r;});
t(function(){$r=call_user_func('f2');return $r;});
t(function(){$v0=[];$r=array_map('f2',[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=true;$v1='1.5';$w0=[];$w1='5';$w2=1;$r=(function()use(&$v0,&$v1,&$w0,&$w1,&$w2){$f=new C3;return $f(...[$v0,$v1],...['a'=>$w0,'d'=>$w1,'b'=>$w2]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f1'],[]);return $r;});
t(function(){$v0=false;$v1=null;$r=(function()use(&$v0,&$v1){$f=$GLOBALS['f6'];return $f(...[&$v0,&$v1],...[]);})();return $r;});
t(function(){$r=call_user_func_array(new C3,['x',0,'1.5','5']);return $r;});
t(function(){$v0=false;$v1=[1];$r=(function()use(&$v0,&$v1){$f=new C3;return $f(...[$v0,$v1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(function(){$f=new C3;return $f(...[new ArrayObject([1]),1]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(null,'5');})();return $r;});
t(function(){$r=(function(){$f='f4';return $f(...[7]);})();return $r;});
