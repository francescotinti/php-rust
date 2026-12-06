<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}

class M{function __call($n,$a){return [$n,$a];} static function __callStatic($n,$a){return [$n,$a];} function v(...$r){return [$r,func_get_args()];} static function sv($a=1,...$r){return [$a,$r,func_num_args()];}}
class M2 extends ArrayObject{function __call($n,$a){return [$n,$a];}}
function fv(...$r){return $r;}
function tr($f){try{return $f();}catch(Throwable $e){return [get_class($e),$e->getMessage(),array_map(fn($x)=>$x['function'].':'.json_encode($x['args']??null),array_slice($e->getTrace(),0,1))];}}

t(fn()=>tr(fn()=>(new M)->zz(...['a'=>1],...[2])));
t(fn()=>tr(fn()=>(new M)->zz(...['a'=>1],...[2],...['b'=>3])));
t(fn()=>tr(fn()=>(new M)->zz(...['a'=>1],...[2],...['a'=>3])));
t(fn()=>tr(fn()=>(new M)->zz(...['a'=>1,2],...['b'=>3])));
t(fn()=>tr(fn()=>M::zz(...['a'=>1],...[2,3])));
t(fn()=>tr(fn()=>M::zz(...["\0"=>1],...[2])));
t(fn()=>tr(fn()=>M::zz(...['a'=>1],...[2],...["a\0b"=>3])));
t(fn()=>tr(fn()=>(new M2)->zz(...['a'=>1],...[2])));
t(fn()=>tr(fn()=>(new M2)->append(...['value'=>1],...[2])));
t(fn()=>tr(fn()=>(new M2)->count(...['a'=>1])));
t(fn()=>tr(fn()=>(new M2)->count(...['a'=>1],...[2])));
t(fn()=>tr(fn()=>(new M)->v(...['a'=>1],...[2])));
t(fn()=>tr(fn()=>(new M)->v(...['a'=>1],...[2],...['b'=>3],...[4])));
t(fn()=>tr(fn()=>M::sv(...['x'=>1],...[2])));
t(fn()=>tr(fn()=>M::sv(...['x'=>1],...[2,3])));
t(fn()=>tr(fn()=>M::sv(...['a'=>1],...[2,3],...['y'=>1])));
t(fn()=>tr(fn()=>M::sv(...['a'=>1,'y'=>1],...[2,3],...['y'=>1])));
t(fn()=>tr(fn()=>call_user_func_array([new M,'zz'],['a'=>1,2])));
t(fn()=>tr(fn()=>call_user_func_array('M::zz',['a'=>1,'b'=>2])));
t(fn()=>tr(fn()=>call_user_func_array([new M,'v'],['a'=>1,2])));
t(fn()=>tr(fn()=>call_user_func_array('fv',[1,'a'=>1,'b'=>2])));
t(fn()=>tr(function(){$f='fv';return $f(...['a'=>1],...[2],...['b'=>1],...[3]);}));
t(fn()=>tr(function(){$f=fv(...);return $f(...['a'=>1],...[2],...['a'=>1]);}));
t(fn()=>tr(function(){$f=[new M,'zz'];return $f(...['a'=>1],...[2],...['a'=>5]);}));
t(fn()=>tr(function(){$f='M::zz';return $f(...['a'=>1,2]);}));
t(fn()=>tr(fn()=>array_map(fn(...$a)=>(new M)->zz(...$a),['k'=>1],['k'=>2])));
t(fn()=>tr(fn()=>(new ReflectionMethod('M','v'))->invoke(new M,...['a'=>1],...[2])));
t(fn()=>tr(fn()=>(new ReflectionMethod('M','v'))->invokeArgs(new M,['a'=>1,2])));
t(fn()=>tr(fn()=>(new ReflectionFunction('fv'))->invokeArgs(['a'=>1,'b'=>2])));
t(fn()=>tr(fn()=>sprintf(...['format'=>'%d-%d'],...[1,2])));
t(fn()=>tr(fn()=>max(...['value'=>1],...[2])));
t(fn()=>tr(fn()=>array_merge(...['a'=>[1]],...[[2]])));
t(fn()=>tr(fn()=>str_replace(...['search'=>'a','replace'=>'b'],...['aa'])));
t(fn()=>tr(fn()=>str_replace(...['search'=>'a'],...['b','aa'])));
t(fn()=>tr(fn()=>implode(...['separator'=>','],...[[1,2]])));
t(fn()=>tr(fn()=>in_array(...['needle'=>1],...[[1]],...['strict'=>true])));
t(fn()=>tr(fn()=>strlen(...['string'=>'abc'],...[1])));
t(fn()=>tr(fn()=>call_user_func_array('str_replace',['search'=>'a','replace'=>'b','aa'])));
t(fn()=>tr(fn()=>array_map(...['callback'=>'strtoupper'],...[['a']])));
