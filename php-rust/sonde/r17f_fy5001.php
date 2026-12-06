<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

class C0{#[\Deprecated("d0")] static function m(int &$a,float|string $b,float|string $c,int|float $d){$a='M';return [$a,$b,$c,$d];}}
class C1{function __invoke(Traversable|array $a=[],int|float &$b,array $c,?float $d=null){$b='M';return [$a,$b,$c,$d];}}
class C2{function __invoke(?string &$a,Traversable|array $b=[],string|float $c='d'){return [$a,$b,$c];}}
$GLOBALS['f3']=fn(array $a,?int $b,$c,...$d)=>[$a,$b,$c,$d];
class C4{static function m(bool $a,array $b,$c,$d){return [$a,$b,$c,$d];}}
class C5{function m(int|string $a=4,int|float $b,string|float $c){return [$a,$b,$c];}}
class C6{function m($a,$b='d',$c='d'){return [$a,$b,$c];}}
class C7{public $v;function __construct(string $a){$this->v=[$a];}}
t(function(){$r=call_user_func(new C1,0,1);return $r;});
t(function(){$v0=1;$r=call_user_func_array($GLOBALS['f3'],[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(new C7(...[],...['a'=>'5']))->v;return $r;});
t(function(){$r=(function(){$f=new C1;return $f(true,null,'5 apples');})();return $r;});
t(function(){$r=(new C7(...[],...[]))->v;return $r;});
t(function(){$v0=false;$v1='x';$v2=null;$r=(new C5)->m(...[&$v0,&$v1,&$v2],...[]);return $r;});
t(function(){$r=call_user_func_array(new C1,[false,'5 apples',0]);return $r;});
t(function(){$r=(new C6)->m();return $r;});
t(function(){$v0=false;$w0=true;$w1=0;$r=call_user_func_array('C0::m',[$v0,'b'=>$w0,'c'=>$w1]);return $r;});
t(function(){$r=call_user_func('C4::m','5 apples','5',0);return $r;});
t(function(){$r=(new ReflectionClass('C7'))->newInstanceArgs([2.5])->v;return $r;});
t(function(){$w0=0;$w1=null;$r=(function()use(&$w0,&$w1){$f=[new C5,'m'];return $f(...['b'=>$w0,'c'=>$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$r=C0::m(...[]);return $r;});
t(function(){$v0='x';$v1=null;$v2=1;$v3=0;$v4='x';$w0=[];$r=call_user_func_array($GLOBALS['f3'],[$v0,$v1,$v2,$v3,$v4,'c'=>$w0]);return $r;});
t(function(){$r=(function(){$f=new C1;return $f(...[[1],7,new ArrayObject([1]),'5 apples','b'=>'5 apples','d'=>new ArrayObject([1]),'a'=>7,'c'=>'x','z'=>[1]]);})();return $r;});
t(function(){$r=(function(){$f=new C2;return $f(...[0,[1],'x','b'=>1]);})();return $r;});
t(function(){$v0=[1];$v1='5 apples';$v2=null;$v3='x';$w0=2.5;$w1=1;$w2='1.5';$w3=true;$r=call_user_func('C0::m',$v0,$v1,$v2,$v3);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$w0,$w1,$w2,$w3];});
t(function(){$r=(new C6)->m(...[7,'5 apples',true],...['c'=>null,'b'=>0]);return $r;});
t(function(){$r=(function(){$f='C4::m';return $f([],null,0);})();return $r;});
t(function(){$r=(function(){$f=new C1;return $f(...[new ArrayObject([1]),'5 apples',1,'a'=>'x','d'=>2.5]);})();return $r;});
t(function(){$r=(function(){$f='C4::m';return $f(...[1,0,7,2.5],...[]);})();return $r;});
t(function(){$v0='x';$v1=1;$v2=7;$w1='5';$w2=false;$w3='x';$r=call_user_func_array('C0::m',[$v0,$v1,$v2,'d'=>new ArrayObject([1]),'a'=>$w1,'c'=>$w2,'b'=>$w3]);return $r;});
t(function(){$v0='5';$v1=true;$v2=2.5;$v3='1.5';$v4='x';$v5=1;$w1=null;$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$v4,&$v5,&$w1){$f='C0::m';return $f(...[&$v0,&$v1,&$v2,&$v3,&$v4,&$v5,'a'=>new ArrayObject([1]),'c'=>&$w1]);})();return $r;});
t(function(){$r=(new C5)->m(...[2.5,false,[1],'x'],...[]);return $r;});
t(function(){$r=(new C7(...[],...[]))->v;return $r;});
t(function(){$r=(function(){$f=new C1;return $f(...[2.5,0,'d'=>new ArrayObject([1]),'c'=>'1.5']);})();return $r;});
t(function(){$r=(new ReflectionClass('C7'))->newInstanceArgs([7])->v;return $r;});
t(function(){$v0='1.5';$v1='1.5';$w0='1.5';$w1=true;$w2=false;$w3='5 apples';$r=call_user_func_array(new C2,[&$v0,&$v1,'z'=>&$w0,'a'=>&$w1,'b'=>&$w2,'c'=>&$w3]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1,$w2,$w3];});
t(function(){$r=(function(){$f=[new C6,'m'];return $f(false,1,'5 apples');})();return $r;});
t(function(){$w0='5';$r=(new C7(...[],...['a'=>$w0]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=call_user_func_array(new C1,[new ArrayObject([1]),'5 apples']);return $r;});
t(function(){$w0='5';$w1=7;$w2=7;$w3=true;$r=(function()use(&$w0,&$w1,&$w2,&$w3){$f='C0::m';return $f();})();return $r;});
t(function(){$r=(function(){$f='C4::m';return $f(false);})();return $r;});
t(function(){$r=(function(){$f=new C2;return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func_array(new C1,[1,0,'d'=>'5 apples','a'=>'x','b'=>7]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f3'],['x',1]);return $r;});
t(function(){$r=(function(){$f=[new C6,'m'];return $f(true,0,true,0,true);})();return $r;});
t(function(){$v1='1.5';$v2=null;$r=(function()use(&$v1,&$v2){$f=new C1;return $f(...[new ArrayObject([1]),&$v1,&$v2],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1,$v2];});
t(function(){$w0='x';$w1='x';$w2=2.5;$r=(function()use(&$w0,&$w1,&$w2){$f=new C2;return $f();})();return $r;});
t(function(){$v0=[1];$r=C0::m(...[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
