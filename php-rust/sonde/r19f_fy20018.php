<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

$GLOBALS['f0']=function(array $a=[9],$b,float|string $c,float $d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];};
class C1{public $v;function __construct(Traversable|array $a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a];}}
function f2(bool &$a,bool $b=false,?float $c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}
$GLOBALS['f3']=fn(?string $a)=>[$a];
class C4{function __invoke(?string $a,bool $b=false){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
function f5(float $a=2.5){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}
function f6(float &$a,int|float $b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$a='M';return [$a,$b];}
$GLOBALS['f7']=fn(?string $a,$b,Traversable|array ...$c)=>[$a,$b,$c];
t(function(){$v0=7;$w0='5';$r=(new C1(...[$v0,'z'=>$w0]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=call_user_func($GLOBALS['f3'],false);return $r;});
t(function(){$r=f5(...[[1],0,0,'a'=>'1.5']);return $r;});
t(function(){$v0=[1];$w0=[1];$r=call_user_func_array('f2',[$v0,'c'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=(new C1(...[],...[]))->v;return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f0'],[]);return $r;});
t(function(){$r=(function(){$f=new C4;return $f(...['5 apples'],...[]);})();return $r;});
t(function(){$v0=7;$r=array_map('f5',[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func('f6',true,false);return $r;});
t(function(){$v0=false;$v1=true;$r=(function()use(&$v0,&$v1){$f='f5';return $f($v0,$v1);})();return $r;});
t(function(){$r=call_user_func_array(new C4,['b'=>false,'a'=>'5 apples']);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f();})();return $r;});
t(function(){$v0='x';$v1='1.5';$w0='x';$w1=2.5;$w2=2.5;$w3=null;$r=call_user_func_array($GLOBALS['f0'],[$v0,$v1,new ArrayObject([1]),new ArrayObject([1]),'a'=>$w0,'d'=>$w1,'b'=>$w2,'c'=>$w3]);return $r;});
t(function(){$v0='x';$v1=[1];$w0='x';$w1=null;$w2=[1];$r=(function()use(&$v0,&$v1,&$w0,&$w1,&$w2){$f='f2';return $f(...[$v0,$v1,'a'=>$w0,'c'=>$w1,'b'=>$w2]);})();return $r;});
t(function(){$v0=[];$v1='5 apples';$r=(function()use(&$v0,&$v1){$f=new C4;return $f(...[&$v0,&$v1],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...[null]);})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f0'],'5',new ArrayObject([1]));return $r;});
t(function(){$r=f5(0);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f0'],[false,1,'5 apples',[1]]);return $r;});
t(function(){$r=call_user_func_array('f5',[null,'a'=>7]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(...[]);})();return $r;});
t(function(){$v0=1;$r=(function()use(&$v0){$f=$GLOBALS['f3'];return $f($v0);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(...['5','a'=>0]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...[],...['a'=>[1]]);})();return $r;});
t(function(){$r=(function(){$f=new C4;return $f(...[0,null],...[]);})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f3']);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f('1.5','5 apples',[1],true,0);})();return $r;});
t(function(){$w0=0;$r=call_user_func_array($GLOBALS['f3'],['a'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$w0=false;$r=(function()use(&$w0){$f=$GLOBALS['f3'];return $f(...['a'=>$w0]);})();return $r;});
t(function(){$v0=1;$v1='5';$w0=7;$w1=[];$w2=false;$r=call_user_func('f2',$v0,$v1);return $r;});
t(function(){$v0=null;$v1=1;$r=(function()use(&$v0,&$v1){$f='f2';return $f(...[$v0,$v1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(function(){$f='f6';return $f();})();return $r;});
t(function(){$w0='5';$r=(new C1(...[],...['a'=>$w0]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=call_user_func_array($GLOBALS['f0'],['5 apples']);return $r;});
t(function(){$r=call_user_func($GLOBALS['f7']);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...[[1]]);})();return $r;});
t(function(){$r=f6(...)(null,'1.5');return $r;});
t(function(){$v0=0;$r=call_user_func_array('f2',[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$w0=[];$w1=false;$r=(function()use(&$w0,&$w1){$f=$GLOBALS['f7'];return $f();})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$r=array_map($GLOBALS['f7'],[2.5]);return $r;});
