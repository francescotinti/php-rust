<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

class C0{function m(int|string $a=4,float|string &$b,int|float $c,float|string $d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}}
$GLOBALS['f1']=fn(Traversable|array $a=[],array &$b,?float ...$c)=>[$a,$b,$c];
function f2(?int $a,int $b=3){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}
class C3{static function m(float $a=2.5,&$b,int|string $c,...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$b='M';return [$a,$b,$c,$d];}}
$GLOBALS['f4']=fn(mixed $a=null,float $b,$c='d',?int $d)=>[$a,$b,$c,$d];
class C5{function m($a='d',$b,$c='d'){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
function f6(string $a,$b,?string $c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}
class C7{function m($a,?float $b=null,self|float $c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
t(function(){$r=(new C7)->m(null,[],false);return $r;});
t(function(){$w0=1;$w1=null;$w2=7;$w3='5';$r=C3::m(a:$w0,a:$w1,b:$w2,c:$w3);return $r;});
t(function(){$w0=true;$r=(function()use(&$w0){$f=[new C5,'m'];return $f(...['a'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$v0=1;$v1=true;$v2=[1];$v3='5';$w0=0;$w1='5';$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$w0,&$w1){$f=[new C0,'m'];return $f(...[$v0,$v1,$v2,$v3],...['b'=>$w0,'a'=>$w1]);})();return $r;});
t(function(){$r=(new C0)->m(...[]);return $r;});
t(function(){$r=(function(){$f='f2';return $f(...[0,true],...['b'=>'x']);})();return $r;});
t(function(){$r=call_user_func([new C7,'m'],[1],'5 apples',new ArrayObject([1]),[]);return $r;});
t(function(){$r=(new C0)->m(...[[],'1.5',new ArrayObject([1]),2.5,'5 apples','1.5'],...['d'=>7,'a'=>'1.5','c'=>'5 apples','b'=>'5 apples']);return $r;});
t(function(){$v0='1.5';$v1=[1];$r=(function()use(&$v0,&$v1){$f=[new C0,'m'];return $f(...[$v0,$v1],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=call_user_func($GLOBALS['f4'],[1]);return $r;});
t(function(){$v0='x';$v1=false;$v2=0;$r=call_user_func_array([new C5,'m'],[&$v0,&$v1,&$v2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=array_map($GLOBALS['f1'],[[]]);return $r;});
t(function(){$r=f2(...[],...[]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f1'],[7,'b'=>new ArrayObject([1])]);return $r;});
t(function(){$v0=true;$v1='5 apples';$w0=null;$w1=false;$w2='x';$w3=[];$r=(function()use(&$v0,&$v1,&$w0,&$w1,&$w2,&$w3){$f=[new C0,'m'];return $f(...[$v0,$v1],...['b'=>$w0,'z'=>$w1,'d'=>$w2,'c'=>$w3]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1,$w2,$w3];});
t(function(){$v0='5 apples';$v1=0;$r=call_user_func_array('C3::m',[&$v0,&$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0='1.5';$v1=false;$v2=true;$r=(function()use(&$v0,&$v1,&$v2){$f=$GLOBALS['f4'];return $f(...[$v0,$v1,$v2]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f();})();return $r;});
t(function(){$v0='5';$v1=1;$v2='1.5';$r=call_user_func('C3::m',$v0,$v1,$v2);return $r;});
t(function(){$r=call_user_func_array([new C7,'m'],[[],1,false,'b'=>'5 apples']);return $r;});
t(function(){$w0='5';$w1='x';$w2=7;$r=call_user_func([new C5,'m']);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(...[false],...['b'=>1,'z'=>false,'a'=>'1.5']);})();return $r;});
t(function(){$v0=[1];$v1='1.5';$v2=false;$v3=7;$w0=false;$w1=false;$w2='1.5';$r=call_user_func_array([new C7,'m'],[$v0,$v1,$v2,$v3,'b'=>$w0,'c'=>$w1,'a'=>$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$w0,$w1,$w2];});
t(function(){$r=call_user_func_array('C3::m',[]);return $r;});
t(function(){$r=(function(){$f='C3::m';return $f();})();return $r;});
t(function(){$r=(new C5)->m(2.5,[],7,b:1,a:true);return $r;});
t(function(){$r=(new C0)->m(...[1,1,1,2.5],...[]);return $r;});
t(function(){$r=call_user_func($GLOBALS['f4'],true,null);return $r;});
t(function(){$v0='5';$r=call_user_func_array('C3::m',[&$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=false;$v1='1.5';$w0=[];$r=(function()use(&$v0,&$v1,&$w0){$f='f2';return $f($v0,$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$r=call_user_func_array($GLOBALS['f1'],[]);return $r;});
t(function(){$v0='5 apples';$r=f2($v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=2.5;$v1=true;$v2=1;$w0=0;$w1=7;$r=C3::m($v0,$v1,$v2,b:$w0,a:$w1);return $r;});
t(function(){$r=call_user_func_array([new C5,'m'],[]);return $r;});
t(function(){$w0='5';$r=(function()use(&$w0){$f='f6';return $f(...[],...['c'=>&$w0]);})();return $r;});
t(function(){$r=f6(...[true,false,1]);return $r;});
t(function(){$v0=2.5;$v1=[];$v2=2.5;$v4=0;$w1='5';$r=C3::m(...[$v0,$v1,$v2,new ArrayObject([1]),$v4],...['a'=>new ArrayObject([1]),'c'=>$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v4,$w1];});
t(function(){$w0=true;$w1=[];$r=(new C5)->m(...['c'=>$w0,'b'=>$w1]);return $r;});
t(function(){$r=(new C0)->m(...[7,1,[],'x']);return $r;});
t(function(){$v0=[];$v1=[1];$v2='1.5';$v3=1;$w0=[1];$w1='5 apples';$r=(new C5)->m(...[$v0,$v1,$v2,$v3,'b'=>$w0,'a'=>$w1]);return $r;});
