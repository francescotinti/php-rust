<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();var_dump(...$v);return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
class A{ public int $i=1; public float|string $fs="5"; public string $s="s"; public mixed $m=1; public int|float $if=1; public ?A $a=null; public A|float|null $af=null; public float|bool $fb=false; public $u=1;
 static float|string $sfs="5"; static string $ss="s"; static int $si=1; static A|float|null $saf=null; static mixed $sm=1; }
function fs(float|string $x){return $x;} function af(A|float|null $x){return $x;} function rfs(float|string &$x){} function fb(float|bool $x){return $x;}
class P3{ function __construct(public float|string $p=3){} function m(float|string $x):float|string{ return $x; } }
t(function(){ $o=new A; (new ReflectionProperty($o,"fs"))->setValue($o,5); return d($o->fs); });
t(function(){ $o=new A; (new ReflectionProperty($o,"af"))->setValue($o,5); return d($o->af); });
t(function(){ (new ReflectionProperty("A","sfs"))->setValue(null,5); return d(A::$sfs); });
t(function(){ (new ReflectionClass("A"))->setStaticPropertyValue("sfs",6); return d(A::$sfs); });
t(function(){ $o=(new ReflectionClass("P3"))->newInstanceArgs([5]); return d($o->p); });
t(function(){ $o=(new ReflectionClass("P3"))->newInstance(5); return d($o->p); });
t(function(){ $o=new A; $r=&$o->i; $q=(new ReflectionClass("P3"))->newInstanceArgs([&$r]); return d($q->p,$o->i); });
t(function(){ return d((new ReflectionFunction("fs"))->invoke(5), (new ReflectionFunction("fs"))->invokeArgs([5])); });
t(function(){ $o=new A; $r=&$o->i; return d((new ReflectionFunction("fs"))->invokeArgs([&$r]), $o->i); });
t(function(){ $o=new A; $r=&$o->i; try{ (new ReflectionFunction("rfs"))->invokeArgs([&$r]); }catch(\Throwable $e){return get_class($e)." ".d($o->i);} return d($o->i); });
t(function(){ $o=new P3(5); return d((new ReflectionMethod($o,"m"))->invoke($o,5), $o->p); });
t(function(){ $o=new P3(5); $c=(new ReflectionMethod($o,"m"))->getClosure($o); return d($c(5)); });
t(function(){ $o=(new ReflectionClass("P3"))->newInstanceWithoutConstructor(); $o->__construct(5); return d($o->p); });
t(function(){ $o=new A; $o->s=&$o->fs; try{ (new ReflectionProperty($o,"fs"))->setValue($o,5.5); }catch(\Throwable $e){return get_class($e)." ".d($o->s);} return d($o->s); });
t(function(){ $f=new ReflectionFunction("fs"); return (string)$f->getParameters()[0]->getType(); });
t(function(){ $o=new A; $c=Closure::bind(function(){ $this->fs=5; return $this->fs; },$o,A::class); return d($c()); });
t(function(){ $o=new P3(1); $c=Closure::fromCallable([$o,"m"]); return d($c(5)); });
t(function(){ return d(call_user_func_array([new P3(2),"m"],["x"=>5])); });
