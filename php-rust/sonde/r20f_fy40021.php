<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

$GLOBALS['f0']=function(?float ...$a){$a['k']=5;$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);throw new Exception('b');return [$a];};
function f1(float $a,mixed $b=null,mixed $c,?int $d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}
class C2{function __invoke(int &$a,?float $b,$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
class C3{public $v;function __construct(float|string $a=1.5,float|string $b=1.5,...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c];}}
function f4(float|string $a,int $b,?float $c=null,float|string ...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}
class C5{function m(?int &$a,int $b=3,bool ...$c){array_pop($c);$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);throw new Exception('b');$a='M';return [$a,$b,$c];}}
function f6(string|float ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}
class C7{function m(string|float $a='d',?int $b=null,&$c,int|float ...$d){$d=array_merge($d,['q'=>3]);$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b,$c,$d];}}
t(function(){$r=(new C7)->m(new ArrayObject([1]),'x',b:'x',c:'5 apples',z:[1]);return $r;});
t(function(){$r=f6(...)();return $r;});
t(function(){$r=call_user_func([new C7,'m'],7,'x');return $r;});
t(function(){$v1=true;$v2='5';$w0=[];$w1=7;$r=f4(new ArrayObject([1]),$v1,$v2,a:$w0,c:$w1);return $r;});
t(function(){$r=f4(1,false);return $r;});
t(function(){$v0=0;$v1=2.5;$v2=null;$v3=true;$w0='x';$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$w0){$f=[new C7,'m'];return $f(...[&$v0,&$v1,&$v2,&$v3],...['b'=>&$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$w0];});
t(function(){$v0=true;$v1=7;$r=call_user_func([new C5,'m'],$v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=call_user_func($GLOBALS['f0'],2.5);return $r;});
t(function(){$r=f4(...)('1.5');return $r;});
t(function(){$r=(new C3(7,'1.5','5 apples'))->v;return $r;});
t(function(){$r=call_user_func(new C2);return $r;});
t(function(){$v0='5';$v1='x';$v2=7;$v4=0;$w0='5 apples';$w1=true;$w2=0;$r=call_user_func('f1',$v0,$v1,$v2,new ArrayObject([1]),$v4);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v4,$w0,$w1,$w2];});
t(function(){$r=call_user_func_array($GLOBALS['f0'],['a'=>false]);return $r;});
t(function(){$r=(function(){$f=new C2;return $f(...[]);})();return $r;});
t(function(){$r=(function(){$f='f6';return $f(...[],...[]);})();return $r;});
t(function(){$v0=[1];$v1='1.5';$r=call_user_func([new C5,'m'],$v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0='5 apples';$v1=true;$w0=false;$r=(new C3($v0,$v1,a:$w0))->v;return $r;});
t(function(){$v0=false;$w0='1.5';$r=call_user_func($GLOBALS['f0'],$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=(function(){$f=new C2;return $f(...[],...['a'=>'1.5']);})();return $r;});
t(function(){$r=(function(){$f=[new C5,'m'];return $f(...[false,1],...[]);})();return $r;});
t(function(){$v0=[];$v1=0;$r=(function()use(&$v0,&$v1){$f='f4';return $f($v0,$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=f1(...)('x','1.5',[1]);return $r;});
t(function(){$v0=0;$v1=[1];$v2=false;$r=(function()use(&$v0,&$v1,&$v2){$f='f4';return $f(...[$v0,$v1,$v2],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$w0=0;$w1='5';$w2=0;$r=(function()use(&$w0,&$w1,&$w2){$f=new C2;return $f(...[],...['c'=>$w0,'a'=>$w1,'b'=>$w2]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2];});
t(function(){$v0=null;$r=(function()use(&$v0){$f=new C2;return $f(...[$v0],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0='1.5';$v1='5 apples';$v2='1.5';$r=f4($v0,$v1,$v2);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=f6(...[],...[]);return $r;});
t(function(){$v0=true;$v1=[1];$r=(function()use(&$v0,&$v1){$f=new C2;return $f(...[&$v0,&$v1],...[]);})();return $r;});
t(function(){$r=(new C3(...[2.5],...[]))->v;return $r;});
t(function(){$r=call_user_func_array('f1',[new ArrayObject([1]),false,'d'=>[],'a'=>[],'b'=>0,'c'=>2.5]);return $r;});
t(function(){$v0=false;$r=(function()use(&$v0){$f=[new C7,'m'];return $f(...[&$v0],...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f();})();return $r;});
t(function(){$r=call_user_func_array('f4',[]);return $r;});
t(function(){$v0=2.5;$w0='5';$w1=1;$w2=null;$r=(function()use(&$v0,&$w0,&$w1,&$w2){$f='f4';return $f(...[$v0,'y'=>$w0,'a'=>$w1,'b'=>$w2]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2];});
t(function(){$w0=7;$w1=true;$w2='5 apples';$w3='5';$r=f1(...)();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2,$w3];});
t(function(){$r=(function(){$f='f6';return $f(...['z'=>'1.5']);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f();})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(...[],...['z'=>[]]);})();return $r;});
t(function(){$v0=1;$v2='5 apples';$r=call_user_func_array('f4',[&$v0,new ArrayObject([1]),&$v2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v2];});
t(function(){$r=call_user_func([new C7,'m'],2.5,0,7);return $r;});
