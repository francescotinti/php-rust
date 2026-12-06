<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

#[\Deprecated("d0")] function f0(int|string $a,$b,array $c=[9],string ...$d){array_pop($d);$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}
$GLOBALS['f1']=fn(array $a,int|string $b=4,?float ...$c)=>[$a,$b,$c];
class C2{function __invoke(?string $a=null,string $b,string|float $c='d',string|float ...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}}
function f3(array &...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}
$GLOBALS['f4']=fn(float|string $a,float $b,?float ...$c)=>[$a,$b,$c];
class C5{public $v;function __construct(int|string ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a];}}
$GLOBALS['f6']=fn(?int ...$a)=>[$a];
class C7{function __invoke(float|string $a,float $b,$c,...$d){$d+=['z'=>2];$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}}
t(function(){$v0='5';$v1='5 apples';$r=(function()use(&$v0,&$v1){$f=new C2;return $f(...[$v0,$v1],...[]);})();return $r;});
t(function(){$v0='x';$r=(new C5(...[$v0],...[]))->v;return $r;});
t(function(){$v0=2.5;$w0=0;$w1='x';$r=(function()use(&$v0,&$w0,&$w1){$f=$GLOBALS['f4'];return $f($v0);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f([1],0);})();return $r;});
t(function(){$w0=[];$r=(function()use(&$w0){$f=$GLOBALS['f4'];return $f(...[],...['b'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=(function(){$f=new C7;return $f(...[new ArrayObject([1])]);})();return $r;});
t(function(){$r=f3();return $r;});
t(function(){$r=f3(...['1.5']);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(...[false]);})();return $r;});
t(function(){$w0=true;$w1='5';$r=call_user_func_array(new C2,['c'=>&$w0,'y'=>&$w1,'a'=>new ArrayObject([1])]);return $r;});
t(function(){$w0=1;$w1=false;$w2='x';$w3=2.5;$w4='5';$r=(function()use(&$w0,&$w1,&$w2,&$w3,&$w4){$f='f0';return $f();})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2,$w3,$w4];});
t(function(){$r=(function(){$f='f3';return $f(...[],...['z'=>7]);})();return $r;});
t(function(){$r=call_user_func(new C7,[],null,0,'1.5');return $r;});
t(function(){$v0=true;$r=f0(...)($v0,new ArrayObject([1]),new ArrayObject([1]));return $r;});
t(function(){$r=(new C5())->v;return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f6'],['y'=>[1]]);return $r;});
t(function(){$r=(new C5(...[]))->v;return $r;});
t(function(){$r=(new C5(...[new ArrayObject([1]),0]))->v;return $r;});
t(function(){$v0=[];$v1=[];$v2='x';$v3=true;$r=(function()use(&$v0,&$v1,&$v2,&$v3){$f='f0';return $f(...[$v0,$v1,$v2,$v3],...[]);})();return $r;});
t(function(){$r=call_user_func('f0','5 apples',0,0);return $r;});
t(function(){$v0=[];$v1=null;$v2=0;$v3=false;$v4=true;$r=call_user_func('f0',$v0,$v1,$v2,$v3,$v4);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$v4];});
t(function(){$r=f0(...[0],...[]);return $r;});
t(function(){$v0=7;$v1=false;$w0=false;$w1=0;$r=(function()use(&$v0,&$v1,&$w0,&$w1){$f=new C7;return $f($v0,$v1);})();return $r;});
t(function(){$w0=[];$w3='5';$r=call_user_func_array(new C7,['a'=>&$w0,'a'=>new ArrayObject([1]),'b'=>new ArrayObject([1]),'y'=>&$w3]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f1'],[]);return $r;});
t(function(){$r=call_user_func_array(new C7,['5 apples','x','x']);return $r;});
t(function(){$r=call_user_func('f3');return $r;});
t(function(){$r=call_user_func_array('f3',[]);return $r;});
t(function(){$r=(function(){$f='f3';return $f();})();return $r;});
t(function(){$r=(new C5(...[]))->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(0,null);})();return $r;});
t(function(){$w0=7;$r=call_user_func_array($GLOBALS['f4'],['b'=>$w0]);return $r;});
t(function(){$r=(new ReflectionClass('C5'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=(function(){$f='f3';return $f(...[]);})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f1']);return $r;});
t(function(){$v0=2.5;$r=(function()use(&$v0){$f=$GLOBALS['f1'];return $f(...[$v0],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f();})();return $r;});
t(function(){$w0='5 apples';$r=call_user_func($GLOBALS['f6']);return $r;});
t(function(){$w0=2.5;$r=f3(...['y'=>$w0]);return $r;});
t(function(){$r=(function(){$f=new C7;return $f();})();return $r;});
