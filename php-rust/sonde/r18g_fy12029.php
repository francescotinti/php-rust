<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

function f0($a='d',$b,string|float $c,float|string $d){return [$a,$b,$c,$d];}
$GLOBALS['f1']=fn(?string ...$a)=>[$a];
class C2{#[\Deprecated("d2")] function m(array $a,&$b='d'){return [$a,$b];}}
class C3{function m(?int &$a,float|string $b,&...$c){$a='M';return [$a,$b,$c];}}
class C4{function __invoke(int|float ...$a){return [$a];}}
class C5{public $v;function __construct(?string ...$a){$this->v=[$a];}}
class C6{public $v;function __construct(?int $a,$b,float|string $c){$this->v=[$a,$b,$c];}}
function f7(bool &$a){return [$a];}
t(function(){$r=(new C6(2.5,a:'x',b:'5'))->v;return $r;});
t(function(){$v0='5';$r=call_user_func('f7',$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func_array('f7',[[]]);return $r;});
t(function(){$v0='x';$v1=0;$v2='x';$r=(new C6(...[&$v0,&$v1,&$v2]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=call_user_func_array(new C4,[[]]);return $r;});
t(function(){$r=f0(...[0],...[]);return $r;});
t(function(){$r=call_user_func_array('f7',[]);return $r;});
t(function(){$v0=null;$v1=1;$r=call_user_func(new C4,$v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=call_user_func([new C2,'m'],'5 apples','5',true);return $r;});
t(function(){$r=(function(){$f=[new C2,'m'];return $f(1);})();return $r;});
t(function(){$v0='x';$r=(function()use(&$v0){$f='f0';return $f(...[&$v0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func_array([new C3,'m'],[new ArrayObject([1]),true,'b'=>[],'a'=>'5 apples']);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(...[]);})();return $r;});
t(function(){$w0='5';$w1=true;$r=call_user_func_array('f0',['c'=>&$w0,'d'=>&$w1]);return $r;});
t(function(){$r=(function(){$f=new C4;return $f();})();return $r;});
t(function(){$r=call_user_func(new C4);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(...[],...[]);})();return $r;});
t(function(){$r=(new C5(...[],...[]))->v;return $r;});
t(function(){$v0=7;$r=array_map([new C3,'m'],[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(new C3)->m(...[],...[]);return $r;});
t(function(){$r=call_user_func($GLOBALS['f1']);return $r;});
t(function(){$v0=0;$v1=2.5;$v2=1;$r=(function()use(&$v0,&$v1,&$v2){$f='f0';return $f(...[$v0,$v1,$v2],...[]);})();return $r;});
t(function(){$r=call_user_func_array(new C4,[]);return $r;});
t(function(){$r=call_user_func(new C4);return $r;});
t(function(){$w0=1;$r=f7(...[],...['a'=>&$w0]);return $r;});
t(function(){$w0=[];$w1=0;$r=call_user_func(new C4);return $r;});
t(function(){$v0=2.5;$v1='5';$w0=true;$r=(new C3)->m(...[$v0,$v1,'b'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$v0='x';$r=f7(...)($v0);return $r;});
t(function(){$r=call_user_func(new C4);return $r;});
t(function(){$r=f7(...)(1);return $r;});
t(function(){$v0='x';$v1='1.5';$r=call_user_func(new C4,$v0,$v1);return $r;});
t(function(){$v0=1;$w0=true;$r=array_map([new C2,'m'],[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$v0=[];$v1=false;$r=(new C2)->m(...[$v0,$v1],...[]);return $r;});
t(function(){$r=(new C5(...[],...[]))->v;return $r;});
t(function(){$r=call_user_func_array([new C2,'m'],['b'=>new ArrayObject([1]),'a'=>'x']);return $r;});
t(function(){$v0=0;$r=(new C6(...[&$v0]))->v;return $r;});
t(function(){$r=call_user_func_array([new C3,'m'],[]);return $r;});
t(function(){$r=(new C2)->m(...['a'=>2.5,'b'=>'1.5']);return $r;});
t(function(){$v0=false;$v1='x';$v2='5';$r=call_user_func_array('f0',[$v0,$v1,$v2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=call_user_func_array([new C2,'m'],['b'=>2.5]);return $r;});
