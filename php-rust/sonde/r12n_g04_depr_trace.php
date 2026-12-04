<?php 
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage()," @",basename($e->getFile()),":",$e->getLine(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function j($v){return json_encode($v);}

set_error_handler(function($n,$s,$f,$l){return true;});
function bt(){return array_map(fn($f)=>($f['class']??'').($f['type']??'').$f['function'].':'.($f['line']??'?').':'.json_encode($f['args']??null),debug_backtrace());}
#[\Deprecated] function d1($a,$b=2){return bt();}
#[\Deprecated] function d2($a){throw new RuntimeException("d2");}
#[\Deprecated] function d3(...$r){return (new Exception)->getTraceAsString();}
#[\Deprecated] function d4(){return __LINE__.':'.__FUNCTION__;}
#[\Deprecated] function dg($a){yield bt();}
class T{ #[\Deprecated] function m($a){return bt();} #[\Deprecated] static function s($a){return bt();} #[\Deprecated] function __construct(public $x=1){$this->x=bt();}
 #[\Deprecated] function th(){throw new RuntimeException('th');} #[\Deprecated] function __invoke($z){return bt();} }
function strip($s){return preg_replace('~/\S+/~','',$s);}
t(fn()=>d1(1));
t(fn()=>d1(b:1,a:2));
t(fn()=>d1(...[1,2]));
t(fn()=>call_user_func('d1',1));
t(fn()=>call_user_func_array('d1',['a'=>1]));
t(fn()=>array_map('d1',[1]));
t(fn()=>d2(1));
t(function(){try{d2(1);}catch(Exception $e){return [$e->getLine(),strip($e->getTraceAsString())];}});
t(fn()=>strip(d3(1,2)));
t(fn()=>d4());
t(fn()=>iterator_to_array(dg(1)));
t(fn()=>(new T)->m(1));
t(fn()=>T::s(1));
t(fn()=>(new T(5))->x);
t(fn()=>(new T)(3));
t(fn()=>(new T)->th());
t(function(){try{(new T)->th();}catch(Exception $e){return [$e->getLine(),strip($e->getTraceAsString())];}});
t(function(){$f=d1(...);return $f(1);});
t(function(){$f=[new T,'m'];return $f(1);});
t(function(){$f='T::s';return $f(1);});
t(fn()=>(new ReflectionFunction('d1'))->invoke(1));
t(function(){set_error_handler(function($n,$s,$f,$l){throw new ErrorException($s,0,$n,$f,$l);});try{d1(1);}catch(ErrorException $e){return [$e->getMessage(),$e->getLine(),strip($e->getTraceAsString())];}finally{restore_error_handler();}});
t(function(){set_error_handler(function($n,$s,$f,$l){throw new ErrorException($s,0,$n,$f,$l);});try{(new T)->m(1);}catch(ErrorException $e){return [$e->getMessage(),$e->getLine()];}finally{restore_error_handler();}});
t(function(){set_error_handler(function($n,$s,$f,$l){echo "[$l:$s]";return true;});try{return [d4(),T::s(1)];}finally{restore_error_handler();}});
t(function(){set_error_handler(function($n,$s,$f,$l){echo "[".count(debug_backtrace())."]";return true;});try{return d4();}finally{restore_error_handler();}});
d2(5);
