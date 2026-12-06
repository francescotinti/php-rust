<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

function f0(...$a){yield [$a];}
class C1{public $v;function __construct(int &$a){$this->v=[$a];}}
class C2{public $v;function __construct(float $a,bool &$b=false,&$c,array $d){$this->v=[$a,$b,$c,$d];}}
class C3{public $v;function __construct(int|string $a,bool $b=false){$this->v=[$a,$b];}}
$GLOBALS['f4']=fn($a)=>[$a];
class C5{public $v;function __construct($a,Traversable|array $b,int|float &$c=1){$this->v=[$a,$b,$c];}}
function f6(Traversable|array $a,int $b){return [$a,$b];}
function f7(float|string $a,int $b,$c,string $d='s'){return [$a,$b,$c,$d];}
t(function(){$v0=null;$w0=[1];$r=array_map($GLOBALS['f4'],[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f('5 apples');})();return $r;});
t(function(){$r=(function(){$f='f6';return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f4'],[]);return $r;});
t(function(){$v0=false;$v1=[1];$r=f7(...)($v0,$v1);return $r;});
t(function(){$r=(new C3(a:true,b:7))->v;return $r;});
t(function(){$v0=false;$v1=true;$v2='1.5';$v3='5';$r=(function()use(&$v0,&$v1,&$v2,&$v3){$f='f7';return $f(...[&$v0,&$v1,&$v2,&$v3],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3];});
t(function(){$v0=0;$v1=2.5;$v2=[1];$w0=true;$r=(new C1($v0,$v1,$v2,a:$w0))->v;return $r;});
t(function(){$v0=1;$v1='5 apples';$v2=[];$v3=0;$r=(function()use(&$v0,&$v1,&$v2,&$v3){$f='f7';return $f(...[$v0,$v1,$v2,$v3]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3];});
t(function(){$r=call_user_func_array($GLOBALS['f4'],[]);return $r;});
t(function(){$r=(new ReflectionClass('C2'))->newInstanceArgs([0,false])->v;return $r;});
t(function(){$r=(function(){$f='f0';return $f();})();return $r;});
t(function(){$r=f0(...[],...[]);return $r;});
t(function(){$v0='1.5';$v1=7;$v2='5';$v3=[1];$r=(new C2(...[&$v0,&$v1,&$v2,&$v3],...[]))->v;return $r;});
t(function(){$r=(new ReflectionClass('C2'))->newInstanceArgs([[1],null,'5 apples'])->v;return $r;});
t(function(){$r=(new C3(...[],...['a'=>1]))->v;return $r;});
t(function(){$r=(new C1(new ArrayObject([1]),a:false))->v;return $r;});
t(function(){$v0=7;$v1=2.5;$v2='x';$r=(new C5(...[$v0,$v1,$v2]))->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[]);})();return $r;});
t(function(){$r=call_user_func_array('f0',[]);return $r;});
t(function(){$v0=[1];$v1='5 apples';$v2=null;$v3=0;$r=(function()use(&$v0,&$v1,&$v2,&$v3){$f='f6';return $f($v0,$v1,$v2,$v3);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3];});
t(function(){$v0=0;$v1=7;$w0=7;$r=(function()use(&$v0,&$v1,&$w0){$f='f7';return $f(...[&$v0,&$v1,new ArrayObject([1]),new ArrayObject([1]),'d'=>&$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$r=(function(){$f='f0';return $f();})();return $r;});
t(function(){$r=(function(){$f='f6';return $f(...[null,1],...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[null,[]]);})();return $r;});
t(function(){$r=(new C3(null,b:'x'))->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[[],'a'=>[1]]);})();return $r;});
t(function(){$r=(new C1(7))->v;return $r;});
t(function(){$r=(new C1(...[],...[]))->v;return $r;});
t(function(){$w0=7;$w2='1.5';$w3='x';$r=(new C2(c:$w0,a:new ArrayObject([1]),b:$w2,d:$w3))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w2,$w3];});
t(function(){$v0=2.5;$v1=2.5;$v2=true;$r=(new C2(...[&$v0,&$v1,&$v2,new ArrayObject([1])],...[]))->v;return $r;});
t(function(){$v0=[1];$v1=true;$r=(new C5(...[&$v0,&$v1],...[]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(new C2(...[],...[]))->v;return $r;});
t(function(){$r=(new C1())->v;return $r;});
t(function(){$v0=true;$r=(new C5($v0))->v;return $r;});
t(function(){$r=(new C3(...[7,'x'],...['a'=>1]))->v;return $r;});
t(function(){$v1=[];$r=(new C1(new ArrayObject([1]),$v1))->v;return $r;});
t(function(){$r=call_user_func($GLOBALS['f4'],new ArrayObject([1]));return $r;});
t(function(){$v0=[];$v1=null;$r=f7(...[&$v0,&$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=f6(...)();return $r;});
