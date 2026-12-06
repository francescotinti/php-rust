<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

class C0{public $v;function __construct(...$a){$this->v=[$a];}}
class C1{function __invoke(self|float &$a=2.5,?float ...$b){return [$a,$b];}}
$GLOBALS['f2']=fn(int|float $a,string|float $b,int ...$c)=>[$a,$b,$c];
class C3{function __invoke(string $a,string|float &$b='d',Traversable|array ...$c){return [$a,$b,$c];}}
class C4{public $v;function __construct(?float &$a,bool $b,int|float $c,&...$d){$this->v=[$a,$b,$c,$d];}}
class C5{static function m(Traversable|array &$a,mixed ...$b){$a='M';return [$a,$b];}}
function f6($a,...$b){return [$a,$b];}
class C7{function __invoke(mixed $a=null,string $b='s'){return [$a,$b];}}
t(function(){$r=(function(){$f=new C3;return $f(...[[1]],...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(...[true,'x',1],...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f();})();return $r;});
t(function(){$r=call_user_func_array(new C1,['a'=>'5 apples']);return $r;});
t(function(){$v0=null;$v1=1;$r=call_user_func_array(new C7,[$v0,$v1]);return $r;});
t(function(){$r=(new ReflectionClass('C4'))->newInstanceArgs(['5'])->v;return $r;});
t(function(){$r=(new C0(...[],...[]))->v;return $r;});
t(function(){$r=f6(...[],...[]);return $r;});
t(function(){$r=call_user_func_array(new C7,[true,null,'a'=>'1.5','b'=>'5']);return $r;});
t(function(){$r=call_user_func_array(new C1,[]);return $r;});
t(function(){$w0=0;$r=(function()use(&$w0){$f=new C1;return $f(...['a'=>$w0]);})();return $r;});
t(function(){$v0=1;$w0=[1];$r=call_user_func_array(new C7,[&$v0,'z'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=call_user_func_array($GLOBALS['f2'],[]);return $r;});
t(function(){$r=(new C0(...[]))->v;return $r;});
t(function(){$r=call_user_func_array('f6',[1,'x',[],'a'=>1]);return $r;});
t(function(){$v0=null;$v1=false;$r=call_user_func_array(new C7,[&$v0,&$v1]);return $r;});
t(function(){$r=(function(){$f=new C1;return $f(2.5);})();return $r;});
t(function(){$w0=true;$r=call_user_func_array('C5::m',['a'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=call_user_func(new C3,null,false);return $r;});
t(function(){$r=C5::m(...['1.5']);return $r;});
t(function(){$r=(new C0())->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(...['x'],...[]);})();return $r;});
t(function(){$r=(function(){$f=new C3;return $f(new ArrayObject([1]));})();return $r;});
t(function(){$v0=1;$v1=2.5;$r=call_user_func_array(new C7,[$v0,$v1]);return $r;});
t(function(){$r=call_user_func('f6',[]);return $r;});
t(function(){$r=call_user_func_array(new C3,[true,7,'b'=>'5 apples','z'=>1,'a'=>'5']);return $r;});
t(function(){$w0=0;$w1=false;$r=(function()use(&$w0,&$w1){$f=new C3;return $f();})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$r=(function(){$f='f6';return $f(...[],...['a'=>new ArrayObject([1])]);})();return $r;});
t(function(){$v0=false;$v1=true;$r=(function()use(&$v0,&$v1){$f=new C7;return $f(...[&$v0,&$v1],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0='5 apples';$v1='1.5';$r=(function()use(&$v0,&$v1){$f='C5::m';return $f(...[$v0,$v1],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0=[];$v1=7;$v2='5';$r=(new C4(...[&$v0,&$v1,&$v2],...[]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=(function(){$f='f6';return $f(...[]);})();return $r;});
t(function(){$r=call_user_func(new C1);return $r;});
t(function(){$r=call_user_func_array('f6',[[],1,1]);return $r;});
t(function(){$r=(new C4(...[]))->v;return $r;});
t(function(){$r=array_map(new C1,[2.5]);return $r;});
t(function(){$v1=1;$v2=[1];$w0=null;$w1=false;$r=(function()use(&$v1,&$v2,&$w0,&$w1){$f=$GLOBALS['f2'];return $f(...[new ArrayObject([1]),&$v1,&$v2,'a'=>&$w0,'b'=>&$w1]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(...['x','a'=>'5','z'=>[1],'a'=>true,'b'=>'5']);})();return $r;});
t(function(){$r=call_user_func_array(new C7,[]);return $r;});
t(function(){$r=(new C0(...[],...[]))->v;return $r;});
