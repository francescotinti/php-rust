<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x)var_dump($x);return preg_replace(['/\s+/','/\)#\d+ /'],[' ',') '],trim(ob_get_clean()));}
function fail(callable $g){try{$g();return "noerr";}catch(\Throwable $e){return get_class($e).":".$e->getMessage();}}
class A { public float|string $fs="5"; public self|float|null $af=null; public string $s="s"; public int $i=1; public ?A $o=null; public array $arr=[]; public $any=null; }
function mk(){ $a=new A; $a->o=new A; $a->o->o=new A; return $a; }
class H implements ArrayAccess { public $d=[]; function offsetExists($k):bool{return isset($this->d[$k]);} function offsetGet($k):mixed{return $this->d[$k];} function offsetSet($k,$v):void{ if($k===null)$this->d[]=$v; else $this->d[$k]=$v;} function offsetUnset($k):void{unset($this->d[$k]);} }

interface I1{} interface I2{} class B12 implements I1,I2{}
function p1((I1&I2)|float $x){ return $x; } function p2(callable|float $x){ return $x; } function p3(iterable|float $x){ return $x; } function p4(true|float $x){ return $x; } function p5(float|false|null $x=null){ return $x; }
function p6(array|float ...$x){ return $x; } function p7(object|float $x){ return $x; } function p8(Closure|float|string $x){ return $x; } function p9(int|float|string $x){ return $x; } function p10(string|bool $x){ return $x; }
function r1($x):A|float{ return $x; } function r2($x):float|string|null{ return $x; }
class KC { public (I1&I2)|float|null $d=null; public array|float $ar=1.5; public iterable|float $it=1.5; public true|float $tf=true; public object|float $ob=1.5; }
t(function(){ return d(p1(5),p2(5),p3(5),p4(5),p5(5)); });
t(function(){ return d(p6(5,6),p7(5),p8(5),p9(5)); });
t(function(){ return d(fail(function(){ p10(5); }),fail(function(){ p4(false); }),fail(function(){ p5(true); }),fail(function(){ p1("5"); })); });
t(function(){ return d(r1(5),r2(5)); });
t(function(){ return d(p1(x:5),p5(x:0),p6(...[1,2]),p2("strlen")); });
t(function(){ $k=new KC; $k->d=5; $k->ar=5; $k->it=5; $k->tf=5; $k->ob=5; return d($k); });
t(function(){ $k=new KC; $w=new stdClass; $w->k=$k; $w->k->d=5; $w->k->ar=6; $w->k->it=7; $w->k->tf=8; $w->k->ob=9; return d($k); });
t(function(){ $k=new KC; $e=[fail(function() use($k){ $k->tf=false; }),fail(function() use($k){ $k->d="5"; }),fail(function() use($k){ $k->ar="5"; }),fail(function() use($k){ $k->ob=null; })]; return d($e,$k); });
t(function(){ $f=fn(float|string $x):float|string=>$x; $g=function(self|float $x){ return $x; }; $g=Closure::bind($g,null,A::class); return d($f(5),$g(5),array_map($f,[5])); });
t(function(){ $o=new class { function __invoke(A|float $x){ return $x; } static function s(float|bool $x){ return $x; } function __call($n,$a){ return $a; } }; return d($o(5),$o::s(5),$o->zz(5),call_user_func($o,5),call_user_func([$o,'s'],5)); });
t(function(){ $c=new class(5) { function __construct(public A|float|null $p=7, public float|string $q=8){} }; $c2=new (get_class($c)); return d($c,$c2); });
t(function(){ $f=function(float|string &$x){ return $x; }; $v=5; $e=fail(function() use($f,&$v){ $f($v); }); return d($e,$v); });
