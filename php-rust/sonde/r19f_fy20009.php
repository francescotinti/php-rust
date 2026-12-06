<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$GLOBALS['B']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n#$n b ",$GLOBALS['B'],"\n";}

class C0{static function m(float $a,int|float $b=1){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b];}}
$GLOBALS['f1']=function(&$a,$b,?int $c=null){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$a='M';return [$a,$b,$c];};
class C2{function __invoke(?int $a=null){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);yield [$a];}}
$GLOBALS['f3']=fn(mixed $a=null,&$b='d',mixed &$c,?int $d=null)=>[$a,$b,$c,$d];
$GLOBALS['f4']=function(array $a,int $b,bool &$c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);return [$a,$b,$c];};
$GLOBALS['f5']=fn(array $a,$b)=>[$a,$b];
$GLOBALS['f6']=fn(float|string $a,Traversable|array ...$b)=>[$a,$b];
class C7{public $v;function __construct(self|float $a=2.5,?float $b,bool $c){$GLOBALS['B']=json_encode([func_num_args(),array_map(fn($x)=>is_object($x)?get_class($x):$x,debug_backtrace()[0]['args']??['-'])]);$this->v=[$a,$b,$c];}}
t(function(){$v0=1;$w0=1;$w1='x';$w2='x';$w3=1;$w4=7;$r=(function()use(&$v0,&$w0,&$w1,&$w2,&$w3,&$w4){$f=$GLOBALS['f1'];return $f(...[&$v0],...['c'=>&$w0,'z'=>&$w1,'a'=>&$w2,'b'=>&$w3,'a'=>&$w4]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2,$w3,$w4];});
t(function(){$v0='1.5';$v1=0;$v2=true;$r=(function()use(&$v0,&$v1,&$v2){$f='C0::m';return $f(...[$v0,$v1,$v2]);})();return $r;});
t(function(){$v0=null;$w0=1;$w1=7;$w2=0;$r=call_user_func($GLOBALS['f4'],$v0);return $r;});
t(function(){$v0=false;$r=(function()use(&$v0){$f=$GLOBALS['f3'];return $f(...[$v0,'b'=>new ArrayObject([1])]);})();return $r;});
t(function(){$r=(function(){$f=new C2;return $f(...[1],...['a'=>'5 apples']);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f4'],[true,0,'c'=>'x','b'=>'x']);return $r;});
t(function(){$w0=true;$w1=[];$w2=0;$r=(new C7(...[],...['b'=>$w0,'c'=>$w1,'a'=>$w2]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2];});
t(function(){$r=call_user_func_array($GLOBALS['f3'],[null,'5 apples',[],[1],'b'=>'5','z'=>'x','c'=>null,'a'=>'x','d'=>'1.5']);return $r;});
t(function(){$r=(new C7([1],'5','1.5',7,'x',b:'x',a:'x',z:new ArrayObject([1]),c:'5'))->v;return $r;});
t(function(){$v0=false;$w0=7;$w1='1.5';$w2=[];$w3=7;$r=(function()use(&$v0,&$w0,&$w1,&$w2,&$w3){$f=$GLOBALS['f1'];return $f(...[$v0,'a'=>$w0,'a'=>$w1,'c'=>$w2,'b'=>$w3]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2,$w3];});
t(function(){$v0=1;$v1=null;$w0='5';$r=C0::m($v0,$v1,b:$w0,a:new ArrayObject([1]));return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$r=call_user_func_array($GLOBALS['f3'],[[],false,'d'=>true,'c'=>false,'z'=>0,'a'=>null,'b'=>0]);return $r;});
t(function(){$v0=2.5;$v1=[1];$v2='5';$r=(function()use(&$v0,&$v1,&$v2){$f=$GLOBALS['f4'];return $f($v0,$v1,$v2);})();return $r;});
t(function(){$v0=1;$v1=null;$w0=1;$w1='x';$r=(new ReflectionClass('C7'))->newInstanceArgs([&$v0,&$v1])->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$v0=false;$v1='x';$v2=7;$w0=[];$w1=[];$r=call_user_func($GLOBALS['f1'],$v0,$v1,$v2);return $r;});
t(function(){$v0=[];$r=(function()use(&$v0){$f=new C2;return $f(...[&$v0],...[]);})();return $r;});
t(function(){$v0='1.5';$v1=[1];$v2=false;$w0=null;$w1=[1];$r=(new C7(...[$v0,$v1,$v2,'c'=>$w0,'a'=>$w1]))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w0,$w1];});
t(function(){$r=call_user_func($GLOBALS['f1'],'5',null,'5 apples',[1]);return $r;});
t(function(){$v0='1.5';$v1='5';$v2='1.5';$r=(function()use(&$v0,&$v1,&$v2){$f=$GLOBALS['f3'];return $f($v0,$v1,$v2);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2];});
t(function(){$v0='5';$v1=2.5;$v2=null;$v3=0;$w0=true;$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$w0){$f=$GLOBALS['f4'];return $f(...[&$v0,&$v1,&$v2,&$v3],...['c'=>&$w0]);})();return $r;});
t(function(){$v0=7;$v1='x';$w0=2.5;$w1='x';$r=call_user_func_array($GLOBALS['f4'],[&$v0,&$v1,'b'=>&$w0,'c'=>&$w1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0,$w1];});
t(function(){$r=(function(){$f=$GLOBALS['f6'];return $f();})();return $r;});
t(function(){$v0=[];$w0=[];$w1=7;$w2=1;$w3='5 apples';$r=(function()use(&$v0,&$w0,&$w1,&$w2,&$w3){$f=$GLOBALS['f4'];return $f(...[&$v0],...['a'=>&$w0,'b'=>&$w1,'a'=>&$w2,'c'=>&$w3]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0,$w1,$w2,$w3];});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(...[0,null],...['a'=>7,'b'=>null]);})();return $r;});
t(function(){$w0=7;$w1=[];$w2=true;$w3=true;$w4='1.5';$r=(function()use(&$w0,&$w1,&$w2,&$w3,&$w4){$f=$GLOBALS['f3'];return $f(...[],...['z'=>$w0,'d'=>$w1,'b'=>$w2,'a'=>$w3,'c'=>$w4]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2,$w3,$w4];});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(...['5','5 apples'],...['b'=>1,'a'=>new ArrayObject([1]),'a'=>null]);})();return $r;});
t(function(){$v0=null;$v1=1;$v2='5 apples';$w1=[];$r=(new C7($v0,$v1,$v2,c:new ArrayObject([1]),b:$w1))->v;return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w1];});
t(function(){$r=(function(){$f=$GLOBALS['f4'];return $f([],'5 apples',[1]);})();return $r;});
t(function(){$r=(new C7('5 apples',1,a:1))->v;return $r;});
t(function(){$r=(new C7(...[true,new ArrayObject([1]),7]))->v;return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(...[new ArrayObject([1]),[1],[1]]);})();return $r;});
t(function(){$r=call_user_func('C0::m','1.5');return $r;});
t(function(){$v0=true;$r=(function()use(&$v0){$f=$GLOBALS['f1'];return $f(...[&$v0],...[]);})();return $r;});
t(function(){$r=C0::m(...[],...['a'=>2.5]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(...['1.5','5'],...['a'=>new ArrayObject([1]),'b'=>'5','c'=>7]);})();return $r;});
t(function(){$v0=null;$v1=true;$v2=0;$r=call_user_func_array($GLOBALS['f1'],[$v0,$v1,$v2]);return $r;});
t(function(){$v0='x';$r=call_user_func('C0::m',$v0);return $r;});
t(function(){$r=C0::m(...[new ArrayObject([1]),null],...['a'=>'1.5','a'=>'x']);return $r;});
t(function(){$v0='5 apples';$w0=1;$r=C0::m(...[$v0],...['a'=>$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$r=call_user_func_array($GLOBALS['f3'],['a'=>'x','d'=>'5','b'=>null]);return $r;});
