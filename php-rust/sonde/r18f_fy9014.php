<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

class C0{function __invoke(?int $a,?string &$b,self|float $c,array $d){$b='M';return [$a,$b,$c,$d];}}
class C1{function __invoke(mixed &$a=null){$a='M';return [$a];}}
$GLOBALS['f2']=function(?string $a,$b='d',$c){return [$a,$b,$c];};
class C3{static function m(Traversable|array $a,Traversable|array $b,array ...$c){return [$a,$b,$c];}}
$GLOBALS['f4']=function(float|string &$a=1.5,string $b,?float $c,bool $d=false){$a='M';return [$a,$b,$c,$d];};
function f5($a='d',bool &$b,$c){yield [$a,$b,$c];}
function f6($a='d',int|string $b){return [$a,$b];}
class C7{public $v;function __construct(array $a=[9],Traversable|array $b,$c,int|float $d=1){$this->v=[$a,$b,$c,$d];}}
t(function(){$v0=7;$w0=[1];$r=call_user_func_array(new C0,[&$v0,'c'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$v0=false;$r=call_user_func_array(new C0,[&$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=[1];$v1=[1];$v2='1.5';$v3=7;$w0=1;$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$w0){$f='f6';return $f(...[$v0,$v1,$v2,$v3,'a'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$w0];});
t(function(){$v0=true;$v1=[];$r=(function()use(&$v0,&$v1){$f='C3::m';return $f($v0,$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0='5';$w0=1;$w1=[1];$r=call_user_func_array('f6',[$v0,'a'=>$w0,'a'=>$w1]);return $r;});
t(function(){$r=(function(){$f='f5';return $f('5',true);})();return $r;});
t(function(){$v0='x';$v1=2.5;$r=call_user_func($GLOBALS['f2'],$v0,$v1);return $r;});
t(function(){$w0=0;$r=call_user_func_array($GLOBALS['f4'],['a'=>$w0]);return $r;});
t(function(){$w0=2.5;$w1=[1];$w2=[1];$r=call_user_func_array(new C0,['d'=>&$w0,'c'=>&$w1,'a'=>&$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2];});
t(function(){$r=call_user_func_array($GLOBALS['f2'],[2.5]);return $r;});
t(function(){$r=(function(){$f='C3::m';return $f();})();return $r;});
t(function(){$v0=true;$w0=null;$r=array_map(new C1,[$v0]);return $r;});
t(function(){$w0='1.5';$w1=1;$r=(function()use(&$w0,&$w1){$f='f6';return $f(...[],...['b'=>$w0,'a'=>$w1]);})();return $r;});
t(function(){$v0=[];$v1=[1];$v2=true;$r=call_user_func_array($GLOBALS['f4'],[$v0,$v1,$v2]);return $r;});
t(function(){$r=(function(){$f='f6';return $f();})();return $r;});
t(function(){$r=(function(){$f=new C1;return $f(...['a'=>'1.5','z'=>[1]]);})();return $r;});
t(function(){$v0=7;$v1=false;$v2='5';$v3='5 apples';$r=(new C7(...[&$v0,&$v1,&$v2,&$v3]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3];});
t(function(){$r=call_user_func_array('C3::m',[]);return $r;});
t(function(){$r=(function(){$f=new C1;return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func(new C1);return $r;});
t(function(){$v0=7;$v1=null;$v2='5 apples';$w0=[];$r=f5(...[&$v0,&$v1,&$v2],...['c'=>&$w0]);return $r;});
t(function(){$v0=null;$v1=[];$w0=2.5;$r=C3::m(...[&$v0,&$v1],...['a'=>&$w0]);return $r;});
t(function(){$v0=[1];$w0='x';$r=f5($v0,b:$w0);return $r;});
t(function(){$r=call_user_func_array(new C0,['z'=>null,'c'=>0]);return $r;});
t(function(){$r=C3::m([],7);return $r;});
t(function(){$r=call_user_func_array(new C0,[0,1,false]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f2'],[]);return $r;});
t(function(){$w0=0;$r=call_user_func_array(new C1,['a'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=(new C7(...[[1]],...['c'=>new ArrayObject([1]),'z'=>[1],'b'=>false]))->v;return $r;});
t(function(){$v0='x';$v1=[1];$r=f6(...[$v0,$v1],...[]);return $r;});
t(function(){$v0=[];$v1=[];$w1=[1];$w2=2.5;$w3=7;$r=(function()use(&$v0,&$v1,&$w1,&$w2,&$w3){$f=$GLOBALS['f4'];return $f(...[&$v0,&$v1,'a'=>new ArrayObject([1]),'d'=>&$w1,'c'=>&$w2,'z'=>&$w3]);})();return $r;});
t(function(){$v0='5';$w0=1;$r=(new C7(...[$v0,'a'=>$w0]))->v;return $r;});
t(function(){$r=call_user_func_array(new C1,['a'=>[]]);return $r;});
t(function(){$v0=[];$v2=0;$r=call_user_func_array(new C1,[&$v0,new ArrayObject([1]),&$v2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v2];});
t(function(){$r=f6(...[],...[]);return $r;});
t(function(){$v0=[1];$v1=[];$v2=7;$v3=null;$v4='5 apples';$v5=1;$r=(new ReflectionClass('C7'))->newInstanceArgs([$v0,$v1,$v2,$v3,$v4,$v5])->v;return $r;});
t(function(){$r=call_user_func_array('f6',['b'=>1]);return $r;});
t(function(){$v0=[];$w0=false;$w1=1;$r=C3::m(...[$v0,'a'=>$w0,'b'=>$w1]);return $r;});
t(function(){$w0=true;$w1=null;$w2='1.5';$w3=0;$r=(function()use(&$w0,&$w1,&$w2,&$w3){$f=$GLOBALS['f4'];return $f(...[],...['a'=>$w0,'d'=>$w1,'c'=>$w2,'b'=>$w3]);})();return $r;});
t(function(){$v0='5 apples';$v1=0;$r=(function()use(&$v0,&$v1){$f=$GLOBALS['f4'];return $f(...[&$v0,&$v1],...[]);})();return $r;});
