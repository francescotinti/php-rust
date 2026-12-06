<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

$GLOBALS['f0']=function(string|float $a,&$b,int|string $c){$b='M';return [$a,$b,$c];};
$GLOBALS['f1']=function(string|float $a='d',int|string $b=4,Traversable|array $c){return [$a,$b,$c];};
function f2($a,array $b,$c){yield [$a,$b,$c];}
function f3(float $a,?string $b=null){return [$a,$b];}
class C4{static function m(int|float $a=1,float|string $b,float|string $c=1.5,array $d){return [$a,$b,$c,$d];}}
function f5(string $a){return [$a];}
function f6(int $a){return [$a];}
function f7(Traversable|array $a,$b,?float &$c){return [$a,$b,$c];}
t(function(){$v0=true;$w0=1;$w1='1.5';$w2=[];$r=f2(...[&$v0],...['c'=>&$w0,'z'=>&$w1,'b'=>&$w2]);return $r;});
t(function(){$v0=[1];$w0=false;$r=call_user_func_array('f6',[&$v0,'z'=>&$w0]);return $r;});
t(function(){$v0=true;$v1=[];$v2='5 apples';$r=call_user_func($GLOBALS['f1'],$v0,$v1,$v2);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$v0=false;$r=(function()use(&$v0){$f=$GLOBALS['f1'];return $f(...[$v0]);})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f1'],'5');return $r;});
t(function(){$r=(function(){$f='f3';return $f(...[],...['b'=>false,'a'=>'1.5']);})();return $r;});
t(function(){$r=(function(){$f='f5';return $f(1);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(...['5',null,'x']);})();return $r;});
t(function(){$v0='x';$v1=1;$r=call_user_func('f7',$v0,$v1);return $r;});
t(function(){$r=C4::m(...['1.5','1.5','5'],...['a'=>true,'d'=>2.5,'b'=>'5']);return $r;});
t(function(){$r=f3(...)([],null);return $r;});
t(function(){$w0=0;$r=f6(...[],...['a'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$v0='5';$v1=[];$w0=true;$w1=null;$w2=2.5;$r=(function()use(&$v0,&$v1,&$w0,&$w1,&$w2){$f='f7';return $f($v0,$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1,$w2];});
t(function(){$r=call_user_func_array($GLOBALS['f1'],['1.5',[1],2.5,'b'=>true,'c'=>'5 apples','a'=>'x']);return $r;});
t(function(){$r=(function(){$f='C4::m';return $f(...[],...['d'=>false]);})();return $r;});
t(function(){$r=call_user_func_array('C4::m',[[],[],'b'=>2.5,'d'=>'1.5','a'=>false,'c'=>1]);return $r;});
t(function(){$v0='x';$r=array_map($GLOBALS['f1'],[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(...[false,'5 apples','5',[],'b'=>[1]]);})();return $r;});
t(function(){$r=(function(){$f='f2';return $f(...['5',7,0],...[]);})();return $r;});
t(function(){$r=f6(...[2.5,new ArrayObject([1]),[]]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f0'],[new ArrayObject([1]),1]);return $r;});
t(function(){$r=call_user_func_array('f7',[[1],7,'5']);return $r;});
t(function(){$v0=7;$r=call_user_func_array($GLOBALS['f1'],[$v0]);return $r;});
t(function(){$v0=true;$w0='5 apples';$w1=1;$w2=true;$r=f2(...)($v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2];});
t(function(){$v0='1.5';$v1=1;$v2='x';$v3=[1];$v4=null;$r=call_user_func_array('f7',[$v0,$v1,$v2,$v3,$v4]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$v4];});
t(function(){$v0=null;$v1=[1];$v2=null;$w1=1;$w2=2.5;$r=call_user_func_array($GLOBALS['f1'],[&$v0,&$v1,&$v2,'a'=>new ArrayObject([1]),'b'=>&$w1,'c'=>&$w2]);return $r;});
t(function(){$r=(function(){$f='f5';return $f();})();return $r;});
t(function(){$r=(function(){$f='f3';return $f(...[[],'z'=>[1],'a'=>false]);})();return $r;});
t(function(){$r=call_user_func_array('f7',[false]);return $r;});
t(function(){$r=(function(){$f='f5';return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func_array('f2',[]);return $r;});
t(function(){$w0='x';$w1=null;$w2='5';$r=call_user_func($GLOBALS['f1']);return $r;});
t(function(){$v0=[1];$w0=null;$r=(function()use(&$v0,&$w0){$f='f6';return $f(...[$v0,'a'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$v0=null;$v1=7;$w0=false;$w1=2.5;$r=call_user_func_array($GLOBALS['f0'],[$v0,$v1,'c'=>$w0,'a'=>$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$r=f2(...[0,1,true,'a'=>false]);return $r;});
t(function(){$r=call_user_func('f5',0,null,'5');return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(...[null,'5 apples'],...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(...[0,true,[1]],...['a'=>'5','c'=>new ArrayObject([1]),'b'=>0]);})();return $r;});
t(function(){$r=f7(true,'x',false);return $r;});
t(function(){$v0='5';$v1='1.5';$w0='5 apples';$w1=true;$w2=1;$w3=7;$r=call_user_func_array('f7',[$v0,$v1,'a'=>$w0,'a'=>$w1,'c'=>$w2,'b'=>$w3]);return $r;});
