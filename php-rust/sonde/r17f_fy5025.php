<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

class C0{function __invoke($a){return [$a];}}
class C1{static function m(Traversable|array $a,?float $b=null,?int $c=null){yield [$a,$b,$c];}}
$GLOBALS['f2']=function(mixed $a){return [$a];};
function f3(string $a='s',float $b,int $c){return [$a,$b,$c];}
function f4(?string $a,?int $b,...$c){return [$a,$b,$c];}
class C5{function __invoke(bool $a,float|string $b){return [$a,$b];}}
$GLOBALS['f6']=function(?int $a){return [$a];};
function f7($a){return [$a];}
t(function(){$r=(function(){$f='f3';return $f(false);})();return $r;});
t(function(){$v0='x';$v1=[];$v2=1;$w0='1.5';$w1=2.5;$w2='5';$r=C1::m(...[$v0,$v1,$v2,'b'=>$w0,'c'=>$w1,'a'=>$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1,$w2];});
t(function(){$r=(function(){$f=new C5;return $f(...[true]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(...[[]],...['a'=>new ArrayObject([1])]);})();return $r;});
t(function(){$v0=null;$v1=0;$r=call_user_func_array('C1::m',[$v0,$v1]);return $r;});
t(function(){$r=call_user_func_array(new C0,['5 apples']);return $r;});
t(function(){$r=f7();return $r;});
t(function(){$r=(function(){$f=new C0;return $f();})();return $r;});
t(function(){$v0='x';$r=f7(...[&$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f='f7';return $f(...[]);})();return $r;});
t(function(){$v0='5 apples';$v1=[1];$r=call_user_func_array('C1::m',[$v0,$v1]);return $r;});
t(function(){$v0=7;$r=call_user_func_array($GLOBALS['f6'],[&$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0='5 apples';$w0=1;$w1=[];$r=call_user_func('C1::m',$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(...[],...['z'=>1]);})();return $r;});
t(function(){$r=f3(...)();return $r;});
t(function(){$r=call_user_func('f7',1);return $r;});
t(function(){$r=(function(){$f=new C5;return $f();})();return $r;});
t(function(){$w0='5';$r=f3(...[],...['a'=>&$w0]);return $r;});
t(function(){$v0=0;$r=f7($v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=f7(...[],...[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(true,2.5);})();return $r;});
t(function(){$w0=null;$r=(function()use(&$w0){$f=$GLOBALS['f2'];return $f(...[new ArrayObject([1]),'a'=>$w0]);})();return $r;});
t(function(){$v0=1;$w0='x';$r=(function()use(&$v0,&$w0){$f=$GLOBALS['f6'];return $f(...[&$v0],...['a'=>&$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$v0='5 apples';$v1='5 apples';$w0=1;$r=(function()use(&$v0,&$v1,&$w0){$f='f3';return $f(...[$v0,$v1],...['z'=>$w0]);})();return $r;});
t(function(){$r=(function(){$f=new C5;return $f(...['x','a'=>[],'b'=>'5 apples','a'=>'1.5']);})();return $r;});
t(function(){$r=array_map(new C5,[false]);return $r;});
t(function(){$r=(function(){$f='f7';return $f(...[[1]]);})();return $r;});
t(function(){$r=(function(){$f='f3';return $f(...[0]);})();return $r;});
t(function(){$v0=null;$r=array_map(new C0,[$v0]);return $r;});
t(function(){$r=C1::m(...['5',true,null],...[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f();})();return $r;});
t(function(){$r=f7(...)();return $r;});
t(function(){$v0='x';$v1='1.5';$v2='5';$r=(function()use(&$v0,&$v1,&$v2){$f=new C5;return $f($v0,$v1,$v2);})();return $r;});
t(function(){$r=f4(...)();return $r;});
t(function(){$r=array_map($GLOBALS['f6'],[[1]]);return $r;});
t(function(){$v0='x';$w0=[];$r=call_user_func_array('f7',[&$v0,'a'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$w0=0;$r=call_user_func_array($GLOBALS['f6'],['a'=>$w0]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f6'],[]);return $r;});
t(function(){$r=f3(new ArrayObject([1]),0);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f();})();return $r;});
