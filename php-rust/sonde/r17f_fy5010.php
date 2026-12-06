<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

class C0{static function m(bool $a){return [$a];}}
function f1(float|string $a,string|float $b,float ...$c){return [$a,$b,$c];}
function f2(int|string &$a=4,string|float $b='d',?int $c,int $d){return [$a,$b,$c,$d];}
class C3{static function m(Traversable|array $a=[],string $b){return [$a,$b];}}
function f4($a,float $b=2.5){return [$a,$b];}
class C5{static function m($a,Traversable|array $b){return [$a,$b];}}
function f6(int|string $a,$b='d',?float $c,Traversable|array $d){return [$a,$b,$c,$d];}
class C7{public $v;function __construct(?float $a,bool &$b=false,int|string ...$c){$this->v=[$a,$b,$c];}}
t(function(){$r=(function(){$f='f6';return $f();})();return $r;});
t(function(){$r=(function(){$f='C5::m';return $f(...[null],...[]);})();return $r;});
t(function(){$w0=null;$r=C5::m(...['a'=>$w0]);return $r;});
t(function(){$r=(function(){$f='f4';return $f(...[],...[]);})();return $r;});
t(function(){$r=array_map('f1',[7]);return $r;});
t(function(){$r=C0::m(...[],...[]);return $r;});
t(function(){$w0=1;$r=(function()use(&$w0){$f='f6';return $f(...[],...['c'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$v0='1.5';$r=C5::m($v0);return $r;});
t(function(){$r=call_user_func_array('C5::m',[7,2.5]);return $r;});
t(function(){$v0=true;$v1=7;$v2=[];$r=(function()use(&$v0,&$v1,&$v2){$f='f2';return $f(...[&$v0,&$v1,&$v2]);})();return $r;});
t(function(){$r=f2(a:[1],c:[],d:false,b:'5');return $r;});
t(function(){$v0=0;$r=C3::m($v0,b:new ArrayObject([1]));return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=C3::m(...[],...[]);return $r;});
t(function(){$v0=1;$w0=[1];$r=f4(...[$v0,'a'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=(function(){$f='f6';return $f(...[],...[]);})();return $r;});
t(function(){$r=C3::m(false);return $r;});
t(function(){$v0=2.5;$r=(function()use(&$v0){$f='f6';return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=f1('5',b:0,a:false);return $r;});
t(function(){$r=(function(){$f='C0::m';return $f();})();return $r;});
t(function(){$r=C3::m();return $r;});
t(function(){$r=(function(){$f='f6';return $f(...[false,false,'a'=>[1],'d'=>null,'a'=>'1.5']);})();return $r;});
t(function(){$r=f6('5 apples',false,false);return $r;});
t(function(){$r=C5::m();return $r;});
t(function(){$r=array_map('f1',[2.5]);return $r;});
t(function(){$v0=7;$r=C5::m(...[&$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func('f2');return $r;});
t(function(){$r=(function(){$f='C0::m';return $f(...[],...[]);})();return $r;});
t(function(){$v0=null;$r=(function()use(&$v0){$f='C0::m';return $f(...[&$v0],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(new C7('1.5'))->v;return $r;});
t(function(){$r=(new ReflectionClass('C7'))->newInstanceArgs([])->v;return $r;});
t(function(){$v0='5 apples';$r=(function()use(&$v0){$f='f6';return $f($v0);})();return $r;});
t(function(){$r=(function(){$f='f2';return $f(...[null,new ArrayObject([1]),[1],'5',7,'x']);})();return $r;});
t(function(){$r=(function(){$f='f6';return $f(...[],...[]);})();return $r;});
t(function(){$v0=0;$v1=true;$v2='5 apples';$v3=1;$r=C3::m(...[&$v0,&$v1,&$v2,&$v3]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3];});
t(function(){$r=(function(){$f='f1';return $f(...[[1]],...[]);})();return $r;});
t(function(){$r=(new C7(...[1,'a'=>new ArrayObject([1])]))->v;return $r;});
t(function(){$r=C5::m(b:true);return $r;});
t(function(){$v0=0;$r=call_user_func('C0::m',$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f='f2';return $f(...[true,true,'1.5',1],...['a'=>null,'c'=>'1.5']);})();return $r;});
t(function(){$v0='1.5';$v1=0;$v2='5 apples';$v3='5 apples';$r=(function()use(&$v0,&$v1,&$v2,&$v3){$f='f2';return $f(...[$v0,$v1,$v2,$v3]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3];});
