<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

function f0(?int &$a=null,int|float &$b,?int $c){$a='M';$b='M';return [$a,$b,$c];}
function f1(array $a,float|string $b=1.5,?string $c=null,string $d){return [$a,$b,$c,$d];}
class C2{public $v;function __construct(bool ...$a){$this->v=[$a];}}
class C3{public $v;function __construct(array $a,int|string &$b,Traversable|array &$c){$this->v=[$a,$b,$c];}}
$GLOBALS['f4']=fn(...$a)=>[$a];
class C5{function m(float $a,Traversable|array $b,?string $c){return [$a,$b,$c];}}
class C6{function __invoke(&$a,int|float ...$b){return [$a,$b];}}
class C7{function m(float|string $a,int|float $b,Traversable|array $c=[]){return [$a,$b,$c];}}
t(function(){$r=(new ReflectionClass('C3'))->newInstanceArgs([2.5])->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f();})();return $r;});
t(function(){$w0='5 apples';$r=(new C2(...[],...['z'=>$w0]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$v0='5 apples';$v1='5 apples';$v2=7;$r=(new C3($v0,$v1,$v2))->v;return $r;});
t(function(){$r=(new C7)->m(...[]);return $r;});
t(function(){$v0='5 apples';$v1=true;$v2=1;$r=f1(...)($v0,$v1,$v2);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=(function(){$f=new C6;return $f(...[]);})();return $r;});
t(function(){$r=(new ReflectionClass('C2'))->newInstanceArgs([])->v;return $r;});
t(function(){$w0=[1];$r=(function()use(&$w0){$f=new C6;return $f();})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=(function(){$f=new C6;return $f(new ArrayObject([1]));})();return $r;});
t(function(){$r=(function(){$f='f1';return $f();})();return $r;});
t(function(){$r=(function(){$f=[new C5,'m'];return $f(...[],...['b'=>7,'a'=>0]);})();return $r;});
t(function(){$v0=0;$r=(new ReflectionClass('C3'))->newInstanceArgs([$v0])->v;return $r;});
t(function(){$r=f1(...)('5 apples');return $r;});
t(function(){$r=call_user_func_array([new C5,'m'],[[],'b'=>'5','a'=>[1]]);return $r;});
t(function(){$r=(new C3(...[7,'x'],...['a'=>'1.5','b'=>[]]))->v;return $r;});
t(function(){$r=(new ReflectionClass('C2'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=(function(){$f=[new C5,'m'];return $f(...[false,true,'1.5'],...['a'=>0]);})();return $r;});
t(function(){$w0=2.5;$w1=null;$w2=2.5;$r=(function()use(&$w0,&$w1,&$w2){$f=[new C5,'m'];return $f(...['c'=>$w0,'z'=>$w1,'a'=>$w2]);})();return $r;});
t(function(){$r=(new C2(...[],...[]))->v;return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f4'],[]);return $r;});
t(function(){$r=array_map(new C6,[null]);return $r;});
t(function(){$r=(new ReflectionClass('C2'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=call_user_func_array([new C5,'m'],['5']);return $r;});
t(function(){$r=(new C2(...[],...[]))->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[],...[]);})();return $r;});
t(function(){$w0=1;$w1='5';$r=call_user_func([new C7,'m']);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$v0=2.5;$v1=1;$r=(new C5)->m(...[&$v0,&$v1]);return $r;});
t(function(){$v1=1;$w0=2.5;$w1=7;$w2='5 apples';$r=call_user_func_array([new C5,'m'],[new ArrayObject([1]),$v1,'b'=>$w0,'z'=>$w1,'a'=>$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1,$w0,$w1,$w2];});
t(function(){$r=call_user_func_array($GLOBALS['f4'],[]);return $r;});
t(function(){$v0='5 apples';$v1=7;$v2=7;$w0='x';$w1=[1];$w2='5';$r=(function()use(&$v0,&$v1,&$v2,&$w0,&$w1,&$w2){$f=[new C5,'m'];return $f(...[$v0,$v1,$v2],...['b'=>$w0,'c'=>$w1,'a'=>$w2]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1,$w2];});
t(function(){$r=(new ReflectionClass('C3'))->newInstanceArgs([true,false,'1.5'])->v;return $r;});
t(function(){$r=f0(...['5 apples','x'],...['c'=>'x']);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[]);})();return $r;});
t(function(){$r=call_user_func_array(new C6,[]);return $r;});
t(function(){$r=call_user_func($GLOBALS['f4']);return $r;});
t(function(){$r=(new ReflectionClass('C2'))->newInstanceArgs([])->v;return $r;});
t(function(){$v0='x';$w0='1.5';$r=(new C7)->m($v0,a:$w0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$v0='1.5';$v1=true;$v2=2.5;$w0=true;$w1='5';$r=call_user_func('f1',$v0,$v1,$v2);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1];});
t(function(){$r=call_user_func_array('f1',['1.5',true,0,true,null,new ArrayObject([1])]);return $r;});
