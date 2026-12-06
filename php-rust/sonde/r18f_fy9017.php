<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

class C0{function m(string $a,$b,?float $c){return [$a,$b,$c];}}
class C1{public $v;function __construct(array $a,int|float $b=1,bool $c=false,self|float &$d=2.5){$this->v=[$a,$b,$c,$d];}}
$GLOBALS['f2']=fn(string $a)=>[$a];
$GLOBALS['f3']=fn(array $a=[9],?int $b,bool &$c=false)=>[$a,$b,$c];
function f4(string &$a='s',string &$b='s',int $c=3,float $d){return [$a,$b,$c,$d];}
function f5(?float $a=null,int|string $b,$c='d',int|float &...$d){return [$a,$b,$c,$d];}
function f6(?string $a){return [$a];}
$GLOBALS['f7']=function(float $a=2.5){return [$a];};
t(function(){$r=call_user_func_array($GLOBALS['f2'],[]);return $r;});
t(function(){$v0='5';$r=array_map($GLOBALS['f7'],[$v0]);return $r;});
t(function(){$w0=true;$r=(function()use(&$w0){$f=$GLOBALS['f2'];return $f(...['a'=>&$w0]);})();return $r;});
t(function(){$v0='x';$v1=1;$r=(new C1(...[&$v0,&$v1],...[]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0=false;$w0=[1];$r=(function()use(&$v0,&$w0){$f=$GLOBALS['f2'];return $f(...[&$v0,'a'=>&$w0]);})();return $r;});
t(function(){$v0=7;$v1=null;$w0='5 apples';$w1='1.5';$w2='x';$r=(function()use(&$v0,&$v1,&$w0,&$w1,&$w2){$f=[new C0,'m'];return $f(...[&$v0,&$v1],...['a'=>&$w0,'b'=>&$w1,'c'=>&$w2]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f3'],[[],[],'5','c'=>1,'a'=>new ArrayObject([1]),'a'=>'x']);return $r;});
t(function(){$r=(new C1(...[null,new ArrayObject([1])],...['c'=>2.5,'d'=>false]))->v;return $r;});
t(function(){$r=call_user_func_array('f5',['x',null,new ArrayObject([1]),'b'=>new ArrayObject([1]),'a'=>'x','c'=>[]]);return $r;});
t(function(){$v0='1.5';$r=(function()use(&$v0){$f='f6';return $f(...[$v0],...[]);})();return $r;});
t(function(){$r=(function(){$f='f5';return $f(...[],...[]);})();return $r;});
t(function(){$r=array_map($GLOBALS['f7'],[null]);return $r;});
t(function(){$r=(new C0)->m(...['a'=>[1],'b'=>0,'c'=>2.5]);return $r;});
t(function(){$r=call_user_func($GLOBALS['f7'],'x');return $r;});
t(function(){$w0=2.5;$r=call_user_func_array($GLOBALS['f2'],['a'=>$w0]);return $r;});
t(function(){$v0='5';$w0='5 apples';$w1='x';$r=(function()use(&$v0,&$w0,&$w1){$f=$GLOBALS['f2'];return $f(...[$v0,'a'=>$w0,'z'=>$w1]);})();return $r;});
t(function(){$v0=null;$v1=[];$v2=null;$w0='x';$w1=false;$r=f4(...[&$v0,&$v1,&$v2,'c'=>&$w0,'b'=>&$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1];});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f();})();return $r;});
t(function(){$v0=null;$v1=7;$r=f5($v0,$v1);return $r;});
t(function(){$v0=[1];$w0=null;$r=call_user_func_array($GLOBALS['f7'],[$v0,'z'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=call_user_func_array($GLOBALS['f3'],[]);return $r;});
t(function(){$v0=7;$v1=true;$r=(function()use(&$v0,&$v1){$f='f5';return $f(...[&$v0,&$v1],...['a'=>new ArrayObject([1])]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0='1.5';$v1=null;$w0=0;$w1=2.5;$r=(function()use(&$v0,&$v1,&$w0,&$w1){$f=$GLOBALS['f3'];return $f($v0,$v1);})();return $r;});
t(function(){$r=(new ReflectionClass('C1'))->newInstanceArgs(['x','1.5',null])->v;return $r;});
t(function(){$r=f4('5',1);return $r;});
t(function(){$w0=null;$w1=7;$r=(new C0)->m(b:$w0,a:$w1);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1];});
t(function(){$r=(function(){$f='f6';return $f(...[],...[]);})();return $r;});
t(function(){$v0=[];$v1=0;$v2='x';$w0=7;$w1=1;$r=f4(...[&$v0,&$v1,&$v2,'a'=>&$w0,'d'=>&$w1]);return $r;});
t(function(){$v0=[1];$v1='5';$v2='1.5';$w0='1.5';$w1=null;$w2=null;$r=(function()use(&$v0,&$v1,&$v2,&$w0,&$w1,&$w2){$f='f5';return $f(...[$v0,$v1,$v2,'z'=>$w0,'c'=>$w1,'b'=>$w2,'a'=>new ArrayObject([1])]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1,$w2];});
t(function(){$v0='x';$v1=[1];$v2=0;$w0=0;$w1=true;$w2='5 apples';$r=(new C1(...[$v0,$v1,$v2,'a'=>$w0,'d'=>$w1,'c'=>$w2]))->v;return $r;});
t(function(){$v0='5';$r=array_map('f5',[$v0]);return $r;});
t(function(){$v0=true;$v1=2.5;$v2=[];$w0='1.5';$r=f4($v0,$v1,$v2,c:$w0);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f();})();return $r;});
t(function(){$r=f6(...[null],...['a'=>true]);return $r;});
t(function(){$r=call_user_func($GLOBALS['f7'],'x');return $r;});
t(function(){$r=(function(){$f=[new C0,'m'];return $f(...[true]);})();return $r;});
t(function(){$r=call_user_func_array('f6',[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(...[]);})();return $r;});
t(function(){$v0=0;$r=(function()use(&$v0){$f='f6';return $f($v0);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
