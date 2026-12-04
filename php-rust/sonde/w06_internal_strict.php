<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
class A{ public int $i=1; public int|float $if=1.5; public mixed $m=1.5; public float|string $fs="s"; public A|float|null $af=null; public string $s="s"; public ?float $nf=null; public float $f=1.5; public static float|string $sfs="s"; public static int $si=1; public array $arr=[1,2]; public float|bool $fb=false; public float|array $fa=[]; }
function d(...$v){ob_start();var_dump(...$v);return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
t(function(){ return d(array_map(function(float|string $x){ return $x; },[1,"a",2])); });
t(function(){ return d(array_map(fn(float|string $x): float|string => $x,[1])); });
t(function(){ return d(array_filter([1,2],function(float|bool $x){ return is_float($x); })); });
t(function(){ $a=[3,1]; usort($a,function(float|string $x, float|string $y){ return $x<=>$y; }); return d($a); });
t(function(){ $a=[3,1]; array_walk($a,function(float|string &$x){ $x=$x; }); return d($a); });
t(function(){ $a=[3,1]; array_walk($a,function(float|string $x,$k){ }); return d($a); });
t(function(){ return d(array_reduce([1,2],function(float|string $c, float|string $x){ return $c+$x; },0)); });
t(function(){ $r=new ReflectionFunction(function(float|string $x){ return d($x); }); return $r->invoke(5); });
t(function(){ $r=new ReflectionFunction(function(float|string $x){ return d($x); }); return $r->invokeArgs([5]); });
t(function(){ $c=new class(1.0){ function __construct(public float|string $p){} }; $r=new ReflectionClass($c); return d($r->newInstanceArgs([5])->p,$r->newInstance(6)->p); });
t(function(){ $o=new A; $r=new ReflectionProperty('A','fs'); $r->setValue($o,5); return d($o->fs); });
t(function(){ $r=new ReflectionProperty('A','sfs'); $r->setValue(null,5); return d(A::$sfs); });
t(function(){ $o=new A; $r=new ReflectionMethod($o,'__construct'); return 1; });
t(function(){ return d(iterator_to_array(new CallbackFilterIterator(new ArrayIterator([1,2]),function(float|string $x){ return is_float($x); }))); });
t(function(){ return d(preg_replace_callback('/a/',function(array|float $m){ return "b"; },'aa')); });
t(function(){ $f=function(float|string $x){ return d($x); }; return (new ReflectionFunction($f))->getClosure()(5); });
t(function(){ spl_autoload_register($f=function(float|string $c){}); spl_autoload_unregister($f); return 1; });
t(function(){ register_shutdown_function(function(float|string $x){ echo "sd ",d($x),"\n"; },5); return 1; });
t(function(){ $g=(function(){ $x=yield; return d($x); })(); $g->current(); $g->send(5); return $g->getReturn(); });
t(function(){ $g=(function(): Generator { $x=yield 1; yield $x; })(); $g->current(); return d($g->send(5)); });
t(function(){ set_error_handler(function(int|float $n, float|string $s){ echo "h ",d($n),"\n"; return true; }); echo $undef; restore_error_handler(); return 1; });
