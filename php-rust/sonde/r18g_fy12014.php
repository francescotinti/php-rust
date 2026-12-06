<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

class C0{public $v;function __construct(?int $a,string &$b,?string ...$c){$this->v=[$a,$b,$c];}}
$GLOBALS['f1']=fn(?float $a=null,string|float &$b='d')=>[$a,$b];
class C2{public $v;function __construct(int $a,bool &...$b){$this->v=[$a,$b];}}
$GLOBALS['f3']=function(float|string &$a,float|string &$b,$c='d',array ...$d){yield [$a,$b,$c,$d];};
class C4{function m(float|string &$a,$b,int &...$c){return [$a,$b,$c];}}
$GLOBALS['f5']=fn(int|string &$a=4,string &$b)=>[$a,$b];
class C6{function m(int ...$a){yield [$a];}}
class C7{function __invoke(array &$a=[9],bool &$b,Traversable|array $c){return [$a,$b,$c];}}
t(function(){$r=call_user_func([new C4,'m'],1,1);return $r;});
t(function(){$r=(new C0())->v;return $r;});
t(function(){$v0=1;$v1=2.5;$v3=2.5;$v4=false;$r=(function()use(&$v0,&$v1,&$v3,&$v4){$f=new C7;return $f(...[&$v0,&$v1,new ArrayObject([1]),&$v3,&$v4]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v3,$v4];});
t(function(){$r=(function(){$f=[new C6,'m'];return $f(...[]);})();return $r;});
t(function(){$r=call_user_func_array([new C4,'m'],[null]);return $r;});
t(function(){$r=(new C0(...['1.5',[]],...[]))->v;return $r;});
t(function(){$r=(new C2(...[]))->v;return $r;});
t(function(){$r=(function(){$f=[new C6,'m'];return $f();})();return $r;});
t(function(){$w0=1;$r=(new C2(...['a'=>$w0]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=call_user_func($GLOBALS['f3'],'x',0,0,[]);return $r;});
t(function(){$v0=null;$v1='x';$v2=[];$w1=7;$w2=[];$r=call_user_func_array($GLOBALS['f3'],[$v0,$v1,$v2,'b'=>new ArrayObject([1]),'a'=>$w1,'c'=>$w2]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f3'],['1.5','b'=>[1],'a'=>[]]);return $r;});
t(function(){$r=(new C0(...[],...[]))->v;return $r;});
t(function(){$v0=0;$w0=[];$w1='5';$w2=1;$w3=[1];$r=(function()use(&$v0,&$w0,&$w1,&$w2,&$w3){$f=new C7;return $f(...[$v0,'c'=>$w0,'a'=>$w1,'z'=>$w2,'b'=>$w3]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2,$w3];});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...[[]]);})();return $r;});
t(function(){$r=(new C0(b:0,a:[1]))->v;return $r;});
t(function(){$v0='1.5';$v1=false;$w1=0;$r=call_user_func_array($GLOBALS['f5'],[$v0,$v1,'b'=>new ArrayObject([1]),'a'=>$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w1];});
t(function(){$w0='x';$r=call_user_func_array($GLOBALS['f5'],['b'=>$w0]);return $r;});
t(function(){$v0=false;$v1='5';$r=(function()use(&$v0,&$v1){$f=$GLOBALS['f5'];return $f(...[$v0,$v1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=call_user_func_array($GLOBALS['f3'],['a'=>'5','c'=>2.5,'b'=>false]);return $r;});
t(function(){$r=call_user_func_array([new C4,'m'],['1.5',7,0]);return $r;});
t(function(){$v0=false;$w1=0;$w2='5 apples';$r=array_map($GLOBALS['f3'],[$v0]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(false);})();return $r;});
t(function(){$r=(new C4)->m([],a:'5 apples');return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f();})();return $r;});
t(function(){$v0='5 apples';$v1=true;$r=(new C4)->m($v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0=[];$w0=true;$w1=true;$w2=null;$r=(new C0(...[$v0],...['a'=>$w0,'a'=>$w1,'b'=>$w2]))->v;return $r;});
t(function(){$r=(function(){$f=new C7;return $f(0);})();return $r;});
t(function(){$r=call_user_func([new C6,'m']);return $r;});
t(function(){$v0=1;$r=call_user_func($GLOBALS['f1'],$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f=[new C6,'m'];return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(null,null);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(new ArrayObject([1]),true,'5');})();return $r;});
t(function(){$r=(new C0(...[[],'a'=>'5 apples']))->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...[[1],0,'c'=>new ArrayObject([1]),'a'=>false,'b'=>[]]);})();return $r;});
t(function(){$v0='1.5';$r=(new ReflectionClass('C2'))->newInstanceArgs([$v0])->v;return $r;});
t(function(){$w1=true;$r=call_user_func_array($GLOBALS['f1'],['a'=>new ArrayObject([1]),'b'=>$w1]);return $r;});
t(function(){$v0=[];$v1='1.5';$r=(new C2(...[$v0,$v1,new ArrayObject([1])],...[]))->v;return $r;});
t(function(){$r=(function(){$f=[new C6,'m'];return $f();})();return $r;});
t(function(){$r=(new C2())->v;return $r;});
