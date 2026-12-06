<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

class C0{function __invoke(int|string &$a,?string &...$b){return [$a,$b];}}
function f1(mixed $a=null,int|float $b){return [$a,$b];}
function f2(?float &$a,&$b,&$c='d',float|string ...$d){return [$a,$b,$c,$d];}
function f3(int|string $a,?float ...$b){return [$a,$b];}
$GLOBALS['f4']=fn(mixed $a=null,array $b,&$c,int|string &...$d)=>[$a,$b,$c,$d];
class C5{public $v;function __construct(Traversable|array &$a,bool $b,float|string $c,int|string $d){$this->v=[$a,$b,$c,$d];}}
class C6{public $v;function __construct(int|float ...$a){$this->v=[$a];}}
function f7(string|float $a,&$b,mixed $c=null){yield [$a,$b,$c];}
t(function(){$w0='1.5';$r=call_user_func('f3');return $r;});
t(function(){$r=f1(...[false],...[]);return $r;});
t(function(){$r=(new ReflectionClass('C5'))->newInstanceArgs([7,null,0,[1],7])->v;return $r;});
t(function(){$v0=false;$v1=1;$r=(new C6(...[&$v0,&$v1]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(function(){$f='f1';return $f(...[0,'5 apples','b'=>0,'a'=>[]]);})();return $r;});
t(function(){$r=call_user_func_array(new C0,[]);return $r;});
t(function(){$r=(new C5(...[],...['c'=>true,'a'=>true,'d'=>7,'b'=>[1]]))->v;return $r;});
t(function(){$r=(new ReflectionClass('C5'))->newInstanceArgs([[],[1],'1.5',1,7,false])->v;return $r;});
t(function(){$r=(function(){$f=new C0;return $f(...[true,[],null],...['a'=>true]);})();return $r;});
t(function(){$v0=1;$v1=false;$r=(new C5(...[&$v0,&$v1],...[]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$w0='5 apples';$r=(function()use(&$w0){$f='f7';return $f(...[],...['c'=>$w0]);})();return $r;});
t(function(){$r=f3(...[true,'a'=>2.5]);return $r;});
t(function(){$r=(function(){$f=new C0;return $f('5');})();return $r;});
t(function(){$v0=null;$v1='1.5';$w0=0;$w1=7;$r=(function()use(&$v0,&$v1,&$w0,&$w1){$f='f1';return $f($v0,$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$r=call_user_func_array(new C0,['5']);return $r;});
t(function(){$v0=null;$v1='5';$r=call_user_func_array('f1',[&$v0,&$v1]);return $r;});
t(function(){$r=(function(){$f='f3';return $f();})();return $r;});
t(function(){$r=call_user_func(new C0);return $r;});
t(function(){$r=(new C6(...[],...[]))->v;return $r;});
t(function(){$r=(new C5(...[null],...[]))->v;return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f4'],[]);return $r;});
t(function(){$r=call_user_func_array('f2',[]);return $r;});
t(function(){$v0='5 apples';$v1='5 apples';$r=call_user_func('f7',$v0,$v1,new ArrayObject([1]));return $r;});
t(function(){$r=(function(){$f='f1';return $f();})();return $r;});
t(function(){$r=call_user_func_array('f3',[]);return $r;});
t(function(){$r=(function(){$f='f7';return $f(...[]);})();return $r;});
t(function(){$v0=true;$v1='1.5';$r=(function()use(&$v0,&$v1){$f='f1';return $f(...[&$v0,&$v1]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f4'],[[],0,[1],0,'x','a'=>'1.5','b'=>[1]]);return $r;});
t(function(){$r=(new C6())->v;return $r;});
t(function(){$v0='1.5';$r=f1(...[$v0],...[]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$w0='5 apples';$r=f3(...[],...['a'=>$w0]);return $r;});
t(function(){$r=(function(){$f='f3';return $f();})();return $r;});
t(function(){$r=(new C5(...[null,'d'=>new ArrayObject([1]),'z'=>null]))->v;return $r;});
t(function(){$v0=2.5;$v1=0;$r=call_user_func_array('f2',[$v0,$v1]);return $r;});
t(function(){$v0='5 apples';$r=call_user_func_array('f3',[$v0]);return $r;});
t(function(){$r=(function(){$f='f3';return $f(...[7]);})();return $r;});
t(function(){$r=(new C6())->v;return $r;});
t(function(){$r=f1(...[],...['z'=>7,'a'=>[1]]);return $r;});
t(function(){$r=(function(){$f=new C0;return $f(...[],...[]);})();return $r;});
t(function(){$v0=7;$v1=[1];$v2=1;$w0=[1];$r=f2(...[$v0,$v1,$v2,'c'=>$w0]);return $r;});
