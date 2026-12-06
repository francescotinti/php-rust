<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

$GLOBALS['f0']=fn(float|string $a,bool $b=false,?int $c=null,string $d)=>[$a,$b,$c,$d];
$GLOBALS['f1']=function(array $a=[9],mixed $b,$c='d'){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];};
class C2{function __invoke(int|float $a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}}
$GLOBALS['f3']=function($a,$b='d',string|float $c='d',$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];};
function f4($a,int $b,?float $c=null,float &$d=2.5){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$d='M';return [$a,$b,$c,$d];}
function f5(array $a=[9]){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}
$GLOBALS['f6']=function(int $a=3,$b='d'){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];};
class C7{function __invoke(string|float $a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}}
t(function(){$r=call_user_func_array(new C2,[]);return $r;});
t(function(){$w0=7;$r=(function()use(&$w0){$f='f5';return $f();})();return $r;});
t(function(){$r=(function(){$f=new C2;return $f(...[],...['a'=>false]);})();return $r;});
t(function(){$r=call_user_func_array(new C7,['a'=>7]);return $r;});
t(function(){$r=(function(){$f=new C7;return $f();})();return $r;});
t(function(){$r=(function(){$f=new C2;return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f1'],[null,'x',true,'b'=>null,'c'=>false,'a'=>false]);return $r;});
t(function(){$r=call_user_func(new C7,[]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f0'],[]);return $r;});
t(function(){$v0=[1];$v1=null;$v2=7;$r=(function()use(&$v0,&$v1,&$v2){$f=$GLOBALS['f0'];return $f(...[$v0,$v1,$v2],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$v0=null;$w0=false;$r=call_user_func_array('f5',[$v0,'a'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=call_user_func_array(new C2,[]);return $r;});
t(function(){$v0='5 apples';$v1=null;$v2='5';$r=call_user_func_array($GLOBALS['f0'],[$v0,$v1,$v2]);return $r;});
t(function(){$w0=null;$w1='x';$r=call_user_func($GLOBALS['f6'],new ArrayObject([1]));return $r;});
t(function(){$r=(function(){$f=new C2;return $f(...[],...[]);})();return $r;});
t(function(){$r=f5(...[new ArrayObject([1])],...[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(1,7,false);})();return $r;});
t(function(){$v0=0;$v1='5';$v2=7;$v3=true;$w0=2.5;$w1=null;$w2='5 apples';$w3=null;$r=call_user_func_array($GLOBALS['f0'],[&$v0,&$v1,&$v2,&$v3,'c'=>&$w0,'a'=>&$w1,'b'=>&$w2,'d'=>&$w3]);return $r;});
t(function(){$v1='1.5';$v2=true;$v3='5 apples';$r=call_user_func_array('f4',[new ArrayObject([1]),&$v1,&$v2,&$v3]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(1);})();return $r;});
t(function(){$v0='5';$v1=null;$w1=1;$r=(function()use(&$v0,&$v1,&$w1){$f=$GLOBALS['f6'];return $f(...[&$v0,&$v1,'a'=>new ArrayObject([1]),'b'=>&$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w1];});
t(function(){$r=f4(...)([],'5 apples',new ArrayObject([1]));return $r;});
t(function(){$r=(function(){$f=new C2;return $f();})();return $r;});
t(function(){$r=call_user_func(new C7);return $r;});
t(function(){$r=call_user_func_array(new C7,[new ArrayObject([1])]);return $r;});
t(function(){$v0='5 apples';$r=call_user_func_array(new C2,[&$v0]);return $r;});
t(function(){$r=f5(...[],...[]);return $r;});
t(function(){$v0=[1];$w0='5 apples';$w1='x';$w2=7;$w3=0;$w4='5';$r=(function()use(&$v0,&$w0,&$w1,&$w2,&$w3,&$w4){$f='f4';return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2,$w3,$w4];});
t(function(){$v0=2.5;$v1='x';$v2=7;$r=f4(...[&$v0,&$v1,&$v2],...[]);return $r;});
t(function(){$v0='5 apples';$r=f5(...)($v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(...['1.5',2.5,'a'=>null]);})();return $r;});
t(function(){$r=(function(){$f='f4';return $f(...[]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f6'],['x',[],'a'=>2.5,'b'=>2.5]);return $r;});
t(function(){$r=(function(){$f=new C2;return $f(...[],...['a'=>'5 apples','a'=>1,'z'=>[]]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(...[false,'5'],...['b'=>[1]]);})();return $r;});
t(function(){$r=f5(...)();return $r;});
t(function(){$r=array_map($GLOBALS['f6'],[null]);return $r;});
t(function(){$v0=1;$v1=[];$w0=null;$r=call_user_func_array($GLOBALS['f6'],[&$v0,&$v1,'b'=>&$w0]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(null,false,true,2.5);})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f1']);return $r;});
