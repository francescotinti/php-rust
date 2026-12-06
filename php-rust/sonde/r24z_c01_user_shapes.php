<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}

function g($a,$b=2,...$r){yield [$a,$b,$r];}
function h($a,$b,$c=3){return d(func_get_args());}
function br(&$a,$b=1){$a.='!';return $a.$b;}
class K{ function m($a,$b=2){return d($a,$b);} static function s($a,$b=2){return d($a,$b);} function __call($n,$a){return d($n,$a);} static function __callStatic($n,$a){return d($n,$a);}
 function g($a,$b){yield $a+$b;} function __construct(public $p=1,public $q=2){} }
t(fn()=>d(iterator_to_array(g(...['b'=>1]))));
t(fn()=>d(iterator_to_array(g(...['a'=>1],...[5]))));
t(fn()=>d(iterator_to_array(g(...['a'=>1],...[5,6,7]))));
t(fn()=>d(iterator_to_array(g(...['a'=>1,'z'=>3],...[5,6,7]))));
t(fn()=>h(...['a'=>1],...[5]));
t(fn()=>h(...['a'=>1],...[5],...[6],...[7]));
t(fn()=>h(...['a'=>1],...[5], c: 9));
t(fn()=>h(...['a'=>1,'b'=>2], a: 9));
t(fn()=>h(...['a'=>1,5], b: 9));
t(fn()=>h(...['q'=>1,5], b: 9));
t(fn()=>(new K)->m(...['a'=>1],...[5]));
t(fn()=>(new K)->m(...['a'=>1],...[5],...[6]));
t(fn()=>K::s(...['a'=>1],...[5]));
t(fn()=>K::s(...['a'=>1],...[5],...[6]));
t(fn()=>(new K)->zz(...['a'=>1],...[5]));
t(fn()=>(new K)->zz(...['a'=>1],...[5],...['b'=>7]));
t(fn()=>K::zz(...['a'=>1],...[5]));
t(fn()=>K::zz(...['a'=>1],...['a'=>5]));
t(fn()=>d(new K(...['p'=>1],...[5])));
t(fn()=>d(new K(...['p'=>1],...[5],...[6])));
t(fn()=>d(iterator_to_array((new K)->g(...['a'=>1],...[5]))));
t(fn()=>d(iterator_to_array((new K)->g(...['b'=>1]))));
t(function(){$v='x';$r=br(...['a'=>&$v]);return $r.$v;});
t(function(){$f='h';return $f(...['a'=>1],...[5]);});
t(function(){$f=h(...);return $f(...['a'=>1],...[5],...['c'=>4]);});
t(function(){$f=[new K,'m'];return $f(...['a'=>1],...[5]);});
t(function(){$f=[new K,'nope'];return $f(...['a'=>1],...[5]);});
t(function(){$f='K::nope';return $f(...['a'=>1],...['a'=>5]);});
t(fn()=>call_user_func_array('h',['a'=>1,'b'=>2,'c'=>3,'d'=>4]));
t(fn()=>call_user_func_array([new K,'zz'],['a'=>1,'b'=>2]));

