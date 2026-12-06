<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

class C0{function __invoke(Traversable|array &...$a){return [$a];}}
class C1{function m(?int &$a,array &$b,float $c,?string &$d=null){$a='M';$b='M';$d='M';return [$a,$b,$c,$d];}}
class C2{public $v;function __construct(float $a,?float &$b,string|float ...$c){$this->v=[$a,$b,$c];}}
class C3{public $v;function __construct(string &$a,float $b=2.5,float $c,bool ...$d){$this->v=[$a,$b,$c,$d];}}
function f4(string|float &$a='d',float &$b,$c,string|float &$d){yield [$a,$b,$c,$d];}
class C5{static function m(?float &$a=null,mixed $b,?string &...$c){return [$a,$b,$c];}}
class C6{function __invoke(string|float &$a,&$b='d',bool &...$c){return [$a,$b,$c];}}
class C7{static function m(self|float $a,string|float $b,float|string &$c,?string &$d){return [$a,$b,$c,$d];}}
t(function(){$w0='1.5';$w1='x';$r=(new ReflectionClass('C2'))->newInstanceArgs([])->v;return $r;});
t(function(){$v0=1;$v1=[];$v2=2.5;$r=f4(...)($v0,$v1,$v2);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=(function(){$f=[new C1,'m'];return $f(...[],...[]);})();return $r;});
t(function(){$v0='5 apples';$v1=7;$v2=null;$w0=false;$r=(new C1)->m(...[&$v0,&$v1,&$v2,new ArrayObject([1]),'b'=>&$w0]);return $r;});
t(function(){$v0=7;$w0='1.5';$r=call_user_func([new C1,'m'],$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$v0=2.5;$v1=[];$v2=7;$v3=[];$v4='x';$v5=1;$w0=false;$r=f4(...[$v0,$v1,$v2,$v3,$v4,$v5,'d'=>$w0]);return $r;});
t(function(){$r=C7::m(...[0],...['c'=>true,'d'=>1]);return $r;});
t(function(){$r=(function(){$f='C7::m';return $f(...[1,false,'a'=>new ArrayObject([1]),'b'=>1,'d'=>2.5]);})();return $r;});
t(function(){$r=call_user_func('C5::m');return $r;});
t(function(){$v1=2.5;$w0=1;$r=(new C2(...[new ArrayObject([1]),&$v1,'b'=>&$w0]))->v;return $r;});
t(function(){$r=(new ReflectionClass('C2'))->newInstanceArgs(['x',0])->v;return $r;});
t(function(){$r=call_user_func_array('C7::m',[new ArrayObject([1]),[1],'1.5',[],[1],7,'b'=>[1],'a'=>0]);return $r;});
t(function(){$w0=1;$w1=null;$w2='x';$r=(new C3(...[],...['c'=>$w0,'b'=>$w1,'a'=>$w2]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2];});
t(function(){$w0=true;$r=(function()use(&$w0){$f='C5::m';return $f(...['b'=>&$w0]);})();return $r;});
t(function(){$r=(function(){$f=new C6;return $f(...['x'],...[]);})();return $r;});
t(function(){$r=(new C2([1],true,a:'5 apples',b:'5'))->v;return $r;});
t(function(){$r=(function(){$f=new C6;return $f('5');})();return $r;});
t(function(){$r=(new C2())->v;return $r;});
t(function(){$v0='x';$r=call_user_func_array(new C6,[$v0]);return $r;});
t(function(){$w0=[];$w1=false;$r=(new C2(b:$w0,a:$w1))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$w0='1.5';$w1='5';$w2=1;$w3=1;$r=f4(...[],...['b'=>&$w0,'d'=>&$w1,'c'=>&$w2,'a'=>&$w3]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2,$w3];});
t(function(){$r=call_user_func_array('C5::m',[true]);return $r;});
t(function(){$r=(new C3(...[]))->v;return $r;});
t(function(){$r=(new ReflectionClass('C3'))->newInstanceArgs(['x','1.5',7])->v;return $r;});
t(function(){$v0='5 apples';$v1=true;$v2=true;$v3=null;$v4=false;$r=call_user_func('C7::m',$v0,$v1,$v2,$v3,$v4);return $r;});
t(function(){$r=(function(){$f=new C0;return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func(new C0);return $r;});
t(function(){$r=call_user_func_array('C7::m',[]);return $r;});
t(function(){$r=(function(){$f='C5::m';return $f();})();return $r;});
t(function(){$r=(function(){$f=new C0;return $f();})();return $r;});
t(function(){$v0='5';$w0='x';$r=array_map('C5::m',[$v0]);return $r;});
t(function(){$r=(function(){$f=new C0;return $f();})();return $r;});
t(function(){$w0=2.5;$w1='1.5';$r=C5::m(...[],...['a'=>$w0,'b'=>$w1]);return $r;});
t(function(){$v0=null;$r=(new C1)->m(...[$v0],...[]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0='5';$v1=[1];$w0=0;$w1=null;$w2=true;$w3=[];$r=(new C2($v0,$v1,b:$w0,z:$w1,a:$w2,a:$w3))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1,$w2,$w3];});
t(function(){$r=(new C2(...[false]))->v;return $r;});
t(function(){$r=call_user_func_array('f4',['1.5']);return $r;});
t(function(){$r=(function(){$f='f4';return $f(...['5',[]],...['a'=>7,'c'=>7]);})();return $r;});
t(function(){$r=(function(){$f='C5::m';return $f('5');})();return $r;});
t(function(){$v0='5';$v1=[1];$v2='x';$r=(new ReflectionClass('C3'))->newInstanceArgs([$v0,$v1,$v2])->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
