<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

$GLOBALS['f0']=function(Traversable|array $a,Traversable|array $b,float ...$c){return [$a,$b,$c];};
function f1(string|float $a,int|float $b){return [$a,$b];}
$GLOBALS['f2']=fn(?float $a,array $b=[9],mixed $c)=>[$a,$b,$c];
class C3{public $v;function __construct(int|string $a,string|float $b,bool $c=false,float ...$d){$this->v=[$a,$b,$c,$d];}}
function f4(int|float &$a,float $b){$a='M';return [$a,$b];}
class C5{#[\Deprecated("d5")] function m($a='d',float $b){return [$a,$b];}}
function f6($a='d'){return [$a];}
$GLOBALS['f7']=function(int $a,int $b=3,bool $c=false,?string $d){return [$a,$b,$c,$d];};
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(...[7,2.5,'1.5'],...['b'=>true]);})();return $r;});
t(function(){$r=(function(){$f='f4';return $f();})();return $r;});
t(function(){$r=call_user_func_array('f6',['5 apples',1,false]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(...[[1]],...[]);})();return $r;});
t(function(){$v0=[1];$r=(function()use(&$v0){$f=[new C5,'m'];return $f(...[$v0,new ArrayObject([1])],...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(1,'5 apples');})();return $r;});
t(function(){$r=call_user_func('f4');return $r;});
t(function(){$v0=1;$v1=false;$w0=null;$r=f4($v0,$v1,b:$w0);return $r;});
t(function(){$v0=2.5;$v1=[];$w0=2.5;$w1='x';$w2=false;$r=(function()use(&$v0,&$v1,&$w0,&$w1,&$w2){$f='f4';return $f(...[&$v0,&$v1,'a'=>&$w0,'z'=>&$w1,'b'=>&$w2]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1,$w2];});
t(function(){$r=f4(...[]);return $r;});
t(function(){$v0='5';$v1='x';$w0=[1];$r=(new ReflectionClass('C3'))->newInstanceArgs([&$v0,&$v1])->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$r=(function(){$f='f1';return $f(...['a'=>[1],'b'=>'5']);})();return $r;});
t(function(){$w0=null;$w1=[1];$r=(function()use(&$w0,&$w1){$f='f4';return $f(...['a'=>$w0,'b'=>$w1]);})();return $r;});
t(function(){$r=(new C5)->m(0,b:'1.5');return $r;});
t(function(){$r=(new C3())->v;return $r;});
t(function(){$r=call_user_func($GLOBALS['f0'],new ArrayObject([1]),false);return $r;});
t(function(){$r=f1(...)([],'x');return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(...[1],...[]);})();return $r;});
t(function(){$v0=1;$r=(function()use(&$v0){$f='f6';return $f(...[&$v0]);})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f7'],'5',[1]);return $r;});
t(function(){$r=f1(...)(new ArrayObject([1]));return $r;});
t(function(){$r=call_user_func_array([new C5,'m'],[null]);return $r;});
t(function(){$r=f6('1.5');return $r;});
t(function(){$v0=0;$r=call_user_func_array('f1',[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=1;$v1=2.5;$r=(new C3(...[$v0,$v1]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(new C5)->m(...['1.5',2.5]);return $r;});
t(function(){$r=(function(){$f='f1';return $f(true,new ArrayObject([1]));})();return $r;});
t(function(){$v0='5 apples';$v1=0;$v2='5 apples';$v3=[];$w0='1.5';$r=f4(...[$v0,$v1,$v2,$v3,'a'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$w0];});
t(function(){$r=f1(z:1,a:[1]);return $r;});
t(function(){$r=(new C5)->m(...[null]);return $r;});
t(function(){$w0=false;$r=call_user_func_array([new C5,'m'],['b'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=call_user_func('f4');return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(...['5','x']);})();return $r;});
t(function(){$r=f6(...[],...[]);return $r;});
t(function(){$v0=2.5;$v1=1;$w0='1.5';$r=(function()use(&$v0,&$v1,&$w0){$f=$GLOBALS['f0'];return $f(...[$v0,$v1],...['a'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$v0=false;$v1='1.5';$w0=false;$w1=true;$r=(new C3(...[&$v0,&$v1,'c'=>&$w0,'b'=>&$w1]))->v;return $r;});
t(function(){$v0=1;$r=call_user_func_array($GLOBALS['f2'],[&$v0]);return $r;});
t(function(){$r=call_user_func_array('f1',['1.5']);return $r;});
t(function(){$v0=[1];$v1=[1];$w0=1;$r=(new C3(...[$v0,$v1,'c'=>$w0]))->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(...[[]],...['a'=>1,'c'=>[]]);})();return $r;});
