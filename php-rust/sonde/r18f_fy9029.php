<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

class C0{public $v;function __construct(int|string $a=4,bool $b=false,int|string $c,int $d=3){$this->v=[$a,$b,$c,$d];}}
$GLOBALS['f1']=function(string $a,$b,int|float $c=1,int|string $d){return [$a,$b,$c,$d];};
function f2(string ...$a){return [$a];}
$GLOBALS['f3']=fn(int|string $a,?string $b,?float $c,Traversable|array ...$d)=>[$a,$b,$c,$d];
$GLOBALS['f4']=fn(?float $a=null,string $b,string $c,Traversable|array $d)=>[$a,$b,$c,$d];
class C5{function __invoke($a,?float $b=null){return [$a,$b];}}
$GLOBALS['f6']=function(int|float $a){return [$a];};
class C7{public $v;function __construct(int|string $a,self|float $b=2.5,&$c,int|float ...$d){$this->v=[$a,$b,$c,$d];}}
t(function(){$r=(function(){$f='f2';return $f();})();return $r;});
t(function(){$v0=1;$v1='x';$r=(function()use(&$v0,&$v1){$f=$GLOBALS['f3'];return $f(...[&$v0,&$v1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(new C7('1.5',false,null,[1],[]))->v;return $r;});
t(function(){$w0=false;$w1='1.5';$r=call_user_func($GLOBALS['f1']);return $r;});
t(function(){$r=(function(){$f=new C5;return $f(...[[],'b'=>0]);})();return $r;});
t(function(){$r=call_user_func(new C5,1);return $r;});
t(function(){$v0=false;$v1=0;$r=(new C7(...[$v0,$v1]))->v;return $r;});
t(function(){$v0=true;$v1='5';$v2=0;$r=(new C7(...[&$v0,&$v1,&$v2],...[]))->v;return $r;});
t(function(){$r=(new C7(...['1.5','x',0]))->v;return $r;});
t(function(){$v0='x';$v1=[];$v2=1;$r=call_user_func_array($GLOBALS['f6'],[&$v0,&$v1,&$v2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(...[]);})();return $r;});
t(function(){$v0='1.5';$v1='5';$v2=false;$r=(new C7($v0,$v1,$v2))->v;return $r;});
t(function(){$r=(new C0(...['d'=>[],'b'=>'5','c'=>'5','a'=>7]))->v;return $r;});
t(function(){$v0=true;$v1=null;$v2=true;$r=(new C0(...[&$v0,&$v1,&$v2]))->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(...[],...['c'=>2.5,'a'=>null,'b'=>[1],'d'=>1]);})();return $r;});
t(function(){$v0=null;$v1=false;$w0=true;$r=(function()use(&$v0,&$v1,&$w0){$f=$GLOBALS['f6'];return $f($v0,$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$r=call_user_func_array($GLOBALS['f1'],[true,0]);return $r;});
t(function(){$v0='x';$v1='x';$r=call_user_func_array(new C5,[$v0,$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=call_user_func_array($GLOBALS['f4'],[7,true,new ArrayObject([1]),new ArrayObject([1])]);return $r;});
t(function(){$v0='5';$v1=7;$r=call_user_func_array($GLOBALS['f3'],[$v0,$v1,new ArrayObject([1])]);return $r;});
t(function(){$r=(new C7(...[],...[]))->v;return $r;});
t(function(){$v1='1.5';$r=(function()use(&$v1){$f=$GLOBALS['f3'];return $f(new ArrayObject([1]),$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1];});
t(function(){$v0=[1];$v1=7;$v2=false;$r=(new C0(...[$v0,$v1,$v2]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$v0=true;$r=(function()use(&$v0){$f=new C5;return $f(...[$v0]);})();return $r;});
t(function(){$r=(new ReflectionClass('C7'))->newInstanceArgs([[1]])->v;return $r;});
t(function(){$v0=[1];$v1=7;$w0='5';$w1=2.5;$w2=false;$r=call_user_func_array($GLOBALS['f3'],[$v0,$v1,'b'=>$w0,'c'=>$w1,'a'=>$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1,$w2];});
t(function(){$r=call_user_func_array($GLOBALS['f6'],[]);return $r;});
t(function(){$r=f2();return $r;});
t(function(){$v0=1;$v1='5 apples';$v2=[1];$r=call_user_func($GLOBALS['f4'],$v0,$v1,$v2);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=array_map($GLOBALS['f6'],[true]);return $r;});
t(function(){$v0='1.5';$v1=[];$v3='1.5';$v4=7;$r=(new C7($v0,$v1,new ArrayObject([1]),$v3,$v4))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v3,$v4];});
t(function(){$r=(new ReflectionClass('C7'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=f2(...[]);return $r;});
t(function(){$r=(new ReflectionClass('C7'))->newInstanceArgs([new ArrayObject([1]),'1.5'])->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(...['5 apples',7,'5',[],true,true]);})();return $r;});
t(function(){$v0='1.5';$v1=1;$r=(function()use(&$v0,&$v1){$f=$GLOBALS['f3'];return $f(...[$v0,$v1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...['5 apples'],...['c'=>'1.5','a'=>2.5,'b'=>2.5,'a'=>0]);})();return $r;});
t(function(){$r=call_user_func_array('f2',[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(...[]);})();return $r;});
t(function(){$r=(new C0(...[true,'x',7]))->v;return $r;});
