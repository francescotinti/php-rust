<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

$GLOBALS['f0']=function(Traversable|array ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];};
class C1{public $v;function __construct($a,float|string &$b=1.5,float ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c];}}
class C2{function m(array $a,float $b=2.5){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
$GLOBALS['f3']=function(mixed ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a];};
function f4(Traversable|array $a,string &$b,float|string $c=1.5,int|float ...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$b='M';return [$a,$b,$c,$d];}
$GLOBALS['f5']=function($a='d',array &$b=[9]){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b];};
function f6(string $a,?int &$b,float $c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$b='M';return [$a,$b,$c];}
class C7{function __invoke(array $a,float $b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
t(function(){$r=call_user_func_array($GLOBALS['f3'],['a'=>'x']);return $r;});
t(function(){$v0='5';$v1=7;$v2='5';$v3=[];$r=(new C1(...[$v0,$v1,$v2,$v3]))->v;return $r;});
t(function(){$v0=1;$w0=[1];$w1=[];$r=(function()use(&$v0,&$w0,&$w1){$f=[new C2,'m'];return $f(...[&$v0,new ArrayObject([1]),'b'=>&$w0,'a'=>&$w1]);})();return $r;});
t(function(){$v0=[];$v1=[];$r=(function()use(&$v0,&$v1){$f=$GLOBALS['f5'];return $f(...[$v0,$v1],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$w0=null;$r=(new C1(...['a'=>&$w0]))->v;return $r;});
t(function(){$v0=1;$v1='5';$r=(new C1(...[&$v0,&$v1]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(new C1(...[true,false],...[]))->v;return $r;});
t(function(){$v0=0;$v1='1.5';$r=call_user_func_array(new C7,[$v0,$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=call_user_func_array($GLOBALS['f5'],['1.5','b'=>'1.5','a'=>2.5]);return $r;});
t(function(){$r=call_user_func('f4',2.5);return $r;});
t(function(){$r=call_user_func_array([new C2,'m'],[[1],'a'=>2.5,'a'=>0]);return $r;});
t(function(){$r=(new C1(...[]))->v;return $r;});
t(function(){$r=call_user_func_array('f4',['a'=>'5 apples']);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(...[]);})();return $r;});
t(function(){$v1=null;$r=call_user_func_array($GLOBALS['f3'],[new ArrayObject([1]),&$v1]);return $r;});
t(function(){$w0=true;$w1=2.5;$w2=1;$r=(function()use(&$w0,&$w1,&$w2){$f='f6';return $f(...[],...['c'=>&$w0,'a'=>&$w1,'b'=>&$w2]);})();return $r;});
t(function(){$v0=true;$v1=[1];$r=f6($v0,$v1,new ArrayObject([1]));return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(new C1('x',null,a:true))->v;return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f0'],[]);return $r;});
t(function(){$v0='5 apples';$v1=2.5;$r=(new C2)->m(...[$v0,$v1]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f0'],[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(...[0,[1]]);})();return $r;});
t(function(){$r=(function(){$f=new C7;return $f(...[2.5,'5 apples']);})();return $r;});
t(function(){$r=(new C2)->m(...['5 apples','5 apples'],...[]);return $r;});
t(function(){$v0=false;$v1='1.5';$v2=[1];$v3=2.5;$w0=0;$w1=7;$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$w0,&$w1){$f='f6';return $f(...[$v0,$v1,$v2,$v3,'c'=>$w0,'a'=>$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$w0,$w1];});
t(function(){$r=f4(...)('5',null,false,0,'1.5');return $r;});
t(function(){$r=call_user_func([new C2,'m'],'x',[1]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f();})();return $r;});
t(function(){$v0='5 apples';$v1=7;$v2=false;$v3=0;$r=(function()use(&$v0,&$v1,&$v2,&$v3){$f=new C7;return $f($v0,$v1,$v2,$v3);})();return $r;});
t(function(){$r=(new C2)->m(...['5'],...['a'=>'5']);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func_array([new C2,'m'],['5 apples',7,'b'=>[1],'a'=>'5']);return $r;});
t(function(){$v0=true;$v1='1.5';$w0='x';$w1=2.5;$r=call_user_func_array($GLOBALS['f5'],[&$v0,&$v1,'a'=>&$w0,'b'=>&$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$r=call_user_func_array($GLOBALS['f3'],[]);return $r;});
t(function(){$r=call_user_func([new C2,'m'],'5',new ArrayObject([1]));return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f3'],[]);return $r;});
t(function(){$r=f6('x',new ArrayObject([1]),0);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f();})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f0'],[]);return $r;});
