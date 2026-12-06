<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

class C0{function m(float|string $a){yield [$a];}}
function f1(...$a){return [$a];}
function f2(int &$a,float|string $b,array $c,?int &$d=null){$a='M';$d='M';return [$a,$b,$c,$d];}
$GLOBALS['f3']=function(?float $a){return [$a];};
function f4(string|float &$a,?int $b,?float $c){$a='M';return [$a,$b,$c];}
class C5{function m(array $a=[9],$b,float ...$c){return [$a,$b,$c];}}
class C6{public $v;function __construct(Traversable|array $a=[],string &$b='s',?int &$c,array $d=[9]){$this->v=[$a,$b,$c,$d];}}
$GLOBALS['f7']=fn($a='d')=>[$a];
t(function(){$v0='x';$v1=0;$v2=7;$v3='x';$w0='5';$w1=null;$w2=1;$w3='1.5';$r=(new C6(...[&$v0,&$v1,&$v2,&$v3],...['z'=>&$w0,'d'=>&$w1,'c'=>&$w2,'a'=>&$w3]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$w0,$w1,$w2,$w3];});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...[],...[]);})();return $r;});
t(function(){$r=f2(...)(7,7,'x');return $r;});
t(function(){$r=call_user_func($GLOBALS['f3']);return $r;});
t(function(){$r=f1();return $r;});
t(function(){$v1=7;$v2=null;$v3='5';$w0='5';$w1=7;$w2=true;$r=f2(...)(new ArrayObject([1]),$v1,$v2,$v3);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1,$v2,$v3,$w0,$w1,$w2];});
t(function(){$r=call_user_func_array($GLOBALS['f7'],[0,'a'=>'5']);return $r;});
t(function(){$v0=0;$r=(function()use(&$v0){$f=[new C0,'m'];return $f(...[&$v0]);})();return $r;});
t(function(){$v0=null;$v1='5';$v2=0;$v3=[];$v4=1;$r=(new C6(...[$v0,$v1,$v2,$v3,$v4],...[]))->v;return $r;});
t(function(){$v0=0;$r=call_user_func_array([new C5,'m'],[&$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(new C0)->m(...[2.5],...['a'=>0]);return $r;});
t(function(){$r=f4(...[],...[]);return $r;});
t(function(){$r=f4(...)(2.5,[1],7);return $r;});
t(function(){$r=(new C5)->m(...[],...[]);return $r;});
t(function(){$v0=[1];$v1=null;$v2='5 apples';$r=call_user_func_array('f4',[&$v0,&$v1,&$v2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=(new C5)->m(null,'5',a:false,b:1,z:true);return $r;});
t(function(){$w0=1;$w1='5';$w2=true;$w3=1;$r=call_user_func('f2');return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2,$w3];});
t(function(){$r=call_user_func($GLOBALS['f7']);return $r;});
t(function(){$r=f4(2.5,false,'5 apples');return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f3'],[]);return $r;});
t(function(){$v1=1;$v2=2.5;$v3='5';$r=(function()use(&$v1,&$v2,&$v3){$f='f2';return $f(new ArrayObject([1]),$v1,$v2,$v3);})();return $r;});
t(function(){$r=f4(...)(0,2.5,[]);return $r;});
t(function(){$r=(function(){$f='f2';return $f(null);})();return $r;});
t(function(){$r=array_map($GLOBALS['f7'],['5 apples']);return $r;});
t(function(){$r=(new C5)->m();return $r;});
t(function(){$v0=false;$r=call_user_func_array([new C5,'m'],[$v0]);return $r;});
t(function(){$r=(function(){$f=[new C5,'m'];return $f(...[],...[]);})();return $r;});
t(function(){$v0=0;$r=(function()use(&$v0){$f='f2';return $f($v0);})();return $r;});
t(function(){$w0=false;$r=f1(...['z'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=(function(){$f='f1';return $f(...[],...[]);})();return $r;});
t(function(){$v0=[];$r=(new C0)->m(...[&$v0],...[]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=f1();return $r;});
t(function(){$v0=7;$v1=true;$r=(function()use(&$v0,&$v1){$f='f2';return $f(...[&$v0,&$v1],...[]);})();return $r;});
t(function(){$r=f4(...[],...[]);return $r;});
t(function(){$v0=0;$v1=[];$v2=[1];$r=(function()use(&$v0,&$v1,&$v2){$f=[new C0,'m'];return $f(...[&$v0,&$v1,&$v2],...[]);})();return $r;});
t(function(){$r=f1(...[]);return $r;});
t(function(){$v0=7;$v1=[];$r=call_user_func($GLOBALS['f3'],$v0,$v1);return $r;});
t(function(){$r=call_user_func($GLOBALS['f7']);return $r;});
t(function(){$v0=true;$v1='1.5';$v2=[1];$r=(function()use(&$v0,&$v1,&$v2){$f='f4';return $f(...[$v0,$v1,$v2]);})();return $r;});
t(function(){$v0=2.5;$r=call_user_func_array('f2',[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
