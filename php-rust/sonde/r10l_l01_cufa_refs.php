<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):json_encode($r),"\n";}catch(\Throwable $e){echo get_class($e),": ",preg_replace('/, called in.*/','',$e->getMessage()),"\n";}}
$GLOBALS['E']=[];
set_error_handler(function($no,$s,$f,$l){$GLOBALS['E'][]="[$no:$s]";return true;});
function e(){$r=implode('',$GLOBALS['E']);$GLOBALS['E']=[];return $r;}
function f($a,$b=2){$a=99;$b=98;return "f";}
function fr(&$a,$b=2){$a.="!";return "fr";}
function ft(int $a,?array $b=null){$a++;return $a;}
function fv($a,...$r){$a=0;foreach($r as $k=>$_){$r[$k]=0;}return count($r);}
class C{public $p=1; function m($a,$b=2){$a=77;$b=76;return "m";} static function s($a,$b=2){$a=66;return "s";} function __invoke($a,$b=2){$a=55;return "i";} function __call($n,$x){$x['a']=44;return $n;} static function __callStatic($n,$x){$x['a']=44;return $n;} function mr(&$a,$b=0){$a++;return "mr";}}
t(function(){$x=1;$r=call_user_func_array('f',['a'=>&$x]);return [$r,$x];});
t(function(){$x=1;$a=['a'=>&$x];$r=call_user_func_array('f',$a);return [$r,$x,$a];});
t(function(){$x=1;$y=2;$r=call_user_func_array('f',['a'=>&$x,'b'=>&$y]);return [$r,$x,$y];});
t(function(){$x=1;$y=2;$r=call_user_func_array('f',[&$x,'b'=>&$y]);return [$r,$x,$y];});
t(function(){$x=1;$y=2;$r=call_user_func_array('f',[&$x,'b'=>$y]);return [$r,$x,$y];});
t(function(){$x=1;$y=2;$r=call_user_func_array('f',[$x,'b'=>&$y]);return [$r,$x,$y];});
t(function(){$x=1;$r=call_user_func_array([new C,'m'],['a'=>&$x]);return [$r,$x];});
t(function(){$x=1;$r=call_user_func_array('C::s',['a'=>&$x]);return [$r,$x];});
t(function(){$x=1;$r=call_user_func_array(['C','s'],['a'=>&$x]);return [$r,$x];});
t(function(){$x=1;$r=call_user_func_array(new C,['a'=>&$x]);return [$r,$x];});
t(function(){$x=1;$r=call_user_func_array([new C,'zz'],['a'=>&$x]);return [$r,$x];});
t(function(){$x=1;$r=call_user_func_array('C::zz',['a'=>&$x]);return [$r,$x];});
t(function(){$x=1;$r=call_user_func_array(function($a){$a=3;return $a;},['a'=>&$x]);return [$r,$x];});
t(function(){$x=1;$r=call_user_func_array(fn($a)=>$a=3,['a'=>&$x]);return [$r,$x];});
t(function(){$x=1;$r=call_user_func_array(f(...),['a'=>&$x]);return [$r,$x];});
t(function(){$x=1;$o=new C;$r=call_user_func_array($o->m(...),['a'=>&$x]);return [$r,$x];});
t(function(){$x=1;$r=call_user_func_array(C::s(...),['a'=>&$x]);return [$r,$x];});
t(function(){$x=1;$r=call_user_func_array('ft',['a'=>&$x]);return [$r,$x];});
t(function(){$x=1;$z=5;$r=call_user_func_array('fv',['a'=>&$x,'z'=>&$z]);return [$r,$x,$z];});
t(function(){$x=1;$z=5;$r=call_user_func_array('fv',[&$x,&$z,'k'=>&$z]);return [$r,$x,$z];});
t(function(){$x="s";$r=call_user_func_array('fr',['a'=>&$x]);return [$r,$x,e()];});
t(function(){$x="s";$r=call_user_func_array('fr',['a'=>$x]);return [$r,$x,e()];});
t(function(){$x="s";$y=1;$r=call_user_func_array('fr',['a'=>&$x,'b'=>&$y]);return [$r,$x,$y,e()];});
t(function(){$x="s";$y=1;$r=call_user_func_array('fr',[&$x,'b'=>&$y]);return [$r,$x,$y,e()];});
t(function(){$x=1;$y=1;$r=call_user_func_array([new C,'mr'],['a'=>&$x,'b'=>&$y]);return [$r,$x,$y,e()];});
t(function(){$x=1;$y=1;$r=call_user_func_array([new C,'mr'],['b'=>&$y,'a'=>&$x]);return [$r,$x,$y,e()];});
t(function(){$o=new C;$r=call_user_func_array('f',['a'=>&$o->p]);return [$r,$o->p];});
t(function(){$arr=[1,2];$r=call_user_func_array('f',['a'=>&$arr[0]]);return [$r,$arr];});
t(function(){$x=[1];$r=call_user_func_array(function(array $a){$a[]=2;return count($a);},['a'=>&$x]);return [$r,$x];});
t(function(){$x=1;$args=['a'=>1];$args['a']=&$x;$r=call_user_func_array('f',$args);$x2=$x;return [$r,$x2,$args];});
t(function(){$x=1;$g=function($a){$a=5;yield $a;};$r=iterator_to_array(call_user_func_array($g,['a'=>&$x]));return [$r,$x];});
t(function(){$x=1;$y=7;$r=call_user_func_array(function($a,$b=null){$b=3;return func_get_args();},[&$x,'b'=>&$y]);return [$r,$x,$y];});
t(function(){$x=1;$r=call_user_func_array('call_user_func_array',['f',['a'=>&$x]]);return [$r,$x];});
t(function(){$x=1;$r=call_user_func_array('f',['b'=>&$x,'a'=>0]);return [$r,$x];});
t(function(){$x='abc';$r=call_user_func_array('strlen',['string'=>&$x]);return [$r,$x];});
