<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

$GLOBALS['f0']=function(int|string $a,$b,$c='d',?int $d){return [$a,$b,$c,$d];};
class C1{function m(?string $a,mixed $b){return [$a,$b];}}
class C2{public $v;function __construct(?int $a,int $b){$this->v=[$a,$b];}}
class C3{function m(array $a,Traversable|array ...$b){return [$a,$b];}}
class C4{function __invoke(?int $a,?float $b,bool $c){yield [$a,$b,$c];}}
function f5(?int $a=null,$b='d',mixed $c,float $d=2.5){return [$a,$b,$c,$d];}
function f6(array &$a,float $b){return [$a,$b];}
$GLOBALS['f7']=fn(mixed $a=null,int|float $b=1,$c='d',$d)=>[$a,$b,$c,$d];
t(function(){$r=(function(){$f=new C4;return $f();})();return $r;});
t(function(){$r=(new C2([1],b:'5',a:new ArrayObject([1]),a:'5'))->v;return $r;});
t(function(){$v0=0;$w0=1;$w1=2.5;$r=call_user_func(new C4,$v0);return $r;});
t(function(){$r=(function(){$f=[new C1,'m'];return $f(...[1,'x'],...[]);})();return $r;});
t(function(){$v0=null;$v1=false;$w0='5 apples';$r=(new C2(...[&$v0,&$v1,'b'=>&$w0,'a'=>new ArrayObject([1])]))->v;return $r;});
t(function(){$r=(function(){$f=new C4;return $f(...[0,null,'b'=>null,'c'=>7]);})();return $r;});
t(function(){$v0=1;$v1=[];$v2=false;$v3=[];$w1=2.5;$w2='x';$w3=[1];$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$w1,&$w2,&$w3){$f=$GLOBALS['f0'];return $f(...[&$v0,&$v1,&$v2,&$v3,'b'=>new ArrayObject([1]),'a'=>&$w1,'c'=>&$w2,'d'=>&$w3]);})();return $r;});
t(function(){$r=(new C3)->m();return $r;});
t(function(){$v0=true;$w0='1.5';$r=array_map(new C4,[$v0]);return $r;});
t(function(){$r=(function(){$f=[new C1,'m'];return $f(...['x','a'=>null,'b'=>'5']);})();return $r;});
t(function(){$v0='5';$w0=1;$w1='x';$w2=2.5;$w3=2.5;$r=(function()use(&$v0,&$w0,&$w1,&$w2,&$w3){$f=$GLOBALS['f0'];return $f(...[&$v0,'c'=>&$w0,'b'=>&$w1,'a'=>&$w2,'d'=>&$w3]);})();return $r;});
t(function(){$v0=false;$v1=0;$v2='5 apples';$r=(function()use(&$v0,&$v1,&$v2){$f=$GLOBALS['f7'];return $f(...[$v0,$v1,$v2],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$v0=[1];$v1=7;$v2=null;$v3=0;$w0='5 apples';$w1=[];$w2=2.5;$r=f5($v0,$v1,$v2,$v3,c:$w0,b:$w1,a:$w2);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$w0,$w1,$w2];});
t(function(){$v0='1.5';$v1=1;$v2=0;$v3=false;$w0=[];$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$w0){$f=[new C1,'m'];return $f($v0,$v1,$v2,$v3);})();return $r;});
t(function(){$v0=[];$v1=true;$w0='5';$w1=0;$w2=2.5;$r=(function()use(&$v0,&$v1,&$w0,&$w1,&$w2){$f=$GLOBALS['f7'];return $f($v0,$v1);})();return $r;});
t(function(){$v0=0;$w0=[];$r=(function()use(&$v0,&$w0){$f=[new C1,'m'];return $f(...[&$v0],...['a'=>&$w0]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(...[[],null,true],...[]);})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f0'],1,false);return $r;});
t(function(){$r=(function(){$f=[new C1,'m'];return $f(...[false,'5'],...['a'=>7,'b'=>[]]);})();return $r;});
t(function(){$v0=0;$v1=0;$r=call_user_func($GLOBALS['f7'],$v0,$v1);return $r;});
t(function(){$w0=7;$w1=1;$w2=[1];$w3=1;$r=array_map($GLOBALS['f7'],[new ArrayObject([1])]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2,$w3];});
t(function(){$v0=1;$v1=false;$r=(function()use(&$v0,&$v1){$f=new C4;return $f(...[$v0,$v1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0=[1];$v1=[1];$v2=true;$r=(function()use(&$v0,&$v1,&$v2){$f=new C4;return $f(...[$v0,$v1,$v2],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$v0=[1];$v1=true;$r=(new C2(...[$v0,$v1]))->v;return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f7'],[]);return $r;});
t(function(){$w0=true;$r=call_user_func_array([new C3,'m'],['a'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f('5 apples',1);})();return $r;});
t(function(){$v0=[];$r=(function()use(&$v0){$f=[new C1,'m'];return $f($v0);})();return $r;});
t(function(){$r=array_map([new C1,'m'],[null]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f();})();return $r;});
t(function(){$r=(new C1)->m('5',new ArrayObject([1]),'1.5',a:true);return $r;});
t(function(){$v1=[];$r=(function()use(&$v1){$f='f5';return $f(new ArrayObject([1]),$v1);})();return $r;});
t(function(){$r=call_user_func_array(new C4,['5']);return $r;});
t(function(){$r=call_user_func_array(new C4,[]);return $r;});
t(function(){$r=(function(){$f=[new C3,'m'];return $f(...[],...[]);})();return $r;});
t(function(){$v0=2.5;$v1=2.5;$v2=true;$r=call_user_func_array($GLOBALS['f0'],[&$v0,&$v1,&$v2]);return $r;});
t(function(){$v0=[1];$r=(new C3)->m(...[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(new C2(a:null))->v;return $r;});
t(function(){$v0='1.5';$v1=[1];$w0=[1];$r=f5(...[$v0,$v1,'b'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(...[],...[]);})();return $r;});
