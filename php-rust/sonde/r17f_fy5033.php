<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

class C0{function __invoke(float $a,$b,&$c){$c='M';return [$a,$b,$c];}}
class C1{static function m(int $a,int $b,mixed $c){return [$a,$b,$c];}}
function f2(float|string &...$a){return [$a];}
function f3(float $a,bool $b,$c,int|string $d){return [$a,$b,$c,$d];}
$GLOBALS['f4']=function(int|float $a,$b,&$c,mixed $d){$c='M';return [$a,$b,$c,$d];};
function f5(int|string $a=4,$b='d',int|float $c=1,?int $d=null){return [$a,$b,$c,$d];}
class C6{static function m(string $a='s',?string &$b=null,float ...$c){$b='M';return [$a,$b,$c];}}
class C7{public $v;function __construct(int|string $a){$this->v=[$a];}}
t(function(){$v0='x';$v1=0;$v2=[];$r=f3(...[&$v0,&$v1,&$v2]);return $r;});
t(function(){$r=(function(){$f=new C0;return $f(0,false);})();return $r;});
t(function(){$r=(new C7(a:'1.5'))->v;return $r;});
t(function(){$r=call_user_func('f2',[1]);return $r;});
t(function(){$r=call_user_func('f3',2.5,false,'5');return $r;});
t(function(){$r=f2();return $r;});
t(function(){$r=f3(...)(1,'1.5',7,'1.5',true);return $r;});
t(function(){$v0=[];$v1=[];$w0='1.5';$w1='1.5';$r=call_user_func('f5',$v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$r=(new C7())->v;return $r;});
t(function(){$v0=1;$v1=1;$v2=[1];$v3=true;$w0=0;$w1=1;$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$w0,&$w1){$f=$GLOBALS['f4'];return $f(...[&$v0,&$v1,&$v2,&$v3],...['d'=>&$w0,'a'=>&$w1]);})();return $r;});
t(function(){$r=call_user_func_array(new C0,[1,new ArrayObject([1]),'5 apples','a'=>[],'b'=>'x']);return $r;});
t(function(){$r=call_user_func_array('f3',[false,'5 apples',1,'a'=>true]);return $r;});
t(function(){$r=(new ReflectionClass('C7'))->newInstanceArgs([])->v;return $r;});
t(function(){$v0='1.5';$w0=0;$w1=1;$r=(function()use(&$v0,&$w0,&$w1){$f='C6::m';return $f(...[$v0],...['b'=>$w0,'a'=>$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$v0=null;$v1='5';$w1=true;$r=call_user_func_array($GLOBALS['f4'],[$v0,$v1,new ArrayObject([1]),'b'=>new ArrayObject([1]),'d'=>$w1]);return $r;});
t(function(){$r=call_user_func($GLOBALS['f4'],'5',[1],2.5);return $r;});
t(function(){$r=f2();return $r;});
t(function(){$v0='1.5';$r=call_user_func_array('f5',[&$v0]);return $r;});
t(function(){$r=C1::m(null,a:'5',b:true,c:'x');return $r;});
t(function(){$r=(function(){$f='f3';return $f(...[[1],null,[],'c'=>[1],'d'=>0,'a'=>null,'b'=>new ArrayObject([1])]);})();return $r;});
t(function(){$r=C6::m(...['x']);return $r;});
t(function(){$v0=null;$v1=2.5;$w0='x';$r=(function()use(&$v0,&$v1,&$w0){$f='f5';return $f(...[&$v0,&$v1],...['c'=>&$w0]);})();return $r;});
t(function(){$r=(function(){$f='f3';return $f(7);})();return $r;});
t(function(){$r=call_user_func_array('C1::m',[]);return $r;});
t(function(){$r=f5(2.5,0,'5 apples',[1],c:1,d:[]);return $r;});
t(function(){$v0=7;$v1='1.5';$v2=false;$w0=true;$r=(function()use(&$v0,&$v1,&$v2,&$w0){$f='C1::m';return $f($v0,$v1,$v2);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0];});
t(function(){$r=C1::m(0);return $r;});
t(function(){$r=call_user_func_array('f5',[null,'b'=>[]]);return $r;});
t(function(){$r=f3(...)(false,new ArrayObject([1]));return $r;});
t(function(){$v0='x';$w1=1;$w2='5';$w3='x';$r=call_user_func_array($GLOBALS['f4'],[&$v0,'d'=>new ArrayObject([1]),'c'=>&$w1,'a'=>&$w2,'b'=>&$w3]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w1,$w2,$w3];});
t(function(){$r=f2(...)();return $r;});
t(function(){$r=call_user_func_array(new C0,['x']);return $r;});
t(function(){$r=C1::m(...[[1],new ArrayObject([1]),[]]);return $r;});
t(function(){$r=(function(){$f='f5';return $f(...[new ArrayObject([1]),[],'a'=>'5 apples','b'=>'5 apples','c'=>2.5,'d'=>'x']);})();return $r;});
t(function(){$v0=0;$v1=null;$r=f5(...[$v0,$v1]);return $r;});
t(function(){$r=C6::m(...[]);return $r;});
t(function(){$r=f3(...)(0,1,null);return $r;});
t(function(){$v0=[];$r=(new C7($v0))->v;return $r;});
t(function(){$v0=null;$w0=2.5;$w1='5 apples';$w3=[];$r=(function()use(&$v0,&$w0,&$w1,&$w3){$f=$GLOBALS['f4'];return $f($v0);})();return $r;});
t(function(){$r=call_user_func_array(new C0,['5 apples','b'=>'5 apples','c'=>'5 apples','a'=>1]);return $r;});
