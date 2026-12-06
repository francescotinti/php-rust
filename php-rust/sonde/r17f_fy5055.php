<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

class C0{function __invoke(?string $a=null){return [$a];}}
class C1{function __invoke(bool $a,?int $b=null,array $c,int|string $d=4){return [$a,$b,$c,$d];}}
class C2{#[\Deprecated("d2")] function m(...$a){return [$a];}}
$GLOBALS['f3']=function(int|string $a){return [$a];};
$GLOBALS['f4']=function(int|float &$a=1){return [$a];};
function f5(int|float $a=1,int|float &$b,int $c,float $d=2.5){return [$a,$b,$c,$d];}
class C6{function __invoke(string|float &$a='d',array $b=[9],$c){return [$a,$b,$c];}}
function f7(mixed $a,...$b){return [$a,$b];}
t(function(){$r=(function(){$f=[new C2,'m'];return $f(...[]);})();return $r;});
t(function(){$v0=[1];$r=call_user_func($GLOBALS['f3'],$v0);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f4'],['a'=>'5 apples']);return $r;});
t(function(){$w0='5 apples';$w1=0;$r=(function()use(&$w0,&$w1){$f=new C0;return $f(...[new ArrayObject([1]),'z'=>&$w0,'a'=>&$w1]);})();return $r;});
t(function(){$r=call_user_func(new C1,'5','5 apples','5',false);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f();})();return $r;});
t(function(){$w0='x';$r=call_user_func($GLOBALS['f4']);return $r;});
t(function(){$r=call_user_func_array(new C1,['x',new ArrayObject([1]),'b'=>7]);return $r;});
t(function(){$r=f5(...)();return $r;});
t(function(){$r=(function(){$f=new C0;return $f(true);})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f4']);return $r;});
t(function(){$r=(function(){$f='f7';return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[true],...[]);})();return $r;});
t(function(){$v0='5';$v1='5';$v2=0;$v3=[];$r=(function()use(&$v0,&$v1,&$v2,&$v3){$f=new C6;return $f(...[$v0,$v1,$v2,$v3]);})();return $r;});
t(function(){$r=call_user_func_array(new C1,[]);return $r;});
t(function(){$w0=1;$r=(new C2)->m(...['a'=>$w0]);return $r;});
t(function(){$r=(function(){$f='f5';return $f(...[[1],false,[1],0,true,1]);})();return $r;});
t(function(){$w0=false;$r=call_user_func_array(new C0,['a'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=call_user_func([new C2,'m'],false,[1]);return $r;});
t(function(){$w0=false;$r=(function()use(&$w0){$f=$GLOBALS['f4'];return $f();})();return $r;});
t(function(){$r=call_user_func_array(new C1,[new ArrayObject([1]),0,'5',2.5,'d'=>[1],'a'=>0,'a'=>1]);return $r;});
t(function(){$r=(function(){$f=[new C2,'m'];return $f();})();return $r;});
t(function(){$w0=0;$r=(function()use(&$w0){$f=new C0;return $f(...[],...['a'=>$w0]);})();return $r;});
t(function(){$r=call_user_func(new C1);return $r;});
t(function(){$r=call_user_func_array(new C0,[]);return $r;});
t(function(){$r=(function(){$f='f5';return $f(...[2.5],...[]);})();return $r;});
t(function(){$r=(new C2)->m();return $r;});
t(function(){$v0=[];$v1=true;$v2=[1];$w0=7;$r=(function()use(&$v0,&$v1,&$v2,&$w0){$f='f5';return $f($v0,$v1,$v2);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[]);})();return $r;});
t(function(){$r=(function(){$f=new C6;return $f([],0,0);})();return $r;});
t(function(){$r=(function(){$f=[new C2,'m'];return $f();})();return $r;});
t(function(){$v0=false;$r=f7(...[&$v0]);return $r;});
t(function(){$v0=false;$w0=false;$w1='1.5';$r=(function()use(&$v0,&$w0,&$w1){$f=$GLOBALS['f3'];return $f(...[&$v0],...['a'=>&$w0,'a'=>&$w1]);})();return $r;});
t(function(){$r=(function(){$f=new C6;return $f(...[[1]],...['a'=>'5']);})();return $r;});
t(function(){$r=call_user_func_array(new C1,[[1],7,'5','5','b'=>[1]]);return $r;});
t(function(){$r=call_user_func_array('f7',[]);return $r;});
t(function(){$v0=[1];$v1=[1];$v2=[1];$v3=true;$v4='x';$v5='1.5';$w0=1;$w1=[];$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$v4,&$v5,&$w0,&$w1){$f=new C1;return $f(...[$v0,$v1,$v2,$v3,$v4,$v5,'b'=>$w0,'a'=>$w1,'d'=>new ArrayObject([1])]);})();return $r;});
t(function(){$r=call_user_func(new C6,null,7);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(false);})();return $r;});
t(function(){$r=call_user_func(new C0);return $r;});
