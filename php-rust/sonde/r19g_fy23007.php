<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

class C0{function m(int ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}}
$GLOBALS['f1']=function(array ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];};
$GLOBALS['f2']=fn(string $a,?string $b,int|float ...$c)=>[$a,$b,$c];
$GLOBALS['f3']=function(bool $a=false,float $b,int|float ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b,$c];};
class C4{public $v;function __construct($a,float $b=2.5,?string ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c];}}
function f5(int|string &$a,int ...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}
$GLOBALS['f6']=function($a,mixed ...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];};
class C7{function m($a='d'){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}}
t(function(){$v0='5';$r=call_user_func_array($GLOBALS['f2'],[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=f5(...['1.5'],...['a'=>[1],'y'=>null,'z'=>'5']);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f2'],[]);return $r;});
t(function(){$w0=true;$w1=[];$r=(new C0)->m(z:$w0,y:$w1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$r=(function(){$f=[new C7,'m'];return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f6'],[]);return $r;});
t(function(){$r=call_user_func_array([new C0,'m'],[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f([1]);})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f6'],new ArrayObject([1]));return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(...[]);})();return $r;});
t(function(){$v0='5 apples';$w0=true;$r=array_map([new C7,'m'],[$v0]);return $r;});
t(function(){$w0=[];$w1=2.5;$w2=7;$r=(function()use(&$w0,&$w1,&$w2){$f=$GLOBALS['f3'];return $f(...['z'=>$w0,'a'=>$w1,'y'=>$w2]);})();return $r;});
t(function(){$r=(new C4(a:null,b:'5'))->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(...[]);})();return $r;});
t(function(){$v0=1;$w0=true;$r=call_user_func($GLOBALS['f6'],$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$v0=null;$w0=[];$r=array_map($GLOBALS['f2'],[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=call_user_func_array('f5',[]);return $r;});
t(function(){$v0='x';$v1=null;$v2='5';$w0=false;$r=(new C4(...[&$v0,&$v1,&$v2],...['a'=>&$w0]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0];});
t(function(){$v0=[];$r=(function()use(&$v0){$f=$GLOBALS['f2'];return $f(...[&$v0],...[]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f6'],['5 apples']);return $r;});
t(function(){$r=(function(){$f=[new C0,'m'];return $f(...[]);})();return $r;});
t(function(){$v0=[];$r=call_user_func('f5',$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0='5';$v1=null;$r=call_user_func($GLOBALS['f1'],$v0,$v1);return $r;});
t(function(){$w0=0;$r=call_user_func_array($GLOBALS['f3'],['y'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=array_map([new C0,'m'],[new ArrayObject([1])]);return $r;});
t(function(){$w0='x';$r=call_user_func_array($GLOBALS['f1'],['y'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(false,true);})();return $r;});
t(function(){$r=(function(){$f=[new C0,'m'];return $f();})();return $r;});
t(function(){$v0='5 apples';$r=call_user_func([new C7,'m'],$v0);return $r;});
t(function(){$v0=1;$v1=2.5;$v2=7;$v3=2.5;$r=(new C4(...[$v0,$v1,$v2,$v3],...[]))->v;return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f1'],[]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f3'],[]);return $r;});
t(function(){$r=f5(...['1.5'],...[]);return $r;});
t(function(){$r=(function(){$f=[new C7,'m'];return $f();})();return $r;});
t(function(){$w0=7;$w1='1.5';$w2=[1];$r=call_user_func_array($GLOBALS['f3'],['z'=>$w0,'a'=>$w1,'b'=>$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2];});
t(function(){$v0=[];$w0='x';$w1=false;$r=(function()use(&$v0,&$w0,&$w1){$f=$GLOBALS['f6'];return $f(...[$v0,'z'=>$w0,'y'=>$w1]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f6']);return $r;});
t(function(){$r=(new C4(...['x',null,[]],...[]))->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(...[],...[]);})();return $r;});
