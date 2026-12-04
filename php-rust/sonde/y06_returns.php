<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();var_dump(...$v);return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
class A{ public int $i=1; public float|string $fs="5"; public string $s="s"; public mixed $m=1; public int|float $if=1; public ?A $a=null; public A|float|null $af=null; public float|bool $fb=false; public $u=1;
 static float|string $sfs="5"; static string $ss="s"; static int $si=1; static A|float|null $saf=null; static mixed $sm=1; }
function fs(float|string $x){return $x;} function af(A|float|null $x){return $x;} function rfs(float|string &$x){} function fb(float|bool $x){return $x;}
class B extends A{ function g():float|string{return $this->i;} function gs():float|string{return static::$si;} function ga():A|float|null{return $this->i;} function gn():?float{return $this->i;}
 static function st():float|bool{return self::$si;} function viaRef():float|string{$r=&$this->i; return $r;} function &byRef():float|string{return $this->i;} function &byRefFs():float|string{return $this->fs;}
 function __get($n):float|string{return $this->i;} function __invoke():float|string{return $this->i;} function gen():\Generator{ yield fs($this->i);} function gen2():iterable{ yield $this->i;} function gen3():\Generator{ yield 1; return fs($this->i);} 
 function glob():float|string{ global $GG; $GG=5; return $GG; } function fin():float|string{ try{ return $this->i; } finally { $this->i=2; } } function mt():float|string{ return match(true){ default=>$this->i }; } }
class C2 extends B{ function g():float|string{ return parent::g(); } }
$GG=1;
t(function(){ $o=new B; return d($o->g(),$o->i); });
t(function(){ $o=new B; return d($o->gs(),B::$si); });
t(function(){ $o=new B; return d($o->ga(),$o->i); });
t(function(){ $o=new B; return d($o->gn(),$o->i); });
t(function(){ $o=new B; return d($o?->g(),$o->i); });
t(function(){ $o=new B; $f=$o->g(...); return d($f(),$o->i); });
t(function(){ $o=new B; return d(B::st(),B::$si); });
t(function(){ $o=new C2; return d($o->g(),$o->i); });
t(function(){ $o=new B; return d($o->viaRef(),$o->i); });
t(function(){ $o=new B; try{$r=&$o->byRef();}catch(\Throwable $e){return get_class($e)." ".d($o->i);} return d($r,$o->i); });
t(function(){ $o=new B; try{$r=&$o->byRefFs(); $r=5;}catch(\Throwable $e){return get_class($e)." ".d($o->fs);} return d($r,$o->fs); });
t(function(){ $o=new B; $x=$o->byRefFs(); $o->fs=5; return d($x,$o->fs); });
t(function(){ $o=new B; try{$x=$o->byRef();}catch(\Throwable $e){return get_class($e)." ".d($o->i);} return d($x,$o->i); });
t(function(){ $o=new B; return d($o->x,$o->i); });
t(function(){ $o=new B; return d($o(),$o->i); });
t(function(){ $o=new B; return d($o->gen()->current(), iterator_to_array($o->gen2()), $o->i); });
t(function(){ $o=new B; $g=$o->gen3(); foreach($g as $_){} return d($g->getReturn(),$o->i); });
t(function(){ $o=new B; return d($o->glob(), $GLOBALS["GG"]); });
t(function(){ $o=new B; return d($o->fin(), $o->i); });
t(function(){ $o=new B; return d($o->mt(), $o->i); });
t(function(){ $o=new B; return d(array_map([$o,"g"],[1]), $o->i); });
t(function(){ $o=new B; return d((new ReflectionMethod($o,"g"))->invoke($o), $o->i); });
