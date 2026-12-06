<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

class C0{public $v;function __construct(int|string $a){$this->v=[$a];}}
$GLOBALS['f1']=function($a,bool $b=false,bool $c,int|string $d){return [$a,$b,$c,$d];};
function f2(int|string $a,int|string $b=4,string $c){return [$a,$b,$c];}
$GLOBALS['f3']=function(int|string $a,array $b,array $c){return [$a,$b,$c];};
function f4(array $a,float $b,...$c){return [$a,$b,$c];}
#[\Deprecated("d5")] function f5(Traversable|array $a=[],int|string $b=4){return [$a,$b];}
class C6{function m(int|string $a=4,bool $b,bool &$c=false,$d){return [$a,$b,$c,$d];}}
class C7{function __invoke(bool $a,int|string $b,?string $c=null){return [$a,$b,$c];}}
t(function(){$w0=1;$r=(function()use(&$w0){$f=$GLOBALS['f1'];return $f(...['a'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=call_user_func_array('f5',[true,'x',0,'a'=>1,'b'=>1]);return $r;});
t(function(){$r=(new ReflectionClass('C0'))->newInstanceArgs([7])->v;return $r;});
t(function(){$r=f5(...)(1);return $r;});
t(function(){$r=call_user_func_array('f5',['5 apples',[1],'a'=>'x','b'=>'5 apples']);return $r;});
t(function(){$v0=7;$v1=7;$r=f2($v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0='5 apples';$v1='1.5';$w0=true;$w1=[1];$r=f4(...[&$v0,&$v1,'b'=>&$w0,'a'=>&$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f();})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(...[],...['c'=>false,'d'=>'5 apples','a'=>false,'b'=>[1]]);})();return $r;});
t(function(){$r=(function(){$f=new C7;return $f(1,true,true);})();return $r;});
t(function(){$v0='x';$w0=false;$w1='x';$w2=1;$r=(function()use(&$v0,&$w0,&$w1,&$w2){$f=$GLOBALS['f3'];return $f(...[$v0,'a'=>$w0,'b'=>$w1,'c'=>$w2]);})();return $r;});
t(function(){$r=f2(...['5','1.5'],...[]);return $r;});
t(function(){$r=call_user_func(new C7,7,2.5,'5 apples');return $r;});
t(function(){$w0=0;$w1=false;$w2=true;$w3='x';$r=call_user_func([new C6,'m']);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2,$w3];});
t(function(){$v0=[];$w0=null;$r=array_map('f4',[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=(function(){$f=[new C6,'m'];return $f(2.5,7);})();return $r;});
t(function(){$r=f5(...)();return $r;});
t(function(){$r=(new C0(...[2.5,7,'5 apples'],...[]))->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(...[7,'1.5','1.5','1.5'],...[]);})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f1']);return $r;});
t(function(){$v0='1.5';$v1='x';$r=(function()use(&$v0,&$v1){$f=$GLOBALS['f3'];return $f($v0,$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0=false;$v1=null;$v2=2.5;$r=(function()use(&$v0,&$v1,&$v2){$f='f2';return $f($v0,$v1,$v2);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$v0=false;$v1='5';$v3=2.5;$v4='5';$r=call_user_func_array('f2',[&$v0,&$v1,new ArrayObject([1]),&$v3,&$v4]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v3,$v4];});
t(function(){$v0=null;$v1=true;$w0=null;$w1=true;$r=(function()use(&$v0,&$v1,&$w0,&$w1){$f='f2';return $f(...[$v0,$v1,'z'=>$w0,'b'=>$w1,'c'=>new ArrayObject([1])]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$r=call_user_func_array('f4',[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...[[1],true]);})();return $r;});
t(function(){$r=(new C0(...['5 apples',7,new ArrayObject([1])]))->v;return $r;});
t(function(){$r=(new C0([1]))->v;return $r;});
t(function(){$v0='5 apples';$v1='1.5';$r=(function()use(&$v0,&$v1){$f=$GLOBALS['f3'];return $f(...[$v0,$v1],...[]);})();return $r;});
t(function(){$r=(function(){$f=new C7;return $f(new ArrayObject([1]),null,1);})();return $r;});
t(function(){$v0=[1];$r=f5(...[&$v0],...[]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0='5';$v2='5 apples';$w0=1;$r=(new ReflectionClass('C0'))->newInstanceArgs([$v0,new ArrayObject([1]),$v2])->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v2,$w0];});
t(function(){$v0=false;$v1=[];$r=(new C6)->m($v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=f5(a:[1],b:0);return $r;});
t(function(){$r=call_user_func($GLOBALS['f3'],2.5,7);return $r;});
t(function(){$r=(new C0(...[]))->v;return $r;});
t(function(){$v0=[];$v1=1;$v2='5';$v3='5';$v4=null;$v5=0;$w0='5 apples';$w1=7;$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$v4,&$v5,&$w0,&$w1){$f=$GLOBALS['f1'];return $f(...[&$v0,&$v1,&$v2,&$v3,&$v4,&$v5,'z'=>&$w0,'b'=>&$w1]);})();return $r;});
t(function(){$r=(function(){$f='f4';return $f();})();return $r;});
t(function(){$w0=7;$w1='1.5';$r=(function()use(&$w0,&$w1){$f='f5';return $f(...['b'=>&$w0,'a'=>&$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$r=f4();return $r;});
