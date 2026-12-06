<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

function f0($a,$b,$c,string $d='s'){return [$a,$b,$c,$d];}
class C1{static function m(int|float $a,?int $b){return [$a,$b];}}
class C2{public $v;function __construct($a){$this->v=[$a];}}
class C3{function __invoke(string|float $a){return [$a];}}
#[\Deprecated("d4")] function f4(&$a='d'){return [$a];}
class C5{function m(bool $a,int|string &$b=4){$b='M';return [$a,$b];}}
class C6{function __invoke(&$a){return [$a];}}
class C7{#[\Deprecated("d7")] static function m($a='d',float $b=2.5,string|float $c,mixed &$d){$d='M';return [$a,$b,$c,$d];}}
t(function(){$v0=7;$v1=true;$v2=0;$v3=null;$v4=2.5;$v5='x';$w0=true;$w1=true;$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$v4,&$v5,&$w0,&$w1){$f='f0';return $f(...[$v0,$v1,$v2,$v3,$v4,$v5],...['b'=>$w0,'c'=>$w1]);})();return $r;});
t(function(){$v0=[];$r=array_map(new C6,[$v0]);return $r;});
t(function(){$r=(function(){$f='C1::m';return $f(...[],...[]);})();return $r;});
t(function(){$v0='1.5';$v1=[];$v2=[];$v3='5';$r=(function()use(&$v0,&$v1,&$v2,&$v3){$f='C7::m';return $f($v0,$v1,$v2,$v3);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3];});
t(function(){$r=call_user_func('f0',0,0);return $r;});
t(function(){$v0=0;$w1='x';$r=(new C5)->m(...[&$v0,new ArrayObject([1]),'a'=>new ArrayObject([1]),'b'=>&$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w1];});
t(function(){$r=call_user_func(new C6,'1.5',[1],2.5);return $r;});
t(function(){$r=(function(){$f=[new C5,'m'];return $f(...[2.5],...['a'=>0,'b'=>0]);})();return $r;});
t(function(){$r=call_user_func_array('C7::m',[]);return $r;});
t(function(){$r=(new ReflectionClass('C2'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=(function(){$f=new C3;return $f(...[0],...['a'=>true]);})();return $r;});
t(function(){$r=call_user_func_array([new C5,'m'],[7,[1],'a'=>[1],'b'=>7]);return $r;});
t(function(){$r=call_user_func_array([new C5,'m'],['z'=>null,'a'=>7,'b'=>'5 apples']);return $r;});
t(function(){$r=f4(7);return $r;});
t(function(){$r=call_user_func_array('f0',[1,2.5,[1],'b'=>[]]);return $r;});
t(function(){$r=(function(){$f=new C3;return $f();})();return $r;});
t(function(){$v0=0;$v1=[];$v2=null;$w0=7;$w1='1.5';$r=f4(...[&$v0,&$v1,&$v2,'a'=>&$w0,'a'=>&$w1]);return $r;});
t(function(){$r=(new C5)->m(1,0,7);return $r;});
t(function(){$v0=1;$v1=[];$r=call_user_func('C7::m',$v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=f0(...)('5',7);return $r;});
t(function(){$r=(function(){$f=new C3;return $f();})();return $r;});
t(function(){$r=call_user_func_array('C1::m',[]);return $r;});
t(function(){$v0=[1];$w0='1.5';$w1=[1];$r=call_user_func_array([new C5,'m'],[$v0,'b'=>$w0,'a'=>$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$r=(function(){$f=[new C5,'m'];return $f(...[[1],'x'],...[]);})();return $r;});
t(function(){$r=f4(...)();return $r;});
t(function(){$r=array_map(new C6,[new ArrayObject([1])]);return $r;});
t(function(){$r=(function(){$f='C1::m';return $f(...[]);})();return $r;});
t(function(){$w0='x';$r=(function()use(&$w0){$f='f4';return $f();})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$v0=1;$v1=false;$w0=[];$r=(function()use(&$v0,&$v1,&$w0){$f=new C3;return $f(...[&$v0,&$v1],...['a'=>&$w0]);})();return $r;});
t(function(){$v0=1;$r=(function()use(&$v0){$f='f0';return $f($v0);})();return $r;});
t(function(){$r=C7::m(null,0,z:[],b:0,d:[1]);return $r;});
t(function(){$v0='x';$r=(new C5)->m(...[&$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=f0(...[false,0,'1.5'],...['c'=>0,'d'=>new ArrayObject([1])]);return $r;});
t(function(){$r=call_user_func_array(new C6,[]);return $r;});
t(function(){$r=C7::m(...[],...[]);return $r;});
t(function(){$v0='x';$v1='5';$w0=null;$r=call_user_func_array('C7::m',[&$v0,&$v1,'c'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$v0='x';$w0=null;$w1=null;$r=(function()use(&$v0,&$w0,&$w1){$f=new C6;return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$r=(function(){$f=new C3;return $f(...[],...[]);})();return $r;});
t(function(){$v0='x';$v1='x';$v2=[];$v3='1.5';$r=C1::m(...[&$v0,&$v1,&$v2,&$v3],...[]);return $r;});
t(function(){$r=call_user_func_array(new C3,['z'=>'1.5','a'=>true]);return $r;});
