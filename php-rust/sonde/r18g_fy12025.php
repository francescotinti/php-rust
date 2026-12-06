<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

class C0{#[\Deprecated("d0")] function m(float|string $a=1.5,?string &$b,float &$c=2.5,?float &...$d){return [$a,$b,$c,$d];}}
class C1{function __invoke(Traversable|array $a=[]){return [$a];}}
$GLOBALS['f2']=fn(string &$a='s',int|float &$b=1,int|float $c=1,int &...$d)=>[$a,$b,$c,$d];
function f3(&$a,$b,Traversable|array $c,int $d=3){return [$a,$b,$c,$d];}
function f4(int|string $a=4,&$b,Traversable|array &$c,int|string ...$d){return [$a,$b,$c,$d];}
class C5{static function m(float &$a=2.5,self|float $b,int|float $c,float|string $d){return [$a,$b,$c,$d];}}
function f6(string|float &$a,$b,bool ...$c){return [$a,$b,$c];}
function f7(?int &$a,$b){return [$a,$b];}
t(function(){$r=call_user_func_array(new C1,[1,'a'=>false]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f2'],[[1],'c'=>0,'b'=>false,'a'=>new ArrayObject([1])]);return $r;});
t(function(){$v0=0;$v1=[];$w0='x';$w1=false;$w2=2.5;$r=(new C0)->m(...[&$v0,&$v1,'z'=>&$w0,'c'=>&$w1,'a'=>&$w2]);return $r;});
t(function(){$v0=[1];$r=call_user_func('f3',$v0);return $r;});
t(function(){$v0='5 apples';$w0='1.5';$r=(function()use(&$v0,&$w0){$f=new C1;return $f(...[$v0,'a'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=call_user_func_array(new C1,[]);return $r;});
t(function(){$v0=2.5;$v1=2.5;$v2=2.5;$v3=7;$w0=true;$w1=[1];$w2='5 apples';$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$w0,&$w1,&$w2){$f='f3';return $f(...[&$v0,&$v1,&$v2,&$v3],...['d'=>&$w0,'c'=>&$w1,'a'=>&$w2]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$w0,$w1,$w2];});
t(function(){$w0=1;$r=f7(b:$w0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=(function(){$f=new C1;return $f(...[],...['a'=>[]]);})();return $r;});
t(function(){$v0=false;$v1=7;$r=(function()use(&$v0,&$v1){$f='f6';return $f($v0,$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=call_user_func_array('f6',[]);return $r;});
t(function(){$w0=0;$r=(function()use(&$w0){$f='f4';return $f(...[],...['a'=>&$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=C5::m(...[],...['c'=>'1.5','d'=>0,'a'=>[],'a'=>'1.5']);return $r;});
t(function(){$r=call_user_func_array([new C0,'m'],[null,[1],1,[],true,'c'=>null]);return $r;});
t(function(){$v0=[1];$v1='5 apples';$w0=[1];$w1='x';$r=(function()use(&$v0,&$v1,&$w0,&$w1){$f=$GLOBALS['f2'];return $f(...[$v0,$v1,'c'=>$w0,'a'=>$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$v0=2.5;$v1=[];$v2=7;$v3=2.5;$v4=false;$w0=7;$w1='1.5';$w3=false;$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$v4,&$w0,&$w1,&$w3){$f=$GLOBALS['f2'];return $f(...[&$v0,&$v1,&$v2,&$v3,&$v4],...['a'=>&$w0,'a'=>&$w1,'b'=>new ArrayObject([1]),'c'=>&$w3]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$v4,$w0,$w1,$w3];});
t(function(){$v1=null;$v2=false;$v3='5 apples';$r=call_user_func('C5::m',new ArrayObject([1]),$v1,$v2,$v3);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1,$v2,$v3];});
t(function(){$r=f7('x');return $r;});
t(function(){$r=(function(){$f='f6';return $f([1],'x');})();return $r;});
t(function(){$v0='1.5';$w0='5';$w1=2.5;$r=array_map(new C1,[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$r=call_user_func($GLOBALS['f2']);return $r;});
t(function(){$r=(function(){$f=new C1;return $f(...[2.5,[1],7],...['a'=>new ArrayObject([1])]);})();return $r;});
t(function(){$r=f3(...)();return $r;});
t(function(){$r=call_user_func('f7',true,0,new ArrayObject([1]));return $r;});
t(function(){$r=f7(...[false],...['a'=>1,'b'=>7]);return $r;});
t(function(){$v0=false;$w0=[];$r=(function()use(&$v0,&$w0){$f='f7';return $f(...[$v0],...['b'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$w0=0;$r=f7(z:$w0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$v0=false;$r=(function()use(&$v0){$f=new C1;return $f($v0);})();return $r;});
t(function(){$r=array_map('f7',['5 apples']);return $r;});
t(function(){$w0=false;$w1=1;$r=call_user_func_array([new C0,'m'],[new ArrayObject([1]),'a'=>$w0,'b'=>$w1]);return $r;});
t(function(){$r=f3(...['5 apples',[1]],...['c'=>[1],'d'=>[],'b'=>[1],'a'=>1]);return $r;});
t(function(){$v0='1.5';$w0=[];$w1='1.5';$r=array_map([new C0,'m'],[$v0]);return $r;});
t(function(){$r=call_user_func('C5::m');return $r;});
t(function(){$r=f4(...[false,false,'5','1.5','c'=>'5']);return $r;});
t(function(){$r=f6(...[],...[]);return $r;});
t(function(){$r=f6(...[true,'5'],...[]);return $r;});
t(function(){$r=f3(...)();return $r;});
t(function(){$v0=0;$v1=0;$v2=7;$r=call_user_func_array('C5::m',[&$v0,&$v1,&$v2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$w0='5';$w1=2.5;$r=f6(...)();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$v0='5';$r=call_user_func_array('C5::m',[$v0]);return $r;});
