<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}

set_error_handler(function($n,$s,$f,$l){echo "[E$n:$s@$l]";return true;});
function tr($f){try{return $f();}catch(Throwable $e){return get_class($e).':'.$e->getMessage();}}
#[\Deprecated("m1",since:"1.0")] function dp($a,$b=2){return $a+$b;}
#[\Deprecated] function dg($a){yield $a;}
#[\Deprecated] function &dr(array &$a){return $a[0];}
#[Attr] function na($a){return $a;}
#[\Deprecated] function dv(...$r){return count($r);}
#[\Deprecated] function dh(int $a,$b){return $a;}
class DD{ #[\Deprecated("ctor")] function __construct(public $x=1){} #[\Deprecated] static function s($a=1){return $a;} #[\Deprecated] function m($a){return $a;}
 #[\Deprecated] function __invoke($a){return $a;} #[\Deprecated] function __toString(){return 'ArrayIterator';} #[\Deprecated] function __get($n){return 7;} }
trait DT{ #[\Deprecated("trait")] function tm(){return 1;} } class DU{use DT;}
abstract class DA{ #[\Deprecated] abstract function am(); } class DAC extends DA{function am(){return 2;}}
t(fn()=>tr(fn()=>dp(1)));
t(fn()=>tr(fn()=>dp(a:1,b:3)));
t(fn()=>tr(fn()=>dp(b:3)));
t(fn()=>tr(fn()=>dp()));
t(fn()=>tr(fn()=>dp(...['b'=>1])));
t(fn()=>tr(fn()=>call_user_func_array('dp',['b'=>1,'a'=>2])));
t(fn()=>tr(fn()=>call_user_func_array('dp',['z'=>1])));
t(fn()=>tr(fn()=>array_map('dp',[1,2])));
t(fn()=>tr(fn()=>array_sum(array_filter([1,2],'dp'))));
t(fn()=>tr(function(){$a=[3,1];usort($a,'dp');return $a;}));
t(fn()=>tr(fn()=>iterator_to_array(dg(1))));
t(fn()=>tr(fn()=>iterator_to_array(dg())));
t(fn()=>tr(fn()=>iterator_to_array(dg(...['z'=>1]))));
t(fn()=>tr(function(){$a=[1];$r=&dr($a);$r=5;return $a;}));
t(fn()=>tr(fn()=>na(1)));
t(fn()=>tr(fn()=>na()));
t(fn()=>tr(fn()=>na(...['a'=>1])));
t(fn()=>tr(fn()=>dv(1,2,a:3)));
t(fn()=>tr(fn()=>dv(...['a'=>1],...[2])));
t(fn()=>tr(fn()=>dh('x',1)));
t(fn()=>tr(fn()=>dh(b:1)));
t(fn()=>tr(fn()=>dh(...['a'=>'x','b'=>1])));
t(fn()=>tr(fn()=>(new DD)->x));
t(fn()=>tr(fn()=>(new DD(...['x'=>2]))->x));
t(fn()=>tr(fn()=>(new DD(...['y'=>2]))->x));
t(fn()=>tr(fn()=>DD::s(...['a'=>2])));
t(fn()=>tr(fn()=>(new DD)->m(...['a'=>2])));
t(fn()=>tr(fn()=>(new DD)(3)));
t(fn()=>tr(fn()=>call_user_func_array(new DD,['a'=>3])));
t(fn()=>tr(fn()=>(string)@new DD));
t(fn()=>tr(fn()=>count(new ArrayObject([1],0,@new DD))));
t(fn()=>tr(fn()=>(new DU)->tm()));
t(fn()=>tr(fn()=>(new DAC)->am()));
t(fn()=>tr(fn()=>(dp(...))(1)));
t(fn()=>tr(fn()=>(new ReflectionFunction('dp'))->invoke(1)));
t(fn()=>tr(fn()=>count((new ReflectionFunction('dp'))->getAttributes())));
t(fn()=>tr(fn()=>@dp(1)));
t(fn()=>tr(function(){set_error_handler(function($n,$s){throw new ErrorException($s);});try{return dp(1);}finally{restore_error_handler();}}));
t(fn()=>tr(fn()=>dp(1)));
