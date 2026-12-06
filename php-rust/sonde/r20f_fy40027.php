<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

$GLOBALS['f0']=fn(float|string $a=1.5,$b,string|float $c,?float ...$d)=>[$a,$b,$c,$d];
function f1(?string $a,Traversable|array $b,bool $c,array $d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}
function f2(int|float $a,$b='d',$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}
$GLOBALS['f3']=function(float $a,string|float ...$b){$b=array_merge($b,['q'=>3]);$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];};
class C4{static function m(array $a,?float ...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
class C5{function __invoke(?string $a=null,string $b,int|float $c,$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}}
class C6{#[\Deprecated("d6")] function m(?int $a,string|float $b='d',...$c){array_pop($c);$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
class C7{public $v;function __construct(?float $a,...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b];}}
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...[]);})();return $r;});
t(function(){$v0=7;$w1=2.5;$r=call_user_func_array('C4::m',[&$v0,'a'=>new ArrayObject([1]),'y'=>&$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w1];});
t(function(){$w0=2.5;$r=(function()use(&$w0){$f=$GLOBALS['f3'];return $f(...[],...['z'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=call_user_func_array($GLOBALS['f3'],[]);return $r;});
t(function(){$v0=7;$r=(function()use(&$v0){$f=$GLOBALS['f3'];return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0='5 apples';$v1=true;$w0=false;$w1='x';$w2=7;$r=(function()use(&$v0,&$v1,&$w0,&$w1,&$w2){$f=$GLOBALS['f0'];return $f(...[&$v0,&$v1,'b'=>&$w0,'a'=>&$w1,'c'=>&$w2]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1,$w2];});
t(function(){$r=(new C7(...[]))->v;return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f0'],[]);return $r;});
t(function(){$v0=1;$w0=0;$w1='1.5';$w2='5';$w3=0;$r=call_user_func('f2',$v0);return $r;});
t(function(){$v0=[1];$r=f1(...)($v0);return $r;});
t(function(){$r=f1(...[7,false],...['d'=>'5 apples','a'=>1,'c'=>[],'b'=>true,'y'=>'x']);return $r;});
t(function(){$r=(function(){$f=new C5;return $f(...[1,'5 apples',2.5]);})();return $r;});
t(function(){$r=(function(){$f=new C5;return $f('x',1,null,1);})();return $r;});
t(function(){$r=array_map($GLOBALS['f0'],['x']);return $r;});
t(function(){$v0=false;$r=call_user_func_array($GLOBALS['f3'],[$v0]);return $r;});
t(function(){$v0='1.5';$r=(new C7(...[$v0],...[]))->v;return $r;});
t(function(){$r=f2(...[0,'a'=>0,'b'=>[1]]);return $r;});
t(function(){$w0=0;$w1=null;$w2=7;$w3=7;$r=f1(...[],...['d'=>$w0,'b'=>$w1,'y'=>$w2,'z'=>$w3]);return $r;});
t(function(){$v0='x';$w0='1.5';$r=call_user_func_array(new C5,[$v0,'d'=>$w0]);return $r;});
t(function(){$v0='5 apples';$r=(function()use(&$v0){$f=$GLOBALS['f3'];return $f(...[$v0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f=[new C6,'m'];return $f([1],new ArrayObject([1]));})();return $r;});
t(function(){$v0=0;$r=array_map($GLOBALS['f3'],[$v0]);return $r;});
t(function(){$r=array_map($GLOBALS['f3'],['x']);return $r;});
t(function(){$r=call_user_func([new C6,'m']);return $r;});
t(function(){$r=call_user_func($GLOBALS['f0']);return $r;});
t(function(){$r=(new C7(...[]))->v;return $r;});
t(function(){$v0=7;$r=(function()use(&$v0){$f='C4::m';return $f($v0);})();return $r;});
t(function(){$w0='5';$w1='1.5';$r=call_user_func_array('C4::m',['y'=>$w0,'a'=>$w1]);return $r;});
t(function(){$r=(new ReflectionClass('C7'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=C4::m(a:'x');return $r;});
t(function(){$r=(new C7(...[]))->v;return $r;});
t(function(){$v0=null;$v1=0;$r=(function()use(&$v0,&$v1){$f='f1';return $f($v0,$v1);})();return $r;});
t(function(){$r=call_user_func_array([new C6,'m'],[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...[]);})();return $r;});
t(function(){$v0=[];$v1=[1];$v2=7;$w0=0;$r=call_user_func_array($GLOBALS['f0'],[&$v0,&$v1,&$v2,'c'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0];});
t(function(){$v0=1;$v1='5';$w0='5';$w1=1;$r=(function()use(&$v0,&$v1,&$w0,&$w1){$f=$GLOBALS['f0'];return $f($v0,$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$r=call_user_func_array([new C6,'m'],['x','5']);return $r;});
t(function(){$r=array_map($GLOBALS['f3'],['5']);return $r;});
t(function(){$v0='5 apples';$v1=false;$v2=true;$w0='1.5';$w1='x';$r=call_user_func_array($GLOBALS['f3'],[$v0,$v1,$v2,'a'=>$w0,'z'=>$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1];});
t(function(){$r=call_user_func_array('C4::m',[1,'x',false]);return $r;});
