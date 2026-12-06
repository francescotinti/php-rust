<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

$GLOBALS['f0']=function(string|float $a='d',?string $b=null,string $c='s'){return [$a,$b,$c];};
function f1($a){yield [$a];}
class C2{function __invoke(?int $a,self|float $b=2.5,string|float $c,mixed $d=null){yield [$a,$b,$c,$d];}}
class C3{function m(mixed $a,mixed $b,?int $c){return [$a,$b,$c];}}
class C4{function __invoke(bool $a,$b='d',int|string $c=4,$d='d'){yield [$a,$b,$c,$d];}}
class C5{function m($a='d',$b='d',string|float $c){return [$a,$b,$c];}}
$GLOBALS['f6']=function(float|string $a,float $b=2.5){return [$a,$b];};
function f7(int|string &$a=4,Traversable|array $b,int &$c,?string ...$d){return [$a,$b,$c,$d];}
t(function(){$v0='x';$v1=true;$v2=7;$w0='5 apples';$w1='5';$r=call_user_func($GLOBALS['f0'],$v0,$v1,$v2);return $r;});
t(function(){$v0=true;$v1=true;$r=(function()use(&$v0,&$v1){$f=[new C5,'m'];return $f(...[$v0,$v1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=call_user_func_array(new C2,['5',0,1,'a'=>1]);return $r;});
t(function(){$r=f1(2.5);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(...['5 apples',[],0,new ArrayObject([1])],...['a'=>false,'b'=>[1]]);})();return $r;});
t(function(){$r=(function(){$f=new C4;return $f(...[0,'5',7,7,'d'=>'x','a'=>true,'c'=>'1.5','b'=>[1]]);})();return $r;});
t(function(){$r=(function(){$f='f7';return $f(...[]);})();return $r;});
t(function(){$r=f7(...)(false,1);return $r;});
t(function(){$v0='5 apples';$v1='5';$v2=null;$w0=false;$w1=[];$w2=[1];$r=(new C5)->m(...[$v0,$v1,$v2,'a'=>$w0,'b'=>$w1,'c'=>$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1,$w2];});
t(function(){$w0=[];$w1='1.5';$r=(function()use(&$w0,&$w1){$f=new C2;return $f();})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$r=(function(){$f=[new C5,'m'];return $f(new ArrayObject([1]));})();return $r;});
t(function(){$r=call_user_func_array(new C2,['5 apples',[],null,true,'c'=>[],'a'=>'5','b'=>[1]]);return $r;});
t(function(){$v0=0;$v1=1;$w0=[1];$w1=true;$r=call_user_func_array([new C3,'m'],[$v0,$v1,'a'=>$w0,'b'=>$w1]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f0'],[null,'5 apples']);return $r;});
t(function(){$r=call_user_func_array('f7',['5 apples',true]);return $r;});
t(function(){$r=(function(){$f=new C2;return $f(...[7],...[]);})();return $r;});
t(function(){$v0=false;$v1='5 apples';$w0=7;$w1='1.5';$r=(function()use(&$v0,&$v1,&$w0,&$w1){$f=new C2;return $f($v0,$v1);})();return $r;});
t(function(){$v1=true;$v2=true;$v3='1.5';$v4='5 apples';$v5=[1];$w0=null;$r=(function()use(&$v1,&$v2,&$v3,&$v4,&$v5,&$w0){$f=new C4;return $f(new ArrayObject([1]),$v1,$v2,$v3,$v4,$v5);})();return $r;});
t(function(){$r=f7(...['c'=>'1.5','a'=>new ArrayObject([1])]);return $r;});
t(function(){$v0=false;$v1=[];$w0=null;$w1=true;$r=call_user_func('f7',$v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$r=f7(...)(false);return $r;});
t(function(){$w0=7;$r=f1(...)();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=(function(){$f=new C4;return $f(...[null,'5 apples'],...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f('1.5','x',2.5);})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f0'],true);return $r;});
t(function(){$r=(function(){$f=new C4;return $f(...['1.5',false,new ArrayObject([1]),'b'=>'1.5','d'=>false,'c'=>null]);})();return $r;});
t(function(){$w0=0;$r=call_user_func_array($GLOBALS['f6'],['a'=>&$w0]);return $r;});
t(function(){$r=f1(...['5 apples'],...[]);return $r;});
t(function(){$r=call_user_func([new C3,'m']);return $r;});
t(function(){$r=(function(){$f=new C2;return $f(...[true]);})();return $r;});
t(function(){$r=(function(){$f=[new C5,'m'];return $f(...[],...['b'=>true,'a'=>2.5,'z'=>[1],'c'=>'5 apples']);})();return $r;});
t(function(){$r=(function(){$f=new C2;return $f(...[],...[]);})();return $r;});
t(function(){$v0=1;$w0='1.5';$w1=null;$r=call_user_func(new C2,$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$w0=[1];$r=(function()use(&$w0){$f=$GLOBALS['f6'];return $f(...[],...['b'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$v0='1.5';$v1=7;$r=(function()use(&$v0,&$v1){$f=new C4;return $f(...[$v0,$v1],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=call_user_func_array(new C2,[new ArrayObject([1]),[],2.5]);return $r;});
t(function(){$v0=1;$v1='5 apples';$w0=0;$r=(new C3)->m(...[&$v0,&$v1],...['b'=>&$w0]);return $r;});
t(function(){$r=f7(...[],...[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(...[false],...['a'=>'5 apples','b'=>2.5,'c'=>true]);})();return $r;});
t(function(){$v0='5 apples';$r=call_user_func(new C2,$v0);return $r;});
