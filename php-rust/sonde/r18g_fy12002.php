<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

class C0{static function m(?string $a,Traversable|array ...$b){return [$a,$b];}}
class C1{public $v;function __construct(string $a){$this->v=[$a];}}
class C2{public $v;function __construct(?float $a,string|float $b='d',bool $c,array &$d){$this->v=[$a,$b,$c,$d];}}
function f3(float ...$a){yield [$a];}
$GLOBALS['f4']=function(int $a,string ...$b){return [$a,$b];};
function f5(&...$a){return [$a];}
class C6{public $v;function __construct(Traversable|array $a=[],?float &$b){$this->v=[$a,$b];}}
class C7{function __invoke($a,bool &$b,$c,int|string &...$d){$b='M';return [$a,$b,$c,$d];}}
t(function(){$w0='5';$w1=1;$r=(new C6(...[],...['b'=>$w0,'a'=>$w1]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$v0='1.5';$r=call_user_func_array($GLOBALS['f4'],[&$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(new C1())->v;return $r;});
t(function(){$w0=true;$r=(new C1(a:$w0))->v;return $r;});
t(function(){$v1=2.5;$v2=1;$r=(function()use(&$v1,&$v2){$f='C0::m';return $f(new ArrayObject([1]),$v1,$v2);})();return $r;});
t(function(){$v0=1;$v1=true;$v2=7;$w0=[1];$w2=[1];$r=(new C2(...[$v0,$v1,$v2,'c'=>$w0,'z'=>new ArrayObject([1]),'a'=>$w2,'d'=>new ArrayObject([1])]))->v;return $r;});
t(function(){$v1='x';$v2='x';$r=(function()use(&$v1,&$v2){$f=new C7;return $f(...[new ArrayObject([1]),$v1,$v2]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1,$v2];});
t(function(){$r=f3(...)();return $r;});
t(function(){$r=(new C2(...[new ArrayObject([1]),'5 apples',new ArrayObject([1])],...[]))->v;return $r;});
t(function(){$v0=false;$v1=false;$r=(new ReflectionClass('C1'))->newInstanceArgs([&$v0,&$v1])->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=call_user_func_array(new C7,['b'=>false,'a'=>1]);return $r;});
t(function(){$v0=2.5;$r=(function()use(&$v0){$f=$GLOBALS['f4'];return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=null;$v1=0;$v2=1;$w1=1;$w2=2.5;$r=call_user_func_array(new C7,[$v0,$v1,$v2,'b'=>new ArrayObject([1]),'a'=>$w1,'c'=>$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w1,$w2];});
t(function(){$v0=false;$v1=null;$r=(function()use(&$v0,&$v1){$f=$GLOBALS['f4'];return $f(...[$v0,$v1],...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f();})();return $r;});
t(function(){$r=array_map('C0::m',[new ArrayObject([1])]);return $r;});
t(function(){$r=(new C2([],[1],7,[],d:'5',b:null,a:null))->v;return $r;});
t(function(){$r=f3(...[]);return $r;});
t(function(){$r=(function(){$f='f5';return $f(...[]);})();return $r;});
t(function(){$r=(new ReflectionClass('C1'))->newInstanceArgs([[1]])->v;return $r;});
t(function(){$r=array_map($GLOBALS['f4'],[[1]]);return $r;});
t(function(){$r=(new C1('1.5',7,null,a:'1.5'))->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[]);})();return $r;});
t(function(){$v0=true;$r=(new C6(...[&$v0],...[]))->v;return $r;});
t(function(){$r=(new C6(...[],...[]))->v;return $r;});
t(function(){$w0='5';$w1=true;$r=(new C2(...['c'=>$w0,'d'=>$w1]))->v;return $r;});
t(function(){$r=(new ReflectionClass('C6'))->newInstanceArgs(['5 apples'])->v;return $r;});
t(function(){$v0='x';$v1=[1];$w0=null;$r=(new ReflectionClass('C2'))->newInstanceArgs([$v0,$v1])->v;return $r;});
t(function(){$r=f3(...[],...[]);return $r;});
t(function(){$v0=false;$v1=0;$v2=[1];$r=(new ReflectionClass('C6'))->newInstanceArgs([$v0,$v1,$v2])->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=call_user_func_array(new C7,[7]);return $r;});
t(function(){$r=(new C6([],'x',a:'5 apples'))->v;return $r;});
t(function(){$v0=[1];$v1=7;$v2=1;$r=call_user_func_array($GLOBALS['f4'],[&$v0,&$v1,&$v2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=call_user_func_array($GLOBALS['f4'],['x',1]);return $r;});
t(function(){$r=f5();return $r;});
t(function(){$r=(new ReflectionClass('C2'))->newInstanceArgs([true,null,1,1,7])->v;return $r;});
t(function(){$r=(new C2(new ArrayObject([1]),new ArrayObject([1]),'5',d:false))->v;return $r;});
t(function(){$v0=[1];$v1=[1];$v2='5';$v3=2.5;$v4=2.5;$w0='1.5';$w1=1;$w2=1;$w3=null;$r=(new C2($v0,$v1,$v2,$v3,$v4,a:$w0,c:$w1,a:$w2,b:$w3,d:new ArrayObject([1])))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$v4,$w0,$w1,$w2,$w3];});
t(function(){$r=(new C6(...['x','a'=>new ArrayObject([1])]))->v;return $r;});
t(function(){$v0=true;$r=call_user_func_array('C0::m',[$v0]);return $r;});
