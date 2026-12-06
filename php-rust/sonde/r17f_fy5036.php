<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

function f0(int $a,$b='d'){return [$a,$b];}
$GLOBALS['f1']=function($a='d'){return [$a];};
class C2{function __invoke(Traversable|array $a,float|string $b,?float &$c=null,?int $d){$c='M';return [$a,$b,$c,$d];}}
function f3(?int $a,&$b,mixed $c=null,float &$d){return [$a,$b,$c,$d];}
$GLOBALS['f4']=fn(string $a='s',?int $b,$c)=>[$a,$b,$c];
function f5(int $a){return [$a];}
class C6{static function m(int|string $a,?string $b,Traversable|array $c){return [$a,$b,$c];}}
function f7(array $a,int|string $b,?int $c,int|string $d=4){return [$a,$b,$c,$d];}
t(function(){$r=call_user_func_array('f0',[null,2.5,'1.5']);return $r;});
t(function(){$v0='x';$v1=true;$r=f7(...[$v0,$v1]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(...[]);})();return $r;});
t(function(){$r=f3(...[],...['b'=>0,'a'=>'1.5']);return $r;});
t(function(){$r=(function(){$f='C6::m';return $f(...[1,0,true,7,'1.5','c'=>[1],'b'=>'1.5']);})();return $r;});
t(function(){$v0=0;$v1='1.5';$w0=7;$r=(function()use(&$v0,&$v1,&$w0){$f=$GLOBALS['f4'];return $f($v0,$v1);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$r=call_user_func_array('f3',[[1],'5 apples']);return $r;});
t(function(){$r=call_user_func($GLOBALS['f4']);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f4'],[0,new ArrayObject([1])]);return $r;});
t(function(){$v0='5';$r=f0($v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=true;$r=(function()use(&$v0){$f='C6::m';return $f($v0);})();return $r;});
t(function(){$v0=[1];$v1=7;$v2='5 apples';$w0=2.5;$w1=0;$w2=null;$w3=[];$r=call_user_func_array($GLOBALS['f4'],[$v0,$v1,$v2,'z'=>$w0,'c'=>$w1,'a'=>$w2,'b'=>$w3]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1,$w2,$w3];});
t(function(){$r=call_user_func_array('f7',[null,1,new ArrayObject([1]),[1],1,true,'a'=>'x','a'=>false]);return $r;});
t(function(){$r=(function(){$f='f3';return $f(...[]);})();return $r;});
t(function(){$v0=[];$v1=[];$v2='x';$v3='5 apples';$v4=1;$w0=false;$w1=true;$w2=2.5;$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$v4,&$w0,&$w1,&$w2){$f=new C2;return $f(...[&$v0,&$v1,&$v2,&$v3,&$v4,'d'=>&$w0,'b'=>&$w1,'a'=>&$w2]);})();return $r;});
t(function(){$v0=null;$v1=2.5;$v2=null;$r=(function()use(&$v0,&$v1,&$v2){$f='f5';return $f($v0,$v1,$v2);})();return $r;});
t(function(){$r=(function(){$f='f0';return $f(...['x',[]]);})();return $r;});
t(function(){$r=f0(b:'1.5');return $r;});
t(function(){$v0=7;$v1='5 apples';$v2='x';$r=f3($v0,$v1,$v2);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$v0=7;$w0=true;$w1='x';$w2=1;$r=(function()use(&$v0,&$w0,&$w1,&$w2){$f='f3';return $f(...[&$v0,'b'=>&$w0,'d'=>&$w1,'a'=>&$w2]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2];});
t(function(){$r=(function(){$f='f5';return $f(...['5 apples'],...[]);})();return $r;});
t(function(){$r=(function(){$f='f7';return $f(...['z'=>true]);})();return $r;});
t(function(){$v0=2.5;$v1=[];$r=call_user_func_array('f7',[$v0,$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0=true;$r=(function()use(&$v0){$f='C6::m';return $f(...[&$v0]);})();return $r;});
t(function(){$r=call_user_func('f3','5');return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f1'],[false,'a'=>1]);return $r;});
t(function(){$w0='5 apples';$r=call_user_func_array(new C2,['b'=>$w0]);return $r;});
t(function(){$v0=true;$w0=[];$r=(function()use(&$v0,&$w0){$f='f0';return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$v0=false;$w0=false;$w1=0;$w2=[1];$w3=false;$r=call_user_func_array('f7',[&$v0,'b'=>&$w0,'c'=>&$w1,'a'=>&$w2,'d'=>&$w3,'a'=>new ArrayObject([1])]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2,$w3];});
t(function(){$r=(function(){$f='C6::m';return $f('5',false,false);})();return $r;});
t(function(){$r=f5(...)();return $r;});
t(function(){$r=call_user_func($GLOBALS['f4']);return $r;});
t(function(){$v0=0;$r=C6::m($v0);return $r;});
t(function(){$r=(function(){$f='f7';return $f(...['c'=>'x','b'=>[]]);})();return $r;});
t(function(){$v0='5 apples';$v1=0;$r=(function()use(&$v0,&$v1){$f=$GLOBALS['f4'];return $f(...[$v0,$v1],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0='5 apples';$v1='5';$w0=1;$r=(function()use(&$v0,&$v1,&$w0){$f='f7';return $f(...[$v0,$v1],...['b'=>$w0]);})();return $r;});
t(function(){$r=f3('5 apples',[1],true,[1],c:'5 apples',d:false,a:7,b:1);return $r;});
t(function(){$r=call_user_func('f3',0,'5 apples',1,[1]);return $r;});
t(function(){$v0=0;$v1=1;$v2=[1];$r=f7(...[$v0,$v1,$v2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$v0=0;$r=(function()use(&$v0){$f=$GLOBALS['f4'];return $f($v0,new ArrayObject([1]));})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
