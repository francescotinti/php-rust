<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

$GLOBALS['f0']=function(&$a,?float &$b){return [$a,$b];};
$GLOBALS['f1']=function(bool $a,float &$b=2.5,?string &$c,Traversable|array ...$d){$b='M';$c='M';return [$a,$b,$c,$d];};
$GLOBALS['f2']=function(string $a,$b,$c){return [$a,$b,$c];};
class C3{static function m(string|float $a='d',?int $b){yield [$a,$b];}}
class C4{static function m(int|string $a,?string &...$b){return [$a,$b];}}
class C5{public $v;function __construct($a,string $b='s',?float $c){$this->v=[$a,$b,$c];}}
function f6(?int &$a,int|string &$b){return [$a,$b];}
function f7(int|string $a,array $b=[9],mixed ...$c){return [$a,$b,$c];}
t(function(){$v0='x';$v1=[];$v2='5';$w0=false;$w1=1;$r=call_user_func_array($GLOBALS['f2'],[$v0,$v1,$v2,'a'=>$w0,'b'=>$w1]);return $r;});
t(function(){$v0='1.5';$v1=7;$w0='1.5';$w1='1.5';$w2=false;$r=call_user_func($GLOBALS['f2'],$v0,$v1);return $r;});
t(function(){$r=(new C5(...['c'=>new ArrayObject([1])]))->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(1,new ArrayObject([1]));})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(...[2.5,'a'=>new ArrayObject([1])]);})();return $r;});
t(function(){$v0=7;$w0=0;$w1=7;$r=array_map('f7',[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$r=call_user_func('f7',[]);return $r;});
t(function(){$r=(new C5(...[],...[]))->v;return $r;});
t(function(){$r=call_user_func_array('f7',[1,'b'=>false]);return $r;});
t(function(){$v0='x';$r=(function()use(&$v0){$f='f6';return $f($v0);})();return $r;});
t(function(){$v0='5 apples';$v1=[];$v2=true;$v3=[];$v4=true;$r=call_user_func_array($GLOBALS['f2'],[$v0,$v1,$v2,$v3,$v4]);return $r;});
t(function(){$v0=1;$r=call_user_func_array($GLOBALS['f2'],[&$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(...[[1]],...['a'=>1,'b'=>false]);})();return $r;});
t(function(){$v0='5';$r=(function()use(&$v0){$f='f7';return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func_array($GLOBALS['f1'],[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(...[2.5,null],...[]);})();return $r;});
t(function(){$r=(function(){$f='f7';return $f([1],[1]);})();return $r;});
t(function(){$r=array_map($GLOBALS['f0'],[new ArrayObject([1])]);return $r;});
t(function(){$r=call_user_func('f7');return $r;});
t(function(){$r=(function(){$f='C4::m';return $f(...['a'=>[1],'a'=>'x']);})();return $r;});
t(function(){$v0=1;$v1=[];$v2=2.5;$r=call_user_func_array($GLOBALS['f2'],[&$v0,&$v1,&$v2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=(new C5(...[null,true,'5','b'=>[],'a'=>7,'c'=>2.5]))->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(...[false,1,'5 apples','5',true],...['a'=>'5','b'=>'1.5','c'=>'x']);})();return $r;});
t(function(){$r=(function(){$f='C4::m';return $f([]);})();return $r;});
t(function(){$v0=[];$r=(function()use(&$v0){$f='f6';return $f(...[$v0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=null;$r=call_user_func_array('f6',[$v0]);return $r;});
t(function(){$r=call_user_func_array('C4::m',[true,'a'=>'5 apples']);return $r;});
t(function(){$v0='5 apples';$r=call_user_func_array('C4::m',[&$v0]);return $r;});
t(function(){$r=(new C5(...[],...[]))->v;return $r;});
t(function(){$v0=[1];$v1='x';$v2=true;$r=(new C5(...[$v0,$v1,$v2]))->v;return $r;});
t(function(){$r=call_user_func($GLOBALS['f0'],2.5);return $r;});
t(function(){$v0=2.5;$v1=1;$r=call_user_func_array('C3::m',[&$v0,&$v1]);return $r;});
t(function(){$v0=[1];$v1='x';$r=call_user_func_array($GLOBALS['f0'],[&$v0,&$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(function(){$f='C4::m';return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func('f7');return $r;});
t(function(){$v0='5 apples';$r=call_user_func($GLOBALS['f2'],$v0);return $r;});
t(function(){$v0=7;$v1=2.5;$r=(function()use(&$v0,&$v1){$f=$GLOBALS['f1'];return $f($v0,$v1,new ArrayObject([1]));})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(...['x','b'=>true]);})();return $r;});
t(function(){$v0='5 apples';$v1=[];$v2=false;$w0=true;$r=call_user_func_array($GLOBALS['f0'],[&$v0,&$v1,&$v2,'a'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0];});
