<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

function f0(float|string $a,$b){return [$a,$b];}
function f1(&$a,float $b=2.5){return [$a,$b];}
class C2{function m(string $a='s',?string $b,string $c,float $d=2.5){yield [$a,$b,$c,$d];}}
class C3{static function m(self|float $a){return [$a];}}
function f4(Traversable|array $a){yield [$a];}
$GLOBALS['f5']=fn(?string $a)=>[$a];
function f6($a='d',?float $b=null,?float &$c=null,int $d){return [$a,$b,$c,$d];}
class C7{public $v;function __construct(?string $a,string &$b='s',?int &$c){$this->v=[$a,$b,$c];}}
t(function(){$v1=[1];$w0=1;$r=call_user_func('f4',new ArrayObject([1]),$v1);return $r;});
t(function(){$r=(function(){$f='f6';return $f(...[],...['b'=>'1.5','a'=>1,'c'=>'5','d'=>new ArrayObject([1])]);})();return $r;});
t(function(){$r=(new C2)->m(...[],...[]);return $r;});
t(function(){$r=(new C7(false,a:new ArrayObject([1])))->v;return $r;});
t(function(){$r=(function(){$f='f4';return $f(...[],...['a'=>null]);})();return $r;});
t(function(){$r=call_user_func_array('f6',[1,true,'d'=>2.5,'b'=>'5','c'=>1,'a'=>'1.5']);return $r;});
t(function(){$v0=[];$w0=[];$r=call_user_func_array('f1',[$v0,'b'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$v0=true;$v3=7;$w0='1.5';$w1=1;$w2=7;$w3='5';$r=call_user_func_array([new C2,'m'],[&$v0,new ArrayObject([1]),new ArrayObject([1]),&$v3,'b'=>&$w0,'a'=>&$w1,'c'=>&$w2,'z'=>&$w3]);return $r;});
t(function(){$v0='x';$r=array_map('f4',[$v0]);return $r;});
t(function(){$v0=false;$v2='5 apples';$w0=2.5;$r=(function()use(&$v0,&$v2,&$w0){$f=[new C2,'m'];return $f($v0,new ArrayObject([1]),$v2);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(...[[1]]);})();return $r;});
t(function(){$r=C3::m(...[2.5,null,'1.5'],...['a'=>'1.5']);return $r;});
t(function(){$v0=null;$v1=null;$r=(function()use(&$v0,&$v1){$f='f6';return $f(...[&$v0,&$v1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(...[]);})();return $r;});
t(function(){$r=(function(){$f='f4';return $f(...[],...[]);})();return $r;});
t(function(){$v0=null;$r=(function()use(&$v0){$f='C3::m';return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=f6(...['x',[1],'1.5'],...[]);return $r;});
t(function(){$v0=7;$w0='5';$r=call_user_func_array($GLOBALS['f5'],[$v0,'a'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=(function(){$f=[new C2,'m'];return $f('5 apples',[],0,'x',null);})();return $r;});
t(function(){$v0='x';$w0=false;$r=call_user_func_array('f4',[$v0,'a'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=call_user_func_array('f4',[false,[1]]);return $r;});
t(function(){$v0=true;$v1=false;$v2=[];$v3=false;$r=call_user_func_array('f6',[$v0,$v1,$v2,$v3]);return $r;});
t(function(){$r=(function(){$f=[new C2,'m'];return $f(...['x',true,0],...[]);})();return $r;});
t(function(){$v0=[];$v1=1;$w0=0;$w1=false;$r=(new C7($v0,$v1,c:$w0,b:$w1))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$r=(new C7(...[false,'1.5',1,'x'],...['a'=>[],'b'=>[],'c'=>false]))->v;return $r;});
t(function(){$r=(function(){$f='f4';return $f(...[],...[]);})();return $r;});
t(function(){$v0=true;$r=(function()use(&$v0){$f='f6';return $f(...[$v0]);})();return $r;});
t(function(){$r=(function(){$f='f1';return $f(...['5 apples',0,'a'=>[],'b'=>0]);})();return $r;});
t(function(){$r=call_user_func('f1',2.5,'x');return $r;});
t(function(){$v0='5';$r=call_user_func_array('C3::m',[&$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=null;$r=f0(...[&$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=7;$v1=0;$v2=null;$v3=0;$r=f6(...[&$v0,&$v1,&$v2,&$v3],...[]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3];});
t(function(){$r=call_user_func_array('f1',[]);return $r;});
t(function(){$r=f1(...[[1],'a'=>0,'b'=>new ArrayObject([1])]);return $r;});
t(function(){$r=(new ReflectionClass('C7'))->newInstanceArgs([true])->v;return $r;});
t(function(){$w0=true;$w1='5';$r=call_user_func('f1');return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$r=(function(){$f='f4';return $f(...[2.5,[1]]);})();return $r;});
t(function(){$v0=[1];$v1=2.5;$v2='5 apples';$w0=true;$w1=1;$w2=true;$w3=7;$r=(function()use(&$v0,&$v1,&$v2,&$w0,&$w1,&$w2,&$w3){$f=[new C2,'m'];return $f($v0,$v1,$v2);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1,$w2,$w3];});
t(function(){$r=(function(){$f=[new C2,'m'];return $f(...['5',7,'1.5']);})();return $r;});
t(function(){$r=call_user_func_array('C3::m',['a'=>1]);return $r;});
