<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

class C0{function m(?float &$a,int $b,$c){$a='M';return [$a,$b,$c];}}
$GLOBALS['f1']=function(?int $a,&...$b){return [$a,$b];};
class C2{function m(string|float $a,Traversable|array $b=[],?string $c=null,string|float $d='d'){return [$a,$b,$c,$d];}}
class C3{public $v;function __construct(?string $a=null,int &$b=3,bool ...$c){$this->v=[$a,$b,$c];}}
class C4{function __invoke(float $a,float|string $b,?string $c){yield [$a,$b,$c];}}
function f5(?string $a,mixed &$b){return [$a,$b];}
class C6{static function m(float $a,self|float &$b){return [$a,$b];}}
class C7{public $v;function __construct(&$a,bool $b,$c){$this->v=[$a,$b,$c];}}
t(function(){$v0='5 apples';$v1=true;$w0=null;$w1=null;$r=call_user_func_array('C6::m',[&$v0,&$v1,'b'=>&$w0,'a'=>&$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(...[],...[]);})();return $r;});
t(function(){$v0='5 apples';$v1='5 apples';$w0=7;$w1=[];$w2=1;$r=f5(...)($v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1,$w2];});
t(function(){$v0='x';$r=call_user_func_array($GLOBALS['f1'],[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f=[new C2,'m'];return $f(...[],...[]);})();return $r;});
t(function(){$r=(new C7(...['1.5',true]))->v;return $r;});
t(function(){$r=f5(...)();return $r;});
t(function(){$v0=1;$v1=false;$w0=false;$r=f5(...[&$v0,&$v1],...['z'=>&$w0]);return $r;});
t(function(){$v0=false;$r=call_user_func_array(new C4,[$v0]);return $r;});
t(function(){$r=(new C3(...[2.5,'b'=>0]))->v;return $r;});
t(function(){$v0=1;$w0='x';$w1='x';$r=call_user_func('C6::m',$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$v0=true;$w0=[];$r=(function()use(&$v0,&$w0){$f=[new C2,'m'];return $f(...[$v0,'c'=>$w0]);})();return $r;});
t(function(){$v0='5 apples';$v1=1;$r=(new C0)->m(...[$v0,$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0='1.5';$v2=[];$r=(function()use(&$v0,&$v2){$f=[new C0,'m'];return $f($v0,new ArrayObject([1]),$v2);})();return $r;});
t(function(){$v0='x';$v1='5';$v2=1;$w0='x';$w1=[];$w2=0;$r=(new C7(...[&$v0,&$v1,&$v2],...['b'=>&$w0,'a'=>&$w1,'c'=>&$w2]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1,$w2];});
t(function(){$w0=true;$w1=[1];$w2='x';$w3=[1];$r=(function()use(&$w0,&$w1,&$w2,&$w3){$f=[new C2,'m'];return $f();})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2,$w3];});
t(function(){$v0=true;$w0='1.5';$r=call_user_func('C6::m',$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=(new ReflectionClass('C3'))->newInstanceArgs([])->v;return $r;});
t(function(){$v0='x';$w0=null;$w1=true;$r=call_user_func($GLOBALS['f1'],$v0);return $r;});
t(function(){$v0=false;$v1='x';$w0=0;$r=(new C7(...[$v0,$v1,'b'=>$w0]))->v;return $r;});
t(function(){$r=C6::m(new ArrayObject([1]),b:7,z:7);return $r;});
t(function(){$v0='5 apples';$v1='5 apples';$v2=true;$r=call_user_func_array(new C4,[$v0,$v1,$v2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$v1=[];$r=call_user_func([new C0,'m'],new ArrayObject([1]),$v1);return $r;});
t(function(){$v0='1.5';$v1=true;$r=(new ReflectionClass('C3'))->newInstanceArgs([$v0,$v1])->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f();})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f1']);return $r;});
t(function(){$r=(new C3('5',a:2.5))->v;return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f1'],[]);return $r;});
t(function(){$w0=[];$w1=1;$r=(new C2)->m(...['c'=>$w0,'d'=>$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$v0='1.5';$v1='x';$w0=false;$w1=[1];$r=(function()use(&$v0,&$v1,&$w0,&$w1){$f=[new C0,'m'];return $f(...[&$v0,&$v1],...['b'=>&$w0,'c'=>&$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$r=f5('5',new ArrayObject([1]));return $r;});
t(function(){$r=(new C3())->v;return $r;});
t(function(){$v0=true;$w0=7;$r=(new C7(...[&$v0],...['b'=>&$w0]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$v0=2.5;$v1='x';$v2=[1];$r=call_user_func_array($GLOBALS['f1'],[$v0,$v1,$v2]);return $r;});
t(function(){$r=(new C7('5'))->v;return $r;});
t(function(){$v0='5';$r=(function()use(&$v0){$f=$GLOBALS['f1'];return $f(...[$v0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=2.5;$v1=2.5;$r=call_user_func([new C2,'m'],$v0,$v1);return $r;});
t(function(){$r=(function(){$f=[new C0,'m'];return $f(...[true,2.5],...[]);})();return $r;});
t(function(){$v0='5 apples';$v1='x';$w0=false;$r=C6::m($v0,$v1,b:$w0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$r=C6::m();return $r;});
