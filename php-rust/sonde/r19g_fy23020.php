<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

function f0(int|float $a,$b,int $c=3,...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}
class C1{public $v;function __construct(mixed $a,$b,array $c=[9],string ...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c,$d];}}
class C2{public $v;function __construct(Traversable|array $a,float|string $b,array $c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c];}}
class C3{function __invoke(?float $a,?string $b,string|float $c,string|float &$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$d='M';return [$a,$b,$c,$d];}}
function f4(string|float $a='d',string|float $b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}
class C5{function m(int &$a,bool $b,$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];}}
class C6{static function m(Traversable|array $a=[],mixed $b=null,float|string $c=1.5,array ...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}}
function f7(string|float $a='d',int $b,int|string $c=4,array ...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b,$c,$d];}
t(function(){$r=call_user_func_array('f4',['1.5',0]);return $r;});
t(function(){$v0=0;$v1=1;$w0=true;$w1=1;$w2='5';$r=(new C2(...[&$v0,&$v1,'c'=>&$w0,'a'=>&$w1,'a'=>&$w2]))->v;return $r;});
t(function(){$v0=true;$v1='1.5';$w0=0;$w1='5';$w2='1.5';$r=(new C5)->m(...[&$v0,&$v1,'c'=>&$w0,'b'=>&$w1,'a'=>&$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1,$w2];});
t(function(){$r=(function(){$f=new C3;return $f(...[false,[1],1,true]);})();return $r;});
t(function(){$r=(function(){$f='f7';return $f(...[false,'x',null],...['c'=>true,'a'=>2.5]);})();return $r;});
t(function(){$r=call_user_func_array('C6::m',['1.5']);return $r;});
t(function(){$v0='5 apples';$v1='5';$r=f4(...)($v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0=2.5;$v1=true;$v2='5';$v3='x';$w0=2.5;$w1='5';$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$w0,&$w1){$f='C6::m';return $f(...[&$v0,&$v1,&$v2,&$v3,'b'=>&$w0,'c'=>&$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$w0,$w1];});
t(function(){$r=(new C1(...[]))->v;return $r;});
t(function(){$r=(new C2(0,[1],c:7))->v;return $r;});
t(function(){$r=(new C1(...[[1],'a'=>'x','b'=>2.5,'c'=>'5 apples']))->v;return $r;});
t(function(){$r=call_user_func_array('C6::m',[true,'5','5','a'=>false]);return $r;});
t(function(){$v0=[1];$v1=7;$v2=1;$w0=true;$w1=7;$w2=false;$r=call_user_func_array([new C5,'m'],[&$v0,&$v1,&$v2,'a'=>&$w0,'c'=>&$w1,'z'=>&$w2]);return $r;});
t(function(){$r=(new C1('1.5',[1]))->v;return $r;});
t(function(){$v0='5';$r=array_map('f4',[$v0]);return $r;});
t(function(){$r=(function(){$f=[new C5,'m'];return $f(...[1,null,[1]],...[]);})();return $r;});
t(function(){$r=call_user_func('f7',new ArrayObject([1]),[],0);return $r;});
t(function(){$v0='5 apples';$w0=[];$w1='x';$w2=true;$r=C6::m($v0,new ArrayObject([1]),c:$w0,b:$w1,a:$w2);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2];});
t(function(){$r=f7(c:[],a:[],z:'x',b:'5 apples');return $r;});
t(function(){$v0=1;$v1=0;$w0=7;$w1='5';$r=f0(...[&$v0,&$v1],...['c'=>&$w0,'a'=>&$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$v0='5';$w0='1.5';$w1=true;$w2='1.5';$w3='x';$r=call_user_func_array('f0',[$v0,'y'=>$w0,'c'=>$w1,'a'=>$w2,'b'=>$w3]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2,$w3];});
t(function(){$v0=7;$w0=0;$r=(new C1(...[&$v0],...['a'=>&$w0]))->v;return $r;});
t(function(){$v0=7;$v1='5 apples';$v2=[1];$r=(new ReflectionClass('C2'))->newInstanceArgs([&$v0,&$v1,&$v2])->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$v1=0;$w0=1;$w1='x';$w2=1;$r=(function()use(&$v1,&$w0,&$w1,&$w2){$f=[new C5,'m'];return $f(...[new ArrayObject([1]),&$v1],...['a'=>&$w0,'c'=>&$w1,'b'=>&$w2]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1,$w0,$w1,$w2];});
t(function(){$r=C6::m(...['5 apples']);return $r;});
t(function(){$v0='x';$r=(function()use(&$v0){$f='C6::m';return $f($v0);})();return $r;});
t(function(){$r=(new C1(7,a:7,c:'1.5',z:[1]))->v;return $r;});
t(function(){$r=f4(...)(7,[1]);return $r;});
t(function(){$r=call_user_func(new C3,true,new ArrayObject([1]),'5 apples',7);return $r;});
t(function(){$r=(new C5)->m(7,true,'5 apples',z:[],a:1,c:7,b:2.5);return $r;});
t(function(){$v0='1.5';$v1=7;$w0='5';$w1=0;$w2=2.5;$r=(new C1(...[$v0,$v1],...['z'=>$w0,'b'=>$w1,'a'=>$w2]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1,$w2];});
t(function(){$r=call_user_func_array('f4',['5',1,'a'=>'x','a'=>null]);return $r;});
t(function(){$r=(new ReflectionClass('C1'))->newInstanceArgs([])->v;return $r;});
t(function(){$v0=[1];$v1='5 apples';$r=f0($v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(function(){$f=new C3;return $f(false,true,[]);})();return $r;});
t(function(){$w1=[1];$r=f4(...)();return $r;});
t(function(){$r=call_user_func_array(new C3,[2.5,'5 apples']);return $r;});
t(function(){$v0='5 apples';$v1=0;$v2=0;$r=(function()use(&$v0,&$v1,&$v2){$f='C6::m';return $f($v0,$v1,$v2);})();return $r;});
t(function(){$r=f0(...[null]);return $r;});
t(function(){$r=call_user_func_array(new C3,[7,0,'x','5 apples',0]);return $r;});
