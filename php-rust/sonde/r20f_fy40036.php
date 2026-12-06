<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

#[\Deprecated("d0")] function f0(mixed $a,Traversable|array $b,bool ...$c){unset($c);$c=[];$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}
class C1{static function m(int|string $a,float|string &$b=1.5,string|float $c='d',Traversable|array $d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$b='M';return [$a,$b,$c,$d];}}
$GLOBALS['f2']=function(int|string $a,Traversable|array ...$b){$b=array_merge($b,['q'=>3]);$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];};
class C3{function __invoke(array ...$a){array_pop($a);$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}}
class C4{public $v;function __construct(Traversable|array &$a,?float $b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b];}}
class C5{#[\Deprecated("d5")] static function m($a,string $b,?float $c,int ...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}}
$GLOBALS['f6']=fn(string $a='s',mixed $b=null,$c='d',?int &$d)=>[$a,$b,$c,$d];
$GLOBALS['f7']=function($a='d',?float &$b,string|float $c,...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];};
t(function(){$r=call_user_func(new C3);return $r;});
t(function(){$r=call_user_func($GLOBALS['f7'],false);return $r;});
t(function(){$r=array_map($GLOBALS['f2'],[[]]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(...[7,0,'b'=>true,'c'=>7,'a'=>new ArrayObject([1])]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f2'],[]);return $r;});
t(function(){$v0=[];$v1=null;$w1='5';$w2=[];$r=call_user_func($GLOBALS['f6'],$v0,$v1,new ArrayObject([1]));return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w1,$w2];});
t(function(){$r=(new ReflectionClass('C4'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=(new C4(...['1.5',0],...[]))->v;return $r;});
t(function(){$v0=true;$v1=2.5;$w0=2.5;$r=C1::m(...[$v0,$v1],...['c'=>$w0]);return $r;});
t(function(){$v0=false;$r=(new C4(...[$v0]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=true;$r=call_user_func_array($GLOBALS['f2'],[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(new C4([]))->v;return $r;});
t(function(){$r=call_user_func_array(new C3,[]);return $r;});
t(function(){$v0='1.5';$v1=[1];$w0=null;$r=call_user_func('C5::m',$v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$r=call_user_func_array($GLOBALS['f7'],['1.5',2.5,0,'z'=>false]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f2'],[]);return $r;});
t(function(){$w0=true;$r=call_user_func_array($GLOBALS['f2'],['a'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$v0=7;$r=call_user_func($GLOBALS['f2'],$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$w0='x';$r=call_user_func_array(new C3,['z'=>&$w0]);return $r;});
t(function(){$w0='1.5';$w1='x';$w2=0;$w3=2.5;$w4='5';$r=call_user_func_array($GLOBALS['f6'],['z'=>&$w0,'d'=>&$w1,'a'=>&$w2,'c'=>&$w3,'b'=>&$w4]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2,$w3,$w4];});
t(function(){$w0='5 apples';$w1=true;$r=(function()use(&$w0,&$w1){$f=$GLOBALS['f6'];return $f(...[],...['c'=>&$w0,'b'=>&$w1]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f7'],['z'=>2.5,'c'=>'5']);return $r;});
t(function(){$r=call_user_func(new C3);return $r;});
t(function(){$r=C1::m([1],'5',1,b:'1.5');return $r;});
t(function(){$r=call_user_func_array('C1::m',[]);return $r;});
t(function(){$v0=7;$v1=1;$v2=[1];$w0='5';$w1=null;$r=call_user_func_array('C1::m',[&$v0,&$v1,&$v2,'a'=>&$w0,'d'=>&$w1]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f2'],[]);return $r;});
t(function(){$r=(function(){$f='f0';return $f(...[new ArrayObject([1]),'x','a'=>true,'b'=>'5']);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f([],true,new ArrayObject([1]));})();return $r;});
t(function(){$r=(new C4())->v;return $r;});
t(function(){$v0=7;$w0=2.5;$w1=7;$w2=7;$r=C5::m($v0,a:$w0,a:$w1,b:$w2);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2];});
t(function(){$v0='x';$v1=false;$v2='1.5';$w0=2.5;$r=(function()use(&$v0,&$v1,&$v2,&$w0){$f=$GLOBALS['f6'];return $f($v0,$v1,$v2);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0];});
t(function(){$r=(function(){$f='C1::m';return $f(...[],...[]);})();return $r;});
t(function(){$r=(new C4(...['5'],...['a'=>0,'y'=>0,'a'=>1,'b'=>2.5]))->v;return $r;});
t(function(){$v0='1.5';$w0=false;$r=call_user_func($GLOBALS['f2'],$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f();})();return $r;});
t(function(){$r=(function(){$f='C1::m';return $f();})();return $r;});
t(function(){$w0='1.5';$r=(function()use(&$w0){$f='f0';return $f(...[],...['b'=>$w0]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(...['1.5',[],[1],'1.5',null,'c'=>'1.5','a'=>null,'b'=>1]);})();return $r;});
t(function(){$v0=7;$v1='5';$v2='1.5';$v3=null;$w0=true;$w1='5';$w2='1.5';$r=call_user_func_array($GLOBALS['f6'],[$v0,$v1,$v2,$v3,'c'=>$w0,'b'=>$w1,'z'=>$w2]);return $r;});
