<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
class A{ public int $i=1; public int|float $if=1.5; public mixed $m=1.5; public float|string $fs="s"; public A|float|null $af=null; public string $s="s"; public ?float $nf=null; public float $f=1.5; public static float|string $sfs="s"; public static int $si=1; public array $arr=[1,2]; public float|bool $fb=false; public float|array $fa=[]; }
function d(...$v){ob_start();var_dump(...$v);return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
t(function(){ $f=function(float|string &$x){}; $v=5; $f($v); return d($v); });
t(function(){ $f=function(float|string &$x){}; $o=new A; $f($o->fs); return d($o->fs); });
t(function(){ $f=function(float|string &$x){ $x=5; }; $o=new A; $f($o->fs); return d($o->fs); });
t(function(){ $f=function(float|string &$x){ $x=5; }; $v="a"; $f($v); return d($v); });
t(function(){ $f=function(float|string &...$xs){}; $v=5; $o=new A; $f($v,$o->i); return d($v,$o->i); });
t(function(){ $f=function(float|string &...$xs){ $xs[0]=5; }; $o=new A; $f($o->fs); return d($o->fs); });
t(function(){ $c=new class{ function m(float|string &$x){} }; $o=new A; $c->m($o->i); return d($o->i); });
t(function(){ $c=new class{ static function m(A|float &$x){} }; $o=new A; $c::m($o->if); return d($o->if); });
t(function(){ $o=new A; $o->if=1; $c=new class($o->if){ function __construct(public float|string &$p){} }; return d($o->if); });
t(function(){ $o=new A; $c=new class($o->i){ function __construct(float|string &$p){} }; return d($o->i); });
t(function(){ $f=function(float|string &$x){}; $o=new A; $f(...[&$o->i]); return d($o->i); });
t(function(){ $f=function(float|string &$x){}; $o=new A; $a=[&$o->i]; $f(...$a); return d($o->i); });
t(function(){ $f=function(float|string &$x){}; $o=new A; $a=[&$o->i]; call_user_func_array($f,$a); return d($o->i); });
t(function(){ $f=function(float|string &$x){}; $o=new A; $f(x:$o->i); return d($o->i); });
t(function(){ $f=function(float|string &$x){}; $a=[5]; $f($a[0]); return d($a); });
t(function(){ $f=function(float|string &$x){}; $f($u); return d($u); });
t(function(){ $f=function(float|string &$x){}; $o=new A; $o->arr=[5]; $f($o->arr[0]); return d($o->arr); });
t(function(){ $f=function(float|string &$x){}; A::$si=1; $f(A::$si); return d(A::$si); });
t(function(){ $f=function(float|string &$x=1){ return d($x); }; return $f(); });
t(function(){ $f=function(?float &$x){}; $o=new A; $f($o->i); return d($o->i); });
t(function(){ $f=function(float &$x){}; $o=new A; $o->if=1; $f($o->if); return d($o->if); });
t(function(){ $f=function(float|string &$x){}; $o=new A; $o->m=5; $f($o->m); return d($o->m); });
t(function(){ $f=function(float|string &$x){}; $g=function(&$y) use($f){ $f($y); }; $o=new A; $g($o->i); return d($o->i); });
t(function(){ $f=function(float|string &$x){}; $g=function(int &$y) use($f){ $f($y); }; $v=5; $g($v); return d($v); });
t(function(){ $f=(function(float|string &$x){})(...); $o=new A; $f($o->i); return d($o->i); });
