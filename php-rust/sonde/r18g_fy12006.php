<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

function f0(float $a,&$b,&$c,&$d='d'){yield [$a,$b,$c,$d];}
class C1{function __invoke(string|float &$a='d',string $b,float $c){$a='M';return [$a,$b,$c];}}
function f2(int ...$a){yield [$a];}
class C3{function __invoke(int|string &$a,$b,?string $c){$a='M';yield [$a,$b,$c];}}
class C4{function __invoke(bool &$a){$a='M';return [$a];}}
class C5{function m(array &$a=[9]){return [$a];}}
class C6{function m(float $a,array $b=[9],int|string $c=4,&$d){$d='M';return [$a,$b,$c,$d];}}
class C7{static function m(Traversable|array $a=[],bool $b=false,&$c='d',...$d){return [$a,$b,$c,$d];}}
t(function(){$r=(function(){$f='f2';return $f(...[]);})();return $r;});
t(function(){$r=call_user_func_array([new C5,'m'],[1]);return $r;});
t(function(){$r=(function(){$f='C7::m';return $f(...[0,'b'=>true,'c'=>[]]);})();return $r;});
t(function(){$r=call_user_func_array('f2',[]);return $r;});
t(function(){$r=(function(){$f=new C1;return $f('5 apples',7,false);})();return $r;});
t(function(){$r=(function(){$f='f2';return $f(...[new ArrayObject([1])]);})();return $r;});
t(function(){$v0=false;$v1=[1];$v2='5';$v3=1;$v4=false;$w0='5 apples';$w1=null;$w2='1.5';$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$v4,&$w0,&$w1,&$w2){$f=new C1;return $f(...[$v0,$v1,$v2,$v3,$v4,'b'=>$w0,'c'=>$w1,'a'=>$w2]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$v4,$w0,$w1,$w2];});
t(function(){$v0=[];$v1=2.5;$v2='5 apples';$w0=true;$r=C7::m(...[&$v0,&$v1,&$v2],...['a'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0];});
t(function(){$r=call_user_func([new C5,'m']);return $r;});
t(function(){$r=(function(){$f='C7::m';return $f(...['1.5',7,new ArrayObject([1]),'b'=>'1.5','a'=>'1.5','c'=>null]);})();return $r;});
t(function(){$r=(function(){$f=[new C6,'m'];return $f(...[null,'5',7,'x',0,true]);})();return $r;});
t(function(){$r=(new C6)->m(true,[1],a:2.5,z:true,b:true);return $r;});
t(function(){$r=call_user_func_array('f0',['x','5 apples','x','5 apples']);return $r;});
t(function(){$v0='5 apples';$v1=true;$v2=1;$w0=1;$w1=[];$r=call_user_func_array('C7::m',[&$v0,&$v1,&$v2,'b'=>&$w0,'c'=>&$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1];});
t(function(){$r=(function(){$f=new C4;return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f=[new C6,'m'];return $f(...[],...[]);})();return $r;});
t(function(){$v0=true;$w0='5';$w1=[];$r=(new C5)->m(...[$v0],...['a'=>$w0,'a'=>$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$v0=null;$w0=1;$w1=2.5;$r=call_user_func_array([new C6,'m'],[$v0,new ArrayObject([1]),new ArrayObject([1]),'a'=>$w0,'d'=>$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$r=(function(){$f=new C3;return $f(...[]);})();return $r;});
t(function(){$r=(function(){$f=new C1;return $f(2.5,'5',1);})();return $r;});
t(function(){$v0=false;$w0=1;$w1=[];$r=(function()use(&$v0,&$w0,&$w1){$f=[new C6,'m'];return $f(...[$v0],...['c'=>$w0,'b'=>$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$r=array_map(new C3,[7]);return $r;});
t(function(){$r=array_map(new C4,[[]]);return $r;});
t(function(){$r=f0(...[0]);return $r;});
t(function(){$r=call_user_func_array(new C4,[]);return $r;});
t(function(){$r=call_user_func_array('f0',['5 apples',1,'x',new ArrayObject([1])]);return $r;});
t(function(){$r=(function(){$f=new C4;return $f();})();return $r;});
t(function(){$r=call_user_func_array(new C1,['c'=>[1],'b'=>'x','a'=>true,'a'=>[]]);return $r;});
t(function(){$r=(new C6)->m(...['a'=>7,'b'=>2.5,'d'=>7,'c'=>'x']);return $r;});
t(function(){$r=array_map(new C1,[null]);return $r;});
t(function(){$w0=[1];$w1=false;$r=(function()use(&$w0,&$w1){$f=[new C6,'m'];return $f(...['a'=>&$w0,'d'=>&$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$r=(new C5)->m(a:2.5,a:0);return $r;});
t(function(){$v0=1;$r=(new C5)->m($v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f=[new C6,'m'];return $f(...['5',7,0,false],...['b'=>2.5]);})();return $r;});
t(function(){$r=(function(){$f=new C4;return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f=[new C6,'m'];return $f(...[0],...[]);})();return $r;});
t(function(){$v0='5';$v1=true;$v2='x';$r=(function()use(&$v0,&$v1,&$v2){$f=[new C5,'m'];return $f($v0,$v1,$v2);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=(function(){$f='C7::m';return $f(...[true,0,7,'a'=>'1.5']);})();return $r;});
t(function(){$r=f0(false,1,null,'x');return $r;});
t(function(){$v0=2.5;$w0='5 apples';$r=call_user_func_array(new C4,[&$v0,'a'=>&$w0]);return $r;});
