<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

class C0{function __invoke(int|float $a=1){return [$a];}}
$GLOBALS['f1']=fn($a,Traversable|array $b=[],?string $c)=>[$a,$b,$c];
class C2{static function m(?int $a=null,array $b,...$c){yield [$a,$b,$c];}}
class C3{function m(Traversable|array &$a=[],array $b,array ...$c){$a='M';return [$a,$b,$c];}}
class C4{static function m(?float $a){yield [$a];}}
$GLOBALS['f5']=function(?string $a,int|float ...$b){return [$a,$b];};
$GLOBALS['f6']=function(float &$a){return [$a];};
class C7{function m(array $a,$b='d'){return [$a,$b];}}
t(function(){$v0=null;$r=call_user_func($GLOBALS['f5'],$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(...[7,false,7]);})();return $r;});
t(function(){$r=(function(){$f=new C0;return $f();})();return $r;});
t(function(){$v0=2.5;$r=call_user_func(new C0,$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=[1];$r=(function()use(&$v0){$f=$GLOBALS['f1'];return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0='5 apples';$r=(function()use(&$v0){$f=new C0;return $f(...[$v0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=7;$v1='x';$w0=true;$r=(function()use(&$v0,&$v1,&$w0){$f='C2::m';return $f(...[$v0,$v1],...['b'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$r=(function(){$f=new C0;return $f();})();return $r;});
t(function(){$v0=[1];$w0='1.5';$r=array_map($GLOBALS['f5'],[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=call_user_func_array([new C7,'m'],[[],[1]]);return $r;});
t(function(){$r=(new C7)->m(...[null,0],...[]);return $r;});
t(function(){$v0=null;$w0=true;$w1=false;$r=array_map($GLOBALS['f6'],[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$v0=null;$w0='5';$r=(function()use(&$v0,&$w0){$f=$GLOBALS['f6'];return $f(...[&$v0,'a'=>&$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=call_user_func([new C3,'m']);return $r;});
t(function(){$r=call_user_func(new C0);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f6'],[7,'a'=>'x']);return $r;});
t(function(){$r=call_user_func_array(new C0,[]);return $r;});
t(function(){$r=call_user_func(new C0);return $r;});
t(function(){$v0=1;$v1='x';$w0='1.5';$r=(new C3)->m(...[&$v0,&$v1],...['b'=>&$w0]);return $r;});
t(function(){$r=(function(){$f='C4::m';return $f(...[null],...[]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f5'],[new ArrayObject([1])]);return $r;});
t(function(){$r=(function(){$f=[new C3,'m'];return $f(...[new ArrayObject([1])],...[]);})();return $r;});
t(function(){$r=(new C7)->m(...['5',1],...[]);return $r;});
t(function(){$v0='5 apples';$w0='5';$r=call_user_func_array($GLOBALS['f5'],[$v0,'a'=>$w0]);return $r;});
t(function(){$r=(function(){$f='C2::m';return $f([],'5',null);})();return $r;});
t(function(){$v1='1.5';$v2=[];$w0='1.5';$r=(function()use(&$v1,&$v2,&$w0){$f=$GLOBALS['f1'];return $f(new ArrayObject([1]),$v1,$v2);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1,$v2,$w0];});
t(function(){$r=call_user_func($GLOBALS['f5']);return $r;});
t(function(){$r=(function(){$f='C4::m';return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f=[new C7,'m'];return $f(...[new ArrayObject([1])],...['a'=>null,'b'=>7]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f();})();return $r;});
t(function(){$r=call_user_func(new C0);return $r;});
t(function(){$r=C4::m('1.5');return $r;});
t(function(){$r=call_user_func_array([new C3,'m'],[1]);return $r;});
t(function(){$r=(function(){$f=new C0;return $f('1.5');})();return $r;});
t(function(){$r=call_user_func_array('C2::m',['x','a'=>1]);return $r;});
t(function(){$v0=7;$w0='1.5';$r=call_user_func_array([new C7,'m'],[$v0,'a'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=(function(){$f=[new C3,'m'];return $f('x',new ArrayObject([1]));})();return $r;});
t(function(){$r=(function(){$f='C4::m';return $f(...[]);})();return $r;});
t(function(){$v0=[1];$v1=true;$r=(function()use(&$v0,&$v1){$f=new C0;return $f(...[&$v0,&$v1],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=call_user_func_array(new C0,[]);return $r;});
