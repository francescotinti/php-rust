<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

class C0{#[\Deprecated("d0")] static function m(float|string $a,bool $b,$c='d',int|string $d){yield [$a,$b,$c,$d];}}
class C1{function __invoke(float $a,&$b,bool $c,int|float $d=1){$b='M';return [$a,$b,$c,$d];}}
class C2{function __invoke(float $a=2.5,?int $b=null,?float $c){return [$a,$b,$c];}}
$GLOBALS['f3']=function(array $a,float $b,int|float $c=1,int|string $d=4){return [$a,$b,$c,$d];};
class C4{public $v;function __construct(Traversable|array &$a=[]){$this->v=[$a];}}
class C5{static function m(Traversable|array &$a,float|string ...$b){yield [$a,$b];}}
$GLOBALS['f6']=function(?float $a,int $b,mixed ...$c){return [$a,$b,$c];};
$GLOBALS['f7']=fn(Traversable|array $a,$b,string|float $c,Traversable|array $d)=>[$a,$b,$c,$d];
t(function(){$r=call_user_func_array(new C1,[]);return $r;});
t(function(){$v0=0;$v1='x';$v2='x';$w0='5 apples';$r=(function()use(&$v0,&$v1,&$v2,&$w0){$f=$GLOBALS['f3'];return $f($v0,$v1,$v2);})();return $r;});
t(function(){$r=(function(){$f=new C1;return $f(...[]);})();return $r;});
t(function(){$r=array_map($GLOBALS['f6'],['1.5']);return $r;});
t(function(){$v0='1.5';$v1='5 apples';$v2=[];$r=(new C4(...[&$v0,&$v1,&$v2]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=(function(){$f=new C1;return $f(...['1.5',7,'x','5'],...[]);})();return $r;});
t(function(){$v0=2.5;$v1=false;$v2='5';$w0=false;$w1=[];$r=(function()use(&$v0,&$v1,&$v2,&$w0,&$w1){$f=$GLOBALS['f3'];return $f(...[&$v0,&$v1,&$v2],...['b'=>&$w0,'d'=>&$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1];});
t(function(){$v0='5 apples';$v1='5 apples';$v2=2.5;$r=(new ReflectionClass('C4'))->newInstanceArgs([$v0,$v1,$v2])->v;return $r;});
t(function(){$r=call_user_func_array(new C2,[null,7]);return $r;});
t(function(){$v0=true;$w0=null;$w1='5 apples';$w2=true;$r=call_user_func_array($GLOBALS['f3'],[$v0,'c'=>$w0,'d'=>$w1,'a'=>$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2];});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(7);})();return $r;});
t(function(){$v0=[1];$v1=7;$v2=1;$w0=1;$w1=false;$r=(function()use(&$v0,&$v1,&$v2,&$w0,&$w1){$f=new C2;return $f(...[&$v0,&$v1,&$v2,'b'=>&$w0,'a'=>&$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1];});
t(function(){$w0=false;$w1=[1];$w2=7;$w3=0;$r=(function()use(&$w0,&$w1,&$w2,&$w3){$f=$GLOBALS['f3'];return $f(...['b'=>$w0,'c'=>$w1,'a'=>$w2,'d'=>$w3]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2,$w3];});
t(function(){$r=C5::m();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f([],new ArrayObject([1]),true);})();return $r;});
t(function(){$w0='1.5';$w1='5 apples';$r=call_user_func(new C1);return $r;});
t(function(){$r=array_map('C0::m',[new ArrayObject([1])]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f('1.5',false,new ArrayObject([1]),true);})();return $r;});
t(function(){$r=(function(){$f=new C2;return $f(...[7,null],...['c'=>'1.5','a'=>null,'b'=>1]);})();return $r;});
t(function(){$v0='5 apples';$w0=false;$r=(new C4($v0,a:$w0))->v;return $r;});
t(function(){$v0=true;$r=(new C4(...[$v0],...[]))->v;return $r;});
t(function(){$v0=[1];$v1=false;$r=call_user_func_array($GLOBALS['f6'],[$v0,$v1]);return $r;});
t(function(){$r=(function(){$f=new C2;return $f(...[true,true]);})();return $r;});
t(function(){$v1=[];$r=call_user_func_array($GLOBALS['f6'],[new ArrayObject([1]),$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1];});
t(function(){$r=call_user_func_array($GLOBALS['f7'],['d'=>null,'b'=>true,'c'=>false,'a'=>null]);return $r;});
t(function(){$r=call_user_func_array(new C2,[[1]]);return $r;});
t(function(){$w0=[];$w1=[];$w2=1;$w3='5 apples';$r=call_user_func_array('C0::m',['b'=>$w0,'d'=>$w1,'c'=>$w2,'a'=>$w3]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2,$w3];});
t(function(){$v0=1;$v1=7;$v2=[1];$r=call_user_func_array($GLOBALS['f3'],[&$v0,&$v1,&$v2]);return $r;});
t(function(){$r=(function(){$f=new C2;return $f(...['5 apples'],...[]);})();return $r;});
t(function(){$r=call_user_func_array('C0::m',[new ArrayObject([1]),true,'x','b'=>null]);return $r;});
t(function(){$r=(new ReflectionClass('C4'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=C0::m(...[true,'1.5'],...[]);return $r;});
t(function(){$v0='x';$v1=true;$v2='5 apples';$v3=[1];$w0=[1];$w1=false;$w2=7;$w3=false;$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$w0,&$w1,&$w2,&$w3){$f='C0::m';return $f($v0,$v1,$v2,$v3);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$w0,$w1,$w2,$w3];});
t(function(){$w0='5';$r=call_user_func_array('C5::m',['a'=>&$w0]);return $r;});
t(function(){$r=(function(){$f=new C1;return $f(...[false,'d'=>0,'c'=>'1.5','a'=>new ArrayObject([1]),'b'=>'x']);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f7'],[1,null]);return $r;});
t(function(){$r=(function(){$f=new C1;return $f(...['x',false],...['b'=>'5 apples','c'=>2.5,'d'=>new ArrayObject([1]),'z'=>new ArrayObject([1]),'a'=>null]);})();return $r;});
t(function(){$r=(new C4(...['5'],...[]))->v;return $r;});
t(function(){$v0='1.5';$v1='5';$v2='x';$v3=[1];$v4=0;$w0=null;$r=C0::m(...[$v0,$v1,$v2,$v3,$v4,'c'=>$w0]);return $r;});
t(function(){$r=call_user_func(new C1);return $r;});
