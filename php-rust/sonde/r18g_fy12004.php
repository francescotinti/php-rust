<?php
$GLOBALS['L']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['L'][]="E$no:$s";return true;});
function t(callable $f){static $n=0;$n++;$GLOBALS['L']=[];$GLOBALS['A']='';$l='-';try{$r=$f();if($r instanceof Generator){$r='GEN:'.json_encode(iterator_to_array($r,false));}$o="ok ".(is_object($r)?get_class($r):json_encode($r));}catch(\Throwable $e){$o=get_class($e).": ".preg_replace('/ in \S+ on line \d+/','',$e->getMessage());$l=$e->getLine();$GLOBALS['A']=json_encode(array_map(fn($x)=>is_object($x)?get_class($x):$x,$e->getTrace()[0]['args']??['-']));}
echo "#$n r $o\n#$n l $l\n#$n w ",implode("|",$GLOBALS['L']),"\n#$n a ",$GLOBALS['A'],"\n";}

class C0{function __invoke(int $a,int|float ...$b){return [$a,$b];}}
class C1{function m(array &$a,array $b,?int $c=null,?string &...$d){return [$a,$b,$c,$d];}}
function f2(?string &$a,$b,mixed ...$c){$a='M';return [$a,$b,$c];}
$GLOBALS['f3']=fn(bool &$a=false,int &$b,int $c,int|string &...$d)=>[$a,$b,$c,$d];
class C4{public $v;function __construct(string &$a,string $b='s'){$this->v=[$a,$b];}}
$GLOBALS['f5']=function(bool &$a){yield [$a];};
function f6(?string $a,string $b,...$c){return [$a,$b,$c];}
$GLOBALS['f7']=fn(?string &$a=null,?string $b,int|string &...$c)=>[$a,$b,$c];
t(function(){$r=call_user_func_array($GLOBALS['f5'],[2.5,new ArrayObject([1]),0]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(...[]);})();return $r;});
t(function(){$r=call_user_func_array([new C1,'m'],[[1],'5',true,2.5,'c'=>false,'a'=>[],'b'=>7]);return $r;});
t(function(){$r=array_map($GLOBALS['f5'],[7]);return $r;});
t(function(){$r=(new C4(...[new ArrayObject([1]),true],...[]))->v;return $r;});
t(function(){$r=f6(false,false);return $r;});
t(function(){$r=call_user_func('f2','x',new ArrayObject([1]),7,'5');return $r;});
t(function(){$v0='5 apples';$v1='1.5';$v2='1.5';$w0='5';$r=(function()use(&$v0,&$v1,&$v2,&$w0){$f=[new C1,'m'];return $f(...[&$v0,&$v1,&$v2],...['c'=>&$w0]);})();return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f7'];return $f();})();return $r;});
t(function(){$r=(new C4(...[],...[]))->v;return $r;});
t(function(){$v0=2.5;$v1=7;$r=(new C4($v0,$v1))->v;return $r;});
t(function(){$r=f6(...)();return $r;});
t(function(){$w0=[];$w1=true;$w2='5';$r=array_map([new C1,'m'],[new ArrayObject([1])]);return $r;});
t(function(){$v0='5 apples';$v1=false;$r=(function()use(&$v0,&$v1){$f=$GLOBALS['f7'];return $f(...[$v0,$v1],...[]);})();return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f5'],[[1]]);return $r;});
t(function(){$r=(function(){$f=new C0;return $f(...[1]);})();return $r;});
t(function(){$v0=7;$v1=1;$v2=false;$w1='5';$w2='x';$r=(function()use(&$v0,&$v1,&$v2,&$w1,&$w2){$f=$GLOBALS['f3'];return $f(...[&$v0,&$v1,&$v2,'a'=>new ArrayObject([1]),'c'=>&$w1,'b'=>&$w2]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$w1,$w2];});
t(function(){$r=(new C4('5',null))->v;return $r;});
t(function(){$r=call_user_func_array('f6',[1,false,false]);return $r;});
t(function(){$r=call_user_func($GLOBALS['f5']);return $r;});
t(function(){$v0='5';$w0=true;$r=call_user_func_array($GLOBALS['f5'],[&$v0,'a'=>&$w0]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$w0];});
t(function(){$v0='5 apples';$v1=[1];$v2=false;$v3=false;$w0='1.5';$w1=false;$r=(function()use(&$v0,&$v1,&$v2,&$v3,&$w0,&$w1){$f=$GLOBALS['f7'];return $f(...[$v0,$v1,$v2,$v3,'b'=>$w0,'a'=>$w1]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$v2,$v3,$w0,$w1];});
t(function(){$w0=true;$r=call_user_func_array('f2',['a'=>$w0]);return $r;});
t(function(){$v0='1.5';$v1=true;$w0='1.5';$r=(function()use(&$v0,&$v1,&$w0){$f=$GLOBALS['f5'];return $f(...[$v0,$v1,'a'=>$w0]);})();return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1,$w0];});
t(function(){$r=f6();return $r;});
t(function(){$r=(new C4(b:'1.5'))->v;return $r;});
t(function(){$v0=null;$v1='x';$r=(new C1)->m(...[$v0,$v1],...[]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$r=call_user_func_array('f2',[true,2.5]);return $r;});
t(function(){$v0='x';$r=(function()use(&$v0){$f=$GLOBALS['f5'];return $f(...[$v0],...[]);})();return $r;});
t(function(){$r=call_user_func_array('f2',[]);return $r;});
t(function(){$r=(function(){$f='f6';return $f();})();return $r;});
t(function(){$v0=0;$r=(function()use(&$v0){$f=$GLOBALS['f7'];return $f(...[$v0],...[]);})();return $r;});
t(function(){$v0=true;$w0=1;$w1=null;$r=call_user_func_array('f6',[$v0,'b'=>$w0,'a'=>$w1]);return $r;});
t(function(){$r=call_user_func_array($GLOBALS['f7'],[]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(...[]);})();return $r;});
t(function(){$w0=true;$w1='5';$r=(new C1)->m(c:$w0,a:$w1);return $r;});
t(function(){$v0=[1];$v1='x';$r=call_user_func_array([new C1,'m'],[&$v0,&$v1]);return [$r instanceof Generator?iterator_to_array($r,false):$r,$v0,$v1];});
t(function(){$v0=2.5;$v1=7;$w0='x';$w1=null;$w2='1.5';$r=f6(...[$v0,$v1,'a'=>$w0,'b'=>$w1,'a'=>$w2]);return $r;});
t(function(){$r=(function(){$f=$GLOBALS['f5'];return $f(...['1.5']);})();return $r;});
t(function(){$w0='x';$r=call_user_func(new C0);return [$r instanceof Generator?iterator_to_array($r,false):$r,$w0];});
