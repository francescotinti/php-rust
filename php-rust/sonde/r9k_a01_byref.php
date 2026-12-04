<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/,? called in.*| in \/.*/','',$e->getMessage()),"\n";}}
set_error_handler(function($no,$s){echo "[E$no ",preg_replace('/,? called in.*| in \/.*/','',$s),"]";return true;});
function r1(&$a,$b=2){$a.='!';return "$a:$b";}
function r2($a,&$b){$b=$a*2;return $b;}
function rv(&...$r){foreach($r as &$x)$x++;return count($r);}
class M{public $log=[];function m(&$a,$b=1){$a+=$b;$this->log[]=$a;return $a;} static function s(&$a,$b=1){$a+=$b;return $a;} function __invoke(&$a,$b=1){$a+=$b;return $a;}}
t(function(){$x='q';$r=call_user_func_array('r1',[&$x]);return [$r,$x];});
t(function(){$x='q';$r=call_user_func_array('r1',['a'=>&$x]);return [$r,$x];});
t(function(){$x='q';$r=call_user_func_array('r1',['a'=>$x]);return [$r,$x];});
t(function(){$x='q';$r=call_user_func_array('r1',['b'=>5,'a'=>&$x]);return [$r,$x];});
t(function(){$y=0;$r=call_user_func_array('r2',[3,'b'=>&$y]);return [$r,$y];});
t(function(){$y=0;$r=call_user_func_array('r2',['b'=>&$y,'a'=>4]);return [$r,$y];});
t(function(){$a=1;$b=2;$n=call_user_func_array('rv',[&$a,&$b]);return [$n,$a,$b];});
t(function(){$a=1;$b=2;$n=call_user_func_array('rv',[&$a,'k'=>&$b]);return [$n,$a,$b];});
t(function(){$x='q';$f='r1';$arr=[&$x];$r=$f(...$arr);return [$r,$x];});
t(function(){$x='q';$f='r1';$arr=['a'=>&$x];$r=$f(...$arr);return [$r,$x];});
t(function(){$x='q';$f='r1';$arr=['a'=>$x];$r=$f(...$arr);return [$r,$x,$arr];});
t(function(){$y=0;$f=r2(...);$arr=['b'=>&$y,'a'=>4];$r=$f(...$arr);return [$r,$y];});
t(function(){$x=1;$c=function(&$a,$b=1){$a+=$b;};call_user_func_array($c,['b'=>10,'a'=>&$x]);return $x;});
t(function(){$x=1;$o=new M;$r=call_user_func_array([$o,'m'],['b'=>10,'a'=>&$x]);return [$r,$x,$o->log];});
t(function(){$x=1;$r=call_user_func_array('M::s',['b'=>10,'a'=>&$x]);return [$r,$x];});
t(function(){$x=1;$r=call_user_func_array(['M','s'],['a'=>&$x]);return [$r,$x];});
t(function(){$x=1;$r=call_user_func_array(new M,['b'=>7,'a'=>&$x]);return [$r,$x];});
t(function(){$x=1;$args=['a'=>&$x];call_user_func_array(fn($a)=>$a,$args);$x=2;return $args;});
t(function(){$x='q';$r=r1(b:3,a:$x);return [$r,$x];});
t(function(){$x='q';$arr=['b'=>3,'a'=>&$x];$r=r1(...$arr);return [$r,$x];});
t(function(){$x='q';$arr=['b'=>3,'a'=>$x];$r=r1(...$arr);return [$r,$x,$arr];});
t(function(){$x=1;$o=new M;$arr=['b'=>3,'a'=>&$x];$r=$o->m(...$arr);return [$r,$x];});
t(function(){$x=1;$o=new M;$f=[$o,'m'];$arr=['b'=>3,'a'=>&$x];$r=$f(...$arr);return [$r,$x];});
t(function(){$x=1;$o=new M;$f=$o->m(...);$arr=['b'=>3,'a'=>&$x];$r=$f(...$arr);return [$r,$x,$o->log];});
t(function(){$x=1;$f=M::s(...);$arr=['a'=>&$x,'b'=>4];$r=$f(...$arr);return [$r,$x];});
t(function(){$x=1;$f='M::s';$arr=['a'=>&$x,'b'=>4];$r=$f(...$arr);return [$r,$x];});
t(function(){$x=[3,1,2];$r=call_user_func_array('sort',[&$x]);return [$r,$x];});
t(function(){$x=[3,1,2];$r=call_user_func_array('sort',['array'=>&$x]);return [$r,$x];});
t(function(){$m=[];$r=call_user_func_array('preg_match',['/b/','abc',&$m]);return [$r,$m];});
t(function(){$m=[];$r=call_user_func_array('preg_match',['pattern'=>'/b/','subject'=>'abc','matches'=>&$m]);return [$r,$m];});
t(function(){$a=1;$b=2;$n=call_user_func_array('rv',['p'=>&$a,'q'=>&$b]);return [$n,$a,$b];});
t(function(){$x=5;$r=call_user_func_array('r2',['a'=>&$x,'b'=>&$x]);return [$r,$x];});
t(function(){$a=[1];$r=call_user_func_array('array_push',[&$a,2,3]);return [$r,$a];});
t(function(){$x=1;$g=function(&$a){$a++;return func_get_args();};$r=call_user_func_array($g,['a'=>&$x]);return [$r,$x];});
