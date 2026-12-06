<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

class C0{function __invoke(mixed &$a=null,string|float $b,?string &$c){$a='M';$c='M';yield [$a,$b,$c];}}
class C1{function __invoke(array $a,$b='d',mixed $c,?int $d=null){return [$a,$b,$c,$d];}}
class C2{#[\Deprecated("d2")] static function m(bool $a=false){return [$a];}}
function f3(string|float $a='d',string|float $b='d'){return [$a,$b];}
$GLOBALS['f4']=fn(float $a)=>[$a];
function f5(Traversable|array &$a=[],bool $b=false){$a='M';return [$a,$b];}
class C6{function m($a='d'){return [$a];}}
class C7{public $v;function __construct(?float ...$a){$this->v=[$a];}}
t(function(){$r=call_user_func('C2::m','5');return $r;});
t(function(){$r=call_user_func_array(new C0,[1,false]);return $r;});
t(function(){$v0='x';$r=call_user_func_array('f3',[&$v0]);return $r;});
t(function(){$v0=null;$w0=null;$r=call_user_func_array($GLOBALS['f4'],[&$v0,'a'=>&$w0]);return $r;});
t(function(){$r=(function(){$f='f5';return $f(0,2.5);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f([1],true);})();return $r;});
t(function(){$r=(new C7(...[]))->v;return $r;});
t(function(){$r=call_user_func(new C0);return $r;});
t(function(){$v0=2.5;$w0=null;$r=call_user_func_array([new C6,'m'],[&$v0,'a'=>&$w0]);return $r;});
t(function(){$r=call_user_func_array('f3',[[]]);return $r;});
t(function(){$r=array_map($GLOBALS['f4'],[1]);return $r;});
t(function(){$r=call_user_func_array(new C1,[true,true,'b'=>1,'c'=>'1.5','a'=>true]);return $r;});
t(function(){$r=(function(){$f='f3';return $f(false);})();return $r;});
t(function(){$r=(new C7(...[]))->v;return $r;});
t(function(){$r=call_user_func_array(new C0,['5','1.5',true]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f4'],'5 apples',0);return $r;});
t(function(){$r=C2::m(...[]);return $r;});
t(function(){$r=C2::m(...[0]);return $r;});
t(function(){$r=call_user_func_array(new C0,[1,'1.5','x','5',1]);return $r;});
t(function(){$r=(new C7())->v;return $r;});
t(function(){$v0=7;$w0=7;$w1=null;$r=call_user_func_array('f5',[&$v0,'b'=>&$w0,'a'=>&$w1]);return $r;});
t(function(){$r=(new C7())->v;return $r;});
t(function(){$r=call_user_func([new C6,'m']);return $r;});
t(function(){$r=call_user_func('f5',0);return $r;});
t(function(){$v0=1;$v1='5 apples';$w0='5 apples';$w1=true;$r=(function()use(&$v0,&$v1,&$w0,&$w1){$f='f3';return $f($v0,$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$r=(function(){$f='C2::m';return $f();})();return $r;});
t(function(){$r=(function(){$f='C2::m';return $f(new ArrayObject([1]));})();return $r;});
t(function(){$r=(new C7())->v;return $r;});
t(function(){$w0=[1];$r=call_user_func_array('C2::m',['a'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$v0='5 apples';$r=f3(...[$v0,new ArrayObject([1])]);return $r;});
t(function(){$r=call_user_func_array(new C1,[]);return $r;});
t(function(){$r=(new C7())->v;return $r;});
t(function(){$r=(function(){$f=[new C6,'m'];return $f(...[]);})();return $r;});
t(function(){$r=(function(){$f='f5';return $f(...[false,[1],7,2.5,'b'=>[],'a'=>1]);})();return $r;});
t(function(){$r=f3();return $r;});
t(function(){$r=(function(){$f='C2::m';return $f(...['5 apples',0,null],...[]);})();return $r;});
t(function(){$r=call_user_func_array(new C0,['x',2.5]);return $r;});
t(function(){$w0='5';$w1='5';$r=(function()use(&$w0,&$w1){$f='C2::m';return $f(...['a'=>$w0,'a'=>$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
