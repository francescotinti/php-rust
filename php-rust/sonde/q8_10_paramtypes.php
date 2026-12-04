<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function st($o){return d(get_mangled_object_vars($o));}

interface IA{} interface IB{} class AB1 implements IA,IB{} class OnlyA implements IA{}
function p1((IA&IB)|float $x){return d(is_object($x)?"obj":$x);}
function p2(true|float $x){return d($x);} function p3(false|float $x){return d($x);}
function p4(iterable|float $x){return d($x);} function p5(callable|float $x){return d($x);}
function p6(object|float $x){return d($x);} function p7(array|float $x){return d($x);}
function p8(mixed $x){return d($x);} function p9(int|float $x){return d($x);}
function p10(float|null $x){return d($x);} function p11(?float $x){return d($x);} function p12(float $x){return d($x);}
function p13(float|string ...$xs){return d(...$xs);} function p14(float|string $a="d", float|string ...$xs){return d($a,...$xs);}
function p15(float|string|null $x=null){return d($x);} function p16(float|bool $x){return d($x);}
function p17(float|string $x=PHP_INT_MAX){return d($x);} function p18(null|float|array $x=7){return d($x);}
function p19(float|string &$x){return d($x);} function p20(float|string &...$xs){return d(...$xs);}
function p21(Stringable|float $x){return d($x);} function p22(float|string $x){$x=5;return d($x);}
function p23(float|string $x){return d(func_get_args());} function p24(float|Closure $x){return d($x);}
function tr3($f){try{return $f();}catch(Throwable $e){return get_class($e).":".preg_replace('/, called in.*/','',$e->getMessage());}}
t(fn()=>tr3(fn()=>p1(5))); t(fn()=>tr3(fn()=>p1(new OnlyA))); t(fn()=>tr3(fn()=>p2(5))); t(fn()=>tr3(fn()=>p2(1))); t(fn()=>tr3(fn()=>p2(false)));
t(fn()=>tr3(fn()=>p3(0))); t(fn()=>tr3(fn()=>p4(5))); t(fn()=>tr3(fn()=>p5(5))); t(fn()=>tr3(fn()=>p6(5))); t(fn()=>tr3(fn()=>p7(5)));
t(fn()=>tr3(fn()=>p8(5))); t(fn()=>tr3(fn()=>p9(5))); t(fn()=>tr3(fn()=>p10(5))); t(fn()=>tr3(fn()=>p11(5))); t(fn()=>tr3(fn()=>p12(5)));
t(fn()=>tr3(fn()=>p13(5,"a",6))); t(fn()=>tr3(fn()=>p13(...[5,6]))); t(fn()=>tr3(fn()=>p13(...['k'=>5]))); t(fn()=>tr3(fn()=>p14(5,6,true)));
t(fn()=>tr3(fn()=>p14(xs:5))); t(fn()=>tr3(fn()=>p15())); t(fn()=>tr3(fn()=>p15(5))); t(fn()=>tr3(fn()=>p16(5))); t(fn()=>tr3(fn()=>p16("5")));
t(fn()=>tr3(fn()=>p17())); t(fn()=>tr3(fn()=>p18())); t(fn()=>tr3(fn()=>p17(PHP_INT_MIN)));
t(fn()=>tr3(function(){$v=5;try{$r=p19($v);}catch(TypeError $e){return "TE|".d($v);}return $r."|".d($v);}));
t(fn()=>tr3(function(){$v=5;$w="s";try{$r=p20($w,$v);}catch(TypeError $e){return "TE|".d($v,$w);}return $r."|".d($v,$w);}));
t(fn()=>tr3(function(){$a=[5];try{$r=p19($a[0]);}catch(TypeError $e){return "TE|".d($a);}return $r."|".d($a);}));
t(fn()=>tr3(fn()=>p21(5))); t(fn()=>tr3(fn()=>p22(5))); t(fn()=>tr3(fn()=>p23(5))); t(fn()=>tr3(fn()=>p24(5)));
t(fn()=>tr3(function(){$v=5;$r=p22($v);return $r."|".d($v);}));
t(fn()=>tr3(function(){$v=5;$r=&$v;$x=p22($v);return $x."|".d($v,$r);}));
t(fn()=>tr3(fn()=>p4(-0))); t(fn()=>tr3(fn()=>p12(9007199254740993))); t(fn()=>tr3(fn()=>p22(9007199254740993)));
