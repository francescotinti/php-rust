<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

class C0{function __invoke(mixed $a=null,float|string $b,mixed ...$c){return [$a,$b,$c];}}
function f1(bool $a){return [$a];}
function f2(float|string $a,$b,$c='d',int &...$d){return [$a,$b,$c,$d];}
class C3{static function m(bool $a,int|string $b,?float ...$c){return [$a,$b,$c];}}
$GLOBALS['f4']=fn(float|string $a)=>[$a];
class C5{function m($a,?int $b){return [$a,$b];}}
class C6{function m(...$a){return [$a];}}
class C7{public $v;function __construct(int $a=3){$this->v=[$a];}}
t(function(){$r=call_user_func_array('C3::m',[]);return $r;});
t(function(){$r=call_user_func_array('C3::m',['5 apples','a'=>null,'b'=>new ArrayObject([1])]);return $r;});
t(function(){$r=(new C7(...[],...[]))->v;return $r;});
t(function(){$r=f1(...[],...['a'=>null]);return $r;});
t(function(){$r=(function(){$f=[new C5,'m'];return $f();})();return $r;});
t(function(){$r=f2(...[]);return $r;});
t(function(){$r=(new C7('1.5',a:0))->v;return $r;});
t(function(){$r=array_map($GLOBALS['f4'],[true]);return $r;});
t(function(){$v0='1.5';$r=call_user_func_array($GLOBALS['f4'],[&$v0]);return $r;});
t(function(){$r=(new C5)->m(...[]);return $r;});
t(function(){$r=call_user_func_array('f1',[new ArrayObject([1])]);return $r;});
t(function(){$r=call_user_func_array('f1',[null,7]);return $r;});
t(function(){$r=(new C7(...[true],...[]))->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[null]);})();return $r;});
t(function(){$w0='5';$w1='5 apples';$w2='5 apples';$r=call_user_func('f2');return $r;});
t(function(){$r=(function(){$f=new C0;return $f(new ArrayObject([1]));})();return $r;});
t(function(){$r=(new C7(...[],...[]))->v;return $r;});
t(function(){$v0='5 apples';$r=call_user_func_array($GLOBALS['f4'],[$v0]);return $r;});
t(function(){$r=(new C7('x'))->v;return $r;});
t(function(){$v1=1;$r=call_user_func_array($GLOBALS['f4'],[new ArrayObject([1]),$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1];});
t(function(){$r=(new C7(...[[],'a'=>true]))->v;return $r;});
t(function(){$v0=false;$v1=false;$r=call_user_func_array('f1',[$v0,$v1]);return $r;});
t(function(){$r=call_user_func(new C0,new ArrayObject([1]),'5');return $r;});
t(function(){$r=(function(){$f=new C0;return $f(...[]);})();return $r;});
t(function(){$r=(new C7(...['x']))->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[],...['a'=>[]]);})();return $r;});
t(function(){$r=(new C6)->m(...[]);return $r;});
t(function(){$r=(function(){$f='f1';return $f(...['1.5']);})();return $r;});
t(function(){$r=call_user_func_array(new C0,[]);return $r;});
t(function(){$r=call_user_func_array('f1',['5 apples']);return $r;});
t(function(){$w0=0;$w1=2.5;$r=(function()use(&$w0,&$w1){$f=new C0;return $f(...[new ArrayObject([1]),'b'=>$w0,'a'=>$w1]);})();return $r;});
t(function(){$r=call_user_func_array([new C6,'m'],[]);return $r;});
t(function(){$w0=false;$r=(new C7(a:$w0))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=(function(){$f=[new C5,'m'];return $f(...['b'=>'5 apples','a'=>1]);})();return $r;});
t(function(){$v0=0;$r=(new C6)->m(...[&$v0],...[]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func([new C6,'m']);return $r;});
t(function(){$r=(function(){$f=[new C5,'m'];return $f();})();return $r;});
t(function(){$r=(function(){$f='f2';return $f(...[new ArrayObject([1])],...['a'=>1,'b'=>'1.5']);})();return $r;});
t(function(){$r=call_user_func([new C5,'m'],false,null,7);return $r;});
t(function(){$v0=0;$v1=[1];$v2=null;$w0=0;$r=(new C7($v0,$v1,$v2,a:$w0))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0];});
