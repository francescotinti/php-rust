<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

class C0{static function m(?int &$a,array &...$b){$a='M';return [$a,$b];}}
function f1(?int $a=null,$b,$c,int|float &...$d){return [$a,$b,$c,$d];}
class C2{static function m(int &$a,float|string &$b,?string &$c){return [$a,$b,$c];}}
class C3{static function m(bool &$a,?string $b,string|float $c){return [$a,$b,$c];}}
class C4{function m(float $a,int $b,?float &$c){$c='M';return [$a,$b,$c];}}
function f5(?string $a,string &$b,string $c,string $d){$b='M';return [$a,$b,$c,$d];}
function f6(float $a,int|float &$b,bool &$c=false){return [$a,$b,$c];}
class C7{public $v;function __construct(?string ...$a){$this->v=[$a];}}
t(function(){$r=(new C4)->m(0,1,b:'5 apples');return $r;});
t(function(){$r=f6(...[[1],0],...['c'=>[],'b'=>'5 apples','z'=>[]]);return $r;});
t(function(){$r=(function(){$f='f6';return $f(...[new ArrayObject([1])]);})();return $r;});
t(function(){$r=(new C7(...[]))->v;return $r;});
t(function(){$v0='x';$r=(function()use(&$v0){$f='C0::m';return $f(...[&$v0],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=0;$v1='x';$r=(function()use(&$v0,&$v1){$f='C3::m';return $f($v0,$v1);})();return $r;});
t(function(){$v0=true;$r=f6($v0);return $r;});
t(function(){$r=(new C7(...[],...[]))->v;return $r;});
t(function(){$r=(new C7(...[],...['a'=>new ArrayObject([1])]))->v;return $r;});
t(function(){$v0=false;$v1=[];$w0=2.5;$w1=1;$w2='5';$r=call_user_func_array('C2::m',[$v0,$v1,'b'=>$w0,'c'=>$w1,'a'=>$w2]);return $r;});
t(function(){$r=(function(){$f='C0::m';return $f();})();return $r;});
t(function(){$r=(new C7(...[]))->v;return $r;});
t(function(){$v0=0;$w0=7;$r=(function()use(&$v0,&$w0){$f='f6';return $f(...[$v0,'c'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$v0='x';$v1=false;$w0=1;$w1=null;$r=C3::m(...[$v0,$v1,'a'=>$w0,'c'=>$w1]);return $r;});
t(function(){$r=(new C4)->m(...[],...['z'=>0,'b'=>1,'a'=>'5']);return $r;});
t(function(){$r=C2::m('5');return $r;});
t(function(){$r=call_user_func('C2::m');return $r;});
t(function(){$r=(function(){$f='C3::m';return $f(...[null,false,new ArrayObject([1])]);})();return $r;});
t(function(){$r=call_user_func('C2::m','x',null);return $r;});
t(function(){$v0=0;$v1=2.5;$v2=[1];$v3='x';$v4='1.5';$w0=0;$r=call_user_func_array([new C4,'m'],[&$v0,&$v1,&$v2,&$v3,&$v4,'c'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$v4,$w0];});
t(function(){$w0='5 apples';$r=(function()use(&$w0){$f='C0::m';return $f(...[],...['a'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$v0=7;$r=call_user_func_array('C0::m',[$v0,'a'=>new ArrayObject([1])]);return $r;});
t(function(){$r=C2::m(0,[],2.5);return $r;});
t(function(){$r=call_user_func_array('C0::m',[0]);return $r;});
t(function(){$r=(function(){$f=[new C4,'m'];return $f([1]);})();return $r;});
t(function(){$r=(new C7())->v;return $r;});
t(function(){$r=(new C7())->v;return $r;});
t(function(){$r=(function(){$f='f5';return $f(...[[],'5 apples']);})();return $r;});
t(function(){$v1=[1];$v2=true;$w0='1.5';$w1=null;$r=call_user_func_array([new C4,'m'],[new ArrayObject([1]),&$v1,&$v2,'b'=>&$w0,'c'=>&$w1]);return $r;});
t(function(){$v0=7;$v1=true;$r=call_user_func('C3::m',$v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0='5 apples';$v1=7;$v2=0;$v3='5 apples';$v4=0;$w0=1;$w1=false;$r=f5(...)($v0,$v1,$v2,$v3,$v4);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$v4,$w0,$w1];});
t(function(){$r=(new ReflectionClass('C7'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=call_user_func_array('C3::m',[7,2.5,'c'=>[]]);return $r;});
t(function(){$v0='1.5';$w0='5 apples';$w1=true;$w2=null;$r=call_user_func_array('f6',[&$v0,'b'=>&$w0,'a'=>&$w1,'c'=>&$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2];});
t(function(){$v0=7;$w0='5';$r=(function()use(&$v0,&$w0){$f='f6';return $f($v0);})();return $r;});
t(function(){$r=call_user_func_array([new C4,'m'],[]);return $r;});
t(function(){$r=(new C7())->v;return $r;});
t(function(){$v0=true;$w0=2.5;$r=C3::m($v0,c:$w0,a:new ArrayObject([1]));return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=(function(){$f='C2::m';return $f();})();return $r;});
t(function(){$v0='5 apples';$v1=[];$w0=7;$w1='5';$r=(function()use(&$v0,&$v1,&$w0,&$w1){$f=[new C4,'m'];return $f(...[$v0,$v1,'b'=>$w0,'a'=>$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
