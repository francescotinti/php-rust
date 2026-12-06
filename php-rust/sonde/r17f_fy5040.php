<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

function f0(int $a=3,&$b,float $c=2.5,string|float $d='d'){$b='M';return [$a,$b,$c,$d];}
class C1{function m(string $a='s',mixed $b=null,float|string $c){return [$a,$b,$c];}}
$GLOBALS['f2']=fn(int|string &$a,float|string $b,?string $c=null,?int $d=null)=>[$a,$b,$c,$d];
function f3(string|float $a){yield [$a];}
function f4(array $a){return [$a];}
$GLOBALS['f5']=fn($a='d',float|string $b,float|string $c)=>[$a,$b,$c];
$GLOBALS['f6']=fn(string|float $a='d',$b,bool $c)=>[$a,$b,$c];
$GLOBALS['f7']=function(int|float $a=1,?string $b=null,$c,$d){yield [$a,$b,$c,$d];};
t(function(){$r=call_user_func_array('f4',[new ArrayObject([1])]);return $r;});
t(function(){$v0='5 apples';$v1=false;$w0=false;$w1=7;$w2='5';$r=call_user_func_array('f0',[&$v0,&$v1,new ArrayObject([1]),'a'=>&$w0,'b'=>&$w1,'d'=>&$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1,$w2];});
t(function(){$w0=1;$w1=2.5;$r=call_user_func($GLOBALS['f7']);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$v0='5';$r=(function()use(&$v0){$f='f4';return $f(...[&$v0]);})();return $r;});
t(function(){$v1=7;$v2=null;$v3=1;$r=(function()use(&$v1,&$v2,&$v3){$f=$GLOBALS['f7'];return $f(...[new ArrayObject([1]),$v1,$v2,$v3],...[]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f6'],['a'=>'5 apples','c'=>2.5]);return $r;});
t(function(){$r=call_user_func([new C1,'m']);return $r;});
t(function(){$v0=true;$v1=null;$v2='1.5';$w0=[1];$w1=0;$r=call_user_func_array($GLOBALS['f6'],[&$v0,&$v1,&$v2,'z'=>&$w0,'b'=>&$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1];});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(0,false);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(...[7,[1],2.5,'d'=>1,'a'=>true]);})();return $r;});
t(function(){$v0='5';$v1='5';$v2=true;$w0='5';$w1=true;$w2='5 apples';$r=call_user_func_array([new C1,'m'],[$v0,$v1,$v2,'c'=>$w0,'a'=>$w1,'b'=>$w2]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(false,7);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(...[],...[]);})();return $r;});
t(function(){$v0=false;$r=(function()use(&$v0){$f=$GLOBALS['f2'];return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func_array('f0',['5',false]);return $r;});
t(function(){$r=call_user_func_array('f4',[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f('1.5',2.5,false);})();return $r;});
t(function(){$r=call_user_func_array('f3',[]);return $r;});
t(function(){$v0=true;$v1=1;$v2='x';$v3='x';$w0=1;$r=call_user_func_array($GLOBALS['f2'],[$v0,$v1,$v2,$v3,'b'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$w0];});
t(function(){$v0=7;$w0='x';$r=(function()use(&$v0,&$w0){$f='f4';return $f($v0);})();return $r;});
t(function(){$v0='1.5';$r=f4(...)($v0);return $r;});
t(function(){$r=call_user_func('f3',null);return $r;});
t(function(){$r=call_user_func($GLOBALS['f7']);return $r;});
t(function(){$w0='5 apples';$r=call_user_func('f4');return $r;});
t(function(){$v0=1;$w0=true;$r=f4(...[&$v0],...['a'=>&$w0]);return $r;});
t(function(){$r=call_user_func('f3',new ArrayObject([1]));return $r;});
t(function(){$v0=2.5;$v1=true;$w0=false;$w1=2.5;$r=f0(...[&$v0,&$v1],...['a'=>&$w0,'d'=>&$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(false,1,'1.5');})();return $r;});
t(function(){$r=f3(new ArrayObject([1]));return $r;});
t(function(){$v0=null;$r=(function()use(&$v0){$f='f4';return $f(...[$v0],...[]);})();return $r;});
t(function(){$r=array_map('f4',['x']);return $r;});
t(function(){$v0=2.5;$r=(function()use(&$v0){$f='f0';return $f(...[&$v0],...[]);})();return $r;});
t(function(){$r=call_user_func_array('f4',[]);return $r;});
t(function(){$w1='x';$w2=1;$r=(function()use(&$w1,&$w2){$f=$GLOBALS['f2'];return $f();})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w1,$w2];});
t(function(){$v0='5 apples';$v1=null;$v2=[];$r=call_user_func_array($GLOBALS['f5'],[$v0,$v1,$v2]);return $r;});
t(function(){$v0=2.5;$v1='5';$v2=false;$v3=0;$r=(function()use(&$v0,&$v1,&$v2,&$v3){$f=$GLOBALS['f2'];return $f(...[&$v0,&$v1,&$v2,&$v3]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3];});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(...[null,null,null]);})();return $r;});
t(function(){$r=(function(){$f='f4';return $f(...[],...[]);})();return $r;});
t(function(){$r=f4(...)();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f();})();return $r;});
