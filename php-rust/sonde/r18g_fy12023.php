<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

class C0{#[\Deprecated("d0")] function m(&$a,$b,?string $c,bool $d){return [$a,$b,$c,$d];}}
function f1(int|string $a=4,?float &...$b){return [$a,$b];}
class C2{function m(&$a='d',mixed $b,$c='d',Traversable|array $d){return [$a,$b,$c,$d];}}
class C3{function m(bool $a=false,$b,&$c,?int &...$d){return [$a,$b,$c,$d];}}
$GLOBALS['f4']=function(?string $a,array $b,string|float ...$c){return [$a,$b,$c];};
class C5{public $v;function __construct(?int $a=null){$this->v=[$a];}}
function f6(?float &$a,bool $b,array $c=[9],string $d){return [$a,$b,$c,$d];}
class C7{public $v;function __construct(int|float ...$a){$this->v=[$a];}}
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...['a'=>false]);})();return $r;});
t(function(){$r=(function(){$f=[new C0,'m'];return $f();})();return $r;});
t(function(){$r=f6(...[[],0,'5 apples',new ArrayObject([1]),'d'=>'5']);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...['5 apples',new ArrayObject([1])]);})();return $r;});
t(function(){$r=call_user_func_array('f1',[new ArrayObject([1])]);return $r;});
t(function(){$v0=true;$v1=true;$v2=1;$r=call_user_func([new C3,'m'],$v0,$v1,$v2);return $r;});
t(function(){$r=f6(...['5 apples',7,true,'1.5','b'=>false,'a'=>[]]);return $r;});
t(function(){$r=call_user_func($GLOBALS['f4'],new ArrayObject([1]));return $r;});
t(function(){$r=call_user_func_array('f6',[2.5,null,[],7,1,'5','b'=>1,'c'=>null,'d'=>false,'a'=>false]);return $r;});
t(function(){$r=call_user_func([new C3,'m'],new ArrayObject([1]));return $r;});
t(function(){$r=(function(){$f=[new C3,'m'];return $f(0);})();return $r;});
t(function(){$r=(new C7())->v;return $r;});
t(function(){$v0=null;$w0=0;$r=call_user_func([new C3,'m'],$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$v0=1;$v1=[];$v2='1.5';$v3='1.5';$r=(function()use(&$v0,&$v1,&$v2,&$v3){$f=[new C0,'m'];return $f($v0,$v1,$v2,$v3);})();return $r;});
t(function(){$r=call_user_func_array([new C3,'m'],['x',[],'5','c'=>'5','b'=>'1.5']);return $r;});
t(function(){$w0=null;$r=(new C7(...['a'=>$w0]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$v0=[1];$v1=[];$w1=false;$r=call_user_func('f6',$v0,$v1);return $r;});
t(function(){$v0=2.5;$w0=2.5;$r=f6(...[$v0,'d'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$v0=2.5;$w0=7;$w1=[];$w2='5 apples';$r=array_map([new C0,'m'],[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2];});
t(function(){$r=(new ReflectionClass('C7'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=call_user_func_array('f1',[2.5]);return $r;});
t(function(){$v0=7;$v1='x';$r=f6($v0,$v1);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f4'],['a'=>[],'b'=>1]);return $r;});
t(function(){$w0=[];$r=(new C7(...[],...['a'=>$w0]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=(new C0)->m([],7,0,1,b:'1.5',d:false,c:new ArrayObject([1]),a:null);return $r;});
t(function(){$w0=0;$r=call_user_func('f1');return $r;});
t(function(){$r=call_user_func('f6');return $r;});
t(function(){$r=(function(){$f=[new C2,'m'];return $f(...['x',false,0,[1]]);})();return $r;});
t(function(){$r=call_user_func_array([new C0,'m'],[]);return $r;});
t(function(){$r=(new C5(...[2.5],...['z'=>true]))->v;return $r;});
t(function(){$v0=true;$v1='1.5';$v2=true;$v3=false;$w0=7;$w1=false;$w2='5 apples';$w3=0;$w4='x';$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$w0,&$w1,&$w2,&$w3,&$w4){$f=[new C2,'m'];return $f(...[$v0,$v1,$v2,$v3],...['a'=>$w0,'d'=>$w1,'a'=>$w2,'c'=>$w3,'b'=>$w4]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$w0,$w1,$w2,$w3,$w4];});
t(function(){$r=(function(){$f=[new C2,'m'];return $f(...[null,1]);})();return $r;});
t(function(){$w0=2.5;$r=call_user_func_array([new C2,'m'],['b'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$v0=0;$w0=true;$w2=[1];$r=call_user_func_array([new C3,'m'],[$v0,new ArrayObject([1]),'b'=>$w0,'a'=>new ArrayObject([1]),'c'=>$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w2];});
t(function(){$w0='5 apples';$r=f6(...['b'=>&$w0,'c'=>new ArrayObject([1]),'a'=>new ArrayObject([1]),'d'=>new ArrayObject([1])]);return $r;});
t(function(){$r=(new C0)->m(...['5','1.5',[],'5 apples','c'=>0,'d'=>[1],'a'=>'5 apples','b'=>[1]]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f4'],[2.5,'5 apples',new ArrayObject([1]),'x','a'=>false]);return $r;});
t(function(){$r=f6(...[0,false,0,[1]],...['b'=>'x','a'=>7,'d'=>false]);return $r;});
t(function(){$r=f6(...)(false,true,false);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[new ArrayObject([1]),'5 apples',[1],'1.5'],...['a'=>'5']);})();return $r;});
