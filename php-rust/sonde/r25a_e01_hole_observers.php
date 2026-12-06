<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}

class Dt{function __construct(public $n){} function __destruct(){echo "[d{$this->n}]";}}
function h3($a,$b,$c=3){return func_get_args();}
function h3t(int $a,string $b,$c=3){return func_get_args();}
function hv($a,$b,...$r){return [$a,$b,$r];}
function &hr(&$a,$b){$a=9;return $a;}
class HC{function m($a,$b,$c=3){return func_get_args();} static function s($a,$b){return func_get_args();} function __construct(public $a,public $b=2,public $c=3){} function __invoke($a,$b){return [$a,$b];}
 function __call($n,$a){return [$n,$a];} static function __callStatic($n,$a){return [$n,$a];} private function pm($a,$b){return 1;}}
function tr($f){try{return $f();}catch(Throwable $e){return [get_class($e),$e->getMessage(),$e->getLine()-__LINE__,array_map(fn($x)=>($x['class']??'').($x['function']).'/'.count($x['args']??[]),array_slice($e->getTrace(),0,2))];}finally{echo "[fin]";}}
set_error_handler(function($no,$s){echo "[EH:$s]";return true;});

t(fn()=>tr(fn()=>h3(b:new Dt(1))));
t(fn()=>tr(fn()=>h3(c:new Dt(2))));
t(fn()=>tr(fn()=>h3(...['b'=>new Dt(3)])));
t(fn()=>tr(fn()=>call_user_func_array('h3',['b'=>new Dt(4)])));
t(fn()=>tr(fn()=>call_user_func_array('h3',['c'=>new Dt(5)])));
t(fn()=>tr(fn()=>h3t(b:[])));
t(fn()=>tr(fn()=>h3t(c:1,b:[])));
t(fn()=>tr(fn()=>call_user_func_array('h3t',['b'=>[]])));
t(fn()=>tr(fn()=>call_user_func_array('h3t',['a'=>'x','c'=>1])));
t(fn()=>tr(fn()=>h3t(...['a'=>'x'],...['c'=>1])));
t(fn()=>tr(fn()=>hv(b:1,z:2)));
t(fn()=>tr(fn()=>hv(...['b'=>1],...[5])));
t(fn()=>tr(fn()=>hv(...['z'=>1],...[5])));
t(fn()=>tr(fn()=>call_user_func_array('hv',['z'=>1,'b'=>2])));
t(fn()=>tr(fn()=>call_user_func_array('hv',[1,'z'=>1])));
t(fn()=>tr(function(){$v=1;return hr(b:$v);}));
t(fn()=>tr(function(){return call_user_func_array('hr',['b'=>1]);}));
t(fn()=>tr(function(){$v=1;return call_user_func_array('hr',['a'=>&$v]);}));
t(fn()=>tr(fn()=>(new HC(1))->m(b:1)));
t(fn()=>tr(fn()=>(new HC(1))->m(...['c'=>1])));
t(fn()=>tr(fn()=>HC::s(b:1)));
t(fn()=>tr(fn()=>HC::s(...['b'=>1])));
t(fn()=>tr(fn()=>new HC(b:1)));
t(fn()=>tr(fn()=>new HC(...['c'=>1])));
t(fn()=>tr(fn()=>(new HC(1))(...['b'=>1])));
t(fn()=>tr(fn()=>call_user_func_array(new HC(1),['b'=>1])));
t(fn()=>tr(fn()=>(new HC(1))->zz(...['b'=>1],...[2])));
t(fn()=>tr(fn()=>HC::zz(...['b'=>1],...[2])));
t(fn()=>tr(fn()=>(new HC(1))->pm(...['b'=>1])));
t(fn()=>tr(fn()=>call_user_func_array([new HC(1),'pm'],['b'=>1])));
t(fn()=>tr(function(){$f=h3(...);return $f(...['b'=>1]);}));
t(fn()=>tr(function(){$f=(new HC(1))->m(...);return $f(...['c'=>1]);}));
t(fn()=>tr(fn()=>array_map('h3',[1])));
t(fn()=>tr(fn()=>array_map(fn($x)=>h3(...$x),[['b'=>1]])));
t(fn()=>tr(fn()=>usort($GLOBALS['zz'],'h3')));
t(fn()=>tr(fn()=>(new ReflectionFunction('h3'))->invoke(...['b'=>1])));
t(fn()=>tr(fn()=>(new ReflectionMethod('HC','m'))->invoke(new HC(1),...['c'=>1])));
