<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

$GLOBALS['f0']=function($a,string $b){return [$a,$b];};
class C1{function __invoke(int|string $a,bool $b=false,$c,?string ...$d){return [$a,$b,$c,$d];}}
class C2{static function m(float $a=2.5,float|string $b=1.5,int|float &$c,int|string $d){return [$a,$b,$c,$d];}}
class C3{function m(int|float $a,string|float $b,?float $c){return [$a,$b,$c];}}
class C4{static function m(float|string $a,mixed $b,string|float $c){return [$a,$b,$c];}}
$GLOBALS['f5']=fn(int|string $a,string|float $b,bool $c)=>[$a,$b,$c];
class C6{function __invoke(int|float $a,string|float &$b,mixed &$c=null,mixed $d){return [$a,$b,$c,$d];}}
class C7{function __invoke(int $a=3,float &...$b){yield [$a,$b];}}
t(function(){$r=(function(){$f=[new C3,'m'];return $f(...['5','b'=>1,'a'=>0]);})();return $r;});
t(function(){$r=(function(){$f=new C1;return $f(...[[1],[1],false,'5 apples','b'=>0,'c'=>'1.5']);})();return $r;});
t(function(){$r=call_user_func_array(new C1,['c'=>new ArrayObject([1])]);return $r;});
t(function(){$r=call_user_func([new C3,'m'],null,7);return $r;});
t(function(){$w0='1.5';$r=C2::m(...['c'=>&$w0]);return $r;});
t(function(){$v0=2.5;$w0=null;$r=call_user_func(new C7,$v0);return $r;});
t(function(){$r=(function(){$f=new C1;return $f(...[]);})();return $r;});
t(function(){$r=(function(){$f='C2::m';return $f(...[new ArrayObject([1]),[],[1]],...['a'=>1,'d'=>0,'b'=>2.5]);})();return $r;});
t(function(){$r=C2::m(...[null],...[]);return $r;});
t(function(){$v0=1;$w0=7;$w1=0;$r=(function()use(&$v0,&$w0,&$w1){$f=$GLOBALS['f5'];return $f(...[$v0,new ArrayObject([1]),'a'=>$w0,'b'=>$w1]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f5'],[new ArrayObject([1]),'5']);return $r;});
t(function(){$r=(function(){$f=[new C3,'m'];return $f(...[],...[]);})();return $r;});
t(function(){$v0='5';$v1=[];$v2=1;$v3=1;$v4=true;$r=C4::m(...[$v0,$v1,$v2,$v3,$v4]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$v4];});
t(function(){$w0='5 apples';$w1=null;$w2=7;$r=(function()use(&$w0,&$w1,&$w2){$f=new C6;return $f(...['c'=>&$w0,'d'=>&$w1,'a'=>&$w2]);})();return $r;});
t(function(){$r=(new C3)->m('x');return $r;});
t(function(){$r=(function(){$f=new C7;return $f(...[0]);})();return $r;});
t(function(){$r=(new C3)->m(0,[],'1.5',a:'x',b:'5 apples');return $r;});
t(function(){$r=call_user_func_array(new C1,[]);return $r;});
t(function(){$r=(function(){$f=new C6;return $f([],0);})();return $r;});
t(function(){$r=call_user_func(new C6,[],false,2.5);return $r;});
t(function(){$v0='5 apples';$v1='1.5';$v2=2.5;$r=(new C3)->m(...[$v0,$v1,$v2]);return $r;});
t(function(){$v0=0;$v1='1.5';$r=(new C3)->m($v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=call_user_func_array('C4::m',['5 apples',true,'b'=>'5 apples']);return $r;});
t(function(){$v0=0;$w0=2.5;$r=call_user_func([new C3,'m'],$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$v0='x';$v2=null;$r=(new C3)->m($v0,new ArrayObject([1]),$v2);return $r;});
t(function(){$v0=1;$v2=1;$v3=true;$r=(function()use(&$v0,&$v2,&$v3){$f=new C6;return $f(...[&$v0,new ArrayObject([1]),&$v2,&$v3]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v2,$v3];});
t(function(){$r=(function(){$f='C4::m';return $f('5 apples','5 apples',[1],new ArrayObject([1]));})();return $r;});
t(function(){$v0=[1];$r=array_map(new C1,[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0='1.5';$v1='5';$v2=null;$r=(function()use(&$v0,&$v1,&$v2){$f=$GLOBALS['f5'];return $f($v0,$v1,$v2);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=call_user_func_array(new C7,[]);return $r;});
t(function(){$r=(function(){$f=new C7;return $f(...[7],...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(...['b'=>'5 apples']);})();return $r;});
t(function(){$r=(function(){$f='C4::m';return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f=[new C3,'m'];return $f(...[null,false,'b'=>[1]]);})();return $r;});
t(function(){$r=(function(){$f=new C1;return $f();})();return $r;});
t(function(){$r=(function(){$f=new C6;return $f(...[[]],...['a'=>[],'d'=>[1],'b'=>7,'c'=>'1.5']);})();return $r;});
t(function(){$r=(function(){$f=[new C3,'m'];return $f(...[new ArrayObject([1]),[],7],...[]);})();return $r;});
t(function(){$w1=1;$w2='5 apples';$r=call_user_func_array($GLOBALS['f5'],['b'=>new ArrayObject([1]),'a'=>$w1,'c'=>$w2]);return $r;});
t(function(){$v0='1.5';$r=call_user_func_array($GLOBALS['f5'],[&$v0]);return $r;});
t(function(){$w0=[];$r=call_user_func_array(new C7,['a'=>$w0]);return $r;});
