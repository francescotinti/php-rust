<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

function f0(float|string $a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}
class C1{public $v;function __construct(int $a=3){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a];}}
function f2(float|string $a,Traversable|array $b,$c='d'){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}
$GLOBALS['f3']=function(string $a,int $b,Traversable|array ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];};
$GLOBALS['f4']=function(float|string $a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];};
class C5{function __invoke(float $a=2.5,string|float $b,bool $c,Traversable|array ...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b,$c,$d];}}
class C6{function __invoke(?int &$a,array $b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
function f7(mixed $a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}
t(function(){$r=call_user_func_array($GLOBALS['f3'],['1.5','a'=>false,'b'=>new ArrayObject([1])]);return $r;});
t(function(){$r=(function(){$f=new C5;return $f(...['5 apples',[],false],...['b'=>true,'c'=>'5 apples','a'=>7]);})();return $r;});
t(function(){$r=(function(){$f=new C6;return $f(...['5 apples'],...[]);})();return $r;});
t(function(){$r=(new C1())->v;return $r;});
t(function(){$r=call_user_func_array(new C5,[2.5]);return $r;});
t(function(){$w0='x';$w1=null;$r=(function()use(&$w0,&$w1){$f=$GLOBALS['f4'];return $f(...[],...['a'=>$w0,'z'=>$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$r=(function(){$f=new C6;return $f(...['b'=>1]);})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f3'],null);return $r;});
t(function(){$r=f7(...['5 apples']);return $r;});
t(function(){$r=f0(...['a'=>false]);return $r;});
t(function(){$w0=2.5;$r=call_user_func_array('f0',['a'=>$w0]);return $r;});
t(function(){$w0=true;$r=(function()use(&$w0){$f='f7';return $f(...[],...['a'=>$w0]);})();return $r;});
t(function(){$v0='1.5';$w1='x';$w2=null;$r=array_map('f2',[$v0]);return $r;});
t(function(){$v0=false;$v1=false;$r=(function()use(&$v0,&$v1){$f=new C6;return $f(...[$v0,$v1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=call_user_func_array(new C5,[true,'x',null]);return $r;});
t(function(){$v0=[];$r=(function()use(&$v0){$f=$GLOBALS['f4'];return $f($v0);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f3'],[]);return $r;});
t(function(){$r=call_user_func(new C6);return $r;});
t(function(){$r=(function(){$f='f2';return $f();})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f([]);})();return $r;});
t(function(){$v0='5 apples';$v1=false;$r=(function()use(&$v0,&$v1){$f=new C6;return $f(...[$v0,$v1],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=call_user_func('f7',[1],0);return $r;});
t(function(){$v0='1.5';$v1=1;$v2='5';$r=(function()use(&$v0,&$v1,&$v2){$f=new C5;return $f($v0,$v1,$v2);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=(function(){$f='f0';return $f(...[1]);})();return $r;});
t(function(){$r=call_user_func_array(new C5,[1,[],2.5]);return $r;});
t(function(){$r=(function(){$f='f0';return $f(false);})();return $r;});
t(function(){$r=array_map(new C6,['x']);return $r;});
t(function(){$v0='x';$v1=[];$w0=1;$r=f2(...)($v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$r=(function(){$f=new C6;return $f(null,'1.5');})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...['x','b'=>0,'a'=>[]]);})();return $r;});
t(function(){$r=call_user_func_array(new C6,['x',[]]);return $r;});
t(function(){$r=array_map('f0',[new ArrayObject([1])]);return $r;});
t(function(){$r=call_user_func_array(new C5,[]);return $r;});
t(function(){$w0=[];$r=call_user_func('f2');return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$v0=2.5;$r=call_user_func_array(new C5,[&$v0]);return $r;});
t(function(){$v0=[];$w0=null;$r=array_map($GLOBALS['f4'],[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$v0=[];$w0=true;$r=f7(...)($v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$v0=null;$w0='5';$r=array_map($GLOBALS['f4'],[$v0]);return $r;});
t(function(){$v0=true;$v3=[];$v4='x';$r=(function()use(&$v0,&$v3,&$v4){$f=new C5;return $f(...[&$v0,new ArrayObject([1]),new ArrayObject([1]),&$v3,&$v4]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v3,$v4];});
t(function(){$v0=0;$w0=1;$w1=2.5;$r=call_user_func_array('f0',[&$v0,'a'=>&$w0,'a'=>&$w1]);return $r;});
