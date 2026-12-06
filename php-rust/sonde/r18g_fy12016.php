<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

$GLOBALS['f0']=function(float|string $a,Traversable|array $b,array $c,float|string &$d){return [$a,$b,$c,$d];};
#[\Deprecated("d1")] function f1(array &$a,int &...$b){return [$a,$b];}
class C2{static function m(Traversable|array &$a=[],&$b='d',?float ...$c){$a='M';$b='M';return [$a,$b,$c];}}
class C3{function __invoke(Traversable|array $a,float|string &$b=1.5,?string $c=null,?float &...$d){return [$a,$b,$c,$d];}}
function f4(float $a,...$b){return [$a,$b];}
$GLOBALS['f5']=function($a='d',int &$b=3,float|string &$c=1.5){$b='M';$c='M';return [$a,$b,$c];};
function f6($a,&$b='d'){return [$a,$b];}
function f7(Traversable|array $a=[],?string &$b,bool $c=false,bool $d){return [$a,$b,$c,$d];}
t(function(){$r=call_user_func_array($GLOBALS['f0'],[7,2.5,true]);return $r;});
t(function(){$v0='1.5';$v1='5 apples';$r=(function()use(&$v0,&$v1){$f=new C3;return $f($v0,$v1,new ArrayObject([1]));})();return $r;});
t(function(){$r=(function(){$f='f4';return $f(...[],...[]);})();return $r;});
t(function(){$v0='1.5';$r=call_user_func('C2::m',$v0);return $r;});
t(function(){$v0='5';$v1='x';$r=call_user_func_array($GLOBALS['f5'],[$v0,$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0=[];$w0=2.5;$w1=7;$w2=1;$r=array_map('f1',[$v0]);return $r;});
t(function(){$r=f4(...)();return $r;});
t(function(){$r=(function(){$f=new C3;return $f(...['5 apples',false],...['b'=>new ArrayObject([1]),'c'=>new ArrayObject([1]),'a'=>1]);})();return $r;});
t(function(){$r=call_user_func_array('f1',[[1]]);return $r;});
t(function(){$r=f4(...[],...[]);return $r;});
t(function(){$r=(function(){$f=new C3;return $f(...[new ArrayObject([1]),'a'=>'1.5','b'=>null,'c'=>[1]]);})();return $r;});
t(function(){$v0='5';$v1='1.5';$w0=0;$r=f6(...[$v0,$v1],...['b'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$r=call_user_func_array($GLOBALS['f5'],['1.5','5']);return $r;});
t(function(){$r=f6(...[],...[]);return $r;});
t(function(){$v0='5 apples';$r=(function()use(&$v0){$f=$GLOBALS['f0'];return $f(...[$v0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func_array('C2::m',['a'=>true]);return $r;});
t(function(){$w0=true;$r=f1(a:$w0);return $r;});
t(function(){$r=f6(...)();return $r;});
t(function(){$r=(function(){$f='f7';return $f(true,new ArrayObject([1]));})();return $r;});
t(function(){$r=call_user_func_array('C2::m',[7]);return $r;});
t(function(){$v0='5';$v1='1.5';$v2=0;$r=call_user_func_array($GLOBALS['f0'],[&$v0,&$v1,&$v2]);return $r;});
t(function(){$v0=[1];$v1=false;$v2=true;$w0='5 apples';$w1=true;$w2=[];$r=(function()use(&$v0,&$v1,&$v2,&$w0,&$w1,&$w2){$f=$GLOBALS['f0'];return $f(...[$v0,$v1,$v2,'c'=>$w0,'b'=>$w1,'a'=>$w2]);})();return $r;});
t(function(){$r=f4(...['5']);return $r;});
t(function(){$r=call_user_func(new C3);return $r;});
t(function(){$r=array_map('f4',[[1]]);return $r;});
t(function(){$r=(function(){$f='C2::m';return $f(...['1.5'],...['b'=>null]);})();return $r;});
t(function(){$r=f4(false);return $r;});
t(function(){$w0='x';$w1=false;$r=(function()use(&$w0,&$w1){$f=$GLOBALS['f5'];return $f(...['a'=>$w0,'b'=>$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$r=C2::m(...['5 apples',new ArrayObject([1])]);return $r;});
t(function(){$r=f6(...)(true,1);return $r;});
t(function(){$r=(function(){$f='f4';return $f();})();return $r;});
t(function(){$r=(function(){$f='f7';return $f(...[new ArrayObject([1]),true]);})();return $r;});
t(function(){$v0=[];$w0=2.5;$r=(function()use(&$v0,&$w0){$f='f4';return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=(function(){$f=new C3;return $f(...[false,[1],2.5],...[]);})();return $r;});
t(function(){$v0='1.5';$v1='1.5';$v2=true;$r=(function()use(&$v0,&$v1,&$v2){$f=new C3;return $f($v0,$v1,$v2);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=f7(...)(2.5,0,null,'1.5',[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(new ArrayObject([1]),null);})();return $r;});
t(function(){$r=(function(){$f='C2::m';return $f(...[[1],2.5],...['b'=>'5 apples','a'=>'1.5']);})();return $r;});
t(function(){$v2=7;$w0=false;$r=C2::m(new ArrayObject([1]),new ArrayObject([1]),$v2,a:$w0);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f5'],[]);return $r;});
