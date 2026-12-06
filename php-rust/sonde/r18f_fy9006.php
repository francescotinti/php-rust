<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

function f0(string|float $a='d',int $b,?string &$c=null,array ...$d){return [$a,$b,$c,$d];}
$GLOBALS['f1']=fn(float $a,?string $b,float|string $c=1.5,string $d='s')=>[$a,$b,$c,$d];
function f2(?int ...$a){return [$a];}
function f3(string $a='s',int|float $b){return [$a,$b];}
class C4{function m(array $a,string $b,?string $c,bool $d){return [$a,$b,$c,$d];}}
class C5{#[\Deprecated("d5")] static function m($a){yield [$a];}}
function f6(Traversable|array $a){return [$a];}
#[\Deprecated("d7")] function f7(int $a,Traversable|array $b,int|string $c=4){return [$a,$b,$c];}
t(function(){$v0='5';$v1='5';$w0=false;$w1=[1];$w2=null;$r=(function()use(&$v0,&$v1,&$w0,&$w1,&$w2){$f=[new C4,'m'];return $f(...[&$v0,&$v1],...['a'=>&$w0,'d'=>&$w1,'c'=>&$w2]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1,$w2];});
t(function(){$w0=7;$r=(function()use(&$w0){$f='f6';return $f(...[],...['a'=>&$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=call_user_func('f3');return $r;});
t(function(){$v0='x';$v1='5 apples';$w0=2.5;$w2=false;$r=call_user_func_array('f7',[&$v0,&$v1,'a'=>&$w0,'c'=>new ArrayObject([1]),'b'=>&$w2]);return $r;});
t(function(){$v0=1;$r=f7($v0);return $r;});
t(function(){$r=call_user_func('f0');return $r;});
t(function(){$r=call_user_func_array('f6',['5','x']);return $r;});
t(function(){$v0=7;$w0=null;$w1=false;$r=f6(...[&$v0,'a'=>&$w0,'a'=>&$w1]);return $r;});
t(function(){$v0=false;$v1='5 apples';$w0=0;$w1=0;$r=f7($v0,$v1,c:$w0,a:$w1);return $r;});
t(function(){$r=f2(...[],...[]);return $r;});
t(function(){$v0='5';$r=C5::m(...[$v0],...[]);return $r;});
t(function(){$r=(function(){$f='f2';return $f(...[],...[]);})();return $r;});
t(function(){$v0=7;$v1='1.5';$r=(function()use(&$v0,&$v1){$f='f0';return $f(...[&$v0,&$v1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$w0=2.5;$r=f7(b:$w0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$v1=false;$w0=null;$r=(new C4)->m(...[new ArrayObject([1]),&$v1],...['d'=>&$w0]);return $r;});
t(function(){$v0=7;$v1=true;$v2=false;$v3=[1];$r=call_user_func_array($GLOBALS['f1'],[&$v0,&$v1,&$v2,&$v3]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3];});
t(function(){$r=f3(...['5',null,'a'=>1]);return $r;});
t(function(){$v0='1.5';$v1=0;$w0=0;$r=call_user_func([new C4,'m'],$v0,$v1);return $r;});
t(function(){$r=call_user_func('f2');return $r;});
t(function(){$v0=[1];$v1=7;$v2=null;$w0='x';$w1='x';$w2=false;$r=call_user_func_array('f0',[$v0,$v1,$v2,'a'=>$w0,'b'=>$w1,'c'=>$w2]);return $r;});
t(function(){$v0=[];$v1=2.5;$v2='5';$v3=[1];$w0=true;$w1=null;$w2='1.5';$w3='5';$r=call_user_func($GLOBALS['f1'],$v0,$v1,$v2,$v3);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$w0,$w1,$w2,$w3];});
t(function(){$v0='5';$r=call_user_func([new C4,'m'],$v0);return $r;});
t(function(){$r=(function(){$f=[new C4,'m'];return $f(true,new ArrayObject([1]),'5');})();return $r;});
t(function(){$w0=[];$r=(function()use(&$w0){$f='f6';return $f(...[],...['a'=>&$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=(function(){$f='C5::m';return $f();})();return $r;});
t(function(){$r=(function(){$f='f2';return $f();})();return $r;});
t(function(){$r=(function(){$f='f3';return $f();})();return $r;});
t(function(){$r=f2();return $r;});
t(function(){$v0='5';$w0=[1];$w1=0;$w2=7;$w3=2.5;$r=call_user_func_array($GLOBALS['f1'],[$v0,'b'=>$w0,'c'=>$w1,'a'=>$w2,'d'=>$w3]);return $r;});
t(function(){$r=f2(...)();return $r;});
t(function(){$r=call_user_func('f2');return $r;});
t(function(){$w0='x';$w1=2.5;$r=(function()use(&$w0,&$w1){$f='f0';return $f(...['b'=>&$w0,'a'=>&$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$r=f6();return $r;});
t(function(){$r=(function(){$f=[new C4,'m'];return $f(new ArrayObject([1]),1);})();return $r;});
t(function(){$r=(function(){$f='f7';return $f(...['5',[1]],...['b'=>1,'a'=>'1.5']);})();return $r;});
t(function(){$v0=1;$v1='x';$v2=2.5;$w0=1;$w1='1.5';$w2='x';$r=f0(...[&$v0,&$v1,&$v2],...['c'=>&$w0,'a'=>&$w1,'b'=>&$w2]);return $r;});
t(function(){$r=call_user_func_array('f3',['b'=>1]);return $r;});
t(function(){$v0=0;$v1='x';$w0=[];$w2=[1];$w3=null;$r=(new C4)->m(...[$v0,$v1],...['a'=>$w0,'d'=>new ArrayObject([1]),'c'=>$w2,'b'=>$w3]);return $r;});
t(function(){$w0=[1];$r=call_user_func('f6');return $r;});
t(function(){$r=call_user_func($GLOBALS['f1'],2.5,0,'5 apples');return $r;});
