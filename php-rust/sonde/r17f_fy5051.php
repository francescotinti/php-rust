<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

$GLOBALS['f0']=function(string &$a='s',$b){yield [$a,$b];};
$GLOBALS['f1']=fn(mixed $a)=>[$a];
class C2{public $v;function __construct(int|string $a,float|string $b,int|float ...$c){$this->v=[$a,$b,$c];}}
class C3{function __invoke(array $a,$b,$c,$d){return [$a,$b,$c,$d];}}
class C4{static function m(int|string &$a,int|string $b=4,string &$c='s'){return [$a,$b,$c];}}
function f5(?float $a,int $b){yield [$a,$b];}
$GLOBALS['f6']=fn(int|string $a,?int $b=null,$c)=>[$a,$b,$c];
class C7{function __invoke(int|string &$a,$b='d',string|float ...$c){return [$a,$b,$c];}}
t(function(){$v0=0;$w0='x';$w1='5';$r=f5(...)($v0);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(...[],...['a'=>[1]]);})();return $r;});
t(function(){$v0=1;$v1='5 apples';$w0=[1];$r=(function()use(&$v0,&$v1,&$w0){$f=$GLOBALS['f0'];return $f(...[&$v0,&$v1,'a'=>&$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$r=call_user_func('C4::m',2.5,1,2.5);return $r;});
t(function(){$v0='x';$r=(function()use(&$v0){$f=new C7;return $f(...[&$v0],...[]);})();return $r;});
t(function(){$v0=0;$w0=true;$r=(function()use(&$v0,&$w0){$f='f5';return $f(...[$v0],...['b'=>$w0]);})();return $r;});
t(function(){$v0=null;$w0='x';$r=(function()use(&$v0,&$w0){$f=$GLOBALS['f1'];return $f(...[$v0],...['a'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=call_user_func(new C3,'x','5 apples');return $r;});
t(function(){$v0='x';$v1=7;$r=(function()use(&$v0,&$v1){$f=$GLOBALS['f0'];return $f(...[$v0,$v1],...[]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0='x';$r=(function()use(&$v0){$f=$GLOBALS['f6'];return $f(...[$v0,new ArrayObject([1])]);})();return $r;});
t(function(){$r=(new C2(...[1,1,'a'=>1]))->v;return $r;});
t(function(){$v0=2.5;$r=(function()use(&$v0){$f=$GLOBALS['f0'];return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=call_user_func_array($GLOBALS['f6'],[1,true,null,false,2.5]);return $r;});
t(function(){$v0=2.5;$w0=false;$r=call_user_func_array('f5',[$v0,'b'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$v0=7;$v1=1;$w0=[1];$r=C4::m(...[$v0,$v1],...['b'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$v0='1.5';$v1=false;$r=call_user_func_array($GLOBALS['f6'],[$v0,$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0='x';$w0=null;$r=(function()use(&$v0,&$w0){$f=new C7;return $f($v0);})();return $r;});
t(function(){$r=(function(){$f=new C7;return $f(...[1,[]],...[]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f1'],[]);return $r;});
t(function(){$v0='x';$v1=true;$w0=null;$w1=0;$r=(new C2(...[$v0,$v1],...['a'=>$w0,'b'=>$w1]))->v;return $r;});
t(function(){$v0=1;$r=(new C2(...[&$v0]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=[1];$w0=[];$r=call_user_func($GLOBALS['f6'],$v0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=(function(){$f=new C3;return $f(...[2.5,true,[1],new ArrayObject([1])],...[]);})();return $r;});
t(function(){$r=(new C2(...[]))->v;return $r;});
t(function(){$v0='5 apples';$r=call_user_func_array($GLOBALS['f0'],[$v0,new ArrayObject([1])]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=7;$w0=false;$r=(function()use(&$v0,&$w0){$f=$GLOBALS['f1'];return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=(function(){$f='f5';return $f(...[1,new ArrayObject([1])],...['a'=>'1.5']);})();return $r;});
t(function(){$r=(function(){$f='C4::m';return $f(new ArrayObject([1]),7);})();return $r;});
t(function(){$r=f5(new ArrayObject([1]),a:0);return $r;});
t(function(){$v0='1.5';$r=array_map(new C3,[$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=null;$v1=2.5;$w0=7;$w1=null;$w2='1.5';$r=(function()use(&$v0,&$v1,&$w0,&$w1,&$w2){$f=$GLOBALS['f6'];return $f(...[$v0,$v1],...['a'=>$w0,'b'=>$w1,'c'=>$w2]);})();return $r;});
t(function(){$r=call_user_func_array(new C3,[[],false,0,false,2.5]);return $r;});
t(function(){$v0=[1];$v1=[1];$v2=false;$w0='5';$w1=2.5;$w2=2.5;$r=call_user_func_array('C4::m',[&$v0,&$v1,&$v2,'a'=>&$w0,'b'=>&$w1,'c'=>&$w2]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1,$w2];});
t(function(){$w0='5';$r=call_user_func_array('f5',['b'=>$w0]);return $r;});
t(function(){$v0='5 apples';$w0=null;$w1=[1];$r=(function()use(&$v0,&$w0,&$w1){$f='C4::m';return $f(...[$v0,'a'=>$w0,'c'=>$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1];});
t(function(){$r=call_user_func_array(new C7,[2.5,0,7,'x']);return $r;});
t(function(){$r=(function(){$f=new C3;return $f(true,[]);})();return $r;});
t(function(){$r=(function(){$f=new C7;return $f();})();return $r;});
t(function(){$v0=0;$w0=2.5;$w1='5 apples';$r=call_user_func($GLOBALS['f0'],$v0);return $r;});
t(function(){$r=call_user_func($GLOBALS['f1']);return $r;});
