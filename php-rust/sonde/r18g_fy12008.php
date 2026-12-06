<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

function f0(?int ...$a){return [$a];}
$GLOBALS['f1']=fn(int|string $a,array &$b=[9],bool &$c=false)=>[$a,$b,$c];
function f2(mixed $a,mixed ...$b){return [$a,$b];}
$GLOBALS['f3']=fn(?int &$a=null,mixed $b=null,bool ...$c)=>[$a,$b,$c];
class C4{static function m(&$a='d',int $b=3,int|string $c=4,float &$d){$a='M';$d='M';return [$a,$b,$c,$d];}}
function f5(...$a){return [$a];}
class C6{static function m(int|float &...$a){yield [$a];}}
class C7{function __invoke(string $a='s',?string $b,mixed $c=null,Traversable|array ...$d){return [$a,$b,$c,$d];}}
t(function(){$r=call_user_func_array(new C7,[1,0,new ArrayObject([1])]);return $r;});
t(function(){$r=(function(){$f='f5';return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func_array('f0',[]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f1'],[0]);return $r;});
t(function(){$r=(function(){$f='C6::m';return $f(...[],...['z'=>'x']);})();return $r;});
t(function(){$r=(function(){$f=new C7;return $f(1,7,null);})();return $r;});
t(function(){$w0=null;$w1=false;$r=call_user_func_array($GLOBALS['f3'],['b'=>&$w0,'a'=>&$w1]);return $r;});
t(function(){$r=(function(){$f='f0';return $f(...[]);})();return $r;});
t(function(){$r=(function(){$f='C6::m';return $f(...[]);})();return $r;});
t(function(){$v0=0;$v1='1.5';$r=f0($v0,$v1);return $r;});
t(function(){$w0=[];$r=(function()use(&$w0){$f=$GLOBALS['f3'];return $f();})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=(function(){$f='f0';return $f(...[]);})();return $r;});
t(function(){$v0=2.5;$v1=7;$v2=null;$r=call_user_func($GLOBALS['f3'],$v0,$v1,$v2);return $r;});
t(function(){$v0=2.5;$v1=1;$v2=false;$r=(function()use(&$v0,&$v1,&$v2){$f='C4::m';return $f(...[$v0,$v1,$v2],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=f5(1);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f();})();return $r;});
t(function(){$r=(function(){$f='f5';return $f();})();return $r;});
t(function(){$r=call_user_func_array('C6::m',[]);return $r;});
t(function(){$w0='1.5';$r=(function()use(&$w0){$f='C4::m';return $f(...[],...['a'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$v0=false;$v1=2.5;$v2=[];$r=call_user_func($GLOBALS['f1'],$v0,$v1,$v2);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$r=(function(){$f='f5';return $f(...[]);})();return $r;});
t(function(){$r=call_user_func('C4::m',null);return $r;});
t(function(){$r=array_map(new C7,[null]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f();})();return $r;});
t(function(){$r=(function(){$f='f2';return $f(...[[],'a'=>'x']);})();return $r;});
t(function(){$r=call_user_func_array(new C7,[]);return $r;});
t(function(){$r=call_user_func('C6::m');return $r;});
t(function(){$r=(function(){$f=new C7;return $f(7);})();return $r;});
t(function(){$r=(function(){$f='f5';return $f(...[],...[]);})();return $r;});
t(function(){$w0=2.5;$r=C6::m(...[],...['z'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(0,[],[1]);})();return $r;});
t(function(){$v0=0;$v1=2.5;$v2=false;$v3=true;$w0=null;$w1=7;$w2=false;$w3=1;$w4=[1];$r=C4::m(...[$v0,$v1,$v2,$v3],...['d'=>$w0,'a'=>$w1,'a'=>$w2,'c'=>$w3,'b'=>$w4]);return $r;});
t(function(){$r=(function(){$f=new C7;return $f(...[]);})();return $r;});
t(function(){$r=array_map($GLOBALS['f3'],[null]);return $r;});
t(function(){$r=call_user_func_array('C4::m',[false,true,0,'b'=>[1]]);return $r;});
t(function(){$w0=7;$w1='5';$w2='5 apples';$r=call_user_func($GLOBALS['f3'],new ArrayObject([1]));return $r;});
t(function(){$r=call_user_func_array('f2',['1.5']);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...['b'=>1]);})();return $r;});
t(function(){$r=f2(...[new ArrayObject([1])],...[]);return $r;});
t(function(){$r=call_user_func(new C7,new ArrayObject([1]),7,'x');return $r;});
