<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

function f0(mixed $a=null,int ...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}
$GLOBALS['f1']=function(?float ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];};
class C2{function __invoke(?int $a=null,int|string &$b,self|float $c=2.5,?int ...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}}
function f3(int|float ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}
$GLOBALS['f4']=function(float $a,mixed $b=null,Traversable|array ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];};
class C5{static function m(string|float $a='d',string|float $b='d',mixed $c,?int &$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}}
class C6{public $v;function __construct(bool $a,string|float $b='d',float ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c];}}
class C7{function m(...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a];}}
t(function(){$r=f3(...)();return $r;});
t(function(){$r=(function(){$f=[new C7,'m'];return $f(...[],...['y'=>[1]]);})();return $r;});
t(function(){$v0=true;$v1=null;$v2=0;$v3=[1];$v4=7;$w0=[1];$w1=null;$w2=7;$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$v4,&$w0,&$w1,&$w2){$f=new C2;return $f(...[$v0,$v1,$v2,$v3,$v4],...['a'=>$w0,'c'=>$w1,'b'=>$w2]);})();return $r;});
t(function(){$v0=true;$v1=7;$v2=null;$v3='1.5';$w0=1;$w1=null;$w2='x';$w3='5 apples';$w4='5 apples';$r=call_user_func_array('C5::m',[$v0,$v1,$v2,$v3,'z'=>$w0,'a'=>$w1,'b'=>$w2,'d'=>$w3,'c'=>$w4]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$w0,$w1,$w2,$w3,$w4];});
t(function(){$w0=1;$w1=0;$w3=[];$w4=0;$w5='x';$r=call_user_func_array('C5::m',['a'=>$w0,'z'=>$w1,'b'=>new ArrayObject([1]),'c'=>$w3,'y'=>$w4,'d'=>$w5]);return $r;});
t(function(){$v0=true;$w0='1.5';$r=(function()use(&$v0,&$w0){$f=$GLOBALS['f4'];return $f(...[&$v0,'b'=>&$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$v0=[];$v1=1;$r=(function()use(&$v0,&$v1){$f=new C2;return $f($v0,$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=f3(...)();return $r;});
t(function(){$r=(function(){$f='C5::m';return $f();})();return $r;});
t(function(){$v0='5 apples';$v1='5';$r=call_user_func($GLOBALS['f4'],$v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(new ReflectionClass('C6'))->newInstanceArgs([[],'5'])->v;return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f4'],[]);return $r;});
t(function(){$r=call_user_func('f3');return $r;});
t(function(){$r=call_user_func('f0');return $r;});
t(function(){$v0=0;$v1=0;$r=(function()use(&$v0,&$v1){$f=new C2;return $f($v0,$v1);})();return $r;});
t(function(){$r=call_user_func('C5::m','5');return $r;});
t(function(){$r=(function(){$f=new C2;return $f(...[]);})();return $r;});
t(function(){$w0=0;$r=(new C6(...[],...['b'=>&$w0]))->v;return $r;});
t(function(){$v0='5 apples';$v1=false;$r=call_user_func($GLOBALS['f4'],$v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=call_user_func('f0');return $r;});
t(function(){$v0=1;$r=(function()use(&$v0){$f=new C2;return $f($v0);})();return $r;});
t(function(){$v1='5';$v2=true;$w0='x';$w2=1;$w3='5';$w4=true;$w5=[1];$r=call_user_func(new C2,new ArrayObject([1]),$v1,$v2);return $r;});
t(function(){$v0=false;$v1=2.5;$v2=true;$r=f0(...[&$v0,&$v1,&$v2]);return $r;});
t(function(){$r=call_user_func_array(new C2,['5','5 apples',1]);return $r;});
t(function(){$v0=null;$v1=[];$v2=7;$r=(function()use(&$v0,&$v1,&$v2){$f=new C2;return $f(...[&$v0,&$v1,&$v2],...[]);})();return $r;});
t(function(){$r=(new C6('5 apples',true,a:'x',y:true,b:1,z:1))->v;return $r;});
t(function(){$r=(new C6(...[],...['b'=>'1.5','a'=>null]))->v;return $r;});
t(function(){$r=(new C7)->m(...[2.5],...['z'=>new ArrayObject([1]),'y'=>'5']);return $r;});
t(function(){$r=call_user_func([new C7,'m']);return $r;});
t(function(){$v0=true;$w0=[];$w1='5 apples';$r=(new C6(...[$v0],...['b'=>$w0,'y'=>$w1]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$r=call_user_func_array(new C2,[]);return $r;});
t(function(){$w0=[1];$w1='1.5';$r=call_user_func_array('C5::m',['y'=>&$w0,'d'=>&$w1]);return $r;});
t(function(){$r=(function(){$f=new C2;return $f(...['1.5',null,true,7,null],...['z'=>true,'b'=>2.5,'a'=>null,'y'=>1]);})();return $r;});
t(function(){$r=(new C6(...[]))->v;return $r;});
t(function(){$r=call_user_func_array(new C2,[false,'b'=>'x','a'=>'1.5','z'=>'5 apples','y'=>true,'c'=>null]);return $r;});
t(function(){$r=(new C7)->m(...[]);return $r;});
t(function(){$r=(function(){$f='C5::m';return $f();})();return $r;});
t(function(){$r=call_user_func_array('f3',[]);return $r;});
t(function(){$r=(function(){$f=[new C7,'m'];return $f();})();return $r;});
t(function(){$v0=1;$v1=[];$w0=1;$w1=false;$r=(function()use(&$v0,&$v1,&$w0,&$w1){$f=new C2;return $f(...[$v0,$v1],...['c'=>$w0,'a'=>$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
