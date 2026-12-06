<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

class C0{function m(string|float $a){return [$a];}}
class C1{function __invoke(Traversable|array $a=[],?float $b=null){return [$a,$b];}}
$GLOBALS['f2']=function(array ...$a){return [$a];};
class C3{function m($a){return [$a];}}
$GLOBALS['f4']=fn(string $a='s',&$b='d',float|string $c=1.5)=>[$a,$b,$c];
class C5{public $v;function __construct(int|float $a=1,float $b=2.5,float|string $c=1.5){$this->v=[$a,$b,$c];}}
$GLOBALS['f6']=function(int|float $a=1,string|float $b,mixed &$c){$c='M';return [$a,$b,$c];};
class C7{function m(float|string $a=1.5){return [$a];}}
t(function(){$v0='x';$v1=true;$r=call_user_func($GLOBALS['f4'],$v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(function(){$f=[new C3,'m'];return $f();})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(2.5);})();return $r;});
t(function(){$r=(function(){$f=[new C0,'m'];return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func_array([new C7,'m'],[]);return $r;});
t(function(){$v0=[];$r=call_user_func_array([new C3,'m'],[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func($GLOBALS['f2']);return $r;});
t(function(){$r=(new ReflectionClass('C5'))->newInstanceArgs([2.5,new ArrayObject([1])])->v;return $r;});
t(function(){$v0=false;$r=call_user_func($GLOBALS['f6'],$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func_array($GLOBALS['f2'],[]);return $r;});
t(function(){$w0=null;$r=(new C3)->m(...[],...['a'=>$w0]);return $r;});
t(function(){$w0='5 apples';$w1=1;$r=(new C5(a:$w0,c:$w1))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$r=(function(){$f=[new C3,'m'];return $f();})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(...[],...[]);})();return $r;});
t(function(){$v0=[];$v1='5 apples';$v2=1;$r=(new C5(...[&$v0,&$v1,&$v2],...[]))->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(...['b'=>true,'c'=>'5','a'=>2.5]);})();return $r;});
t(function(){$r=(function(){$f=[new C0,'m'];return $f(...[]);})();return $r;});
t(function(){$v0=[1];$r=(function()use(&$v0){$f=[new C0,'m'];return $f(...[&$v0]);})();return $r;});
t(function(){$r=call_user_func_array(new C1,['5 apples','z'=>7]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[],...['c'=>'1.5','b'=>[],'z'=>new ArrayObject([1]),'a'=>1]);})();return $r;});
t(function(){$w0=0;$r=call_user_func($GLOBALS['f4']);return $r;});
t(function(){$r=(new C5(...[0,0,1],...['b'=>null]))->v;return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f2'],[]);return $r;});
t(function(){$v0=0;$r=(function()use(&$v0){$f=[new C7,'m'];return $f(...[&$v0],...[]);})();return $r;});
t(function(){$v0=1;$v1=[1];$v2=false;$w0=true;$w1=false;$w2=null;$r=(function()use(&$v0,&$v1,&$v2,&$w0,&$w1,&$w2){$f=$GLOBALS['f6'];return $f(...[$v0,$v1,$v2],...['b'=>$w0,'c'=>$w1,'a'=>$w2]);})();return $r;});
t(function(){$r=(new C5(...[7,0,1],...[]))->v;return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f2'],[]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f6'],['x','z'=>null]);return $r;});
t(function(){$r=(function(){$f=new C1;return $f(...[]);})();return $r;});
t(function(){$r=call_user_func_array([new C7,'m'],[]);return $r;});
t(function(){$r=array_map($GLOBALS['f6'],[false]);return $r;});
t(function(){$r=array_map(new C1,[1]);return $r;});
t(function(){$r=call_user_func([new C0,'m']);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f6'],[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(...[]);})();return $r;});
t(function(){$r=array_map([new C0,'m'],[0]);return $r;});
t(function(){$v0=7;$r=array_map([new C3,'m'],[$v0]);return $r;});
t(function(){$v0=1;$r=call_user_func([new C7,'m'],$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(new C0)->m(...[]);return $r;});
t(function(){$r=array_map([new C3,'m'],['x']);return $r;});
