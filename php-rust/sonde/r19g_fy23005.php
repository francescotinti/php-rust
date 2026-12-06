<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

class C0{public $v;function __construct(int|float $a,...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b];}}
#[\Deprecated("d1")] function f1($a,array $b=[9]){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}
$GLOBALS['f2']=function(?int ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];};
$GLOBALS['f3']=function(string|float &...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];};
$GLOBALS['f4']=fn(?int &$a=null)=>[$a];
class C5{public $v;function __construct(bool $a,float|string $b,int|string &$c=4,$d='d'){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c,$d];}}
class C6{static function m(Traversable|array $a,self|float $b=2.5,array ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
$GLOBALS['f7']=fn(?int $a=null,Traversable|array $b,int|float $c,int|float $d)=>[$a,$b,$c,$d];
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(...[],...[]);})();return $r;});
t(function(){$r=C6::m(...[]);return $r;});
t(function(){$v0='x';$w0=null;$r=call_user_func_array('f1',[$v0,'a'=>$w0]);return $r;});
t(function(){$r=(function(){$f='C6::m';return $f(...[[1],null],...[]);})();return $r;});
t(function(){$v0='5 apples';$v1=[];$r=(function()use(&$v0,&$v1){$f='C6::m';return $f($v0,$v1);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(...[]);})();return $r;});
t(function(){$r=(new ReflectionClass('C5'))->newInstanceArgs(['x',[],[1]])->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(...[]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f4'],['z'=>'5','a'=>true]);return $r;});
t(function(){$v0='5 apples';$r=(function()use(&$v0){$f=$GLOBALS['f4'];return $f(...[$v0],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=false;$v1='1.5';$r=(function()use(&$v0,&$v1){$f='f1';return $f(...[&$v0,&$v1]);})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f2']);return $r;});
t(function(){$r=call_user_func_array('f1',[]);return $r;});
t(function(){$w0=0;$r=(function()use(&$w0){$f=$GLOBALS['f2'];return $f(...[],...['z'=>$w0]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f7'],[0,false,[],0,'d'=>[1],'a'=>'5','c'=>'x','z'=>[]]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f7'],['5',[],'1.5','c'=>'5','b'=>7,'d'=>'5 apples','a'=>null]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f();})();return $r;});
t(function(){$r=(new C5(...[[],false,'5 apples',7,'a'=>false,'c'=>'5 apples','d'=>new ArrayObject([1]),'z'=>[1]]))->v;return $r;});
t(function(){$r=(function(){$f='C6::m';return $f(...['x',2.5],...['b'=>2.5,'z'=>1,'a'=>[]]);})();return $r;});
t(function(){$r=(function(){$f='f1';return $f(...['b'=>7,'a'=>[]]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f([],'x',0);})();return $r;});
t(function(){$r=(new C0(...['5 apples']))->v;return $r;});
t(function(){$v0=null;$w0=[1];$r=call_user_func_array($GLOBALS['f7'],[&$v0,'a'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f();})();return $r;});
t(function(){$r=C6::m(...[],...['z'=>null]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f();})();return $r;});
t(function(){$r=call_user_func_array('C6::m',['1.5',[],null,'b'=>true,'y'=>true]);return $r;});
t(function(){$w0='1.5';$r=(new ReflectionClass('C0'))->newInstanceArgs([new ArrayObject([1])])->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$v0=0;$v1=2.5;$v2=0;$v3=true;$r=(function()use(&$v0,&$v1,&$v2,&$v3){$f=$GLOBALS['f7'];return $f(...[&$v0,&$v1,&$v2,&$v3]);})();return $r;});
t(function(){$v0=[];$r=(new ReflectionClass('C0'))->newInstanceArgs([$v0])->v;return $r;});
t(function(){$v0=[1];$r=(new ReflectionClass('C0'))->newInstanceArgs([&$v0])->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=array_map($GLOBALS['f4'],[0]);return $r;});
t(function(){$r=f1(...[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f();})();return $r;});
t(function(){$r=(new ReflectionClass('C0'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=(new ReflectionClass('C5'))->newInstanceArgs([])->v;return $r;});
t(function(){$v0=null;$r=(new C5(...[$v0],...[]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$w0='5 apples';$r=call_user_func_array($GLOBALS['f2'],['z'=>&$w0]);return $r;});
t(function(){$r=f1(...[0,null,'b'=>'1.5']);return $r;});
t(function(){$w0='x';$w1=[1];$r=(new C0(...[],...['z'=>$w0,'a'=>$w1]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
