<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

class C0{function m(int|float $a,...$b){array_pop($b);$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);throw new Exception('b');return [$a,$b];}}
function f1($a='d'){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a];}
$GLOBALS['f2']=fn(array $a,$b,&$c='d',...$d)=>[$a,$b,$c,$d];
class C3{function __invoke(?string $a,$b='d'){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
$GLOBALS['f4']=fn($a='d',string|float $b='d',int|float $c,int|string ...$d)=>[$a,$b,$c,$d];
class C5{static function m(string|float $a='d',float|string ...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
$GLOBALS['f6']=function(?float $a,string $b='s'){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];};
function f7($a='d',bool &...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b];}
t(function(){$r=(new C0)->m(...[],...[]);return $r;});
t(function(){$r=f1(...[]);return $r;});
t(function(){$v0=7;$v1=false;$r=call_user_func_array($GLOBALS['f6'],[&$v0,&$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0=null;$v1='1.5';$w0=true;$w1=[];$r=call_user_func_array(new C3,[&$v0,&$v1,'a'=>&$w0,'y'=>&$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$v0=0;$v1='5';$r=(function()use(&$v0,&$v1){$f=new C3;return $f($v0,$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$w0='1.5';$w1='5';$r=(function()use(&$w0,&$w1){$f=$GLOBALS['f2'];return $f(...['b'=>$w0,'a'=>$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$w1=null;$w2=[1];$r=(function()use(&$w1,&$w2){$f=[new C0,'m'];return $f(...[new ArrayObject([1]),'a'=>new ArrayObject([1]),'z'=>$w1,'a'=>$w2]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w1,$w2];});
t(function(){$r=call_user_func_array($GLOBALS['f6'],['5 apples',0]);return $r;});
t(function(){$w0='1.5';$w1=true;$r=call_user_func_array('f1',['y'=>$w0,'a'=>$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$v0=2.5;$w0='5 apples';$w1=false;$w2=null;$r=call_user_func_array(new C3,[&$v0,'b'=>&$w0,'y'=>&$w1,'a'=>&$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2];});
t(function(){$v0=1;$w0=false;$r=call_user_func($GLOBALS['f6'],$v0,new ArrayObject([1]));return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=call_user_func_array('f7',[]);return $r;});
t(function(){$r=call_user_func_array('C5::m',[7]);return $r;});
t(function(){$v0=0;$r=call_user_func($GLOBALS['f4'],$v0);return $r;});
t(function(){$v0=[1];$w0=2.5;$w1='x';$w2='x';$r=array_map(new C3,[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2];});
t(function(){$v0=true;$w0=2.5;$r=call_user_func_array('f7',[$v0,'a'=>$w0]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f6'],['1.5','5 apples',0]);return $r;});
t(function(){$r=call_user_func_array('f7',['z'=>'5 apples','y'=>'x','a'=>2.5]);return $r;});
t(function(){$r=call_user_func([new C0,'m'],[1]);return $r;});
t(function(){$v0=null;$v1='1.5';$w0=null;$w1='5 apples';$r=(function()use(&$v0,&$v1,&$w0,&$w1){$f=new C3;return $f($v0,$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(1);})();return $r;});
t(function(){$v0=false;$v1=false;$r=call_user_func($GLOBALS['f4'],$v0,$v1);return $r;});
t(function(){$v0='x';$r=(function()use(&$v0){$f=[new C0,'m'];return $f(...[&$v0],...[]);})();return $r;});
t(function(){$v0=[1];$v1=2.5;$r=(function()use(&$v0,&$v1){$f=new C3;return $f(...[&$v0,&$v1],...[]);})();return $r;});
t(function(){$v0=false;$v1=[];$v2=0;$w0='5';$r=f7($v0,$v1,$v2,z:$w0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0];});
t(function(){$w0='5 apples';$w1='x';$r=call_user_func_array(new C3,['a'=>$w0,'b'=>$w1]);return $r;});
t(function(){$v0=[1];$r=call_user_func_array($GLOBALS['f6'],[&$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(...[]);})();return $r;});
t(function(){$r=(function(){$f='f7';return $f(...[[],[1],1],...[]);})();return $r;});
t(function(){$v0=[];$v1='5 apples';$v2=0;$r=(function()use(&$v0,&$v1,&$v2){$f=$GLOBALS['f4'];return $f(...[$v0,$v1,$v2]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$v0=[1];$r=call_user_func_array($GLOBALS['f2'],[$v0]);return $r;});
t(function(){$r=(new C0)->m(...[],...['z'=>'1.5']);return $r;});
t(function(){$r=call_user_func_array('f1',[new ArrayObject([1]),'1.5','a'=>'x']);return $r;});
t(function(){$r=(function(){$f=new C3;return $f(...[]);})();return $r;});
t(function(){$v0='5';$r=array_map('C5::m',[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func('f1');return $r;});
t(function(){$v0='5';$v1=2.5;$v2='1.5';$r=(function()use(&$v0,&$v1,&$v2){$f=$GLOBALS['f2'];return $f(...[$v0,$v1,$v2]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(0);})();return $r;});
t(function(){$v0='5';$v1=2.5;$r=call_user_func('f7',$v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=call_user_func_array([new C0,'m'],[new ArrayObject([1])]);return $r;});
