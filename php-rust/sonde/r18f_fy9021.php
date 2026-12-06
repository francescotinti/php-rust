<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

function f0(?string $a,$b){return [$a,$b];}
function f1(?string $a,?string $b=null,array $c,string|float $d){return [$a,$b,$c,$d];}
function f2(float|string $a=1.5){return [$a];}
class C3{static function m(int|string $a=4,float $b=2.5,?int $c,?string $d){return [$a,$b,$c,$d];}}
class C4{public $v;function __construct(int|string $a=4,mixed $b=null,int $c=3){$this->v=[$a,$b,$c];}}
class C5{function __invoke(int|float $a){return [$a];}}
class C6{function __invoke(bool $a){yield [$a];}}
$GLOBALS['f7']=fn(array $a,?string $b,?int $c=null)=>[$a,$b,$c];
t(function(){$r=call_user_func('f1',7,1,'5 apples',true);return $r;});
t(function(){$r=(new C4(...[[1],[],'x',true]))->v;return $r;});
t(function(){$w0=null;$r=(function()use(&$w0){$f=new C5;return $f(...[],...['a'=>$w0]);})();return $r;});
t(function(){$r=f2(1,a:true);return $r;});
t(function(){$r=(function(){$f=new C5;return $f();})();return $r;});
t(function(){$r=call_user_func_array('f1',['z'=>0,'d'=>1,'a'=>'1.5','b'=>2.5,'c'=>0]);return $r;});
t(function(){$r=(new C4(new ArrayObject([1]),7,'5 apples'))->v;return $r;});
t(function(){$r=(function(){$f=new C6;return $f(...[]);})();return $r;});
t(function(){$r=(function(){$f=new C6;return $f(...[0,'1.5','5'],...['z'=>1]);})();return $r;});
t(function(){$r=call_user_func('f0');return $r;});
t(function(){$r=call_user_func_array('C3::m',['d'=>2.5]);return $r;});
t(function(){$v0='5';$v1=7;$v3=7;$r=(function()use(&$v0,&$v1,&$v3){$f='f0';return $f($v0,$v1,new ArrayObject([1]),$v3);})();return $r;});
t(function(){$r=f0(...[]);return $r;});
t(function(){$r=call_user_func_array(new C6,['a'=>0]);return $r;});
t(function(){$v0=1;$w0=false;$r=(function()use(&$v0,&$w0){$f=new C6;return $f(...[&$v0,'z'=>&$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$v0=true;$v1=2.5;$v2=[1];$w0=2.5;$r=call_user_func_array(new C5,[&$v0,&$v1,&$v2,'a'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0];});
t(function(){$r=(function(){$f='C3::m';return $f(...[[1],2.5],...[]);})();return $r;});
t(function(){$w0='1.5';$r=call_user_func_array(new C5,['a'=>$w0]);return $r;});
t(function(){$r=f1(...[7,'5',[1]]);return $r;});
t(function(){$v0='1.5';$v1=1;$r=(function()use(&$v0,&$v1){$f=$GLOBALS['f7'];return $f(...[$v0,$v1]);})();return $r;});
t(function(){$r=(function(){$f=new C6;return $f(...[],...['a'=>0]);})();return $r;});
t(function(){$r=(function(){$f='f1';return $f(...[[1],[1],[1]],...[]);})();return $r;});
t(function(){$r=array_map(new C6,[7]);return $r;});
t(function(){$r=call_user_func(new C6);return $r;});
t(function(){$r=(function(){$f='f0';return $f(...[[1]]);})();return $r;});
t(function(){$v0=7;$r=f2(...[$v0],...[]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=0;$v1=0;$w0=7;$w1=[];$r=f1(...[$v0,$v1,'d'=>$w0,'c'=>$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$r=call_user_func_array('C3::m',[[],'5 apples',7]);return $r;});
t(function(){$r=call_user_func_array(new C6,[true]);return $r;});
t(function(){$v0=null;$v1=[];$v2=7;$r=call_user_func($GLOBALS['f7'],$v0,$v1,$v2);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=f0(...[true,true]);return $r;});
t(function(){$v0=false;$r=call_user_func_array(new C5,[&$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0='1.5';$w0='1.5';$r=array_map('f2',[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=C3::m();return $r;});
t(function(){$w0=0;$r=C3::m(...[],...['z'=>&$w0]);return $r;});
t(function(){$v0=[];$r=array_map(new C5,[$v0]);return $r;});
t(function(){$r=(new ReflectionClass('C4'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=f2(...[true,'a'=>null]);return $r;});
t(function(){$r=(function(){$f=new C6;return $f(...[2.5],...['a'=>'x','a'=>true,'z'=>'5 apples']);})();return $r;});
t(function(){$v0=false;$r=f2($v0);return $r;});
