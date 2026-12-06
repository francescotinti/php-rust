<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

class C0{function __invoke(...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a];}}
function f1(?int $a,$b,$c,?int ...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}
$GLOBALS['f2']=fn(string $a)=>[$a];
$GLOBALS['f3']=fn(int|float &$a=1,bool $b,Traversable|array $c=[])=>[$a,$b,$c];
$GLOBALS['f4']=fn(mixed &$a=null,?string $b)=>[$a,$b];
class C5{public $v;function __construct(Traversable|array $a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a];}}
$GLOBALS['f6']=function(int|float $a=1){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];};
$GLOBALS['f7']=fn(float $a=2.5,int|string $b,int $c)=>[$a,$b,$c];
t(function(){$r=call_user_func($GLOBALS['f7'],false,[],false,7);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f3'],[null,1,'a'=>true,'c'=>true,'b'=>'1.5']);return $r;});
t(function(){$r=f1(...)();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f2'],[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(...[7,'x',true,'z'=>'5','c'=>new ArrayObject([1])]);})();return $r;});
t(function(){$r=call_user_func_array(new C0,[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f();})();return $r;});
t(function(){$r=(function(){$f='f1';return $f(7,new ArrayObject([1]),false);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f4'],['y'=>new ArrayObject([1]),'b'=>'1.5']);return $r;});
t(function(){$r=f1(...[7,'x','b'=>null,'c'=>0,'a'=>7]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f();})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f6'],[2.5,[1]]);return $r;});
t(function(){$r=call_user_func($GLOBALS['f3'],1,null);return $r;});
t(function(){$r=(new C5(...['5 apples'],...[]))->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(...['1.5','5'],...[]);})();return $r;});
t(function(){$r=(function(){$f=new C0;return $f(...[new ArrayObject([1])],...[]);})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f2']);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f2'],[]);return $r;});
t(function(){$w0=[];$r=call_user_func_array($GLOBALS['f6'],['a'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=call_user_func_array($GLOBALS['f4'],[0,'b'=>0,'a'=>new ArrayObject([1])]);return $r;});
t(function(){$r=(function(){$f=new C0;return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[],...['a'=>1,'b'=>1]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(...[true]);})();return $r;});
t(function(){$v0='x';$w0='1.5';$w1=0;$r=(function()use(&$v0,&$w0,&$w1){$f=$GLOBALS['f7'];return $f(...[$v0,'b'=>$w0,'c'=>$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$w0=[];$r=(new C5(a:$w0))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=call_user_func($GLOBALS['f2']);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f2'],[false]);return $r;});
t(function(){$r=(new C5())->v;return $r;});
t(function(){$v0=0;$v1=true;$r=f1(...)($v0,$v1);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(null,0,null);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f2'],[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(...[[],'1.5'],...['c'=>new ArrayObject([1]),'a'=>false]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(...['1.5']);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f2'],['a'=>[]]);return $r;});
t(function(){$r=(function(){$f=new C0;return $f(...['x','5']);})();return $r;});
t(function(){$r=(function(){$f='f1';return $f('1.5');})();return $r;});
t(function(){$v0='5';$r=(function()use(&$v0){$f=$GLOBALS['f6'];return $f($v0);})();return $r;});
t(function(){$r=(new C5(...[]))->v;return $r;});
t(function(){$r=(function(){$f=new C0;return $f();})();return $r;});
