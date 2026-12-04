<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();var_dump(...$v);return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
class A{ public int $i=1; public float|string $fs="5"; public string $s="s"; public mixed $m=1; public int|float $if=1; public ?A $a=null; public A|float|null $af=null; public float|bool $fb=false; public $u=1;
 static float|string $sfs="5"; static string $ss="s"; static int $si=1; static A|float|null $saf=null; static mixed $sm=1; }
function fs(float|string $x){return $x;} function af(A|float|null $x){return $x;} function rfs(float|string &$x){} function fb(float|bool $x){return $x;}

t(function(){ return d(round(5), floor(5), abs(-5), sqrt(4)); });
t(function(){ return d(number_format(5), intdiv(5,2), fdiv(5,2), pow(2,3)); });
t(function(){ return d(str_repeat("a",3), max(1,2.0), min(1,2), array_sum([1,2])); });
t(function(){ return d(usleep(0), microtime(true)>5); });
t(function(){ return d(range(1,3,1), array_fill(0,2,5), log(1), exp(0)); });
t(function(){ return d(fmod(5,2), hypot(3,4), deg2rad(0), is_nan(5)); });
t(function(){ return d(round(5,1), round("5")); });
t(function(){ return d(strlen(5)); });
t(function(){ return d(json_encode(fs(5)), var_export(fs(5),true), serialize(fs(5)), (string)fs(5), fs(5)===5.0); });
t(function(){ return d(array_map("fs",[1,2]), array_map(fs(...),[1]), array_filter([1],"fb")); });
t(function(){ $a=[3,1]; usort($a, fn(float|string $x, float|string $y)=>$x<=>$y); return d($a); });
t(function(){ $a=[1,2]; array_walk($a, function(float|string &$v,$k){ $v=$v*2; }); return d($a); });
t(function(){ $o=new A; try{ array_walk($o, function(&$v,$k){ if($k==="fs")$v=5; }); }catch(\Throwable $e){return get_class($e)." ".d($o->fs);} return d($o->fs); });
t(function(){ return d(array_reduce([1,2], fn(float|string $c,$i)=>$c+$i, 0)); });
t(function(){ return d(iterator_apply(new ArrayIterator([1]), fn(float|string $x)=>true, [5])); });
t(function(){ return d(preg_replace_callback("/a/", fn(array $m):float|string=>5, "a")); });
t(function(){ $f="fs"; return d($f(5), "fs"(5), (fs(...))(5), call_user_func("fs",5), call_user_func_array("fs",[5])); });
t(function(){ return d(sprintf("%s",fs(5)), fs(PHP_INT_MAX), fs(-0), af(0), fb(0)); });
t(function(){ try{ return d(fs(true)); }catch(\Throwable $e){ return $e->getMessage(); } });
t(function(){ try{ return d(fs(null)); }catch(\Throwable $e){ return $e->getMessage(); } });
t(function(){ try{ return d(fb("5")); }catch(\Throwable $e){ return $e->getMessage(); } });
t(function(){ try{ return d(af("5")); }catch(\Throwable $e){ return $e->getMessage(); } });
