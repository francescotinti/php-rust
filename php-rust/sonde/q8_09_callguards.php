<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function st($o){return d(get_mangled_object_vars($o));}

function f2(float|string $a,$b){return d($a,$b);}
function f1(float|string $a){return d($a);}
#[\Deprecated("old")] function fdep(float|string $a){return d($a);}
class CG{function m(float|string $a,$b){return d($a,$b);} private function pm(float|string $a){return d($a);} protected function qm(float|string $a){return d($a);}
 static function sm(float|string $a,$b){return d($a);} function inst(float|string $a){return d($a).(isset($this)?"T":"N");}
 function __call($n,$a){return "call:$n:".d(...$a);} static function __callStatic($n,$a){return "cs:$n:".d(...$a);}}
abstract class CGA{abstract static function am(float|string $a); static function go($v){return static::am($v);}}
class CGN{function m(float|string $a){return d($a);}}
function tr2($f){try{return $f();}catch(Throwable $e){return get_class($e).":".preg_replace('/, called in.*/','',$e->getMessage());}}
t(fn()=>tr2(fn()=>f2(5)));
t(fn()=>tr2(fn()=>f2("s")));
t(fn()=>tr2(fn()=>f1(5,x:1)));
t(fn()=>tr2(fn()=>f1("s",x:1)));
t(fn()=>tr2(fn()=>f1(5,a:6)));
t(fn()=>tr2(fn()=>f1(...[5,'a'=>6])));
t(fn()=>tr2(fn()=>f1(...['b'=>5])));
t(fn()=>tr2(fn()=>(new CG)->m(5)));
t(fn()=>tr2(fn()=>(new CG)->pm(5)));
t(fn()=>tr2(fn()=>(new CG)->qm(5)));
t(fn()=>tr2(fn()=>CG::sm(5)));
t(fn()=>tr2(fn()=>CG::inst(5)));
t(fn()=>tr2(fn()=>CG::inst("s")));
t(fn()=>tr2(fn()=>CGA::go(5)));
t(fn()=>tr2(fn()=>CGA::am(5)));
t(fn()=>tr2(function(){$o=null;return $o->m(5);}));
t(fn()=>tr2(fn()=>call_user_func('f2',5)));
t(fn()=>tr2(fn()=>call_user_func_array('f1',[5,'x'=>1])));
t(fn()=>tr2(fn()=>call_user_func([new CG,'pm'],5)));
t(fn()=>tr2(fn()=>call_user_func('CG::inst',5)));
t(fn()=>tr2(fn()=>(f2(...))(5)));
t(fn()=>tr2(fn()=>(new ReflectionFunction('f2'))->invoke(5)));
t(fn()=>tr2(fn()=>(new ReflectionMethod('CG','pm'))->invoke(new CGN,5)));
t(fn()=>tr2(fn()=>(new ReflectionMethod('CGN','m'))->invoke(new CG,5)));
t(fn()=>tr2(fn()=>Closure::fromCallable([new CG,'pm'])(5)));
t(fn()=>tr2(function(){$c=function(float|string $a,$b){return d($a);};return $c(5);}));
t(fn()=>tr2(function(){$c=fn(float|string $a)=>d($a);return $c->call(new CG,5,6);}));
t(fn()=>tr2(function(){$c=function(float|string $a){return d($a).get_class($this);};return $c->bindTo(null)(5);}));
t(fn()=>tr2(function(){ob_start();$r=fdep(5);return $r."|".preg_replace('/ in .*/s','',trim(ob_get_clean()));}));
t(fn()=>tr2(fn()=>array_map('f2',[5])));
t(fn()=>tr2(function(){$x='nofn';return $x(5);}));
t(fn()=>tr2(fn()=>(new CG)->undefinedm(5)));
t(fn()=>tr2(fn()=>CG::undefs(5)));
