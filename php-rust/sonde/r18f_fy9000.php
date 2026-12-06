<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

class C0{function __invoke($a,string $b,$c='d'){return [$a,$b,$c];}}
class C1{function __invoke(string|float $a,string $b,&$c){return [$a,$b,$c];}}
class C2{function m(int|string $a=4,int|float &$b,mixed $c){return [$a,$b,$c];}}
class C3{function __invoke(?float $a){return [$a];}}
$GLOBALS['f4']=fn(int|string $a=4,bool $b,?int &$c=null,float|string ...$d)=>[$a,$b,$c,$d];
$GLOBALS['f5']=fn(string $a,int|string $b)=>[$a,$b];
function f6($a,int $b=3,float|string $c,bool ...$d){yield [$a,$b,$c,$d];}
class C7{function __invoke($a,$b,?int $c=null,$d){return [$a,$b,$c,$d];}}
t(function(){$v0=7;$v1=null;$w0=[];$r=call_user_func_array(new C0,[$v0,$v1,new ArrayObject([1]),'c'=>$w0]);return $r;});
t(function(){$v0=[1];$v1=null;$v2=true;$v3='5 apples';$r=(function()use(&$v0,&$v1,&$v2,&$v3){$f=new C7;return $f(...[&$v0,&$v1,&$v2,&$v3],...[]);})();return $r;});
t(function(){$w0='x';$w1='5';$w2=[];$w3='1.5';$r=(function()use(&$w0,&$w1,&$w2,&$w3){$f=new C7;return $f(...['b'=>&$w0,'a'=>&$w1,'d'=>&$w2,'c'=>&$w3]);})();return $r;});
t(function(){$r=(function(){$f='f6';return $f(...[true,'5',[]],...['b'=>2.5]);})();return $r;});
t(function(){$r=(function(){$f='f6';return $f(1,false);})();return $r;});
t(function(){$w0=0;$w1=7;$r=(function()use(&$w0,&$w1){$f=new C1;return $f();})();return $r;});
t(function(){$v0=false;$v1='5';$r=(function()use(&$v0,&$v1){$f=new C0;return $f(...[$v0,$v1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=call_user_func_array(new C3,[]);return $r;});
t(function(){$r=call_user_func_array(new C1,[[],null,'5']);return $r;});
t(function(){$r=call_user_func_array(new C7,[true,0,2.5,'1.5','b'=>[]]);return $r;});
t(function(){$v0='5';$v1='1.5';$r=call_user_func($GLOBALS['f4'],$v0,$v1);return $r;});
t(function(){$v0=[];$v1=false;$v2='x';$v3='x';$r=(function()use(&$v0,&$v1,&$v2,&$v3){$f=new C1;return $f(...[$v0,$v1,$v2,$v3],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3];});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(false);})();return $r;});
t(function(){$r=call_user_func(new C3);return $r;});
t(function(){$r=(function(){$f=new C0;return $f(...[[1]],...[]);})();return $r;});
t(function(){$r=(function(){$f=new C0;return $f(...[1,true],...[]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f4'],['1.5',7,'c'=>null,'b'=>'5','a'=>true]);return $r;});
t(function(){$r=call_user_func_array(new C0,[1,[],[]]);return $r;});
t(function(){$v0='x';$v1=1;$r=(function()use(&$v0,&$v1){$f=$GLOBALS['f4'];return $f(...[&$v0,&$v1],...[]);})();return $r;});
t(function(){$r=(new C2)->m(...[1,'b'=>[],'c'=>false]);return $r;});
t(function(){$r=call_user_func_array(new C1,['5',null,[]]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(...[[1]],...[]);})();return $r;});
t(function(){$r=call_user_func_array(new C1,['5',[],false,'a'=>2.5,'b'=>2.5]);return $r;});
t(function(){$v0=0;$r=(function()use(&$v0){$f=new C7;return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=f6();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(...[2.5,1,'b'=>7,'a'=>new ArrayObject([1])]);})();return $r;});
t(function(){$r=(function(){$f=new C1;return $f(...[true,'5'],...[]);})();return $r;});
t(function(){$v0=true;$v1='5';$w2=1;$w3=null;$r=(function()use(&$v0,&$v1,&$w2,&$w3){$f=new C1;return $f(...[$v0,$v1,'b'=>new ArrayObject([1]),'c'=>new ArrayObject([1]),'a'=>$w2,'a'=>$w3]);})();return $r;});
t(function(){$r=call_user_func_array(new C0,[new ArrayObject([1]),'5']);return $r;});
t(function(){$w0=7;$w1=2.5;$w2='5';$r=call_user_func_array(new C0,['b'=>&$w0,'a'=>&$w1,'c'=>&$w2]);return $r;});
t(function(){$v0=false;$v1='1.5';$r=(function()use(&$v0,&$v1){$f=$GLOBALS['f5'];return $f($v0,$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0=[];$r=(function()use(&$v0){$f=new C3;return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v1='1.5';$v2=2.5;$w0='5';$r=(function()use(&$v1,&$v2,&$w0){$f=$GLOBALS['f4'];return $f(...[new ArrayObject([1]),$v1,$v2],...['b'=>$w0]);})();return $r;});
t(function(){$r=call_user_func_array(new C3,['a'=>'5']);return $r;});
t(function(){$v0=true;$v1=[];$r=call_user_func_array(new C1,[&$v0,&$v1]);return $r;});
t(function(){$r=(new C2)->m(null,null,new ArrayObject([1]),0,c:'x',a:'x',b:true);return $r;});
t(function(){$r=call_user_func_array(new C7,[]);return $r;});
t(function(){$v0='1.5';$r=(function()use(&$v0){$f=new C1;return $f(...[$v0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f();})();return $r;});
t(function(){$r=f6(...['5 apples',1,'c'=>'5 apples','b'=>[1]]);return $r;});
