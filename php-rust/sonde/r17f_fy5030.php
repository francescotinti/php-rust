<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

class C0{static function m(float|string &$a,$b='d'){return [$a,$b];}}
class C1{function m($a,?float $b){return [$a,$b];}}
function f2(mixed &$a=null,string|float &$b,string|float ...$c){return [$a,$b,$c];}
function f3(string|float &$a,int|float ...$b){yield [$a,$b];}
class C4{function __invoke(?string $a=null,int|float &$b){$b='M';yield [$a,$b];}}
$GLOBALS['f5']=function(Traversable|array &$a=[],?int &$b=null){$a='M';$b='M';yield [$a,$b];};
class C6{function __invoke(?float $a=null,&$b){return [$a,$b];}}
class C7{function m(...$a){return [$a];}}
t(function(){$r=call_user_func($GLOBALS['f5']);return $r;});
t(function(){$r=f3(...)();return $r;});
t(function(){$v0='1.5';$v1=7;$w0=[];$w1=false;$w2='5 apples';$w3=0;$r=(function()use(&$v0,&$v1,&$w0,&$w1,&$w2,&$w3){$f='f2';return $f($v0,$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1,$w2,$w3];});
t(function(){$v0='5';$r=array_map('C0::m',[$v0]);return $r;});
t(function(){$r=(function(){$f='f2';return $f([],1);})();return $r;});
t(function(){$r=(new C1)->m(b:'x');return $r;});
t(function(){$r=(function(){$f=new C6;return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f='C0::m';return $f(...[],...['b'=>[1]]);})();return $r;});
t(function(){$v0=0;$v1='1.5';$w0=2.5;$w1=2.5;$r=(function()use(&$v0,&$v1,&$w0,&$w1){$f='f2';return $f(...[$v0,$v1,'a'=>$w0,'b'=>$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$r=call_user_func_array($GLOBALS['f5'],[]);return $r;});
t(function(){$v0='5';$v2='1.5';$w0='1.5';$r=call_user_func(new C4,$v0,new ArrayObject([1]),$v2);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v2,$w0];});
t(function(){$v0='5';$v1=1;$v2=2.5;$v3='1.5';$w0=7;$w1=0;$w2=[1];$r=call_user_func_array('C0::m',[$v0,$v1,$v2,$v3,'a'=>$w0,'a'=>$w1,'b'=>$w2]);return $r;});
t(function(){$v0=7;$r=call_user_func_array(new C6,[&$v0,new ArrayObject([1])]);return $r;});
t(function(){$r=(function(){$f=[new C7,'m'];return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f='f2';return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f=new C4;return $f('5 apples',1);})();return $r;});
t(function(){$r=(function(){$f=new C6;return $f(...['5 apples','1.5'],...['a'=>[],'b'=>2.5]);})();return $r;});
t(function(){$v0=1;$r=call_user_func_array('f3',[&$v0]);return $r;});
t(function(){$r=call_user_func(new C4,'1.5',[]);return $r;});
t(function(){$v0=1;$r=call_user_func_array($GLOBALS['f5'],[$v0]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f5'],['1.5',0]);return $r;});
t(function(){$r=call_user_func_array('f2',[]);return $r;});
t(function(){$w0=false;$r=(function()use(&$w0){$f='C0::m';return $f();})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=f2('1.5',false,[],1);return $r;});
t(function(){$r=f3();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(...[null],...[]);})();return $r;});
t(function(){$r=(function(){$f=new C4;return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func_array('C0::m',[]);return $r;});
t(function(){$r=(function(){$f=new C6;return $f(...[],...['a'=>'5','b'=>'5 apples']);})();return $r;});
t(function(){$r=C0::m(new ArrayObject([1]));return $r;});
t(function(){$v0=7;$v1='5 apples';$w0=1;$r=C0::m(...[$v0,$v1],...['z'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$r=(new C7)->m(...[],...[]);return $r;});
t(function(){$v0=[];$r=(function()use(&$v0){$f=new C6;return $f(...[&$v0],...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(...[0,'5 apples']);})();return $r;});
t(function(){$r=(new C1)->m();return $r;});
t(function(){$v0=0;$r=call_user_func(new C6,$v0);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f();})();return $r;});
t(function(){$r=call_user_func_array(new C4,[7,new ArrayObject([1]),0,false,'a'=>new ArrayObject([1]),'b'=>7]);return $r;});
t(function(){$w0=null;$r=f3(a:$w0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$v0=7;$v1=[1];$r=(new C1)->m($v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
