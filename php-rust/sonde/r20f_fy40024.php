<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

class C0{static function m(?string $a,int $b=3,string|float $c,float|string ...$d){unset($d);$d=[];$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);throw new Exception('b');return [$a,$b,$c,$d];}}
class C1{public $v;function __construct(Traversable|array ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a];}}
class C2{function __invoke(bool $a,?string &$b=null){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
function f3($a,array $b,?float &$c=null,?int $d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b,$c,$d];}
class C4{function m(float $a,...$b){$b=array_merge($b,['q'=>3]);$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
class C5{function __invoke(float|string $a,bool $b,?int ...$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
$GLOBALS['f6']=fn(string|float $a,?string ...$b)=>[$a,$b];
class C7{public $v;function __construct($a,mixed &$b=null,float|string $c,bool $d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c,$d];}}
t(function(){$r=(function(){$f=new C5;return $f(...['5 apples','x'],...[]);})();return $r;});
t(function(){$r=(function(){$f='f3';return $f(...[1,[1],true,null],...[]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f6'],['x']);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(...[],...[]);})();return $r;});
t(function(){$r=f3(...[[],new ArrayObject([1]),false],...[]);return $r;});
t(function(){$r=(function(){$f=new C2;return $f(...[false],...[]);})();return $r;});
t(function(){$v0='x';$w0=[];$w1=1;$w2=1;$w3=2.5;$r=(function()use(&$v0,&$w0,&$w1,&$w2,&$w3){$f='f3';return $f(...[&$v0],...['b'=>&$w0,'d'=>&$w1,'a'=>&$w2,'c'=>&$w3]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2,$w3];});
t(function(){$v0=null;$w0=0;$w1=[1];$w2=null;$r=call_user_func('C0::m',$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2];});
t(function(){$r=call_user_func_array(new C5,[[1],'y'=>'1.5','z'=>7,'a'=>'1.5','b'=>1]);return $r;});
t(function(){$r=(function(){$f=new C2;return $f(...['x'],...['b'=>'5 apples']);})();return $r;});
t(function(){$r=f3(...[[1],'5 apples',new ArrayObject([1]),new ArrayObject([1]),'z'=>true]);return $r;});
t(function(){$r=(new C1(...[],...[]))->v;return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f6'],[false]);return $r;});
t(function(){$v0=0;$v1=2.5;$r=call_user_func(new C5,$v0,$v1);return $r;});
t(function(){$v0=true;$v1='5';$v2=2.5;$v3='1.5';$v4=1;$v5=0;$w0=[];$w1=null;$w2=null;$w3='5 apples';$r=(new C7(...[&$v0,&$v1,&$v2,&$v3,&$v4,&$v5],...['a'=>&$w0,'c'=>&$w1,'b'=>&$w2,'d'=>&$w3]))->v;return $r;});
t(function(){$v0=0;$w0=[1];$r=call_user_func_array('f3',[&$v0,'c'=>&$w0]);return $r;});
t(function(){$w0=[1];$w1=7;$w2='5';$w3='1.5';$r=(function()use(&$w0,&$w1,&$w2,&$w3){$f='C0::m';return $f(...['b'=>&$w0,'z'=>&$w1,'c'=>&$w2,'a'=>&$w3]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2,$w3];});
t(function(){$r=(new ReflectionClass('C1'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=(new C7(...[],...[]))->v;return $r;});
t(function(){$v0=2.5;$v1='5';$w0='5';$w1=null;$w2=false;$w3=7;$r=(new C7(...[$v0,$v1,'y'=>$w0,'c'=>$w1,'d'=>$w2,'b'=>$w3]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1,$w2,$w3];});
t(function(){$r=f3(...[[],7,0],...[]);return $r;});
t(function(){$v0=false;$v1='x';$w0=1;$w1=null;$w2=[1];$r=(new ReflectionClass('C7'))->newInstanceArgs([$v0,$v1])->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1,$w2];});
t(function(){$v0=2.5;$v1=[];$w0=2.5;$w1='1.5';$w2=[];$w3=false;$r=call_user_func_array('C0::m',[$v0,$v1,'b'=>$w0,'z'=>$w1,'a'=>$w2,'c'=>$w3]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1,$w2,$w3];});
t(function(){$r=(new C7(...['x',true],...['c'=>'5 apples','a'=>0,'d'=>2.5,'b'=>false,'z'=>2.5,'y'=>new ArrayObject([1])]))->v;return $r;});
t(function(){$r=(function(){$f=[new C4,'m'];return $f(...[],...[]);})();return $r;});
t(function(){$r=(new ReflectionClass('C7'))->newInstanceArgs(['5 apples'])->v;return $r;});
t(function(){$v0=7;$v1=7;$r=(function()use(&$v0,&$v1){$f=new C2;return $f(...[&$v0,&$v1]);})();return $r;});
t(function(){$r=(function(){$f='C0::m';return $f(...[new ArrayObject([1])],...[]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f6'],[]);return $r;});
t(function(){$r=call_user_func_array([new C4,'m'],['a'=>false]);return $r;});
t(function(){$r=call_user_func_array(new C2,[true,'a'=>0,'z'=>[]]);return $r;});
t(function(){$r=(new C7(...[0,false,[],1]))->v;return $r;});
t(function(){$v0=2.5;$w1=2.5;$r=f3(...)($v0,new ArrayObject([1]));return $r;});
t(function(){$w0=[];$w1='5 apples';$r=(new C1(...['a'=>&$w0,'y'=>&$w1]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$v0=false;$r=(function()use(&$v0){$f=$GLOBALS['f6'];return $f($v0);})();return $r;});
t(function(){$r=C0::m(...[[],'c'=>2.5,'a'=>new ArrayObject([1]),'a'=>[1]]);return $r;});
t(function(){$r=call_user_func_array(new C2,[[1]]);return $r;});
t(function(){$v0=[1];$r=call_user_func(new C2,$v0,new ArrayObject([1]));return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=7;$r=(function()use(&$v0){$f=new C5;return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$w0=[];$r=(function()use(&$w0){$f=new C2;return $f(...['b'=>&$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
