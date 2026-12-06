<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

class C0{static function m(float|string $a){return [$a];}}
function f1(?float $a,$b='d',&$c='d'){return [$a,$b,$c];}
class C2{function __invoke(string|float $a,self|float $b=2.5,...$c){return [$a,$b,$c];}}
class C3{function m(float|string $a,string|float $b,bool $c,...$d){yield [$a,$b,$c,$d];}}
class C4{function __invoke(string $a,self|float $b=2.5,array $c=[9]){return [$a,$b,$c];}}
function f5(float|string $a,?float &$b,int ...$c){return [$a,$b,$c];}
class C6{function m($a,int|float $b){return [$a,$b];}}
$GLOBALS['f7']=fn(?string $a=null,string $b,int $c,string $d='s')=>[$a,$b,$c,$d];
t(function(){$w0='x';$r=(function()use(&$w0){$f=[new C6,'m'];return $f();})();return $r;});
t(function(){$w0='1.5';$r=(function()use(&$w0){$f=$GLOBALS['f7'];return $f();})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=call_user_func($GLOBALS['f7'],'5',false,false);return $r;});
t(function(){$v0='5 apples';$w1='5';$w2=2.5;$r=(function()use(&$v0,&$w1,&$w2){$f=$GLOBALS['f7'];return $f(...[$v0],...['b'=>new ArrayObject([1]),'c'=>$w1,'d'=>$w2]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(7);})();return $r;});
t(function(){$r=(function(){$f=[new C6,'m'];return $f(...[]);})();return $r;});
t(function(){$v0='1.5';$v1=true;$r=(function()use(&$v0,&$v1){$f=new C2;return $f($v0,$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=call_user_func_array(new C2,['5',7,'b'=>2.5]);return $r;});
t(function(){$v0='5';$r=C0::m(...[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(...[],...['b'=>[1]]);})();return $r;});
t(function(){$w0='5 apples';$w1='5 apples';$w2=7;$r=f5(z:$w0,a:$w1,b:$w2);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2];});
t(function(){$r=C0::m(true,a:7);return $r;});
t(function(){$v0=true;$w0='1.5';$w1=null;$w2=7;$r=(function()use(&$v0,&$w0,&$w1,&$w2){$f=[new C3,'m'];return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2];});
t(function(){$v1=2.5;$w0='1.5';$w1=7;$r=call_user_func_array('f1',[new ArrayObject([1]),$v1,'a'=>$w0,'c'=>$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1,$w0,$w1];});
t(function(){$v0=0;$v1=[];$r=(function()use(&$v0,&$v1){$f=new C4;return $f($v0,$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(function(){$f='f1';return $f(...[[1],null,'x','z'=>true,'c'=>'5 apples']);})();return $r;});
t(function(){$r=(function(){$f='C0::m';return $f();})();return $r;});
t(function(){$r=(function(){$f='f5';return $f();})();return $r;});
t(function(){$v0=[];$v1=0;$w0=0;$w1='1.5';$w2='1.5';$r=f1(...[&$v0,&$v1,'b'=>&$w0,'c'=>&$w1,'a'=>&$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1,$w2];});
t(function(){$v0=[1];$v1=0;$r=call_user_func_array([new C6,'m'],[&$v0,&$v1,'b'=>new ArrayObject([1])]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(function(){$f='C0::m';return $f(...[]);})();return $r;});
t(function(){$r=(function(){$f=new C2;return $f(...[2.5,[1],'b'=>1]);})();return $r;});
t(function(){$r=call_user_func_array(new C4,['x']);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f7'],['5']);return $r;});
t(function(){$r=C0::m(...[],...['a'=>[]]);return $r;});
t(function(){$v0=[1];$v1='5 apples';$v2='1.5';$r=(function()use(&$v0,&$v1,&$v2){$f='f1';return $f(...[$v0,$v1,$v2],...[]);})();return $r;});
t(function(){$v0=null;$v1='x';$w0=true;$w1=1;$w2=null;$w3=true;$r=(function()use(&$v0,&$v1,&$w0,&$w1,&$w2,&$w3){$f=$GLOBALS['f7'];return $f(...[$v0,$v1,'d'=>$w0,'c'=>$w1,'b'=>$w2,'a'=>$w3]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1,$w2,$w3];});
t(function(){$r=call_user_func_array(new C2,[[1],0,'b'=>'x','a'=>0]);return $r;});
t(function(){$v0=[];$w0=true;$w1=0;$w2=[];$r=(function()use(&$v0,&$w0,&$w1,&$w2){$f=[new C3,'m'];return $f($v0,new ArrayObject([1]));})();return $r;});
t(function(){$v0=[1];$v1=0;$w0=null;$r=(function()use(&$v0,&$v1,&$w0){$f='f1';return $f(...[&$v0,&$v1,'b'=>&$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$v0=[1];$v1=2.5;$w0=null;$w1=true;$w2='x';$r=f1(...[$v0,$v1,new ArrayObject([1]),'b'=>$w0,'a'=>$w1,'c'=>$w2]);return $r;});
t(function(){$v0=0;$v1=true;$r=call_user_func(new C4,$v0,$v1);return $r;});
t(function(){$r=call_user_func($GLOBALS['f7'],new ArrayObject([1]),'1.5',[]);return $r;});
t(function(){$r=array_map($GLOBALS['f7'],[[]]);return $r;});
t(function(){$r=(function(){$f='f1';return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func_array([new C6,'m'],[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f('1.5','1.5','x');})();return $r;});
t(function(){$r=f1(...[],...[]);return $r;});
t(function(){$v0=2.5;$r=f1($v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0='x';$v1=[1];$r=f1($v0,$v1);return $r;});
