<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function tl(callable $f){static $n=500;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e)," L",$e->getLine()," T",count($e->getTrace())," ",implode(">",array_map(fn($x)=>($x['class']??'').($x['type']??'').$x['function'].'@'.($x['line']??'-'),$e->getTrace())),"\n";}}
set_error_handler(function($n,$s,$f,$l){echo "[h$n:$s@$l]";return true;});

const KK=7;
function d1($a,$b=KK,$c=[1,2],$d=PHP_INT_SIZE){return [$a,$b,$c,$d];}
function v1($a,...$r){return [$a,$r];}
function v2(int ...$n){return $n;}
function r1(&$a,$b=1){$a.="!";return $b;}
function r2($a,&...$r){foreach($r as &$x)$x++;return count($r);}
function n1(?int $a=null,string ...$s){return [$a,$s];}
class C{public $v=1; function m($a,$b=2){return [$a,$b,$this->v];} static function s($a,$b=2){return [$a,$b,static::class];}
 function __call($n,$a){return [$n,$a];} static function __callStatic($n,$a){return ['st',$n,$a];}}
class C2 extends C{}
t(fn()=>d1(1,d:4));
t(fn()=>d1(d:4,a:1));
t(fn()=>d1(...['a'=>1,'c'=>3]));
t(fn()=>call_user_func_array('d1',['a'=>1,'d'=>9]));
t(fn()=>call_user_func_array('d1',[1,'c'=>9]));
t(fn()=>v1(1,2,3));
t(fn()=>v1(1,x:2,y:3));
t(fn()=>v1(a:1,x:2));
t(fn()=>v1(...[1,2],...['k'=>3]));
t(fn()=>call_user_func_array('v1',[1,2,'k'=>3]));
t(fn()=>call_user_func_array('v1',['k'=>3,'a'=>1]));
t(fn()=>v2(...['a'=>1,'b'=>2]));
t(fn()=>v2(...['a'=>"1",'b'=>"x"]));
t(fn()=>call_user_func_array('v2',['a'=>"5"]));
t(function(){$s="q";$r=r1(a:$s);return [$s,$r];});
t(function(){$s="q";$r=r1(b:5,a:$s);return [$s,$r];});
t(function(){$s="q";$r=call_user_func_array('r1',['a'=>&$s]);return [$s,$r];});
t(function(){$s="q";$r=call_user_func_array('r1',['b'=>3,'a'=>&$s]);return [$s,$r];});
t(function(){$s="q";$r=call_user_func_array('r1',['a'=>$s]);return [$s,$r];});
t(function(){$x=1;$y=2;$r=r2(0,$x,$y);return [$x,$y,$r];});
t(function(){$x=1;$y=2;$r=r2(0,p:$x,q:$y);return [$x,$y,$r];});
t(function(){$x=1;$a=['p'=>&$x];$r=call_user_func_array('r2',[0]+$a);return [$x,$r];});
t(fn()=>n1(s:"a"));
t(fn()=>n1(1,"a","b"));
t(fn()=>n1(...['a'=>2,'z'=>"q"]));
t(fn()=>(new C)->m(b:5,a:1));
t(fn()=>(new C2)->m(...['b'=>5,'a'=>1]));
t(fn()=>C2::s(b:5,a:1));
t(fn()=>call_user_func_array('C2::s',['b'=>5,'a'=>1]));
t(fn()=>call_user_func_array([new C2,'m'],['b'=>5,'a'=>1]));
t(fn()=>(new C)->zz(b:5,a:1));
t(fn()=>C::zz(b:5,a:1));
t(fn()=>call_user_func_array([new C,'zz'],['b'=>5,'a'=>1]));
t(fn()=>call_user_func_array('C::zz',[1,'a'=>1]));
t(fn()=>d1(1,a:2));
t(fn()=>d1(1,zz:2));
t(fn()=>call_user_func_array('d1',['a'=>1,'zz'=>2]));
t(fn()=>call_user_func_array('d1',['a'=>1,2]));
t(fn()=>call_user_func_array('d1',['1'=>5,'0'=>6]));
t(fn()=>d1(...['a'=>1],...['b'=>2]));
t(fn()=>d1(...[1],...['b'=>2],...['c'=>3]));
