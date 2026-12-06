<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

#[\Deprecated("d0")] function f0($a,array $b,float|string $c){return [$a,$b,$c];}
class C1{function __invoke($a='d',bool $b){yield [$a,$b];}}
$GLOBALS['f2']=fn($a='d',Traversable|array $b=[],float|string $c=1.5)=>[$a,$b,$c];
$GLOBALS['f3']=fn(mixed $a,float $b)=>[$a,$b];
$GLOBALS['f4']=fn(int|string $a=4,$b='d',$c='d',int|string &$d=4)=>[$a,$b,$c,$d];
$GLOBALS['f5']=fn(?string $a=null,$b,mixed $c)=>[$a,$b,$c];
class C6{function m(?string $a=null){return [$a];}}
$GLOBALS['f7']=function(int $a,$b,int|string &$c){$c='M';return [$a,$b,$c];};
t(function(){$r=(function(){$f=[new C6,'m'];return $f();})();return $r;});
t(function(){$r=array_map(new C1,[2.5]);return $r;});
t(function(){$r=(new C6)->m(...[],...[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f('5 apples');})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[true,[],new ArrayObject([1]),new ArrayObject([1])],...['b'=>'x','d'=>[1],'a'=>0,'c'=>1]);})();return $r;});
t(function(){$r=call_user_func(new C1,[],'5');return $r;});
t(function(){$w0=7;$w1='5 apples';$r=(function()use(&$w0,&$w1){$f=$GLOBALS['f7'];return $f();})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$v0=0;$r=call_user_func_array(new C1,[&$v0]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...['1.5',1,'z'=>2.5]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(...[false,[]],...['a'=>[],'b'=>true]);})();return $r;});
t(function(){$r=array_map('f0',[new ArrayObject([1])]);return $r;});
t(function(){$v0='x';$v1=false;$w0='5 apples';$w1=true;$w2=7;$r=(function()use(&$v0,&$v1,&$w0,&$w1,&$w2){$f=$GLOBALS['f4'];return $f($v0,$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1,$w2];});
t(function(){$v0=null;$v1=0;$v2=0;$w0=2.5;$r=(function()use(&$v0,&$v1,&$v2,&$w0){$f=$GLOBALS['f2'];return $f(...[&$v0,&$v1,&$v2],...['b'=>&$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0];});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f('5 apples');})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f5']);return $r;});
t(function(){$v0=false;$v1=false;$v2=null;$r=call_user_func_array($GLOBALS['f7'],[$v0,$v1,$v2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$v0='x';$v1=2.5;$v2='x';$w0=null;$w2=false;$w3='5 apples';$r=call_user_func($GLOBALS['f4'],$v0,$v1,$v2);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w2,$w3];});
t(function(){$v0=null;$r=(function()use(&$v0){$f=$GLOBALS['f5'];return $f(...[&$v0,new ArrayObject([1])]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func_array($GLOBALS['f3'],[]);return $r;});
t(function(){$v0=false;$v1=false;$v2='5';$r=call_user_func_array('f0',[$v0,$v1,$v2]);return $r;});
t(function(){$v0=0;$v1='5';$w0=[];$w1='5';$r=(function()use(&$v0,&$v1,&$w0,&$w1){$f=new C1;return $f($v0,$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$w0=1;$r=call_user_func($GLOBALS['f5'],new ArrayObject([1]));return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=call_user_func_array($GLOBALS['f5'],['5',1,'b'=>0]);return $r;});
t(function(){$v0=false;$w0='x';$w1=null;$r=call_user_func($GLOBALS['f3'],$v0);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(null,new ArrayObject([1]));})();return $r;});
t(function(){$v0=false;$v1=0;$r=call_user_func_array($GLOBALS['f3'],[&$v0,&$v1]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(...[],...['c'=>'5']);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f();})();return $r;});
t(function(){$r=f0(...[],...['b'=>false]);return $r;});
t(function(){$w0=true;$w1=0;$r=call_user_func('f0');return $r;});
t(function(){$r=call_user_func(new C1,[1],false);return $r;});
t(function(){$v0=[1];$v1=0;$w0=null;$w1='5 apples';$r=call_user_func(new C1,$v0,$v1);return $r;});
t(function(){$v0=false;$r=call_user_func([new C6,'m'],$v0,new ArrayObject([1]));return $r;});
t(function(){$v0='5 apples';$r=(function()use(&$v0){$f=$GLOBALS['f5'];return $f(...[$v0],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$w0=[1];$r=(function()use(&$w0){$f=[new C6,'m'];return $f(...[],...['a'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=call_user_func_array($GLOBALS['f4'],[2.5,'1.5',[],'c'=>7,'z'=>[1],'a'=>0,'b'=>'5 apples']);return $r;});
t(function(){$v0=1;$w0='5 apples';$r=(function()use(&$v0,&$w0){$f=$GLOBALS['f2'];return $f($v0);})();return $r;});
t(function(){$v0=[1];$v1=null;$v2='1.5';$r=call_user_func($GLOBALS['f4'],$v0,$v1,$v2);return $r;});
t(function(){$r=array_map($GLOBALS['f3'],['1.5']);return $r;});
t(function(){$r=call_user_func($GLOBALS['f7']);return $r;});
