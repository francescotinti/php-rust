<?php
declare(strict_types=1);

function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function s(callable $f, callable $g){ try{$r=$f();$m='ok '.(is_object($r)?get_class($r):var_export($r,true));}catch(\Throwable $e){$m=get_class($e).': '.$e->getMessage();} try{$st=var_export($g(),true);}catch(\Throwable $e){$st='ST-'.get_class($e).$e->getMessage();} return str_replace(["\n","  "],'',$m.' | '.$st);}
class A{ public int $i=1; public ?int $ni=1; public int|string $is=1; public float $f=1.5; public float|string $fs="s"; public A|float|null $af=null; public int|float $if=1; public mixed $m=1; public $u=1; public string $s="5"; public bool $b=true; public array $arr=[1,2];
 public static int $si=1; public static float|string $sfs="s"; public static int|float $sif=1; public static $su=1; public static ?int $sni=1;
 public function mfs(float|string &$x){return $x;} public static function sfs(float|string &$x){return $x;} }
function fs(float|string &$x){return $x;}
function af(A|float|null &$x){return $x;}
function fl(float &$x){return $x;}
function fb(float|bool &$x){return $x;}
function nf(?float &$x){return $x;}


class P{ function __construct(public float|string $a=1, public readonly float|string $b=2, public P|float|null $c=null){} static function mk(int $v): static|float { return $v; } }
enum E{ case X; }
function v(float|string $x){return $x;} function r($v): float|string {return $v;} function vv(float|string ...$x){return $x;}
function fn_(float|null $x){return $x;} function fa(float|array $x){return $x;} function fi(float|iterable $x){return $x;} function fst(float|Stringable $x){return $x;}
function fe(E|float $x){return $x;} function fc(Closure|float $x){return $x;} function dnf((Countable&Traversable)|float $x){return $x;} function fcb(float|callable $x){return $x;}
function dv(float|string $x=PHP_INT_MAX){return $x;} function &rr(A $o): float|string { return $o->i; } function &rr2(A $o): float|string { return $o->if; }
function gen(): Generator { $x = yield 1; return $x; }

t(fn()=>v(PHP_INT_MAX));
t(fn()=>v(2**53+1));
t(fn()=>v(PHP_INT_MIN));
t(fn()=>v(-0));
t(fn()=>v(0));
t(fn()=>r(PHP_INT_MAX));
t(fn()=>r(2**53+1));
t(fn()=>vv(1,PHP_INT_MAX,"a"));
t(fn()=>vv(...[1,2]));
t(fn()=>vv(...['a'=>1]));
t(fn()=>fn_(3));
t(fn()=>fa(3));
t(fn()=>fi(3));
t(fn()=>fst(3));
t(fn()=>fe(3));
t(fn()=>fc(3));
t(fn()=>dnf(3));
t(fn()=>fcb(3));
t(fn()=>fcb('strlen'));
t(fn()=>dv());
t(function(){ $p=new P(PHP_INT_MAX, 2**53+1, 4); return [$p->a,$p->b,$p->c]; });
t(function(){ $p=new P(); return [$p->a,$p->b]; });
t(fn()=>P::mk(3));
t(function(){ $o=new A; $o->fs=PHP_INT_MAX; $o->af=2**53+1; A::$sfs=PHP_INT_MIN; return [$o->fs,$o->af,A::$sfs]; });
t(function(){ $x=PHP_INT_MAX; fs($x); return $x; });
t(function(){ $o=new A; return s(fn()=>rr($o), fn()=>$o->i); });
t(function(){ $o=new A; return s(fn()=>rr2($o), fn()=>$o->if); });
t(fn()=>call_user_func('v',1));
t(fn()=>array_map('v',[1,PHP_INT_MAX]));
t(fn()=>(fn(float|string $x): float|string=>$x)(1));
t(fn()=>(function(): float|string { return 1; })());
t(fn()=>(function(): A|float { return PHP_INT_MAX; })());
