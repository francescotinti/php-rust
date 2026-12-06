<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

class C0{function __invoke(?float $a=null,$b,bool &$c,int $d){return [$a,$b,$c,$d];}}
$GLOBALS['f1']=function(?string $a=null,?float $b=null,int|string &...$c){return [$a,$b,$c];};
class C2{static function m($a='d'){return [$a];}}
class C3{static function m(string|float &$a,float &$b,&$c='d',int|float &...$d){$a='M';$b='M';$c='M';return [$a,$b,$c,$d];}}
class C4{function m(?string $a,Traversable|array $b,?string $c){return [$a,$b,$c];}}
$GLOBALS['f5']=function(int $a,?int ...$b){return [$a,$b];};
class C6{public $v;function __construct(bool $a=false,array &$b,float|string ...$c){$this->v=[$a,$b,$c];}}
$GLOBALS['f7']=function(float|string ...$a){return [$a];};
t(function(){$r=(new C6(...[],...[]))->v;return $r;});
t(function(){$r=call_user_func_array('C2::m',['a'=>new ArrayObject([1])]);return $r;});
t(function(){$r=call_user_func_array(new C0,[7,2.5,'x','1.5','x',null,'b'=>[]]);return $r;});
t(function(){$r=(new C4)->m(...[true,'1.5',null,'c'=>'x']);return $r;});
t(function(){$r=(function(){$f='C3::m';return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f='C2::m';return $f(...[]);})();return $r;});
t(function(){$w0=false;$w1=[1];$w2=null;$r=(function()use(&$w0,&$w1,&$w2){$f=new C0;return $f();})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2];});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(...[1,7],...['a'=>[],'b'=>'1.5']);})();return $r;});
t(function(){$r=C3::m(...[],...['a'=>true,'c'=>'x','b'=>0]);return $r;});
t(function(){$w0='1.5';$r=call_user_func_array($GLOBALS['f1'],['a'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=call_user_func_array($GLOBALS['f7'],[]);return $r;});
t(function(){$r=(function(){$f=[new C4,'m'];return $f(...[]);})();return $r;});
t(function(){$v0='5 apples';$w0='5';$r=call_user_func_array(new C0,[&$v0,new ArrayObject([1]),'b'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$w0=7;$r=(function()use(&$w0){$f='C2::m';return $f(...['z'=>$w0]);})();return $r;});
t(function(){$r=array_map('C3::m',[new ArrayObject([1])]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f();})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f7'],[]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f7'],[]);return $r;});
t(function(){$v0='1.5';$v1=1;$v2=null;$v3='x';$r=call_user_func_array(new C0,[&$v0,&$v1,&$v2,&$v3]);return $r;});
t(function(){$w0=[1];$w1='x';$r=(function()use(&$w0,&$w1){$f='C3::m';return $f(...[],...['a'=>$w0,'c'=>$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$r=(new C4)->m(...[[],'5']);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f5'],[]);return $r;});
t(function(){$r=(new C4)->m();return $r;});
t(function(){$v0=[];$v1=0;$r=call_user_func(new C0,$v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$w0='5 apples';$r=(function()use(&$w0){$f='C3::m';return $f(...[],...['a'=>$w0]);})();return $r;});
t(function(){$r=call_user_func_array([new C4,'m'],[1,false,[1],'c'=>0,'a'=>false]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f();})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(...[]);})();return $r;});
t(function(){$v0=7;$v1=null;$r=call_user_func_array('C2::m',[&$v0,&$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$w0=[];$w1=[1];$w2='5 apples';$r=call_user_func_array([new C4,'m'],['c'=>$w0,'b'=>$w1,'a'=>$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2];});
t(function(){$v0=null;$r=(new ReflectionClass('C6'))->newInstanceArgs([$v0])->v;return $r;});
t(function(){$v0=1;$r=(function()use(&$v0){$f=$GLOBALS['f1'];return $f(...[&$v0],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func_array('C3::m',[new ArrayObject([1]),[],[1],'b'=>false,'c'=>[1],'a'=>'5','a'=>new ArrayObject([1])]);return $r;});
t(function(){$v0=1;$v1='1.5';$w0=0;$r=C3::m(...[$v0,$v1],...['a'=>$w0]);return $r;});
t(function(){$r=(function(){$f=new C0;return $f(...['5',[1]],...['a'=>[1],'b'=>false,'d'=>false,'a'=>'x']);})();return $r;});
t(function(){$v0='5';$r=call_user_func(new C0,$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func_array('C2::m',[1]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f1'],['1.5',2.5]);return $r;});
t(function(){$w1=2.5;$r=(function()use(&$w1){$f=[new C4,'m'];return $f(...[],...['b'=>new ArrayObject([1]),'a'=>$w1]);})();return $r;});
