<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

class C0{public $v;function __construct(?int $a=null,string|float $b='d',string $c,float $d=2.5){$this->v=[$a,$b,$c,$d];}}
function f1(Traversable|array $a=[],int|string $b=4){return [$a,$b];}
function f2(array $a,$b='d'){return [$a,$b];}
function f3($a,float|string &...$b){yield [$a,$b];}
$GLOBALS['f4']=fn(bool $a,string $b='s',string $c)=>[$a,$b,$c];
$GLOBALS['f5']=fn(string $a,int|string $b,array $c=[9])=>[$a,$b,$c];
$GLOBALS['f6']=function(string $a,?string $b=null,Traversable|array $c){return [$a,$b,$c];};
class C7{function __invoke($a,int|float $b=1,int|string $c,?string $d){return [$a,$b,$c,$d];}}
t(function(){$w0='1.5';$r=(function()use(&$w0){$f=new C7;return $f(...[],...['d'=>&$w0,'c'=>new ArrayObject([1])]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$v0=0;$v1='1.5';$r=f1($v0,$v1);return $r;});
t(function(){$r=f1(...)('x',false);return $r;});
t(function(){$v0=null;$w0=null;$r=(function()use(&$v0,&$w0){$f=$GLOBALS['f5'];return $f(...[$v0,new ArrayObject([1])],...['c'=>$w0,'b'=>new ArrayObject([1]),'a'=>new ArrayObject([1])]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=call_user_func_array(new C7,[new ArrayObject([1]),true,'d'=>0]);return $r;});
t(function(){$v0=0;$r=(function()use(&$v0){$f=new C7;return $f(...[$v0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func_array('f2',[[1],'b'=>true,'a'=>false]);return $r;});
t(function(){$v0=0;$r=call_user_func_array('f2',[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func('f3',true);return $r;});
t(function(){$r=call_user_func_array('f3',[]);return $r;});
t(function(){$r=f3(...)('1.5');return $r;});
t(function(){$r=call_user_func_array('f3',['a'=>new ArrayObject([1])]);return $r;});
t(function(){$w0=[];$r=(function()use(&$w0){$f=$GLOBALS['f6'];return $f(...[],...['c'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(...[true,null,'x','c'=>new ArrayObject([1]),'b'=>[1],'a'=>[1]]);})();return $r;});
t(function(){$r=(function(){$f='f2';return $f(0,[1]);})();return $r;});
t(function(){$r=call_user_func('f1');return $r;});
t(function(){$r=call_user_func('f1','5 apples');return $r;});
t(function(){$r=call_user_func($GLOBALS['f5'],1,true,7);return $r;});
t(function(){$r=f3(...[],...[]);return $r;});
t(function(){$v0=2.5;$w0=2.5;$r=call_user_func_array($GLOBALS['f5'],[$v0,'b'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=call_user_func($GLOBALS['f6']);return $r;});
t(function(){$w0='5 apples';$r=(function()use(&$w0){$f='f3';return $f(...[],...['a'=>$w0]);})();return $r;});
t(function(){$v0=7;$v1=[1];$r=(function()use(&$v0,&$v1){$f=new C7;return $f(...[$v0,$v1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[],...['c'=>2.5]);})();return $r;});
t(function(){$v0=[1];$v3=0;$r=call_user_func_array($GLOBALS['f4'],[$v0,new ArrayObject([1]),new ArrayObject([1]),$v3]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v3];});
t(function(){$v0=[1];$v1='5';$v2=true;$v3=[1];$v4=false;$v5=1;$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$v4,&$v5){$f=new C7;return $f(...[&$v0,&$v1,&$v2,&$v3,&$v4,&$v5]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f5'],[0,'x','a'=>7,'c'=>'5']);return $r;});
t(function(){$v0='5';$v1=7;$w0='5';$w1=2.5;$w2=[];$r=call_user_func_array($GLOBALS['f5'],[$v0,$v1,'c'=>$w0,'a'=>$w1,'b'=>$w2]);return $r;});
t(function(){$r=(new ReflectionClass('C0'))->newInstanceArgs([[],true,[1]])->v;return $r;});
t(function(){$r=call_user_func_array(new C7,[1,'c'=>1,'b'=>0,'d'=>[1],'a'=>[1]]);return $r;});
t(function(){$v0=[1];$v1=0;$v2='1.5';$v3=1;$w0='5';$w1='x';$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$w0,&$w1){$f=new C7;return $f($v0,$v1,$v2,$v3);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$w0,$w1];});
t(function(){$v0='1.5';$r=call_user_func_array($GLOBALS['f6'],[&$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(new ReflectionClass('C0'))->newInstanceArgs([])->v;return $r;});
t(function(){$v0=1;$v1=[1];$v2='5';$v3=2.5;$w0=[1];$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$w0){$f=new C7;return $f(...[&$v0,&$v1,&$v2,&$v3],...['a'=>&$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$w0];});
t(function(){$r=call_user_func_array($GLOBALS['f5'],[2.5,0,null]);return $r;});
t(function(){$v0=2.5;$v1='x';$r=f2(...[&$v0,&$v1]);return $r;});
t(function(){$r=(new C0('5 apples',1,[1],0,a:[1],d:new ArrayObject([1]),b:'x'))->v;return $r;});
t(function(){$v0=true;$v2=1;$w0='x';$w1=[];$w2='5';$r=(function()use(&$v0,&$v2,&$w0,&$w1,&$w2){$f=$GLOBALS['f5'];return $f(...[&$v0,new ArrayObject([1]),&$v2],...['a'=>&$w0,'c'=>&$w1,'b'=>&$w2]);})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f6'],null,'5 apples',2.5);return $r;});
t(function(){$w0='5 apples';$w1=7;$w2=[];$r=call_user_func($GLOBALS['f6'],new ArrayObject([1]));return $r;});
