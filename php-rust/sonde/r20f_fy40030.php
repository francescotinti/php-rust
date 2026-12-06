<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

class C0{function __invoke($a,int|string $b=4,float $c=2.5,float|string ...$d){unset($d);$d=[];$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c,$d];}}
#[\Deprecated("d1")] function f1(?int $a,string ...$b){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}
$GLOBALS['f2']=fn($a='d',$b='d',...$c)=>[$a,$b,$c];
class C3{#[\Deprecated("d3")] function m(int|string ...$a){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a];}}
function f4(float|string $a,$b='d',int $c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a,$b,$c];}
class C5{public $v;function __construct(array &$a=[9],string &$b='s',string $c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c];}}
class C6{public $v;function __construct(?float $a,int|string $b,float $c,bool ...$d){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c,$d];}}
function f7(Traversable|array $a,...$b){$b['k']=5;$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}
t(function(){$r=(function(){$f=[new C3,'m'];return $f();})();return $r;});
t(function(){$r=(function(){$f=new C0;return $f(null);})();return $r;});
t(function(){$r=call_user_func_array([new C3,'m'],['z'=>1]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f2'],[]);return $r;});
t(function(){$r=call_user_func_array(new C0,[new ArrayObject([1]),'1.5',1,[1],'a'=>'x','b'=>0,'z'=>null,'c'=>'5 apples']);return $r;});
t(function(){$v0='x';$w0='1.5';$r=f7(...[$v0,'a'=>$w0]);return $r;});
t(function(){$r=f4(...[7,true,null],...['z'=>'x']);return $r;});
t(function(){$r=(function(){$f=[new C3,'m'];return $f(...[],...['y'=>0,'z'=>1]);})();return $r;});
t(function(){$r=f1(...[null,'1.5','a'=>'x','y'=>'x']);return $r;});
t(function(){$v0=7;$r=f1(...[$v0]);return $r;});
t(function(){$v0='x';$r=call_user_func($GLOBALS['f2'],$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f='f1';return $f();})();return $r;});
t(function(){$r=(new C5(false))->v;return $r;});
t(function(){$r=(function(){$f=[new C3,'m'];return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(...[new ArrayObject([1])]);})();return $r;});
t(function(){$v0='1.5';$v1=true;$v2='x';$r=call_user_func(new C0,$v0,$v1,$v2);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=(new C3)->m(...[]);return $r;});
t(function(){$r=(function(){$f=new C0;return $f(...[1,[],'a'=>null,'z'=>[1],'b'=>7,'c'=>[]]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f();})();return $r;});
t(function(){$v0='5 apples';$r=call_user_func_array('f1',[$v0]);return $r;});
t(function(){$r=(new C5(...[]))->v;return $r;});
t(function(){$r=(function(){$f='f7';return $f();})();return $r;});
t(function(){$w0='5';$r=call_user_func_array(new C0,[new ArrayObject([1]),'c'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$v0=true;$w0='5 apples';$w1='1.5';$w2=[1];$r=(new C5($v0,a:$w0,b:$w1,c:$w2))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2];});
t(function(){$r=call_user_func_array(new C0,[]);return $r;});
t(function(){$r=(new C6(...[7,'5 apples'],...['a'=>2.5,'c'=>2.5]))->v;return $r;});
t(function(){$w0=true;$w1='1.5';$r=(new ReflectionClass('C6'))->newInstanceArgs([])->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$r=f4(...[0,[1],'5 apples'],...['a'=>2.5,'z'=>false,'b'=>[1],'c'=>1]);return $r;});
t(function(){$r=call_user_func_array(new C0,['1.5','x','5 apples','5 apples','5 apples','y'=>false]);return $r;});
t(function(){$v0=2.5;$v1=7;$r=call_user_func_array($GLOBALS['f2'],[$v0,$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=call_user_func_array(new C0,[0,'5 apples','5 apples']);return $r;});
t(function(){$v0='5';$r=call_user_func('f1',$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=f7(...[],...[]);return $r;});
t(function(){$r=(function(){$f=[new C3,'m'];return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func('f1');return $r;});
t(function(){$w0='5';$r=(function()use(&$w0){$f=$GLOBALS['f2'];return $f(...['y'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=(new C3)->m(...[],...[]);return $r;});
t(function(){$v0=false;$v1=[];$v2=[];$w0='1.5';$w1='5 apples';$w2='1.5';$r=(function()use(&$v0,&$v1,&$v2,&$w0,&$w1,&$w2){$f='f4';return $f($v0,$v1,$v2);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1,$w2];});
t(function(){$v0='x';$v1=[1];$v2='1.5';$w0=0;$r=(function()use(&$v0,&$v1,&$v2,&$w0){$f=new C0;return $f($v0,$v1,$v2);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0];});
t(function(){$v0=7;$r=call_user_func_array(new C0,[&$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
