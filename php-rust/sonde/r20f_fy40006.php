<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

class C0{static function m(string &...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a];}}
function f1(bool $a,int|string $b,string|float ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}
class C2{function m(?string $a,bool $b,string|float $c='d'){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
class C3{static function m(mixed $a,string $b,array ...$c){array_pop($c);$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
$GLOBALS['f4']=fn(bool $a,?int $b=null,bool $c,bool &...$d)=>[$a,$b,$c,$d];
class C5{public $v;function __construct(mixed $a,int|float &$b=1){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b];}}
class C6{function m($a,?int $b=null){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
function f7(int $a=3,?int $b=null,?string $c=null,string $d='s'){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}
t(function(){$v0=2.5;$v1=false;$r=call_user_func_array('f7',[$v0,$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$w0=[1];$r=call_user_func($GLOBALS['f4']);return $r;});
t(function(){$v0='5';$r=C3::m($v0);return $r;});
t(function(){$v0=1;$v1=1;$v2=null;$v3='5 apples';$r=f1(...)($v0,$v1,$v2,$v3);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(7,'1.5');})();return $r;});
t(function(){$v0='1.5';$v1='5';$v2=1;$r=f1($v0,$v1,$v2);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=call_user_func_array('C3::m',[7,'b'=>2.5]);return $r;});
t(function(){$w0=[];$w1='5 apples';$w2=2.5;$r=(function()use(&$w0,&$w1,&$w2){$f=$GLOBALS['f4'];return $f();})();return $r;});
t(function(){$r=(function(){$f='C0::m';return $f(...[],...[]);})();return $r;});
t(function(){$v0=false;$v1='x';$r=(function()use(&$v0,&$v1){$f='f1';return $f(...[$v0,$v1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0=[];$v1=1;$w0=[];$w1='1.5';$r=f1(...)($v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$r=C0::m(...[null]);return $r;});
t(function(){$w0=[];$w1=[];$w2=false;$w3=null;$r=(function()use(&$w0,&$w1,&$w2,&$w3){$f='f7';return $f(...[],...['c'=>&$w0,'b'=>&$w1,'d'=>&$w2,'a'=>&$w3]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2,$w3];});
t(function(){$r=(function(){$f=[new C2,'m'];return $f(...[]);})();return $r;});
t(function(){$r=(function(){$f=[new C6,'m'];return $f(...[]);})();return $r;});
t(function(){$r=(new C2)->m(...['1.5','x']);return $r;});
t(function(){$v0='5';$w0=1;$w1=2.5;$w2=0;$r=call_user_func('f1',$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2];});
t(function(){$r=array_map('f1',[null]);return $r;});
t(function(){$r=(function(){$f=[new C6,'m'];return $f(...[0,new ArrayObject([1])],...['a'=>new ArrayObject([1])]);})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f4']);return $r;});
t(function(){$v0='5';$r=(new C5(...[$v0],...[]))->v;return $r;});
t(function(){$r=(function(){$f='f7';return $f(...[false],...['a'=>[],'d'=>'1.5']);})();return $r;});
t(function(){$r=C0::m();return $r;});
t(function(){$v0=[1];$v1=1;$v2=true;$w0='5 apples';$w1='5 apples';$r=f1(...[$v0,$v1,$v2],...['a'=>$w0,'z'=>$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1];});
t(function(){$r=call_user_func_array('C0::m',['z'=>false]);return $r;});
t(function(){$v0=2.5;$v1=false;$v2=[];$r=(function()use(&$v0,&$v1,&$v2){$f=$GLOBALS['f4'];return $f(...[$v0,$v1,$v2],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$v0=[];$v1='5';$v2=[1];$v3=false;$r=call_user_func('f1',$v0,$v1,$v2,$v3);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3];});
t(function(){$r=C0::m(...[],...[]);return $r;});
t(function(){$v0=1;$w0=[1];$w1='5';$r=(new C5(...[&$v0,'b'=>&$w0,'a'=>&$w1]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$r=(new C5(...[]))->v;return $r;});
t(function(){$v0=[];$v1=[1];$v2='1.5';$v3='5 apples';$w0=null;$r=call_user_func_array('f7',[&$v0,&$v1,&$v2,&$v3,'b'=>&$w0]);return $r;});
t(function(){$w0=7;$w1=null;$r=(function()use(&$w0,&$w1){$f=$GLOBALS['f4'];return $f(...[],...['b'=>$w0,'c'=>$w1,'a'=>new ArrayObject([1])]);})();return $r;});
t(function(){$v0=null;$v1=[1];$w0=false;$w1='1.5';$r=(new C2)->m($v0,$v1,a:$w0,b:$w1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$v0=1;$w0=true;$w1='1.5';$r=(function()use(&$v0,&$w0,&$w1){$f='C3::m';return $f(...[$v0],...['y'=>$w0,'b'=>$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$v1='x';$w0=7;$w1='5 apples';$w2='5';$r=f1(new ArrayObject([1]),$v1,b:$w0,z:$w1,a:$w2);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1,$w0,$w1,$w2];});
t(function(){$v0=true;$v1=null;$r=(function()use(&$v0,&$v1){$f='C0::m';return $f($v0,$v1);})();return $r;});
t(function(){$v0='5 apples';$v1=true;$v2='1.5';$r=(function()use(&$v0,&$v1,&$v2){$f=$GLOBALS['f4'];return $f(...[$v0,$v1,$v2]);})();return $r;});
t(function(){$r=call_user_func_array('f1',[]);return $r;});
t(function(){$v0='5 apples';$v1=false;$r=call_user_func_array('f1',[&$v0,&$v1]);return $r;});
t(function(){$v0=null;$w0=7;$r=(function()use(&$v0,&$w0){$f='C3::m';return $f($v0,new ArrayObject([1]));})();return $r;});
