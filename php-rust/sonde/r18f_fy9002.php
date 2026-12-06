<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

class C0{static function m(float|string $a,array &$b,$c='d'){$b='M';yield [$a,$b,$c];}}
class C1{public $v;function __construct($a='d',bool $b){$this->v=[$a,$b];}}
function f2(?string &$a=null,int|float $b=1,string ...$c){return [$a,$b,$c];}
class C3{function m(int|string $a=4){return [$a];}}
$GLOBALS['f4']=fn(string $a,&$b,int $c,mixed $d)=>[$a,$b,$c,$d];
class C5{function __invoke($a='d',?int $b=null,mixed &$c,int|string $d){$c='M';return [$a,$b,$c,$d];}}
class C6{function __invoke($a,int|float $b=1,array $c,?string $d){return [$a,$b,$c,$d];}}
$GLOBALS['f7']=function(array &$a){return [$a];};
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(...[[1]]);})();return $r;});
t(function(){$r=call_user_func('f2');return $r;});
t(function(){$v0='5';$v1=7;$r=(new C1(...[&$v0,&$v1]))->v;return $r;});
t(function(){$v1=7;$w0=7;$w1='x';$r=call_user_func_array('C0::m',[new ArrayObject([1]),$v1,'b'=>$w0,'a'=>$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1,$w0,$w1];});
t(function(){$r=(function(){$f=new C6;return $f(...['5','5'],...[]);})();return $r;});
t(function(){$v0=2.5;$v1='1.5';$v2=false;$r=(function()use(&$v0,&$v1,&$v2){$f=new C6;return $f(...[$v0,$v1,$v2]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$w0='5';$w1='5 apples';$r=(function()use(&$w0,&$w1){$f=$GLOBALS['f4'];return $f();})();return $r;});
t(function(){$r=call_user_func_array([new C3,'m'],[new ArrayObject([1])]);return $r;});
t(function(){$v0=1;$r=(function()use(&$v0){$f='C0::m';return $f(...[&$v0],...[]);})();return $r;});
t(function(){$v0=0;$v1=null;$v2=1;$r=(function()use(&$v0,&$v1,&$v2){$f=new C6;return $f(...[$v0,$v1,$v2]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=(new C1())->v;return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f4'],[[],1,new ArrayObject([1])]);return $r;});
t(function(){$r=f2(...)([],'x');return $r;});
t(function(){$r=call_user_func_array(new C6,[new ArrayObject([1]),[],null,'x','a'=>'5']);return $r;});
t(function(){$v0=[];$r=call_user_func_array($GLOBALS['f7'],[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=[];$w0=0;$r=call_user_func_array('f2',[$v0,'b'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=call_user_func_array('C0::m',[7,new ArrayObject([1]),2.5,'c'=>[1],'b'=>'1.5','a'=>[1]]);return $r;});
t(function(){$r=(new C1())->v;return $r;});
t(function(){$r=(function(){$f='C0::m';return $f(...[]);})();return $r;});
t(function(){$r=(new C3)->m(...[2.5,'a'=>0]);return $r;});
t(function(){$r=call_user_func('C0::m',2.5);return $r;});
t(function(){$v0=2.5;$w0=[];$r=call_user_func_array('f2',[$v0,'a'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$v0='5 apples';$v1=null;$w1=0;$r=(function()use(&$v0,&$v1,&$w1){$f='C0::m';return $f(...[&$v0,&$v1,'b'=>new ArrayObject([1]),'c'=>&$w1]);})();return $r;});
t(function(){$w0=7;$r=call_user_func_array($GLOBALS['f7'],['a'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$v0='5';$v1='1.5';$v2=7;$w0=[1];$w1='5';$r=(function()use(&$v0,&$v1,&$v2,&$w0,&$w1){$f=$GLOBALS['f4'];return $f(...[$v0,$v1,$v2,'d'=>$w0,'c'=>$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1];});
t(function(){$r=call_user_func_array($GLOBALS['f4'],[false,'c'=>[1],'d'=>'x','b'=>'5','a'=>1]);return $r;});
t(function(){$r=f2(...)();return $r;});
t(function(){$v0=true;$r=call_user_func_array($GLOBALS['f7'],[&$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=false;$r=(new C1(...[$v0],...[]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func_array($GLOBALS['f4'],['x',new ArrayObject([1]),'5']);return $r;});
t(function(){$v0='5';$r=call_user_func_array([new C3,'m'],[&$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0='1.5';$r=(function()use(&$v0){$f=[new C3,'m'];return $f($v0);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(2.5);})();return $r;});
t(function(){$r=C0::m(...['c'=>[]]);return $r;});
t(function(){$r=call_user_func_array('C0::m',[2.5,2.5,0,'c'=>2.5,'a'=>'1.5']);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f4'],['1.5']);return $r;});
t(function(){$r=(function(){$f=new C6;return $f(...[]);})();return $r;});
t(function(){$r=call_user_func_array('f2',[[],'1.5']);return $r;});
t(function(){$v0=1;$v1='5';$r=(function()use(&$v0,&$v1){$f='C0::m';return $f(...[$v0,$v1],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0='5 apples';$r=call_user_func_array($GLOBALS['f7'],[&$v0]);return $r;});
