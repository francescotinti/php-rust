<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

class C0{static function m(mixed $a=null,int|string $b,float|string $c){return [$a,$b,$c];}}
#[\Deprecated("d1")] function f1(string $a,?int $b=null,mixed $c=null){return [$a,$b,$c];}
class C2{function __invoke($a){return [$a];}}
function f3(int|string $a=4,?float $b,float $c){return [$a,$b,$c];}
$GLOBALS['f4']=fn(float $a,int|float ...$b)=>[$a,$b];
function f5(mixed $a=null,Traversable|array $b,?float $c,string $d='s'){return [$a,$b,$c,$d];}
class C6{function __invoke(int $a=3,self|float $b=2.5,?int $c=null){return [$a,$b,$c];}}
function f7($a='d',int|float $b,$c){return [$a,$b,$c];}
t(function(){$r=f1(...[]);return $r;});
t(function(){$r=(function(){$f='f7';return $f('5 apples',7,'1.5');})();return $r;});
t(function(){$v0=true;$w0='5';$w1='5 apples';$r=(function()use(&$v0,&$w0,&$w1){$f='f5';return $f(...[&$v0,'d'=>&$w0,'c'=>&$w1]);})();return $r;});
t(function(){$r=call_user_func_array('f1',[7,new ArrayObject([1]),0,'5',true]);return $r;});
t(function(){$r=call_user_func_array(new C6,[7,2.5,0]);return $r;});
t(function(){$r=(function(){$f='f7';return $f();})();return $r;});
t(function(){$v0=null;$w0='5 apples';$r=call_user_func('f7',$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=f1(...[[1],0,1]);return $r;});
t(function(){$r=call_user_func('f3',7);return $r;});
t(function(){$r=call_user_func('f5','1.5',true,7,0);return $r;});
t(function(){$v0=[];$v1=false;$r=f1(...[&$v0,&$v1],...[]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(function(){$f='f7';return $f(...['5 apples',1,new ArrayObject([1])]);})();return $r;});
t(function(){$v0=true;$v1='5 apples';$v2='1.5';$w0=[];$w1=true;$r=call_user_func(new C6,$v0,$v1,$v2);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f4'],[false]);return $r;});
t(function(){$r=f5(...[false,2.5,'5 apples',[1],1,'5'],...['d'=>'5']);return $r;});
t(function(){$v0=7;$v1='5 apples';$v4='5';$w0=0;$w1='x';$w2='x';$r=(function()use(&$v0,&$v1,&$v4,&$w0,&$w1,&$w2){$f='f7';return $f($v0,$v1,new ArrayObject([1]),new ArrayObject([1]),$v4);})();return $r;});
t(function(){$r=(function(){$f='C0::m';return $f(...['5 apples','x',new ArrayObject([1])],...['a'=>false]);})();return $r;});
t(function(){$v0=2.5;$r=(function()use(&$v0){$f='f3';return $f(...[$v0,'c'=>new ArrayObject([1])]);})();return $r;});
t(function(){$v0='1.5';$v1=2.5;$v2=1;$v3=0;$v4=1;$w0=[1];$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$v4,&$w0){$f='f1';return $f($v0,$v1,$v2,$v3,$v4);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$v4,$w0];});
t(function(){$v0='5';$v1=true;$r=call_user_func('C0::m',$v0,$v1);return $r;});
t(function(){$r=f1(7,'x');return $r;});
t(function(){$r=(function(){$f='f3';return $f(false);})();return $r;});
t(function(){$v0=[];$v1='x';$r=call_user_func_array('f3',[&$v0,&$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=f5(...)(new ArrayObject([1]),null);return $r;});
t(function(){$r=(function(){$f='f3';return $f('1.5');})();return $r;});
t(function(){$r=call_user_func_array('f7',[]);return $r;});
t(function(){$w0=[1];$w1=null;$w2=[];$r=C0::m(a:$w0,b:$w1,c:$w2);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f4'],[2.5,'a'=>0,'a'=>[1],'z'=>0]);return $r;});
t(function(){$v0=false;$v1=0;$r=(function()use(&$v0,&$v1){$f='f5';return $f($v0,$v1);})();return $r;});
t(function(){$v0='x';$r=call_user_func_array('f1',[$v0]);return $r;});
t(function(){$r=f7(...[2.5,'5','x']);return $r;});
t(function(){$w0=[1];$w1='5';$w2=false;$r=(function()use(&$w0,&$w1,&$w2){$f='C0::m';return $f(...[],...['a'=>$w0,'c'=>$w1,'b'=>$w2]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2];});
t(function(){$v0=0;$v1=true;$v2='x';$v3=true;$v4=2.5;$w0='5 apples';$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$v4,&$w0){$f=new C6;return $f($v0,$v1,$v2,$v3,$v4);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$v4,$w0];});
t(function(){$v0=null;$r=call_user_func_array('f5',[&$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=C0::m(...['x']);return $r;});
t(function(){$w1=true;$w2=null;$r=f5(...[],...['d'=>new ArrayObject([1]),'a'=>$w1,'c'=>$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w1,$w2];});
t(function(){$r=call_user_func_array($GLOBALS['f4'],['a'=>'5 apples']);return $r;});
t(function(){$v0=7;$w0=[1];$w1=1;$r=f7($v0,a:$w0,c:$w1);return $r;});
t(function(){$r=(function(){$f='f1';return $f(2.5);})();return $r;});
