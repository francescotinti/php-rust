<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

class C0{function __invoke(?int &$a=null,$b='d',string|float $c,bool $d=false){return [$a,$b,$c,$d];}}
function f1(array $a){return [$a];}
class C2{function m(mixed $a,array &$b=[9],?string &$c){return [$a,$b,$c];}}
class C3{public $v;function __construct(float|string &$a,bool $b,int $c=3){$this->v=[$a,$b,$c];}}
$GLOBALS['f4']=fn(Traversable|array $a=[],int|string $b,array $c,?float $d)=>[$a,$b,$c,$d];
class C5{function __invoke(?float $a=null,$b){return [$a,$b];}}
class C6{public $v;function __construct(Traversable|array &$a=[],array $b,float $c,$d){$this->v=[$a,$b,$c,$d];}}
class C7{function m(Traversable|array $a,int|string $b){return [$a,$b];}}
t(function(){$r=call_user_func_array(new C0,[[],'1.5','d'=>new ArrayObject([1]),'b'=>null,'c'=>new ArrayObject([1]),'a'=>null]);return $r;});
t(function(){$v0='5 apples';$v1='x';$r=(new C3($v0,$v1))->v;return $r;});
t(function(){$r=call_user_func_array('f1',[]);return $r;});
t(function(){$v0='5 apples';$v1='5 apples';$v2=[1];$w0='1.5';$w1=[1];$r=call_user_func_array(new C0,[$v0,$v1,$v2,'b'=>$w0,'a'=>$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1];});
t(function(){$r=(new C3(b:'x'))->v;return $r;});
t(function(){$v0='x';$v1='5 apples';$r=(function()use(&$v0,&$v1){$f=[new C7,'m'];return $f(...[$v0,$v1]);})();return $r;});
t(function(){$r=call_user_func_array([new C2,'m'],[false,[],true]);return $r;});
t(function(){$r=f1(...[],...[]);return $r;});
t(function(){$v0=false;$w0='x';$w1=7;$r=call_user_func_array($GLOBALS['f4'],[$v0,new ArrayObject([1]),'b'=>$w0,'d'=>$w1]);return $r;});
t(function(){$v0=[1];$v1=true;$r=(new C7)->m(...[$v0,$v1]);return $r;});
t(function(){$v0='5';$v1='5 apples';$v2=[];$v3=true;$r=(function()use(&$v0,&$v1,&$v2,&$v3){$f=new C5;return $f(...[$v0,$v1,$v2,$v3]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3];});
t(function(){$r=(function(){$f=[new C2,'m'];return $f(...[true,'5','b'=>'5']);})();return $r;});
t(function(){$r=f1();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(new ArrayObject([1]),[1],new ArrayObject([1]),[],1,'x');})();return $r;});
t(function(){$v0=false;$v1=0;$r=call_user_func(new C5,$v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0=[1];$v1='5';$v2=false;$v3=null;$w0=[];$w1=[1];$r=call_user_func(new C0,$v0,$v1,$v2,$v3);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$w0,$w1];});
t(function(){$r=(new C3(...['b'=>[],'a'=>2.5,'c'=>7]))->v;return $r;});
t(function(){$r=(function(){$f=new C5;return $f(...[]);})();return $r;});
t(function(){$r=(new C3(...['b'=>'5','a'=>'x']))->v;return $r;});
t(function(){$r=(function(){$f=new C0;return $f(...['1.5',false,false,null,'d'=>1,'b'=>1,'c'=>[]]);})();return $r;});
t(function(){$r=array_map([new C2,'m'],[2.5]);return $r;});
t(function(){$v0=2.5;$r=(new C3($v0))->v;return $r;});
t(function(){$v0=[1];$r=(function()use(&$v0){$f=new C5;return $f(...[$v0],...[]);})();return $r;});
t(function(){$r=call_user_func_array('f1',[]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f4'],[0,false,7]);return $r;});
t(function(){$r=call_user_func([new C2,'m'],new ArrayObject([1]));return $r;});
t(function(){$r=(function(){$f='f1';return $f(...[null],...[]);})();return $r;});
t(function(){$r=f1(...['a'=>7]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[],...['a'=>[],'c'=>true,'b'=>'5 apples']);})();return $r;});
t(function(){$r=(new C6())->v;return $r;});
t(function(){$v0=7;$v1='5 apples';$v2=false;$w0=2.5;$r=(function()use(&$v0,&$v1,&$v2,&$w0){$f=new C0;return $f(...[$v0,$v1,$v2,'d'=>$w0]);})();return $r;});
t(function(){$r=(function(){$f=new C0;return $f();})();return $r;});
t(function(){$r=(function(){$f=[new C2,'m'];return $f(1,1,'1.5');})();return $r;});
t(function(){$r=(function(){$f=new C5;return $f(...[false,7],...[]);})();return $r;});
t(function(){$r=f1(...)();return $r;});
t(function(){$v0=null;$v1='1.5';$w0=null;$r=(function()use(&$v0,&$v1,&$w0){$f=[new C7,'m'];return $f(...[$v0,$v1,'b'=>$w0]);})();return $r;});
t(function(){$v0=null;$v1='1.5';$v2=7;$v3=false;$r=(function()use(&$v0,&$v1,&$v2,&$v3){$f=new C0;return $f(...[$v0,$v1,$v2,$v3]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3];});
t(function(){$w0='5 apples';$w1=true;$w2='5 apples';$w3=1;$w4=0;$r=call_user_func(new C0);return $r;});
t(function(){$r=(new ReflectionClass('C3'))->newInstanceArgs(['1.5',false,'5 apples'])->v;return $r;});
t(function(){$v0=7;$v1=0;$r=call_user_func_array(new C0,[&$v0,&$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
