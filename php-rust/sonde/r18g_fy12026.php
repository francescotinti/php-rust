<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

class C0{function m(int|float $a,mixed ...$b){return [$a,$b];}}
class C1{function m(self|float $a=2.5,bool &$b,string|float $c,float ...$d){return [$a,$b,$c,$d];}}
$GLOBALS['f2']=function(string|float &$a){return [$a];};
function f3(float|string &$a=1.5,int|string $b){$a='M';return [$a,$b];}
class C4{function __invoke(?int &$a=null,$b,string|float $c,array ...$d){$a='M';return [$a,$b,$c,$d];}}
class C5{function m(float|string $a=1.5,$b='d'){return [$a,$b];}}
class C6{static function m($a='d',?string $b,&$c='d',?float ...$d){$c='M';return [$a,$b,$c,$d];}}
$GLOBALS['f7']=fn(?int $a,array $b)=>[$a,$b];
t(function(){$v1=7;$r=call_user_func_array('f3',[new ArrayObject([1]),&$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1];});
t(function(){$r=call_user_func([new C1,'m'],null,'1.5','5');return $r;});
t(function(){$r=call_user_func(new C4,1,7,[1],false,null);return $r;});
t(function(){$v0='5';$r=(new C0)->m($v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f='f3';return $f();})();return $r;});
t(function(){$v0='5 apples';$r=call_user_func_array([new C5,'m'],[$v0]);return $r;});
t(function(){$r=(function(){$f=[new C5,'m'];return $f(...[1],...[]);})();return $r;});
t(function(){$v0=false;$v1='1.5';$v2=null;$r=call_user_func_array([new C1,'m'],[&$v0,&$v1,&$v2]);return $r;});
t(function(){$v0=0;$r=(function()use(&$v0){$f=$GLOBALS['f7'];return $f(...[$v0]);})();return $r;});
t(function(){$v0=[];$r=(new C0)->m($v0);return $r;});
t(function(){$v0=1;$w0=true;$r=C6::m(...[$v0],...['a'=>$w0]);return $r;});
t(function(){$r=call_user_func_array(new C4,[]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f2'],[]);return $r;});
t(function(){$r=call_user_func_array(new C4,['5','1.5','x','a'=>0,'c'=>[1],'b'=>'1.5','a'=>'x']);return $r;});
t(function(){$r=C6::m([],a:'x',b:'x',c:[1]);return $r;});
t(function(){$v0='1.5';$v1=[];$r=(function()use(&$v0,&$v1){$f='f3';return $f(...[$v0,$v1],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$w0=2.5;$r=(function()use(&$w0){$f=$GLOBALS['f7'];return $f(...[],...['a'=>&$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=(function(){$f=[new C1,'m'];return $f(...[[1]]);})();return $r;});
t(function(){$v0=false;$v1=[1];$r=call_user_func_array(new C4,[$v0,$v1]);return $r;});
t(function(){$v0='5';$r=(function()use(&$v0){$f=new C4;return $f(...[&$v0]);})();return $r;});
t(function(){$v0=1;$w0='1.5';$w1='5 apples';$r=call_user_func_array('f3',[$v0,'a'=>$w0,'b'=>$w1]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f2'],[]);return $r;});
t(function(){$v0=7;$v1=0;$w0=[1];$w1=[];$r=(function()use(&$v0,&$v1,&$w0,&$w1){$f=new C4;return $f($v0,$v1);})();return $r;});
t(function(){$v0=0;$r=(function()use(&$v0){$f=$GLOBALS['f7'];return $f(...[$v0]);})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f7'],0,'x');return $r;});
t(function(){$v0=null;$r=(function()use(&$v0){$f=[new C5,'m'];return $f($v0);})();return $r;});
t(function(){$w0=[];$w1=1;$r=(function()use(&$w0,&$w1){$f=$GLOBALS['f7'];return $f(...['a'=>&$w0,'b'=>&$w1]);})();return $r;});
t(function(){$r=f3(...[],...[]);return $r;});
t(function(){$v0='x';$v1=[1];$w0='x';$w1='5';$r=(function()use(&$v0,&$v1,&$w0,&$w1){$f='f3';return $f(...[&$v0,&$v1],...['b'=>&$w0,'a'=>&$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$r=(new C1)->m(...[2.5,'5'],...['b'=>null,'c'=>7,'z'=>false]);return $r;});
t(function(){$v0=0;$v1=[1];$r=(new C5)->m(...[$v0,$v1,'b'=>new ArrayObject([1])]);return $r;});
t(function(){$w0=7;$r=call_user_func_array([new C1,'m'],['a'=>&$w0]);return $r;});
t(function(){$v0='1.5';$w0=null;$w1='5 apples';$r=array_map([new C1,'m'],[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$v0='x';$r=(function()use(&$v0){$f=[new C0,'m'];return $f($v0);})();return $r;});
t(function(){$r=(function(){$f='f3';return $f(null,7);})();return $r;});
t(function(){$w0=true;$r=(function()use(&$w0){$f=$GLOBALS['f2'];return $f(...['a'=>$w0]);})();return $r;});
t(function(){$r=(new C1)->m(...[[1],'x','5 apples'],...[]);return $r;});
t(function(){$r=call_user_func(new C4,new ArrayObject([1]));return $r;});
t(function(){$r=(new C0)->m(...[null,[1],[1]],...[]);return $r;});
t(function(){$r=(new C5)->m(...[]);return $r;});
