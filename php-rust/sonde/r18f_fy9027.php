<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

class C0{function __invoke($a='d',$b,float $c,array $d){return [$a,$b,$c,$d];}}
class C1{public $v;function __construct(float|string ...$a){$this->v=[$a];}}
function f2(float|string $a){return [$a];}
$GLOBALS['f3']=function($a,string|float $b,?float $c,&$d='d'){$d='M';return [$a,$b,$c,$d];};
function f4(...$a){return [$a];}
class C5{function m(string|float $a){return [$a];}}
function f6(array $a=[9]){return [$a];}
$GLOBALS['f7']=function(bool $a){return [$a];};
t(function(){$v0='1.5';$v1=true;$v2='5';$v3='5';$r=call_user_func_array(new C0,[$v0,$v1,$v2,$v3]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3];});
t(function(){$w0='1.5';$r=(function()use(&$w0){$f=$GLOBALS['f3'];return $f();})();return $r;});
t(function(){$r=(function(){$f=new C0;return $f('5',[]);})();return $r;});
t(function(){$r=call_user_func_array([new C5,'m'],[null,'a'=>true]);return $r;});
t(function(){$r=f2(...[2.5],...[]);return $r;});
t(function(){$r=(new C1(...[],...[]))->v;return $r;});
t(function(){$r=call_user_func('f4');return $r;});
t(function(){$v0=1;$w0=0;$r=(function()use(&$v0,&$w0){$f=$GLOBALS['f7'];return $f(...[&$v0],...['a'=>&$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$v0=null;$v1=1;$r=call_user_func_array($GLOBALS['f7'],[$v0,$v1]);return $r;});
t(function(){$r=(new C5)->m();return $r;});
t(function(){$v0=true;$r=(function()use(&$v0){$f=$GLOBALS['f3'];return $f(...[$v0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=null;$r=(function()use(&$v0){$f='f2';return $f(...[&$v0],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=f6(...['1.5'],...[]);return $r;});
t(function(){$r=(function(){$f=new C0;return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func_array('f6',[]);return $r;});
t(function(){$r=(new C5)->m(a:false,a:new ArrayObject([1]));return $r;});
t(function(){$v0=1;$w0=0;$w1=[1];$w2='5 apples';$r=(function()use(&$v0,&$w0,&$w1,&$w2){$f=$GLOBALS['f3'];return $f(...[&$v0,'b'=>&$w0,'a'=>&$w1,'d'=>&$w2]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2];});
t(function(){$v0=null;$w0='1.5';$r=array_map(new C0,[$v0]);return $r;});
t(function(){$v0=2.5;$v1=null;$w0=[];$w1=true;$w2='x';$r=(function()use(&$v0,&$v1,&$w0,&$w1,&$w2){$f=new C0;return $f($v0,$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1,$w2];});
t(function(){$r=call_user_func('f2');return $r;});
t(function(){$v0=7;$r=f4(...)($v0);return $r;});
t(function(){$r=call_user_func('f2');return $r;});
t(function(){$r=(function(){$f='f4';return $f(...[]);})();return $r;});
t(function(){$r=f4(...)();return $r;});
t(function(){$r=(new C1())->v;return $r;});
t(function(){$r=(function(){$f=new C0;return $f(...[[]],...[]);})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f7'],0);return $r;});
t(function(){$r=(function(){$f='f4';return $f();})();return $r;});
t(function(){$r=f2(...[],...[]);return $r;});
t(function(){$r=call_user_func($GLOBALS['f7']);return $r;});
t(function(){$v0=1;$v1=null;$w0=0;$w1=false;$r=call_user_func_array($GLOBALS['f3'],[&$v0,&$v1,'d'=>&$w0,'b'=>&$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$r=(new C5)->m(...['a'=>null,'z'=>7]);return $r;});
t(function(){$r=(new ReflectionClass('C1'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=(function(){$f='f2';return $f(...[]);})();return $r;});
t(function(){$r=call_user_func_array('f4',[]);return $r;});
t(function(){$r=(function(){$f='f4';return $f(...[[1],[1]],...[]);})();return $r;});
t(function(){$r=f4(...)();return $r;});
t(function(){$r=call_user_func_array('f2',[]);return $r;});
t(function(){$v0='5 apples';$w0='x';$w1=[];$r=(function()use(&$v0,&$w0,&$w1){$f=new C0;return $f(...[$v0],...['d'=>$w0,'a'=>$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$r=call_user_func_array($GLOBALS['f3'],['1.5',false,2.5,2.5,2.5,'1.5','d'=>new ArrayObject([1])]);return $r;});
