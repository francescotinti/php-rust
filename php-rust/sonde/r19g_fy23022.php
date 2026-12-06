<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

class C0{public $v;function __construct(string|float ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a];}}
class C1{function __invoke($a='d',int|string ...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b];}}
class C2{function m($a,?string $b=null,array $c,string|float ...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}}
$GLOBALS['f3']=fn(string|float $a,array $b,?int $c,array ...$d)=>[$a,$b,$c,$d];
class C4{public $v;function __construct(int $a=3,int|string $b,?int ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c];}}
class C5{static function m(bool $a,?float $b,?int $c,...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}}
function f6(?string $a=null,bool ...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b];}
class C7{function m(?float $a,bool $b,mixed $c,string $d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}}
t(function(){$r=(new C2)->m('5',true,[]);return $r;});
t(function(){$r=array_map(new C1,['5']);return $r;});
t(function(){$v0='5';$v1='5';$r=call_user_func_array([new C2,'m'],[$v0,$v1]);return $r;});
t(function(){$r=(new C7)->m(...[[1],[],[1],'b'=>'x','d'=>2.5,'a'=>null,'c'=>[1]]);return $r;});
t(function(){$r=call_user_func_array(new C1,['5 apples','5 apples',[],'y'=>'5 apples']);return $r;});
t(function(){$v0='1.5';$v1='5';$v2=null;$v3=1;$r=call_user_func_array([new C7,'m'],[&$v0,&$v1,&$v2,&$v3]);return $r;});
t(function(){$v0=false;$v1='5';$w0=null;$w1='5';$w2=0;$w3=0;$r=(function()use(&$v0,&$v1,&$w0,&$w1,&$w2,&$w3){$f=[new C7,'m'];return $f(...[&$v0,&$v1],...['c'=>&$w0,'d'=>&$w1,'a'=>&$w2,'y'=>&$w3]);})();return $r;});
t(function(){$r=(function(){$f='C5::m';return $f(...[1,'x','5'],...[]);})();return $r;});
t(function(){$r=C5::m(...[],...['c'=>[],'b'=>0]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...[],...[]);})();return $r;});
t(function(){$r=(new C0(...[]))->v;return $r;});
t(function(){$r=(function(){$f=new C1;return $f(...['y'=>1]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f3'],['b'=>'x','z'=>'5','c'=>[]]);return $r;});
t(function(){$r=call_user_func([new C2,'m'],'1.5','x','x',0,null);return $r;});
t(function(){$v0=false;$r=(new C4(...[$v0]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func_array(new C1,[]);return $r;});
t(function(){$r=call_user_func_array([new C7,'m'],['5',false,'c'=>'1.5','b'=>'5','d'=>false,'y'=>true,'a'=>'x']);return $r;});
t(function(){$r=(new C2)->m(...[false,null],...[]);return $r;});
t(function(){$r=(new C7)->m(...[0,null,0,'a'=>null,'b'=>'5 apples','d'=>2.5]);return $r;});
t(function(){$r=call_user_func_array('C5::m',[7,0]);return $r;});
t(function(){$r=(function(){$f=new C1;return $f(7,'5');})();return $r;});
t(function(){$v0='5 apples';$r=(function()use(&$v0){$f=new C1;return $f(...[$v0],...[]);})();return $r;});
t(function(){$v0='5 apples';$v1=null;$v2=[];$v3=[];$v4=0;$r=(new C7)->m($v0,$v1,$v2,$v3,$v4);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$v4];});
t(function(){$r=(new C0(...[],...[]))->v;return $r;});
t(function(){$r=call_user_func_array([new C2,'m'],['1.5',true,'b'=>'5']);return $r;});
t(function(){$r=(function(){$f='f6';return $f(...['5 apples']);})();return $r;});
t(function(){$r=(new C2)->m(...[1,false,[]],...[]);return $r;});
t(function(){$r=(function(){$f=[new C7,'m'];return $f(...[],...['y'=>'5 apples']);})();return $r;});
t(function(){$r=(new ReflectionClass('C0'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=(new C4(null,b:false,z:'5'))->v;return $r;});
t(function(){$r=call_user_func($GLOBALS['f3'],0,[],'x','5',null);return $r;});
t(function(){$w0=2.5;$w1='5 apples';$r=(function()use(&$w0,&$w1){$f='f6';return $f(...['y'=>$w0,'a'=>$w1]);})();return $r;});
t(function(){$w0=[];$r=(new C0(...['z'=>$w0]))->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f([],'5 apples');})();return $r;});
t(function(){$v0=true;$w0=null;$r=call_user_func_array(new C1,[&$v0,'a'=>&$w0]);return $r;});
t(function(){$r=array_map($GLOBALS['f3'],['x']);return $r;});
t(function(){$v0=[1];$v1='1.5';$r=(new C0(...[&$v0,&$v1],...[]))->v;return $r;});
t(function(){$r=f6(...)('5');return $r;});
t(function(){$v0=false;$w0='x';$w1=false;$w2=7;$w3=true;$r=(new C4($v0,a:$w0,a:$w1,z:$w2,b:$w3))->v;return $r;});
t(function(){$v0=[];$v1=2.5;$v2=2.5;$w0=7;$w1=null;$w2=[];$r=(new C2)->m(...[&$v0,&$v1,&$v2,'a'=>&$w0,'c'=>&$w1,'b'=>&$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1,$w2];});
