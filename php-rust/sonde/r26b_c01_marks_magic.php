<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}

function tr($f){try{return $f();}catch(Throwable $e){return get_class($e).':'.$e->getMessage();}}
class M{ function __call($n,$a){return d($n,$a,func_get_args()[1]);} static function __callStatic($n,$a){return d($n,$a);}
 function v(...$r){return d($r,func_get_args(),func_num_args());} static function sv($a=0,...$r){return d($a,$r);} function __invoke(...$r){return d($r);} }
class MC extends M{ function __call($n,$a){return parent::__call($n,$a);} function fw(...$a){return $this->zz(...$a);} function fw2(...$a){return parent::v(...$a);} static function fs(...$a){return static::qq(...$a);} }
function v(...$r){return d($r);}
$m=new MC; $k="\0"; $k2="\0\0phpr:pos"; 
t(fn()=>tr(fn()=>$m->zz(...['a'=>1],...[2])));
t(fn()=>tr(fn()=>$m->zz(...['a'=>1,'b'=>2],...[2,3],...['c'=>4])));
t(fn()=>tr(fn()=>$m->zz(...['a'=>1],...['a'=>2])));
t(fn()=>tr(fn()=>$m->zz(...['a'=>1,5])));
t(fn()=>tr(fn()=>MC::qq(...['a'=>1],...[2])));
t(fn()=>tr(fn()=>MC::qq(...['a'=>1],...['a'=>2])));
t(fn()=>tr(fn()=>MC::fs(...['a'=>1],...[2])));
t(fn()=>tr(fn()=>MC::fs(a:1,b:2)));
t(fn()=>tr(fn()=>$m->fw(...['a'=>1],...[2])));
t(fn()=>tr(fn()=>$m->fw(a:1)));
t(fn()=>tr(fn()=>$m->fw2(...['a'=>1],...[2])));
t(fn()=>tr(fn()=>$m->fw2(3,a:1)));
t(fn()=>tr(fn()=>$m->v(...[$k=>1])));
t(fn()=>tr(fn()=>$m->v(...[$k=>1],...[2])));
t(fn()=>tr(fn()=>$m->v(...['a'=>1],...[2],...['b'=>3],...[4])));
t(fn()=>tr(fn()=>M::sv(...['r'=>1],...[2])));
t(fn()=>tr(fn()=>M::sv(...['r'=>1],...[2,3])));
t(fn()=>tr(fn()=>M::sv(...['a'=>1],...[2,3])));
t(fn()=>tr(fn()=>M::sv(...['x'=>1],...[2],...['a'=>3])));
t(fn()=>tr(fn()=>$m(...['a'=>1],...[2])));
t(fn()=>tr(fn()=>call_user_func_array($m,['a'=>1,'b'=>2])));
t(fn()=>tr(fn()=>call_user_func_array([$m,'zz'],['a'=>1,'b'=>2])));
t(fn()=>tr(fn()=>call_user_func_array('MC::qq',[1,'b'=>2])));
t(fn()=>tr(fn()=>call_user_func_array([$m,'v'],[1,'b'=>2])));
t(fn()=>tr(fn()=>v(...['a'=>1],...[2])));
t(fn()=>tr(fn()=>v(...['a'=>1],...[2],...[3,4])));
t(fn()=>tr(fn()=>v(...new ArrayIterator(['a'=>1]),...[2])));
t(fn()=>tr(fn()=>v(...(function(){yield 'a'=>1;yield 'b'=>2;})(),...[9])));
t(fn()=>tr(fn()=>v(...(function(){yield 'a'=>1;yield 0=>2;})())));
t(fn()=>tr(fn()=>array_map('v',[1],[2])));
t(fn()=>tr(fn()=>usort(...['array'=>[3,1,2]],...[fn($a,$b)=>$a<=>$b])));
t(fn()=>tr(fn()=>str_replace(...['search'=>'a'],...['b','aa'])));
t(fn()=>tr(fn()=>str_replace(...['search'=>'a','replace'=>'b'],...['aa'])));
t(fn()=>tr(fn()=>implode(...['separator'=>','],...[[1,2]])));
t(fn()=>tr(fn()=>in_array(...['needle'=>1],...[[1,2]])));
t(fn()=>tr(fn()=>max(...['a'=>1],...[2])));
t(fn()=>tr(fn()=>sprintf(...['format'=>'%d-%d'],...[1,2])));
t(fn()=>tr(fn()=>(new ReflectionFunction('v'))->invokeArgs(['a'=>1,2])));
t(fn()=>tr(fn()=>(new ReflectionMethod('M','v'))->invoke($m,...['a'=>1])));
