<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n";}

class C0{static function m(?string $a,$b,int|float $c=1,?int &$d=null){yield [$a,$b,$c,$d];}}
function f1(Traversable|array $a){return [$a];}
$GLOBALS['f2']=fn(string &$a,?float $b=null,$c)=>[$a,$b,$c];
class C3{function m(?int $a,bool $b,array $c=[9],int|string $d){return [$a,$b,$c,$d];}}
$GLOBALS['f4']=fn(?int $a=null,float $b)=>[$a,$b];
function f5(?string $a=null,mixed $b,&$c='d'){$c='M';return [$a,$b,$c];}
$GLOBALS['f6']=fn(string|float $a,?int $b=null,float|string $c=1.5,float|string $d)=>[$a,$b,$c,$d];
function f7(int|string $a,$b='d',int $c){return [$a,$b,$c];}
t(function(){$v0=[1];$v1=true;$r=(function()use(&$v0,&$v1){$f=[new C3,'m'];return $f(...[$v0,$v1,new ArrayObject([1])],...[]);})();return $r;});
t(function(){$r=(function(){$f=[new C3,'m'];return $f(...[[],[1],0],...[]);})();return $r;});
t(function(){$r=array_map([new C3,'m'],[true]);return $r;});
t(function(){$v0=0;$v1=7;$v2=[1];$v3=7;$v4=7;$w0=null;$w1='1.5';$r=call_user_func_array($GLOBALS['f2'],[$v0,$v1,$v2,$v3,$v4,'a'=>$w0,'c'=>$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$v4,$w0,$w1];});
t(function(){$r=(function(){$f='C0::m';return $f(...[7,null,'1.5',7,[1]],...[]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f6'],[]);return $r;});
t(function(){$r=call_user_func('f7',[]);return $r;});
t(function(){$r=(function(){$f=[new C3,'m'];return $f('1.5',null,'x',2.5);})();return $r;});
t(function(){$v0=2.5;$w0='x';$r=(function()use(&$v0,&$w0){$f=$GLOBALS['f2'];return $f(...[&$v0],...['b'=>&$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$v0=[1];$r=(new C3)->m($v0);return $r;});
t(function(){$r=(new C3)->m('1.5',[1],'1.5',d:'5',c:'1.5',a:[],b:new ArrayObject([1]));return $r;});
t(function(){$r=(function(){$f=[new C3,'m'];return $f(7);})();return $r;});
t(function(){$r=(function(){$f='f7';return $f(...[]);})();return $r;});
t(function(){$r=f7(...['1.5','c'=>new ArrayObject([1]),'a'=>'x','b'=>2.5]);return $r;});
t(function(){$v0=2.5;$v2=false;$w0=0;$w1=1;$r=(function()use(&$v0,&$v2,&$w0,&$w1){$f=$GLOBALS['f6'];return $f(...[&$v0,new ArrayObject([1]),&$v2],...['d'=>&$w0,'b'=>&$w1]);})();return $r;});
t(function(){$r=C0::m();return $r;});
t(function(){$r=call_user_func_array('f1',[true,0]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f6'],[new ArrayObject([1])]);return $r;});
t(function(){$r=(new C3)->m(...[false,[1],'b'=>0]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(...[0],...['c'=>1]);})();return $r;});
t(function(){$r=f5(...['x',null,'1.5']);return $r;});
t(function(){$w0=0;$w1=0;$r=f5(...[new ArrayObject([1]),'c'=>&$w0,'b'=>&$w1]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f4'],[]);return $r;});
t(function(){$r=(function(){$f=[new C3,'m'];return $f(...['x','1.5','5 apples'],...[]);})();return $r;});
t(function(){$r=call_user_func_array('C0::m',[[1],'5','c'=>null,'a'=>'5 apples','b'=>1]);return $r;});
t(function(){$r=call_user_func($GLOBALS['f4']);return $r;});
t(function(){$r=call_user_func_array('f5',[]);return $r;});
t(function(){$v0=1;$w0='1.5';$w1=1;$w2=null;$r=C0::m(...[$v0,'c'=>$w0,'d'=>$w1,'b'=>$w2]);return $r;});
t(function(){$v0=null;$v1='x';$v2=[];$w0=1;$w1=0;$r=f7(...[$v0,$v1,$v2],...['c'=>$w0,'a'=>$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1];});
t(function(){$r=f5(...[[1],null,'c'=>null]);return $r;});
t(function(){$r=(function(){$f=[new C3,'m'];return $f(...[[1],'5 apples','a'=>new ArrayObject([1]),'b'=>'5','d'=>1]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(...['x'],...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f(...[0,false,1,'b'=>true]);})();return $r;});
t(function(){$v0=false;$v2=0;$r=call_user_func_array([new C3,'m'],[$v0,new ArrayObject([1]),$v2]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f2'];return $f(...[2.5,null],...['b'=>1]);})();return $r;});
t(function(){$r=(new C3)->m([1],'x','1.5',[],b:false,d:'5 apples',c:new ArrayObject([1]),a:'5');return $r;});
t(function(){$w0=7;$r=f7(...)();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$v0=[];$v1=true;$r=(new C3)->m(...[&$v0,&$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0=1;$r=call_user_func_array($GLOBALS['f2'],[&$v0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$v0=7;$v1=false;$w0=false;$w2=false;$r=call_user_func($GLOBALS['f2'],$v0,$v1);return $r;});
