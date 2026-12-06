<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

class C0{function __invoke(bool $a){return [$a];}}
class C1{public $v;function __construct(int|string $a){$this->v=[$a];}}
class C2{function m(?string &$a,int &$b,?string $c,?string ...$d){$a='M';$b='M';return [$a,$b,$c,$d];}}
class C3{function m(int|string $a=4,int|string $b,int|float $c,$d){return [$a,$b,$c,$d];}}
class C4{public $v;function __construct(?float $a,Traversable|array $b=[]){$this->v=[$a,$b];}}
class C5{static function m(int|string $a,...$b){return [$a,$b];}}
$GLOBALS['f6']=function(int|string $a,?int $b=null,float $c){return [$a,$b,$c];};
$GLOBALS['f7']=function(string|float &$a='d',int $b){yield [$a,$b];};
t(function(){$v0=true;$w0=1;$r=call_user_func('C5::m',$v0);return $r;});
t(function(){$v0='x';$v1='1.5';$v2=true;$r=call_user_func_array($GLOBALS['f6'],[$v0,$v1,$v2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=call_user_func_array($GLOBALS['f6'],[1,1,'b'=>'5 apples','a'=>'1.5','c'=>'x']);return $r;});
t(function(){$r=(new C3)->m(...['5',1,'5','1.5'],...[]);return $r;});
t(function(){$r=(new C4(...[new ArrayObject([1]),true],...[]))->v;return $r;});
t(function(){$r=array_map($GLOBALS['f7'],[null]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f6'],[[1],'b'=>[1],'a'=>true]);return $r;});
t(function(){$v0=[1];$w0=false;$r=call_user_func_array(new C0,[$v0,'a'=>$w0]);return $r;});
t(function(){$r=call_user_func_array('C5::m',[]);return $r;});
t(function(){$v0='5';$r=(new C1($v0))->v;return $r;});
t(function(){$r=(new ReflectionClass('C4'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=(new ReflectionClass('C4'))->newInstanceArgs(['1.5'])->v;return $r;});
t(function(){$v0='x';$r=(new C1(...[&$v0]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(new C1(...['5','a'=>'5']))->v;return $r;});
t(function(){$v0=false;$v1='5';$r=(new ReflectionClass('C4'))->newInstanceArgs([$v0,$v1])->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0=true;$r=call_user_func_array(new C0,[$v0]);return $r;});
t(function(){$v0=false;$v1=[];$v2=1;$r=(new C2)->m($v0,$v1,$v2,new ArrayObject([1]));return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=call_user_func_array($GLOBALS['f7'],[2.5,0]);return $r;});
t(function(){$v0=1;$v1=true;$r=call_user_func($GLOBALS['f6'],$v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0=false;$v1=1;$v2=7;$r=call_user_func($GLOBALS['f6'],$v0,$v1,$v2);return $r;});
t(function(){$r=(new C1(...[null,new ArrayObject([1]),7],...[]))->v;return $r;});
t(function(){$v0=1;$r=call_user_func($GLOBALS['f7'],$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$w0=0;$w1=[];$r=(new C4(...['z'=>$w0,'a'=>$w1]))->v;return $r;});
t(function(){$r=call_user_func_array([new C2,'m'],[true,2.5,'a'=>'x','c'=>null,'b'=>1]);return $r;});
t(function(){$r=(new ReflectionClass('C4'))->newInstanceArgs([])->v;return $r;});
t(function(){$r=(new C1(1,0,2.5,a:'5'))->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f([1]);})();return $r;});
t(function(){$r=(function(){$f=new C0;return $f(...[]);})();return $r;});
t(function(){$w0=7;$r=(new C3)->m(...['a'=>$w0]);return $r;});
t(function(){$r=(new C2)->m(...[null,true],...['a'=>new ArrayObject([1])]);return $r;});
t(function(){$r=C5::m(2.5,a:new ArrayObject([1]));return $r;});
t(function(){$v0='1.5';$v1='x';$r=(new ReflectionClass('C4'))->newInstanceArgs([$v0,$v1])->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(new C2)->m(...[null,2.5,'x'],...['c'=>7]);return $r;});
t(function(){$r=(new ReflectionClass('C4'))->newInstanceArgs(['5 apples'])->v;return $r;});
t(function(){$r=call_user_func($GLOBALS['f6'],new ArrayObject([1]));return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(2.5);})();return $r;});
t(function(){$r=(new C3)->m(...[]);return $r;});
t(function(){$r=C5::m(...[[]]);return $r;});
t(function(){$r=call_user_func('C5::m');return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(...[new ArrayObject([1]),'x','a'=>new ArrayObject([1])]);})();return $r;});
