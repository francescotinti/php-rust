<?php declare(strict_types=1);
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

$GLOBALS['f0']=fn(mixed $a=null,&$b='d',&$c='d',string $d)=>[$a,$b,$c,$d];
$GLOBALS['f1']=function(?string $a=null,int $b,Traversable|array $c,?int $d){return [$a,$b,$c,$d];};
$GLOBALS['f2']=function(float $a=2.5,string $b){return [$a,$b];};
class C3{static function m(int|string $a){return [$a];}}
function f4($a,array $b=[9],?float $c,$d){return [$a,$b,$c,$d];}
class C5{static function m(int $a,$b,?int $c,int $d=3){return [$a,$b,$c,$d];}}
class C6{function __invoke(&$a){$a='M';yield [$a];}}
$GLOBALS['f7']=function(Traversable|array $a=[]){return [$a];};
t(function(){$r=call_user_func($GLOBALS['f1'],[],7);return $r;});
t(function(){$v0='1.5';$r=(function()use(&$v0){$f=$GLOBALS['f2'];return $f($v0);})();return $r;});
t(function(){$v0=2.5;$v1=[];$v2='5';$w1='5 apples';$w2=[1];$w3=1;$r=(function()use(&$v0,&$v1,&$v2,&$w1,&$w2,&$w3){$f=$GLOBALS['f0'];return $f($v0,$v1,$v2);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w1,$w2,$w3];});
t(function(){$v0=null;$v1='5';$w0=0;$w1='5 apples';$r=(function()use(&$v0,&$v1,&$w0,&$w1){$f=$GLOBALS['f2'];return $f(...[&$v0,&$v1],...['a'=>&$w0,'b'=>&$w1]);})();return $r;});
t(function(){$w0=[1];$r=(function()use(&$w0){$f='C3::m';return $f(...['a'=>&$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$v0=[1];$v1=true;$v2=[1];$v3=1;$v4=null;$r=f4(...[$v0,$v1,$v2,$v3,$v4]);return $r;});
t(function(){$r=call_user_func('C3::m',true);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(...[[1],'1.5',0,0,'b'=>'1.5','a'=>new ArrayObject([1])]);})();return $r;});
t(function(){$v0=false;$r=(function()use(&$v0){$f='C3::m';return $f(...[&$v0],...[]);})();return $r;});
t(function(){$r=(function(){$f='C3::m';return $f(...['5 apples'],...[]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f0'],['d'=>[],'a'=>1]);return $r;});
t(function(){$r=(function(){$f=new C6;return $f(...[]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f1'];return $f(...[],...[]);})();return $r;});
t(function(){$r=(function(){$f='C5::m';return $f(...['5','5','1.5','x','1.5',1],...['b'=>true,'a'=>new ArrayObject([1]),'c'=>false,'d'=>[1]]);})();return $r;});
t(function(){$v0=false;$r=(function()use(&$v0){$f=$GLOBALS['f7'];return $f(...[&$v0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0];});
t(function(){$r=(function(){$f='C5::m';return $f(1);})();return $r;});
t(function(){$r=call_user_func($GLOBALS['f7'],'5 apples');return $r;});
t(function(){$r=(function(){$f='C5::m';return $f(false,1);})();return $r;});
t(function(){$r=call_user_func(new C6,1);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(...[],...['d'=>[],'b'=>'5']);})();return $r;});
t(function(){$w0=1;$w1=0;$w2='1.5';$w3='5 apples';$r=(function()use(&$w0,&$w1,&$w2,&$w3){$f=$GLOBALS['f1'];return $f();})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0,$w1,$w2,$w3];});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f(...[],...['a'=>2.5]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f0'];return $f(...[[1],[]],...[]);})();return $r;});
t(function(){$r=C3::m(...[],...[]);return $r;});
t(function(){$r=f4('5',[1],b:[1]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f2'],[new ArrayObject([1])]);return $r;});
t(function(){$r=(function(){$f=new C6;return $f(...['5'],...[]);})();return $r;});
t(function(){$w0=1;$r=call_user_func($GLOBALS['f7']);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
t(function(){$r=call_user_func(new C6,1);return $r;});
t(function(){$r=array_map(new C6,[[]]);return $r;});
t(function(){$v0='5 apples';$v1=null;$r=(function()use(&$v0,&$v1){$f='C5::m';return $f(...[&$v0,&$v1],...[]);})();return $r;});
t(function(){$r=(function(){$f='C3::m';return $f(...['z'=>7]);})();return $r;});
t(function(){$v0=null;$r=(function()use(&$v0){$f=$GLOBALS['f1'];return $f($v0,new ArrayObject([1]));})();return $r;});
t(function(){$v0=1;$v1=1;$r=call_user_func_array($GLOBALS['f1'],[$v0,$v1]);return $r;});
t(function(){$r=array_map($GLOBALS['f7'],[new ArrayObject([1])]);return $r;});
t(function(){$r=C5::m();return $r;});
t(function(){$r=call_user_func(new C6);return $r;});
t(function(){$r=(function(){$f='C5::m';return $f(...[[],'1.5',0,[1],'c'=>'x','b'=>1,'d'=>false,'a'=>'x']);})();return $r;});
t(function(){$r=call_user_func('C5::m',[],2.5,1);return $r;});
t(function(){$w0='x';$w1='5';$w2=7;$r=call_user_func_array('f4',['c'=>$w0,'a'=>$w1,'d'=>$w2]);return $r;});
