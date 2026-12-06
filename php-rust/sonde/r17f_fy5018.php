<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

function f0(?float $a,float &$b=2.5){return [$a,$b];}
$GLOBALS['f1']=function(mixed $a,string $b='s'){return [$a,$b];};
$GLOBALS['f2']=function(int &$a,$b='d',bool $c=false,$d){return [$a,$b,$c,$d];};
$GLOBALS['f3']=fn(string|float $a,string $b)=>[$a,$b];
function f4(array $a){return [$a];}
$GLOBALS['f5']=function(float $a,float|string &$b,mixed $c=null){$b='M';return [$a,$b,$c];};
$GLOBALS['f6']=function(Traversable|array $a,$b='d',int|float $c,mixed $d){yield [$a,$b,$c,$d];};
$GLOBALS['f7']=fn(int $a,float|string $b=1.5,string &$c,?string $d)=>[$a,$b,$c,$d];
t(function(){$w0=1;$r=(function()use(&$w0){$f=$GLOBALS['f6'];return $f(...['c'=>$w0]);})();return $r;});
t(function(){$r=f4(...['5'],...[]);return $r;});
t(function(){$v0=7;$v1=[1];$v2='x';$r=call_user_func_array($GLOBALS['f7'],[$v0,$v1,$v2]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f();})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f6'],7);return $r;});
t(function(){$r=call_user_func_array('f0',[]);return $r;});
t(function(){$v0=[];$r=(function()use(&$v0){$f=$GLOBALS['f1'];return $f(...[$v0],...['b'=>new ArrayObject([1])]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0='5';$r=array_map($GLOBALS['f7'],[$v0]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f1'],['5',true]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(...['c'=>0]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f6'],[]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f1'],['a'=>[1],'b'=>0,'z'=>'x']);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f6'],[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(...[[1],'1.5'],...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(...[new ArrayObject([1])],...[]);})();return $r;});
t(function(){$w0=[];$w1='5 apples';$r=call_user_func($GLOBALS['f5']);return $r;});
t(function(){$w0=0;$w1=1;$r=call_user_func_array($GLOBALS['f5'],['b'=>$w0,'a'=>$w1]);return $r;});
t(function(){$r=f0(...[]);return $r;});
t(function(){$r=call_user_func_array('f0',[2.5,[],'b'=>'5 apples']);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(...[]);})();return $r;});
t(function(){$v0=true;$w0='5';$w1=[];$r=call_user_func($GLOBALS['f6'],$v0);return $r;});
t(function(){$r=array_map('f4',[null]);return $r;});
t(function(){$v0=false;$v1=0;$v2='x';$r=(function()use(&$v0,&$v1,&$v2){$f=$GLOBALS['f3'];return $f($v0,$v1,$v2);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(null);})();return $r;});
t(function(){$r=f4(...[1],...[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(...[[1],'x',1,7]);})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f3'],'5',new ArrayObject([1]));return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f6'],[0,'x',null,2.5,false,true]);return $r;});
t(function(){$v0=2.5;$v1=1;$w0=1;$w1=1;$w2='5 apples';$r=(function()use(&$v0,&$v1,&$w0,&$w1,&$w2){$f=$GLOBALS['f7'];return $f($v0,$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1,$w2];});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(...[true]);})();return $r;});
t(function(){$r=f0(...)();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f1'],[[1],true,new ArrayObject([1])]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(...['x',new ArrayObject([1]),'a'=>'5 apples']);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(...[1,'5 apples',[],'x','x']);})();return $r;});
t(function(){$w0=true;$w1='5 apples';$r=f0(...[],...['a'=>&$w0,'b'=>&$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$v0='5';$w0=null;$w1=0;$r=(function()use(&$v0,&$w0,&$w1){$f='f0';return $f(...[$v0,'a'=>$w0,'b'=>$w1]);})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f7'],1,1,'5');return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f7'],['b'=>'5','c'=>new ArrayObject([1]),'d'=>false,'a'=>true]);return $r;});
t(function(){$v0='1.5';$v1=2.5;$v2=7;$v3=[1];$w1=0;$w2=7;$w3='1.5';$r=call_user_func_array($GLOBALS['f2'],[$v0,$v1,$v2,$v3,'c'=>new ArrayObject([1]),'b'=>$w1,'a'=>$w2,'d'=>$w3]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...[true,7],...[]);})();return $r;});
