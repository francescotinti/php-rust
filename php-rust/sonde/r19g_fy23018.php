<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

class C0{function __invoke(string $a,$b='d'){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
function f1(float &...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a];}
class C2{public $v;function __construct(int ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a];}}
$GLOBALS['f3']=fn(string $a='s',float $b,$c,int $d)=>[$a,$b,$c,$d];
class C4{function __invoke(&$a='d',$b,$c='d',int ...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$a='M';return [$a,$b,$c,$d];}}
class C5{function m(self|float $a,string ...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
class C6{public $v;function __construct(int|string $a,bool $b,$c='d',mixed ...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c,$d];}}
class C7{public $v;function __construct(?float ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a];}}
t(function(){$w0=7;$r=call_user_func_array(new C0,['b'=>$w0]);return $r;});
t(function(){$v0=[1];$w0=true;$r=call_user_func_array([new C5,'m'],[$v0,'a'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=call_user_func_array([new C5,'m'],['5 apples']);return $r;});
t(function(){$r=(new ReflectionClass('C6'))->newInstanceArgs(['5','x',[]])->v;return $r;});
t(function(){$r=(function(){$f='f1';return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f=[new C5,'m'];return $f(...[new ArrayObject([1])],...[]);})();return $r;});
t(function(){$r=f1();return $r;});
t(function(){$r=(new ReflectionClass('C6'))->newInstanceArgs(['5',7,[],'x',false])->v;return $r;});
t(function(){$r=call_user_func(new C0);return $r;});
t(function(){$r=f1(...[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f();})();return $r;});
t(function(){$w0='x';$r=(new C2(...['z'=>$w0]))->v;return $r;});
t(function(){$r=array_map($GLOBALS['f3'],['1.5']);return $r;});
t(function(){$v0=[1];$v1=[1];$r=(new C7(...[&$v0,&$v1],...[]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=call_user_func_array('f1',['z'=>7,'y'=>7]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f('x',null,'1.5','5');})();return $r;});
t(function(){$r=(new ReflectionClass('C7'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=call_user_func(new C4,null,'5 apples',1,0,2.5);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f3'],[1,0,'5',false,'z'=>new ArrayObject([1])]);return $r;});
t(function(){$r=call_user_func_array(new C4,[]);return $r;});
t(function(){$r=(new ReflectionClass('C7'))->newInstanceArgs([])->v;return $r;});
t(function(){$v0='x';$w0=null;$w1=0;$w2='5 apples';$w3=false;$r=(function()use(&$v0,&$w0,&$w1,&$w2,&$w3){$f=new C0;return $f(...[&$v0,'b'=>&$w0,'y'=>&$w1,'z'=>&$w2,'a'=>&$w3]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2,$w3];});
t(function(){$r=call_user_func('f1');return $r;});
t(function(){$r=call_user_func_array([new C5,'m'],[2.5,0]);return $r;});
t(function(){$v0='5 apples';$v1=false;$w0=null;$w1=true;$w2=[];$w3=0;$w4=0;$r=(function()use(&$v0,&$v1,&$w0,&$w1,&$w2,&$w3,&$w4){$f=new C4;return $f($v0,$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1,$w2,$w3,$w4];});
t(function(){$r=call_user_func_array(new C0,[]);return $r;});
t(function(){$w0=0;$w1=false;$w2=[1];$r=call_user_func(new C0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2];});
t(function(){$v0=2.5;$v1='1.5';$v2=2.5;$r=call_user_func_array($GLOBALS['f3'],[$v0,$v1,$v2]);return $r;});
t(function(){$r=(new ReflectionClass('C7'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=call_user_func_array(new C4,[true,[1],true,'c'=>0,'a'=>'5','b'=>new ArrayObject([1])]);return $r;});
t(function(){$r=f1(...[],...[]);return $r;});
t(function(){$v0='x';$r=(function()use(&$v0){$f=new C4;return $f(...[$v0,new ArrayObject([1])],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f=new C0;return $f();})();return $r;});
t(function(){$r=(new ReflectionClass('C6'))->newInstanceArgs([])->v;return $r;});
t(function(){$v0=false;$r=call_user_func_array('f1',[$v0]);return $r;});
t(function(){$w0='5';$r=call_user_func(new C0);return $r;});
t(function(){$v1=[];$w0=7;$r=call_user_func($GLOBALS['f3'],new ArrayObject([1]),$v1);return $r;});
t(function(){$r=call_user_func_array(new C4,[]);return $r;});
t(function(){$r=(new ReflectionClass('C2'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=f1(...[]);return $r;});
