<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

$GLOBALS['f0']=fn(mixed $a,bool $b=false,&$c,int|float $d)=>[$a,$b,$c,$d];
class C1{function m(array $a){yield [$a];}}
function f2(?int $a,&...$b){return [$a,$b];}
class C3{public $v;function __construct($a='d',int|string $b,bool $c,string $d){$this->v=[$a,$b,$c,$d];}}
class C4{function m(?int $a,float $b=2.5,$c='d',Traversable|array $d=[]){return [$a,$b,$c,$d];}}
class C5{function m(string $a='s',Traversable|array $b=[],mixed $c){return [$a,$b,$c];}}
class C6{static function m(mixed $a=null){return [$a];}}
class C7{static function m(int|float $a,int|float &$b,string|float $c){return [$a,$b,$c];}}
t(function(){$v0=[1];$r=(new C1)->m($v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(new C4)->m(...[1],...[]);return $r;});
t(function(){$r=(new C4)->m(2.5,[],[]);return $r;});
t(function(){$r=(new C3(...['1.5',2.5,0],...[]))->v;return $r;});
t(function(){$v0='x';$w0=0;$r=C6::m($v0,a:$w0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=(function(){$f='f2';return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f=[new C4,'m'];return $f(...[true,new ArrayObject([1]),0,[]]);})();return $r;});
t(function(){$w0=2.5;$r=f2(...['a'=>&$w0]);return $r;});
t(function(){$r=f2(...)(true,[1]);return $r;});
t(function(){$r=(new C4)->m(...['5 apples'],...[]);return $r;});
t(function(){$r=call_user_func_array('C7::m',[]);return $r;});
t(function(){$v0=1;$v1='x';$v2=1;$r=(new C3($v0,$v1,$v2))->v;return $r;});
t(function(){$r=(new C3(0,null,7,[]))->v;return $r;});
t(function(){$v1='5';$r=(function()use(&$v1){$f='C7::m';return $f(new ArrayObject([1]),$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1];});
t(function(){$r=call_user_func([new C1,'m']);return $r;});
t(function(){$r=(function(){$f=[new C5,'m'];return $f(7);})();return $r;});
t(function(){$v0=true;$v1='1.5';$r=(function()use(&$v0,&$v1){$f='C7::m';return $f(...[$v0,$v1],...[]);})();return $r;});
t(function(){$v0=[1];$v1=2.5;$v2='5';$v3='5 apples';$w0='5 apples';$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$w0){$f=[new C4,'m'];return $f($v0,$v1,$v2,$v3);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$w0];});
t(function(){$w0=null;$w1=true;$w2=false;$w3=[1];$r=(function()use(&$w0,&$w1,&$w2,&$w3){$f=$GLOBALS['f0'];return $f(...[],...['a'=>$w0,'c'=>$w1,'b'=>$w2,'d'=>$w3]);})();return $r;});
t(function(){$v0=7;$v1=[1];$v2=[1];$w1=1;$r=C6::m(...[$v0,$v1,$v2],...['a'=>new ArrayObject([1]),'a'=>$w1]);return $r;});
t(function(){$v0=false;$w0=[];$w1=[1];$r=(new C5)->m(...[$v0],...['a'=>$w0,'b'=>$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$w0=0;$r=C6::m(a:$w0);return $r;});
t(function(){$r=(new C3(...[],...[]))->v;return $r;});
t(function(){$r=(function(){$f=[new C1,'m'];return $f(...[0]);})();return $r;});
t(function(){$r=call_user_func('f2');return $r;});
t(function(){$r=(function(){$f=[new C4,'m'];return $f(...[7,7,'d'=>new ArrayObject([1]),'c'=>null,'b'=>1]);})();return $r;});
t(function(){$r=(new C5)->m(...[null,1,'1.5'],...['c'=>[]]);return $r;});
t(function(){$v0=2.5;$v1=true;$v2='5 apples';$r=(function()use(&$v0,&$v1,&$v2){$f=[new C4,'m'];return $f($v0,$v1,$v2);})();return $r;});
t(function(){$v0=1;$v1=7;$r=(function()use(&$v0,&$v1){$f='C7::m';return $f($v0,$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=f2(...[],...['a'=>0]);return $r;});
t(function(){$v0='5';$v1=2.5;$r=call_user_func_array($GLOBALS['f0'],[&$v0,&$v1]);return $r;});
t(function(){$v0=[];$r=call_user_func_array([new C1,'m'],[&$v0]);return $r;});
t(function(){$r=(new C3(c:'5 apples',d:'5 apples'))->v;return $r;});
t(function(){$v0='5 apples';$v1=7;$w0=null;$r=call_user_func('C7::m',$v0,$v1);return $r;});
t(function(){$v0=false;$w0='5';$w1='1.5';$r=call_user_func($GLOBALS['f0'],$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$r=(new C5)->m(...[true,[1]],...['a'=>0,'c'=>0,'a'=>'1.5']);return $r;});
t(function(){$r=call_user_func_array('f2',[true,'x',7,'a'=>false]);return $r;});
t(function(){$v1='5 apples';$v2=7;$v3='1.5';$w0=7;$w1=[1];$r=(function()use(&$v1,&$v2,&$v3,&$w0,&$w1){$f=[new C4,'m'];return $f(...[new ArrayObject([1]),&$v1,&$v2,&$v3],...['d'=>&$w0,'c'=>&$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1,$v2,$v3,$w0,$w1];});
t(function(){$v0=null;$v1=2.5;$v2='1.5';$v3='x';$w0=[];$w1='1.5';$r=(new C3(...[&$v0,&$v1,&$v2,&$v3,'b'=>&$w0,'c'=>&$w1]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$w0,$w1];});
t(function(){$v0=2.5;$v1='5';$v2=0;$v3=[1];$w1=0;$r=(new C3(...[$v0,$v1,$v2,$v3,'c'=>new ArrayObject([1]),'a'=>$w1]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$w1];});
