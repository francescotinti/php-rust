<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

function f0(mixed &$a,?float ...$b){return [$a,$b];}
$GLOBALS['f1']=fn(bool $a=false,$b='d')=>[$a,$b];
$GLOBALS['f2']=fn(string|float $a='d',string $b)=>[$a,$b];
class C3{function __invoke(float $a,string|float ...$b){return [$a,$b];}}
$GLOBALS['f4']=fn(string|float &...$a)=>[$a];
$GLOBALS['f5']=function(int|float $a=1,int|float $b,bool ...$c){return [$a,$b,$c];};
class C6{static function m(int|float &$a,mixed $b,Traversable|array &...$c){return [$a,$b,$c];}}
$GLOBALS['f7']=fn(?float &$a,?string &$b,?int $c=null,float|string $d)=>[$a,$b,$c,$d];
t(function(){$w0='1.5';$r=(function()use(&$w0){$f=new C3;return $f(...[],...['a'=>&$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$w0=null;$w2=[];$w3=true;$r=(function()use(&$w0,&$w2,&$w3){$f=$GLOBALS['f7'];return $f(...['a'=>$w0,'d'=>new ArrayObject([1]),'b'=>$w2,'c'=>$w3]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w2,$w3];});
t(function(){$r=(function(){$f='C6::m';return $f(...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(...['x','5'],...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(true);})();return $r;});
t(function(){$r=f0(...)();return $r;});
t(function(){$v0=null;$v1=2.5;$w0=1;$r=call_user_func_array($GLOBALS['f7'],[$v0,$v1,'c'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$v0=2.5;$v1='5';$w0='5';$w1=false;$r=(function()use(&$v0,&$v1,&$w0,&$w1){$f=$GLOBALS['f2'];return $f(...[$v0,$v1,'b'=>$w0,'a'=>$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$v0=[1];$v1='5';$r=C6::m(...[&$v0,&$v1],...[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f();})();return $r;});
t(function(){$r=(function(){$f='C6::m';return $f(...[],...['a'=>'5']);})();return $r;});
t(function(){$v0=true;$r=call_user_func_array($GLOBALS['f2'],[&$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f();})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f();})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[],...[]);})();return $r;});
t(function(){$v0=[];$v1='x';$r=call_user_func_array($GLOBALS['f2'],[$v0,$v1,'b'=>new ArrayObject([1])]);return $r;});
t(function(){$w0=2.5;$r=C6::m(a:$w0);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f2'],[]);return $r;});
t(function(){$v1=2.5;$w0=true;$w1=2.5;$w2='1.5';$r=call_user_func_array($GLOBALS['f7'],[new ArrayObject([1]),$v1,'b'=>$w0,'c'=>$w1,'a'=>$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v1,$w0,$w1,$w2];});
t(function(){$v0=0;$r=call_user_func_array(new C3,[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=C6::m(...['1.5',[]]);return $r;});
t(function(){$v0=[];$v1=[];$v2=true;$r=(function()use(&$v0,&$v1,&$v2){$f=$GLOBALS['f1'];return $f(...[&$v0,&$v1,&$v2]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$v0=null;$v1=true;$r=(function()use(&$v0,&$v1){$f='C6::m';return $f(...[$v0,$v1],...[]);})();return $r;});
t(function(){$v0=false;$v1='5';$r=(function()use(&$v0,&$v1){$f='C6::m';return $f(...[&$v0,&$v1],...[]);})();return $r;});
t(function(){$v0=[];$r=call_user_func_array('f0',[$v0]);return $r;});
t(function(){$r=call_user_func($GLOBALS['f5'],1);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(2.5);})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f7'],null,1,7,'x');return $r;});
t(function(){$r=C6::m();return $r;});
t(function(){$r=(function(){$f='f0';return $f();})();return $r;});
t(function(){$r=call_user_func_array('f0',[]);return $r;});
t(function(){$r=call_user_func($GLOBALS['f1']);return $r;});
t(function(){$v0=1;$v1=[1];$r=call_user_func_array($GLOBALS['f1'],[&$v0,&$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=call_user_func_array($GLOBALS['f5'],[]);return $r;});
t(function(){$v0=false;$v1='x';$r=call_user_func_array(new C3,[&$v0,&$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=call_user_func_array($GLOBALS['f4'],[]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f1'],[0,'a'=>7]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f(...[],...[]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f2'],['1.5',[1],'a'=>0,'b'=>1]);return $r;});
t(function(){$v0='5 apples';$w0='x';$r=(function()use(&$v0,&$w0){$f=new C3;return $f(...[&$v0],...['a'=>&$w0]);})();return $r;});
