<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

function f0(?string ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}
class C1{public $v;function __construct(float|string $a,?float $b=null,array $c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c];}}
$GLOBALS['f2']=fn(int|float $a,int|float &...$b)=>[$a,$b];
class C3{static function m(mixed $a=null,self|float $b=2.5,float|string $c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b,$c];}}
function f4($a,int|string $b=4,Traversable|array $c,Traversable|array ...$d){array_pop($d);$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}
function f5(mixed $a=null,$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b];}
$GLOBALS['f6']=function(string &$a,$b,string|float $c='d',float &...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$a='M';return [$a,$b,$c,$d];};
#[\Deprecated("d7")] function f7(string $a,?string ...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}
t(function(){$v0='5';$v1=7;$v2='1.5';$w0='x';$r=(function()use(&$v0,&$v1,&$v2,&$w0){$f=$GLOBALS['f6'];return $f(...[$v0,$v1,$v2],...['a'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0];});
t(function(){$w0=2.5;$r=f0(z:$w0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=(function(){$f='C3::m';return $f(...[],...[]);})();return $r;});
t(function(){$v0='1.5';$w0=true;$r=(function()use(&$v0,&$w0){$f='f5';return $f(...[$v0,'b'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$v0='5 apples';$v1=true;$r=f5(...)($v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=f5(...[],...[]);return $r;});
t(function(){$r=C3::m(...[],...[]);return $r;});
t(function(){$w0=2.5;$r=f7(...['a'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$v0=false;$r=f7(...[&$v0],...[]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func_array('f7',['a'=>2.5]);return $r;});
t(function(){$r=f7(...['a'=>'5']);return $r;});
t(function(){$r=(function(){$f='f5';return $f(...[]);})();return $r;});
t(function(){$r=(function(){$f='f0';return $f();})();return $r;});
t(function(){$r=(function(){$f='f4';return $f(new ArrayObject([1]),'x',2.5);})();return $r;});
t(function(){$r=(new C1(...[true,2.5,'a'=>[],'b'=>'x','c'=>0]))->v;return $r;});
t(function(){$r=call_user_func_array('f5',['b'=>'x','a'=>null]);return $r;});
t(function(){$r=(new C1(...[7,7,'x',0,'x','b'=>7,'z'=>7,'a'=>'x']))->v;return $r;});
t(function(){$r=call_user_func('f4','1.5');return $r;});
t(function(){$r=(new C1('x','5 apples',null))->v;return $r;});
t(function(){$r=array_map($GLOBALS['f2'],[[]]);return $r;});
t(function(){$r=(function(){$f='f5';return $f(...['a'=>null,'z'=>1]);})();return $r;});
t(function(){$v0='x';$w0=0;$w1='x';$w2=7;$w3=false;$r=(new C1($v0,c:$w0,b:$w1,a:$w2,z:$w3))->v;return $r;});
t(function(){$v0='5 apples';$v2=1;$v3=[];$v4='1.5';$r=call_user_func('f4',$v0,new ArrayObject([1]),$v2,$v3,$v4);return $r;});
t(function(){$v0='x';$v1='5';$v2='1.5';$r=C3::m(...[$v0,$v1,$v2],...[]);return $r;});
t(function(){$r=call_user_func_array('f4',['a'=>[],'z'=>'1.5']);return $r;});
t(function(){$r=(function(){$f='f5';return $f(...['5'],...['b'=>'5 apples','y'=>[]]);})();return $r;});
t(function(){$r=C3::m();return $r;});
t(function(){$r=call_user_func($GLOBALS['f2'],1);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f='f0';return $f(...[]);})();return $r;});
t(function(){$v0=1;$v1=[];$v2=[1];$w1=null;$w2=false;$w3=[1];$r=(function()use(&$v0,&$v1,&$v2,&$w1,&$w2,&$w3){$f=$GLOBALS['f6'];return $f(...[$v0,$v1,$v2,'a'=>new ArrayObject([1]),'c'=>$w1,'b'=>$w2,'z'=>$w3]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w1,$w2,$w3];});
t(function(){$r=call_user_func_array('f7',['z'=>0,'a'=>7,'y'=>'5 apples']);return $r;});
t(function(){$v0=0;$v1=true;$v2='1.5';$w0=true;$w1='x';$w2='5 apples';$w3=1;$r=(function()use(&$v0,&$v1,&$v2,&$w0,&$w1,&$w2,&$w3){$f='f4';return $f($v0,$v1,$v2);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1,$w2,$w3];});
t(function(){$v0='x';$v1=[1];$v2=null;$w0=false;$w1=[];$w3=1;$r=(new ReflectionClass('C1'))->newInstanceArgs([&$v0,&$v1,&$v2])->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1,$w3];});
t(function(){$r=f4(...)([],'5','5 apples');return $r;});
t(function(){$v0=7;$v1=true;$v2=0;$v3='5 apples';$v4=[1];$r=f4(...[$v0,$v1,$v2,$v3,$v4]);return $r;});
t(function(){$r=(new C1(...[false,0,false]))->v;return $r;});
t(function(){$r=(function(){$f='f7';return $f(...[],...[]);})();return $r;});
t(function(){$v1=0;$v2=null;$w0=true;$r=(function()use(&$v1,&$v2,&$w0){$f=$GLOBALS['f6'];return $f(...[new ArrayObject([1]),$v1,$v2],...['b'=>$w0]);})();return $r;});
t(function(){$r=f5(...[7,[1],null,'a'=>[],'b'=>new ArrayObject([1])]);return $r;});
