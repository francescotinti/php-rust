<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

function f0(Traversable|array $a=[],$b,$c){yield [$a,$b,$c];}
function f1(?string $a){yield [$a];}
$GLOBALS['f2']=fn(int|float $a,array $b,string $c)=>[$a,$b,$c];
function f3(?int $a,int|float &$b){$b='M';return [$a,$b];}
$GLOBALS['f4']=fn(?string $a)=>[$a];
function f5(array $a=[9],?float &$b=null,$c,?float $d=null){return [$a,$b,$c,$d];}
function f6(mixed $a=null,int|string $b,int|string ...$c){return [$a,$b,$c];}
function f7(int|float $a=1,?float $b){return [$a,$b];}
t(function(){$r=(function(){$f='f6';return $f(...['x','1.5','1.5',[]],...['b'=>false,'a'=>[1]]);})();return $r;});
t(function(){$v0=[];$w0=[1];$r=f1(...[$v0],...['a'=>$w0]);return $r;});
t(function(){$r=f7();return $r;});
t(function(){$v0='1.5';$r=call_user_func('f7',$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f='f5';return $f(...[[],1,'5','b'=>2.5,'d'=>'x','c'=>new ArrayObject([1]),'a'=>[1]]);})();return $r;});
t(function(){$v0=[];$w0=1;$w1=[1];$r=(function()use(&$v0,&$w0,&$w1){$f='f7';return $f($v0);})();return $r;});
t(function(){$v0=2.5;$v1=[1];$v2=[];$r=call_user_func_array($GLOBALS['f2'],[$v0,$v1,$v2]);return $r;});
t(function(){$r=f3(...)('5',null,'5',1);return $r;});
t(function(){$v0=null;$r=f1(...)($v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=[1];$v1='5';$r=f5(...[&$v0,&$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0=null;$w0=[];$w1=true;$w2=[];$r=call_user_func($GLOBALS['f2'],$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2];});
t(function(){$r=f6(...[],...[]);return $r;});
t(function(){$r=f3(...)(null,7);return $r;});
t(function(){$r=f7(...['5 apples',7]);return $r;});
t(function(){$v0=null;$v1='x';$r=f6(...[$v0,$v1],...[]);return $r;});
t(function(){$v0=true;$w0=[];$w1=[];$r=(function()use(&$v0,&$w0,&$w1){$f='f7';return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$r=array_map($GLOBALS['f2'],[false]);return $r;});
t(function(){$v0='5 apples';$v1=1;$w0=[1];$w1=1;$r=(function()use(&$v0,&$v1,&$w0,&$w1){$f='f7';return $f(...[$v0,$v1,'b'=>$w0,'a'=>$w1]);})();return $r;});
t(function(){$r=call_user_func_array('f3',[]);return $r;});
t(function(){$v0='1.5';$v1='x';$r=(function()use(&$v0,&$v1){$f='f6';return $f($v0,$v1);})();return $r;});
t(function(){$v0=true;$v1='x';$v2=1;$w0=[];$r=f6(...[&$v0,&$v1,&$v2,'b'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0];});
t(function(){$v0=0;$r=f6(...[&$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$w0=false;$w1='5 apples';$w2=0;$r=(function()use(&$w0,&$w1,&$w2){$f=$GLOBALS['f2'];return $f(...['b'=>$w0,'a'=>$w1,'c'=>$w2]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2];});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f('x');})();return $r;});
t(function(){$v0='1.5';$r=f1(...)($v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=[1];$r=f1(...[$v0]);return $r;});
t(function(){$w0=null;$r=(function()use(&$w0){$f='f1';return $f(...[],...['a'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$v0=true;$r=call_user_func_array('f6',[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0='1.5';$r=call_user_func($GLOBALS['f2'],$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=2.5;$v1=true;$v2=false;$v3=0;$w0=[];$w1=false;$w2='5 apples';$r=call_user_func('f5',$v0,$v1,$v2,$v3);return $r;});
t(function(){$r=(function(){$f='f6';return $f(...[new ArrayObject([1])],...[]);})();return $r;});
t(function(){$v0='1.5';$v1=7;$r=f6(...[$v0,$v1],...[]);return $r;});
t(function(){$r=call_user_func_array('f0',[0,'a'=>'5','a'=>0,'c'=>null,'b'=>[]]);return $r;});
t(function(){$r=call_user_func_array('f3',[7,'b'=>null,'a'=>false]);return $r;});
t(function(){$v0='1.5';$v1=[];$v2='5';$w0=2.5;$r=(function()use(&$v0,&$v1,&$v2,&$w0){$f='f5';return $f(...[$v0,$v1,$v2],...['c'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0];});
t(function(){$r=f0(7);return $r;});
t(function(){$v0=1;$v1=[1];$v3=[1];$r=f0(...[&$v0,&$v1,new ArrayObject([1]),&$v3],...[]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v3];});
t(function(){$r=(function(){$f='f0';return $f(...[1],...['a'=>'1.5']);})();return $r;});
t(function(){$v0=2.5;$r=call_user_func_array('f1',[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=f1(...)();return $r;});
