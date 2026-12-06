<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

class C0{function m(int|string &$a=4,float|string &$b){$a='M';$b='M';return [$a,$b];}}
class C1{function m(&$a,int|string $b,&$c,&...$d){return [$a,$b,$c,$d];}}
function f2(?string $a,array &$b,string $c,&$d){return [$a,$b,$c,$d];}
$GLOBALS['f3']=function(?float &$a,&$b,&$c,float|string &$d=1.5){return [$a,$b,$c,$d];};
$GLOBALS['f4']=function(array $a,string ...$b){yield [$a,$b];};
class C5{static function m(?float $a,?float &$b,int|float $c){return [$a,$b,$c];}}
$GLOBALS['f6']=fn(float|string &$a,float &...$b)=>[$a,$b];
class C7{function __invoke($a){return [$a];}}
t(function(){$w0='1.5';$r=call_user_func_array([new C1,'m'],['a'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(false);})();return $r;});
t(function(){$v0='1.5';$v1=[];$r=(function()use(&$v0,&$v1){$f=new C7;return $f($v0,$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(function(){$f=[new C0,'m'];return $f(...[0]);})();return $r;});
t(function(){$w0='1.5';$r=(function()use(&$w0){$f=new C7;return $f(...[],...['a'=>$w0]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...['b'=>'1.5']);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...[],...['b'=>'5 apples']);})();return $r;});
t(function(){$r=(function(){$f='C5::m';return $f(...[0,'5 apples'],...['b'=>null,'c'=>7]);})();return $r;});
t(function(){$r=(new C0)->m(...[],...[]);return $r;});
t(function(){$v0=2.5;$w0=0;$w1=[];$r=(new C0)->m($v0,b:$w0,z:$w1);return $r;});
t(function(){$r=(function(){$f=new C7;return $f();})();return $r;});
t(function(){$v0=0;$w0=[1];$r=call_user_func($GLOBALS['f4'],$v0);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f=new C7;return $f(...[]);})();return $r;});
t(function(){$w0=2.5;$w1=[1];$r=(function()use(&$w0,&$w1){$f='C5::m';return $f();})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$v0=7;$r=call_user_func_array('C5::m',[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=true;$v1='x';$v2='5 apples';$w0='5 apples';$w1=7;$w2='x';$w3='5';$r=(function()use(&$v0,&$v1,&$v2,&$w0,&$w1,&$w2,&$w3){$f=$GLOBALS['f3'];return $f($v0,$v1,$v2);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1,$w2,$w3];});
t(function(){$r=call_user_func_array($GLOBALS['f3'],[false,'c'=>'x']);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f6'],[]);return $r;});
t(function(){$r=(function(){$f='C5::m';return $f(...[false,false,7,null]);})();return $r;});
t(function(){$v0=true;$r=call_user_func_array($GLOBALS['f6'],[$v0]);return $r;});
t(function(){$v0=7;$w1=0;$w2='1.5';$r=array_map($GLOBALS['f3'],[$v0]);return $r;});
t(function(){$v0=null;$v1='x';$v2='1.5';$w0=false;$r=C5::m($v0,$v1,$v2,c:$w0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0];});
t(function(){$v0='1.5';$v1=null;$v3='x';$v4=7;$v5='5 apples';$r=call_user_func_array('f2',[$v0,$v1,new ArrayObject([1]),$v3,$v4,$v5]);return $r;});
t(function(){$v0=[];$w0=1;$r=(function()use(&$v0,&$w0){$f='f2';return $f(...[&$v0,'d'=>&$w0,'a'=>new ArrayObject([1]),'b'=>new ArrayObject([1])]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$v0=true;$v1='x';$v2=1;$w1='5';$r=(function()use(&$v0,&$v1,&$v2,&$w1){$f='C5::m';return $f(...[$v0,$v1,$v2,'c'=>new ArrayObject([1]),'a'=>$w1]);})();return $r;});
t(function(){$r=(new C1)->m();return $r;});
t(function(){$r=f2('1.5',true,new ArrayObject([1]));return $r;});
t(function(){$v0=7;$v1='x';$r=(new C0)->m($v0,$v1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0='x';$v1='x';$v2=0;$v3='5 apples';$v4=[];$v5=2.5;$w0=false;$w1=0;$w2=1;$r=call_user_func_array('f2',[$v0,$v1,$v2,$v3,$v4,$v5,'d'=>$w0,'c'=>$w1,'a'=>$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$v4,$v5,$w0,$w1,$w2];});
t(function(){$w0='x';$r=call_user_func($GLOBALS['f6']);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=(function(){$f=new C7;return $f(2.5);})();return $r;});
t(function(){$v0=1;$v1=[1];$r=call_user_func_array(new C7,[&$v0,&$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=(function(){$f=new C7;return $f();})();return $r;});
t(function(){$r=call_user_func([new C0,'m'],[1],7);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f3'];return $f(...[null,1,false]);})();return $r;});
t(function(){$v0=true;$w0=0;$r=(function()use(&$v0,&$w0){$f=$GLOBALS['f4'];return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$w0=0;$w1=false;$w2=0;$r=(new C1)->m(c:$w0,a:$w1,b:$w2);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2];});
t(function(){$v0='5 apples';$r=array_map(new C7,[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f();})();return $r;});
