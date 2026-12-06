<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

class C0{function __invoke(Traversable|array $a=[],int $b=3,$c='d',bool ...$d){return [$a,$b,$c,$d];}}
function f1(array &$a=[9],int &$b){$a='M';$b='M';return [$a,$b];}
class C2{function m(?string $a,int|string $b=4,int|float $c,string|float &$d='d'){$d='M';yield [$a,$b,$c,$d];}}
class C3{function __invoke(Traversable|array $a,array $b){return [$a,$b];}}
$GLOBALS['f4']=function(float $a,?float &$b,string $c){return [$a,$b,$c];};
class C5{static function m(mixed $a=null,string &$b='s'){$b='M';return [$a,$b];}}
$GLOBALS['f6']=fn(?int $a=null)=>[$a];
$GLOBALS['f7']=function(string|float $a,$b,float|string $c,string ...$d){return [$a,$b,$c,$d];};
t(function(){$v0='5';$v1='x';$r=C5::m($v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0=0;$r=(function()use(&$v0){$f='C5::m';return $f(...[$v0],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$w0=1;$r=call_user_func_array($GLOBALS['f7'],['c'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=call_user_func_array($GLOBALS['f7'],['5']);return $r;});
t(function(){$r=(new C2)->m([],7,'5',0,[1],d:1,a:2.5,c:[]);return $r;});
t(function(){$v0='x';$v1='1.5';$v2='1.5';$v3='5';$w0=true;$w1='5 apples';$w2='5';$w3=false;$r=call_user_func_array(new C0,[&$v0,&$v1,&$v2,&$v3,'b'=>&$w0,'c'=>&$w1,'a'=>&$w2,'z'=>&$w3]);return $r;});
t(function(){$w0=null;$r=(function()use(&$w0){$f=$GLOBALS['f6'];return $f();})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=call_user_func_array('C5::m',[7,0,'b'=>null,'a'=>'1.5','a'=>'x']);return $r;});
t(function(){$v0='x';$w0='5';$r=(function()use(&$v0,&$w0){$f='f1';return $f(...[$v0],...['a'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=call_user_func([new C2,'m'],true,2.5);return $r;});
t(function(){$r=(function(){$f=new C0;return $f(...[[]]);})();return $r;});
t(function(){$r=call_user_func(new C3);return $r;});
t(function(){$v0=true;$v1='5 apples';$v2=0;$r=f1($v0,$v1,$v2);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=(function(){$f=new C0;return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[0,1,true,7],...['a'=>'5 apples','a'=>'x']);})();return $r;});
t(function(){$r=call_user_func_array([new C2,'m'],[0,'5','a'=>'1.5','d'=>'1.5']);return $r;});
t(function(){$v1=2.5;$r=call_user_func_array(new C3,[new ArrayObject([1]),$v1]);return $r;});
t(function(){$r=call_user_func('f1',new ArrayObject([1]),'1.5');return $r;});
t(function(){$v0=false;$v1=0;$w0=[1];$w1='1.5';$r=call_user_func($GLOBALS['f7'],$v0,$v1);return $r;});
t(function(){$r=call_user_func_array('C5::m',[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[1,'5','x',2.5,null],...[]);})();return $r;});
t(function(){$v0=false;$v1='5 apples';$v2=7;$v3=[1];$r=(new C2)->m(...[$v0,$v1,$v2,$v3]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3];});
t(function(){$r=call_user_func_array(new C0,[]);return $r;});
t(function(){$r=call_user_func(new C0);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func_array(new C0,['c'=>[1]]);return $r;});
t(function(){$v0=2.5;$r=(function()use(&$v0){$f=new C3;return $f(...[$v0],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0='5 apples';$r=call_user_func_array(new C3,[$v0]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...['1.5','1.5','c'=>'5 apples','a'=>false,'b'=>true]);})();return $r;});
t(function(){$r=call_user_func(new C3);return $r;});
t(function(){$v0='5 apples';$v1=false;$v2='1.5';$r=(function()use(&$v0,&$v1,&$v2){$f=$GLOBALS['f7'];return $f(...[$v0,$v1,$v2],...[]);})();return $r;});
t(function(){$r=call_user_func(new C3);return $r;});
t(function(){$r=(function(){$f=new C0;return $f(...['5 apples']);})();return $r;});
t(function(){$r=(new C2)->m(...[],...['a'=>'1.5','c'=>'x','a'=>'5']);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func_array('f1',[1,1]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f7'],[null,null,2.5]);return $r;});
t(function(){$w0=1;$w1=true;$r=call_user_func_array($GLOBALS['f6'],['a'=>$w0,'z'=>$w1]);return $r;});
t(function(){$v0=0;$v2='x';$w0=[1];$w1=1;$w2=1;$r=(function()use(&$v0,&$v2,&$w0,&$w1,&$w2){$f=[new C2,'m'];return $f($v0,new ArrayObject([1]),$v2);})();return $r;});
t(function(){$r=call_user_func(new C3);return $r;});
