<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

class C0{function m(bool $a=false,float $b,float $c=2.5){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
function f1(float|string $a=1.5,array $b,string $c,Traversable|array &$d=[]){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$d='M';yield [$a,$b,$c,$d];}
$GLOBALS['f2']=fn($a='d',Traversable|array $b,int|float $c=1,float &$d)=>[$a,$b,$c,$d];
class C3{function m(self|float $a=2.5){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}}
class C4{function __invoke($a,float $b,?int ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
$GLOBALS['f5']=function(string $a,?int $b,array &$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];};
class C6{public $v;function __construct(?float $a=null,string $b,$c,array $d=[9]){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c,$d];}}
function f7(?float $a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}
t(function(){$r=call_user_func_array([new C0,'m'],[2.5,true,1]);return $r;});
t(function(){$r=call_user_func_array(new C4,[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(...[1,1,null,null,2.5,'b'=>1,'a'=>'1.5','c'=>'x']);})();return $r;});
t(function(){$r=(new ReflectionClass('C6'))->newInstanceArgs(['1.5'])->v;return $r;});
t(function(){$r=(function(){$f=new C4;return $f(...['5',null],...['y'=>[],'b'=>'x','a'=>'1.5']);})();return $r;});
t(function(){$r=(function(){$f='f7';return $f();})();return $r;});
t(function(){$r=(new C3)->m(...[],...[]);return $r;});
t(function(){$r=call_user_func($GLOBALS['f2'],7,2.5);return $r;});
t(function(){$r=call_user_func_array('f7',[[1]]);return $r;});
t(function(){$v0=[1];$v1=2.5;$w0=[];$w1='5 apples';$w2=0;$w3='x';$r=call_user_func_array($GLOBALS['f2'],[$v0,$v1,'d'=>$w0,'a'=>$w1,'b'=>$w2,'c'=>$w3]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1,$w2,$w3];});
t(function(){$v0=[1];$v1=[];$v2='5 apples';$v3=null;$w1='5 apples';$r=(new C6(...[$v0,$v1,$v2,$v3,'c'=>new ArrayObject([1]),'d'=>$w1]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$w1];});
t(function(){$v0=true;$v1='5';$v2=1;$r=(function()use(&$v0,&$v1,&$v2){$f=$GLOBALS['f2'];return $f(...[$v0,$v1,$v2]);})();return $r;});
t(function(){$r=(new ReflectionClass('C6'))->newInstanceArgs([true,[],false,null])->v;return $r;});
t(function(){$v0=0;$v1=[];$v2=7;$w0='5';$w1='1.5';$w2=7;$r=(new C6(...[$v0,$v1,$v2,'a'=>$w0,'d'=>$w1,'b'=>$w2]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1,$w2];});
t(function(){$r=(new C3)->m(...[],...[]);return $r;});
t(function(){$r=call_user_func_array('f1',['5',0]);return $r;});
t(function(){$r=array_map('f1',[true]);return $r;});
t(function(){$r=call_user_func_array([new C3,'m'],[]);return $r;});
t(function(){$v0=false;$v1=[1];$v2=true;$v3='5 apples';$r=(new C6(...[&$v0,&$v1,&$v2,&$v3]))->v;return $r;});
t(function(){$v0=false;$r=(new C6($v0))->v;return $r;});
t(function(){$r=(new C6(1,2.5,[1],d:null))->v;return $r;});
t(function(){$v0='1.5';$v1=0;$w0=1;$w1=0;$w2='1.5';$r=(function()use(&$v0,&$v1,&$w0,&$w1,&$w2){$f=$GLOBALS['f5'];return $f($v0,$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1,$w2];});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(...['a'=>'x','b'=>'5','c'=>new ArrayObject([1]),'a'=>true,'d'=>new ArrayObject([1])]);})();return $r;});
t(function(){$r=call_user_func(new C4,'1.5',2.5);return $r;});
t(function(){$r=array_map([new C0,'m'],[[]]);return $r;});
t(function(){$v0=0;$v1='1.5';$v2=0;$v3=[];$w0='5';$w1=[];$w2='5 apples';$w3='5';$r=call_user_func_array($GLOBALS['f2'],[&$v0,&$v1,&$v2,&$v3,'a'=>&$w0,'d'=>&$w1,'b'=>&$w2,'c'=>&$w3]);return $r;});
t(function(){$r=call_user_func(new C4);return $r;});
t(function(){$v0=false;$w0=7;$w1='5';$r=(new C0)->m(...[$v0],...['a'=>$w0,'c'=>$w1]);return $r;});
t(function(){$r=f7(...)();return $r;});
t(function(){$r=(new C6(...[7,null,'b'=>[1],'d'=>[1]]))->v;return $r;});
t(function(){$v0=1;$w0=7;$w1=2.5;$r=(new C3)->m(...[&$v0,'a'=>&$w0,'y'=>&$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$r=call_user_func($GLOBALS['f5']);return $r;});
t(function(){$r=(new ReflectionClass('C6'))->newInstanceArgs([7,[1],'5 apples'])->v;return $r;});
t(function(){$v0='5';$v1=false;$v2=7;$w0=false;$w1='5 apples';$w2=false;$r=(new C6(...[&$v0,&$v1,&$v2,'d'=>&$w0,'c'=>&$w1,'b'=>&$w2]))->v;return $r;});
t(function(){$r=(new ReflectionClass('C6'))->newInstanceArgs([new ArrayObject([1]),null,0,[1]])->v;return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f5'],[2.5,[1],null]);return $r;});
t(function(){$v0='1.5';$v1='5 apples';$v2=1;$w0=[];$w1=2.5;$r=(function()use(&$v0,&$v1,&$v2,&$w0,&$w1){$f=new C4;return $f(...[&$v0,&$v1,&$v2],...['a'=>&$w0,'b'=>&$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1];});
t(function(){$v0='5 apples';$v1='x';$w0=1;$w1=7;$r=call_user_func($GLOBALS['f2'],$v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$w0=2.5;$r=call_user_func_array([new C3,'m'],['a'=>$w0]);return $r;});
t(function(){$v0=[];$v1=0;$v2=1;$r=call_user_func([new C0,'m'],$v0,$v1,$v2);return $r;});
