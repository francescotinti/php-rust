<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

#[\Deprecated("d0")] function f0($a,$b,...$c){return [$a,$b,$c];}
$GLOBALS['f1']=function(?int $a,string|float $b='d',bool $c=false){return [$a,$b,$c];};
class C2{function m($a,array ...$b){return [$a,$b];}}
class C3{function __invoke(bool $a,string $b){return [$a,$b];}}
class C4{function __invoke(int $a){return [$a];}}
function f5(mixed $a,mixed $b,array ...$c){yield [$a,$b,$c];}
function f6(float $a,string|float $b='d',float|string $c=1.5){return [$a,$b,$c];}
$GLOBALS['f7']=fn(?float $a=null,$b='d',?string &$c,?int ...$d)=>[$a,$b,$c,$d];
t(function(){$r=f0(...[new ArrayObject([1]),0,'b'=>7,'a'=>null]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f1'],[[],'5']);return $r;});
t(function(){$r=call_user_func('f6',true,'5 apples');return $r;});
t(function(){$r=(function(){$f='f0';return $f(...[1,'a'=>'5 apples']);})();return $r;});
t(function(){$v0=null;$r=(new C2)->m(...[&$v0],...[]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f=new C4;return $f(...['a'=>'x']);})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f1'],true,'5','5 apples');return $r;});
t(function(){$r=(function(){$f=new C3;return $f(...[2.5,'5 apples'],...['a'=>7,'b'=>[1]]);})();return $r;});
t(function(){$v0=[1];$w0=2.5;$w1=true;$w2=1;$r=(function()use(&$v0,&$w0,&$w1,&$w2){$f=$GLOBALS['f1'];return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2];});
t(function(){$v0='5';$v1='1.5';$v2=null;$r=call_user_func(new C3,$v0,$v1,$v2);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$v0=null;$v1='x';$v2=2.5;$w0=1;$w1=7;$r=call_user_func($GLOBALS['f7'],$v0,$v1,$v2);return $r;});
t(function(){$r=call_user_func_array('f0',['a'=>1]);return $r;});
t(function(){$w0=2.5;$r=call_user_func(new C3);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$v0=0;$v1=7;$v2=true;$r=call_user_func_array($GLOBALS['f1'],[&$v0,&$v1,&$v2]);return $r;});
t(function(){$r=call_user_func_array(new C4,['5','a'=>1]);return $r;});
t(function(){$v0=0;$r=array_map('f5',[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=1;$v1='x';$v2=0;$w0=true;$r=(function()use(&$v0,&$v1,&$v2,&$w0){$f=$GLOBALS['f1'];return $f(...[$v0,$v1,$v2],...['b'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0];});
t(function(){$v0=null;$r=(function()use(&$v0){$f='f6';return $f(...[$v0],...[]);})();return $r;});
t(function(){$r=call_user_func_array(new C4,[]);return $r;});
t(function(){$r=(function(){$f='f6';return $f(...['5 apples',[],2.5]);})();return $r;});
t(function(){$v0=2.5;$v1=2.5;$v2='x';$w0=false;$r=(function()use(&$v0,&$v1,&$v2,&$w0){$f='f6';return $f(...[$v0,$v1,$v2],...['a'=>$w0]);})();return $r;});
t(function(){$r=(function(){$f=new C4;return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func_array([new C2,'m'],[7,'a'=>'5']);return $r;});
t(function(){$r=call_user_func_array([new C2,'m'],[]);return $r;});
t(function(){$r=(function(){$f=[new C2,'m'];return $f(...[7]);})();return $r;});
t(function(){$r=(function(){$f='f5';return $f();})();return $r;});
t(function(){$r=(function(){$f=[new C2,'m'];return $f(null,'5',1);})();return $r;});
t(function(){$r=call_user_func(new C3);return $r;});
t(function(){$r=call_user_func_array('f5',['a'=>'5 apples','b'=>1]);return $r;});
t(function(){$v0='5 apples';$v1=1;$v2=[1];$r=call_user_func_array($GLOBALS['f7'],[$v0,$v1,$v2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=call_user_func_array($GLOBALS['f7'],[7,'x']);return $r;});
t(function(){$v0=false;$v1=[1];$r=call_user_func_array('f5',[$v0,$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(function(){$f=[new C2,'m'];return $f(...[7],...['a'=>true]);})();return $r;});
t(function(){$r=call_user_func_array(new C4,['a'=>'x']);return $r;});
t(function(){$v0=true;$r=(function()use(&$v0){$f=[new C2,'m'];return $f(...[&$v0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=false;$r=(function()use(&$v0){$f='f6';return $f($v0);})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f1'],2.5,7);return $r;});
t(function(){$r=f5(b:[1]);return $r;});
t(function(){$v0='5';$r=(function()use(&$v0){$f=new C4;return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0='5';$r=call_user_func_array(new C3,[&$v0,new ArrayObject([1])]);return $r;});
