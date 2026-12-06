<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

$GLOBALS['f0']=function(?string &$a=null,int $b,?string ...$c){$c+=['z'=>2];$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b,$c];};
class C1{#[\Deprecated("d1")] static function m(float $a,string|float $b,array $c,?int ...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}}
class C2{function __invoke($a,?float $b=null,...$c){$c=['s'=>1];$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);throw new Exception('b');return [$a,$b,$c];}}
$GLOBALS['f3']=function(float|string $a,?float $b=null,...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];};
function f4($a,$b,?float $c,string ...$d){$d=['s'=>1];$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}
function f5(int|float $a,?float &$b,bool ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$b='M';return [$a,$b,$c];}
class C6{static function m(string $a,float|string $b,float|string $c=1.5,int ...$d){$d+=['z'=>2];$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);throw new Exception('b');return [$a,$b,$c,$d];}}
$GLOBALS['f7']=function(?float $a,$b='d',?string $c=null){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b,$c];};
t(function(){$v0=true;$r=(function()use(&$v0){$f='C1::m';return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func('C1::m');return $r;});
t(function(){$r=C1::m(...[new ArrayObject([1])],...[]);return $r;});
t(function(){$r=(function(){$f='C6::m';return $f(...[false,7,1],...['b'=>'x']);})();return $r;});
t(function(){$r=(function(){$f='f5';return $f(...['5 apples',[1],'z'=>1,'b'=>'5 apples']);})();return $r;});
t(function(){$v0='1.5';$r=array_map('C1::m',[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func('f5','x','x');return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(null,[1],[1]);})();return $r;});
t(function(){$r=f5(...[],...[]);return $r;});
t(function(){$r=call_user_func('f4',false);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f3'],[]);return $r;});
t(function(){$r=call_user_func_array('C6::m',[0,null]);return $r;});
t(function(){$v0='5 apples';$v1='5 apples';$r=call_user_func_array('C6::m',[&$v0,&$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0='1.5';$v1=[1];$v3=[1];$r=call_user_func('f4',$v0,$v1,new ArrayObject([1]),$v3);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v3];});
t(function(){$v0='1.5';$v1=[];$v2=[1];$v3='x';$r=call_user_func_array('f5',[$v0,$v1,$v2,$v3]);return $r;});
t(function(){$r=call_user_func($GLOBALS['f7'],[1],new ArrayObject([1]));return $r;});
t(function(){$w0=2.5;$w1=false;$r=call_user_func_array('C1::m',['a'=>$w0,'c'=>$w1]);return $r;});
t(function(){$r=f4(z:'5',b:new ArrayObject([1]));return $r;});
t(function(){$w0=[];$w1=1;$w2=false;$r=call_user_func_array($GLOBALS['f7'],['a'=>&$w0,'z'=>&$w1,'c'=>&$w2]);return $r;});
t(function(){$r=f5(...)();return $r;});
t(function(){$v0=null;$w0=2.5;$w1=1;$r=array_map($GLOBALS['f3'],[$v0]);return $r;});
t(function(){$v0=7;$v1='1.5';$v2='5 apples';$w0=false;$w1='1.5';$w3=[];$r=call_user_func_array(new C2,[&$v0,&$v1,&$v2,'b'=>&$w0,'y'=>&$w1,'z'=>new ArrayObject([1]),'a'=>&$w3]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1,$w3];});
t(function(){$r=call_user_func_array('f5',[[],'x',2.5,'b'=>2.5,'a'=>0]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(...['1.5','5 apples'],...[]);})();return $r;});
t(function(){$v0='5';$r=(function()use(&$v0){$f=$GLOBALS['f3'];return $f(...[$v0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func($GLOBALS['f0'],'5');return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(...[2.5,1,'x',false],...['b'=>0]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f0'],[false,[],'b'=>'5']);return $r;});
t(function(){$r=call_user_func_array(new C2,[false,'b'=>false,'a'=>1]);return $r;});
t(function(){$v0='x';$w0=1;$w1=7;$w2='1.5';$r=call_user_func_array('C1::m',[&$v0,'z'=>&$w0,'y'=>&$w1,'a'=>&$w2,'b'=>new ArrayObject([1])]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2];});
t(function(){$r=(function(){$f='f5';return $f(...['5']);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f();})();return $r;});
t(function(){$v0='1.5';$v1='5';$v2='5 apples';$r=call_user_func_array($GLOBALS['f7'],[&$v0,&$v1,&$v2]);return $r;});
t(function(){$r=call_user_func('C6::m',new ArrayObject([1]));return $r;});
t(function(){$r=C1::m(...[2.5],...['c'=>'5']);return $r;});
t(function(){$v0='5 apples';$w0='1.5';$r=(function()use(&$v0,&$w0){$f='C1::m';return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=call_user_func_array($GLOBALS['f3'],[new ArrayObject([1])]);return $r;});
t(function(){$r=(function(){$f='C1::m';return $f(...['5 apples',new ArrayObject([1])],...[]);})();return $r;});
t(function(){$r=(function(){$f='f4';return $f(...['5'],...['c'=>[],'a'=>null,'b'=>2.5]);})();return $r;});
t(function(){$v0='x';$w0='5 apples';$w1=[1];$w2=false;$w3='x';$r=array_map('C1::m',[$v0]);return $r;});
