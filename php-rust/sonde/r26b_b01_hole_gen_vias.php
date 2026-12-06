<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}

function tr($f){try{$r=$f();return $r instanceof Traversable?iterator_to_array($r,false):$r;}catch(Throwable $e){return get_class($e).':'.$e->getMessage().'@'.$e->getLine().'/'.count($e->getTrace()).'/'.implode(',',array_map(fn($x)=>$x['function'].'('.count($x['args']??[]).')',array_slice($e->getTrace(),0,2)));}}
function g($a,$b,$c=3){yield $a;yield $b;yield $c;}
function h(int $a,string $b,...$r){return func_get_args();}
class K{ function g($a,$b){yield $a+$b;} static function sg($a,$b=2,$c){yield $a;} function __invoke($a,$b){return [$a,$b];}
 function __call($n,$a){return [$n,$a];} static function __callStatic($n,$a){return [$n,$a];}
 function __construct(public $x=1,public $y=2){} function __destruct(){echo "[d]";} }
$fg=function($a,$b){yield $a;}; $sfg=static function($a,$b=1,$c){yield $c;};
t(fn()=>tr(fn()=>g(b:2)));
t(fn()=>tr(fn()=>g(1,c:2)));
t(fn()=>tr(fn()=>g(...['c'=>1])));
t(fn()=>tr(fn()=>call_user_func_array('g',['b'=>1])));
t(fn()=>tr(fn()=>call_user_func_array('g',['c'=>1,'a'=>1])));
t(fn()=>tr(fn()=>array_map('g',[1])));
t(fn()=>tr(fn()=>array_map('g',[1],[2])[0]));
t(fn()=>tr(fn()=>(new K)->g(b:1)));
t(fn()=>tr(fn()=>(new K)->g(...['b'=>1])));
t(fn()=>tr(fn()=>K::sg(c:1)));
t(fn()=>tr(fn()=>K::sg(1)));
t(fn()=>tr(fn()=>K::sg(...['c'=>1,'a'=>2])));
t(fn()=>tr(fn()=>call_user_func_array([new K,'g'],['b'=>1])));
t(fn()=>tr(fn()=>call_user_func_array('K::sg',['a'=>1])));
t(fn()=>tr(fn()=>call_user_func_array($fg,['b'=>1])));
t(fn()=>tr(fn()=>$fg(...['b'=>1])));
t(fn()=>tr(fn()=>$sfg(...['c'=>1])));
t(fn()=>tr(fn()=>$sfg(...['a'=>1])));
t(fn()=>tr(fn()=>call_user_func_array(new K,['b'=>1])));
t(fn()=>tr(fn()=>(new K)(...['b'=>1])));
t(fn()=>tr(fn()=>(new K)->zz(...['b'=>1])));
t(fn()=>tr(fn()=>K::zz(...['b'=>1,'a'=>2])));
t(fn()=>tr(fn()=>h(b:'x')));
t(fn()=>tr(fn()=>h(b:[])));
t(fn()=>tr(fn()=>h(...['b'=>[]])));
t(fn()=>tr(fn()=>call_user_func_array('h',['b'=>[],'z'=>1])));
t(fn()=>tr(fn()=>h(1,'x',z:1,y:2)));
t(fn()=>tr(function(){foreach(g(b:1) as $v){} return 'no';}));
t(fn()=>tr(function(){$x=(function(){yield from g(...['b'=>1]);})();return iterator_to_array($x,false);}));
t(fn()=>tr(function(){$x=(function(){yield from g(1);})();return iterator_to_array($x,false);}));
t(fn()=>tr(function(){try{return g(b:1);}finally{echo "[fin]";}}));
t(fn()=>tr(fn()=>new K(...['y'=>5]))->y);
t(fn()=>tr(fn()=>(g(...))(...['b'=>1])));
t(fn()=>tr(fn()=>(K::sg(...))(...['c'=>1])));
t(fn()=>tr(fn()=>(new ReflectionFunction('g'))->invoke(1)));
t(fn()=>tr(fn()=>iterator_to_array((new ReflectionFunction('g'))->invokeArgs([1,2]),false)));
