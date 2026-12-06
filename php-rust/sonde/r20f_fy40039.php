<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

function f0(bool $a=false,string|float $b='d',$c='d',int|string $d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}
function f1($a,?float $b,int|float $c,int|float ...$d){array_pop($d);$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}
class C2{function __invoke(int|string $a,bool ...$b){array_pop($b);$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
class C3{static function m(int $a=3,string|float &$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$b='M';return [$a,$b];}}
class C4{function __invoke(...$a){$a=['s'=>1];$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a];}}
$GLOBALS['f5']=fn(int|float $a,bool ...$b)=>[$a,$b];
function f6(array $a,string $b,float|string $c=1.5,int|float ...$d){$d=['s'=>1];$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);throw new Exception('b');return [$a,$b,$c,$d];}
class C7{function m(bool &$a=false,...$b){array_pop($b);$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);throw new Exception('b');return [$a,$b];}}
t(function(){$r=call_user_func_array(new C4,[]);return $r;});
t(function(){$r=call_user_func(new C4);return $r;});
t(function(){$r=call_user_func_array(new C4,[]);return $r;});
t(function(){$r=call_user_func('f6',0,[]);return $r;});
t(function(){$v0='5';$v1=1;$v2=0;$w0=[];$w1='5 apples';$w2=true;$w3=[];$r=(function()use(&$v0,&$v1,&$v2,&$w0,&$w1,&$w2,&$w3){$f='f6';return $f($v0,$v1,$v2);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1,$w2,$w3];});
t(function(){$v0='x';$v1=null;$w0=[1];$r=call_user_func_array('f1',[&$v0,&$v1,'z'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$r=call_user_func('f6');return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(...[0],...['a'=>false,'y'=>[1]]);})();return $r;});
t(function(){$v0='5';$r=call_user_func('f6',$v0);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f5'],['1.5']);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(...[],...['a'=>true]);})();return $r;});
t(function(){$r=call_user_func_array('f0',[[],'c'=>new ArrayObject([1]),'d'=>0,'z'=>[1]]);return $r;});
t(function(){$v0='1.5';$r=array_map(new C2,[$v0]);return $r;});
t(function(){$v0='5';$r=(function()use(&$v0){$f=new C2;return $f($v0);})();return $r;});
t(function(){$r=(function(){$f='f6';return $f('x',1,[]);})();return $r;});
t(function(){$v0='5';$v1=[];$v2=false;$r=(function()use(&$v0,&$v1,&$v2){$f=$GLOBALS['f5'];return $f(...[&$v0,&$v1,&$v2],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=call_user_func_array(new C4,[]);return $r;});
t(function(){$r=(function(){$f='f0';return $f();})();return $r;});
t(function(){$v0='5 apples';$v1='5 apples';$r=(function()use(&$v0,&$v1){$f='C3::m';return $f(...[&$v0,&$v1]);})();return $r;});
t(function(){$r=(function(){$f=new C2;return $f(...['a'=>1]);})();return $r;});
t(function(){$r=call_user_func_array(new C2,[1,new ArrayObject([1]),2.5,'a'=>7]);return $r;});
t(function(){$w0=7;$r=(new C7)->m(...['a'=>&$w0]);return $r;});
t(function(){$r=call_user_func_array('f6',['a'=>7,'c'=>'x','b'=>true,'a'=>'5 apples']);return $r;});
t(function(){$w0=[];$w1=null;$w2='5 apples';$r=f6(a:$w0,c:$w1,b:$w2);return $r;});
t(function(){$r=(function(){$f='f6';return $f(...[],...[]);})();return $r;});
t(function(){$v0=2.5;$w0=7;$w1=true;$w2='5 apples';$r=f1(...[$v0],...['b'=>$w0,'a'=>$w1,'c'=>$w2]);return $r;});
t(function(){$r=f6(...[[1],'5']);return $r;});
t(function(){$r=call_user_func_array('f1',[2.5,new ArrayObject([1]),true,[],false]);return $r;});
t(function(){$r=f1(...)([1],true,[]);return $r;});
t(function(){$r=(function(){$f=[new C7,'m'];return $f(...[]);})();return $r;});
t(function(){$v0=true;$w0='5';$r=(function()use(&$v0,&$w0){$f=new C2;return $f(...[$v0,'a'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=call_user_func_array('f6',['5 apples']);return $r;});
t(function(){$r=(function(){$f='f0';return $f(...[null,false],...[]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f5'],[]);return $r;});
t(function(){$v1=7;$v2=true;$v3='1.5';$v4=false;$r=f1(new ArrayObject([1]),$v1,$v2,$v3,$v4);return $r;});
t(function(){$r=call_user_func_array('f6',['a'=>false,'b'=>2.5]);return $r;});
t(function(){$r=(function(){$f='f6';return $f(...['5',false]);})();return $r;});
t(function(){$v0=true;$v1=1;$v2=1;$v3=[];$r=(function()use(&$v0,&$v1,&$v2,&$v3){$f='f0';return $f($v0,$v1,$v2,$v3);})();return $r;});
t(function(){$r=(function(){$f='f6';return $f();})();return $r;});
t(function(){$r=call_user_func_array(new C4,[]);return $r;});
