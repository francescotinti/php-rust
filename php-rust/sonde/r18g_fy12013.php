<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

class C0{public $v;function __construct(Traversable|array $a=[],string &$b,string &...$c){$this->v=[$a,$b,$c];}}
class C1{static function m(bool $a=false,$b){return [$a,$b];}}
class C2{function __invoke(int|float $a=1,$b='d',$c){return [$a,$b,$c];}}
$GLOBALS['f3']=fn(...$a)=>[$a];
class C4{function m(int $a,mixed &...$b){return [$a,$b];}}
function f5(&$a='d',$b,bool &$c){$a='M';$c='M';return [$a,$b,$c];}
class C6{function m($a='d',string &$b,array $c,int|float &...$d){$b='M';return [$a,$b,$c,$d];}}
class C7{function m(?int $a=null,int &...$b){return [$a,$b];}}
t(function(){$r=call_user_func_array([new C6,'m'],['5',0,[],'a'=>'5 apples']);return $r;});
t(function(){$r=(new ReflectionClass('C0'))->newInstanceArgs(['1.5',7])->v;return $r;});
t(function(){$r=(function(){$f=[new C4,'m'];return $f();})();return $r;});
t(function(){$r=(function(){$f=[new C6,'m'];return $f(...[2.5,0,0]);})();return $r;});
t(function(){$r=call_user_func(new C2,[1]);return $r;});
t(function(){$r=(function(){$f=[new C4,'m'];return $f();})();return $r;});
t(function(){$w0='5';$r=(new C7)->m(a:$w0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$v0=2.5;$r=(new C0($v0))->v;return $r;});
t(function(){$v0=null;$r=(function()use(&$v0){$f=[new C4,'m'];return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f='f5';return $f(...['x',[],new ArrayObject([1])]);})();return $r;});
t(function(){$r=(function(){$f=[new C6,'m'];return $f(...[true],...[]);})();return $r;});
t(function(){$r=(function(){$f='f5';return $f(1);})();return $r;});
t(function(){$r=(new ReflectionClass('C0'))->newInstanceArgs([])->v;return $r;});
t(function(){$v0=true;$r=(new C4)->m(...[$v0],...[]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f=[new C6,'m'];return $f(...[[1],false]);})();return $r;});
t(function(){$r=call_user_func_array([new C6,'m'],[]);return $r;});
t(function(){$r=(new C7)->m(...[],...[]);return $r;});
t(function(){$r=call_user_func_array([new C6,'m'],[2.5,[],'a'=>0,'c'=>new ArrayObject([1]),'b'=>'1.5','z'=>[]]);return $r;});
t(function(){$r=call_user_func_array(new C2,[0,[1]]);return $r;});
t(function(){$r=call_user_func('C1::m');return $r;});
t(function(){$w0=[];$w1=[1];$r=(new C6)->m(...['c'=>&$w0,'b'=>&$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$v0='x';$w0=false;$w1='1.5';$r=array_map('f5',[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$r=(function(){$f='C1::m';return $f();})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f();})();return $r;});
t(function(){$v0='1.5';$r=call_user_func_array('C1::m',[$v0]);return $r;});
t(function(){$r=call_user_func($GLOBALS['f3']);return $r;});
t(function(){$w0='5 apples';$r=(new C0(...[new ArrayObject([1]),'b'=>$w0]))->v;return $r;});
t(function(){$r=(function(){$f='C1::m';return $f(...[true,2.5]);})();return $r;});
t(function(){$v0=1;$v1=[1];$r=(function()use(&$v0,&$v1){$f='C1::m';return $f(...[$v0,$v1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=array_map('C1::m',[1]);return $r;});
t(function(){$r=call_user_func_array([new C7,'m'],['a'=>false]);return $r;});
t(function(){$v0=0;$v1=0;$w0=0;$w1=true;$w2=false;$r=call_user_func(new C2,$v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1,$w2];});
t(function(){$r=(new C0(true,new ArrayObject([1])))->v;return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f3'],[]);return $r;});
t(function(){$v0='x';$v1=7;$w0=7;$r=(new C0(...[$v0,$v1,'b'=>$w0]))->v;return $r;});
t(function(){$r=(function(){$f=[new C7,'m'];return $f('5 apples');})();return $r;});
t(function(){$r=(new C0(...[new ArrayObject([1]),[1]],...[]))->v;return $r;});
t(function(){$r=call_user_func_array([new C4,'m'],[2.5,'a'=>[]]);return $r;});
t(function(){$r=(function(){$f='C1::m';return $f(...['1.5',2.5]);})();return $r;});
t(function(){$r=(function(){$f=new C2;return $f('x',[1],2.5,'x',2.5);})();return $r;});
