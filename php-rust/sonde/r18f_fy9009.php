<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

class C0{static function m(float $a,mixed $b){yield [$a,$b];}}
class C1{function __invoke(float|string $a,bool $b,?string &$c=null){$c='M';return [$a,$b,$c];}}
$GLOBALS['f2']=fn(Traversable|array $a,string $b,string $c,string $d)=>[$a,$b,$c,$d];
function f3(string|float ...$a){return [$a];}
function f4($a,int $b=3,float $c){return [$a,$b,$c];}
class C5{static function m(int|float $a,float $b,string $c='s'){yield [$a,$b,$c];}}
class C6{public $v;function __construct(int|float $a,$b='d',bool $c){$this->v=[$a,$b,$c];}}
function f7(int &$a,mixed &$b,$c,float|string ...$d){$a='M';$b='M';return [$a,$b,$c,$d];}
t(function(){$v0='1.5';$r=(new C6($v0))->v;return $r;});
t(function(){$r=f3(...)();return $r;});
t(function(){$r=(new C6('5',true))->v;return $r;});
t(function(){$r=(function(){$f='C5::m';return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f=new C1;return $f(...[true,'5','a'=>'1.5','c'=>[]]);})();return $r;});
t(function(){$r=call_user_func_array('f3',[]);return $r;});
t(function(){$r=call_user_func_array('f4',[false,7,true]);return $r;});
t(function(){$r=array_map('C0::m',[7]);return $r;});
t(function(){$r=(function(){$f='C0::m';return $f();})();return $r;});
t(function(){$v1='5';$v2=false;$r=call_user_func_array('f7',[new ArrayObject([1]),$v1,$v2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1,$v2];});
t(function(){$v0=0;$v1=2.5;$v2='5';$w0=1;$r=(new C6($v0,$v1,$v2,b:$w0))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0];});
t(function(){$r=call_user_func_array(new C1,[0,true,false]);return $r;});
t(function(){$r=(new C6(...[[1],[],'5 apples'],...['b'=>'5','a'=>new ArrayObject([1]),'c'=>new ArrayObject([1])]))->v;return $r;});
t(function(){$r=call_user_func('C0::m',null);return $r;});
t(function(){$v0=null;$w0=7;$r=C0::m(...[$v0],...['a'=>$w0]);return $r;});
t(function(){$v0='5';$w0=[];$w1=true;$w2=0;$r=call_user_func_array(new C1,[$v0,'b'=>$w0,'a'=>$w1,'c'=>$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2];});
t(function(){$r=(function(){$f='C5::m';return $f(...['5','x','1.5'],...[]);})();return $r;});
t(function(){$v0=false;$v1=[1];$v3=[1];$r=call_user_func_array('f4',[$v0,$v1,new ArrayObject([1]),$v3]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v3];});
t(function(){$r=f7(...['5','c'=>'x','a'=>'5']);return $r;});
t(function(){$r=(function(){$f='f3';return $f();})();return $r;});
t(function(){$v0=[1];$w0=[];$r=call_user_func_array(new C1,[&$v0,'c'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=f3(...[],...[]);return $r;});
t(function(){$v0=[];$v1='5';$v2=[1];$v3=1;$v4=1;$w0='1.5';$w1='5 apples';$w2=1;$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$v4,&$w0,&$w1,&$w2){$f='C5::m';return $f(...[$v0,$v1,$v2,$v3,$v4],...['a'=>$w0,'b'=>$w1,'c'=>$w2]);})();return $r;});
t(function(){$r=(new C6(...['1.5','x',2.5]))->v;return $r;});
t(function(){$r=C5::m(...[true,false,[]],...[]);return $r;});
t(function(){$r=C0::m(a:'5',b:0);return $r;});
t(function(){$v0='5 apples';$v1=true;$v2=[];$w0=2.5;$r=f7(...)($v0,$v1,$v2);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0];});
t(function(){$r=f3(...[]);return $r;});
t(function(){$v1=1;$v2=2.5;$w0='x';$r=(function()use(&$v1,&$v2,&$w0){$f='f4';return $f(...[new ArrayObject([1]),&$v1,&$v2],...['z'=>&$w0]);})();return $r;});
t(function(){$v1=false;$v2=[];$w0='5 apples';$r=(function()use(&$v1,&$v2,&$w0){$f='C5::m';return $f(new ArrayObject([1]),$v1,$v2);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1,$v2,$w0];});
t(function(){$v0='1.5';$v1=false;$r=C0::m($v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$w0=1;$r=(function()use(&$w0){$f='f7';return $f(...['c'=>&$w0]);})();return $r;});
t(function(){$r=C0::m(...[[1]],...['b'=>2.5]);return $r;});
t(function(){$v0=7;$v1=false;$v2=7;$r=call_user_func($GLOBALS['f2'],$v0,$v1,$v2,new ArrayObject([1]));return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=call_user_func_array($GLOBALS['f2'],['5',false,'c'=>'x']);return $r;});
t(function(){$v0=1;$r=(function()use(&$v0){$f=new C1;return $f(...[$v0],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=true;$r=call_user_func_array('C0::m',[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$w0=2.5;$w1='5';$r=(function()use(&$w0,&$w1){$f=$GLOBALS['f2'];return $f(...[],...['b'=>$w0,'d'=>$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(...[new ArrayObject([1]),new ArrayObject([1]),'b'=>'5 apples']);})();return $r;});
t(function(){$v0=[1];$w0=null;$r=call_user_func('f7',$v0);return $r;});
