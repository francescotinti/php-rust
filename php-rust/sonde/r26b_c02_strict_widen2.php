<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}

function tr($f){try{return d($f());}catch(Throwable $e){return get_class($e).':'.$e->getMessage();}}
class W{ public float|string $fs=1.0; public ?float $nf=null; public float|null|array $fa=null; public self|float $sf=0.0; public static float|string $sfs='';
 public float|bool $fb=false; public int|float $if=0; public float $f=0.0; public readonly float|string $ro;
 function __construct(public float|string $p=2, float|string $q=3){ $this->ro=$q; }
 function set(float|string ...$v){return $v;} function r(float|string &$v){return $v;} function ret():float|string{return 5;} function ret2(int $x):float|null{return $x;} }
function gf(float|string $a=7){return $a;} function gy(float|string $a){yield $a;}
t(fn()=>tr(fn()=>(new W)->p));
t(fn()=>tr(fn()=>(new W(4))->p));
t(fn()=>tr(fn()=>(new W(4,5))->ro));
t(fn()=>tr(fn()=>(new W(p:4))->p));
t(fn()=>tr(fn()=>(new W(...['q'=>4]))->ro));
t(fn()=>tr(function(){$w=new W;$w->fs=5;return $w->fs;}));
t(fn()=>tr(function(){$w=new W;$w->nf=5;return $w->nf;}));
t(fn()=>tr(function(){$w=new W;$w->fa=5;return $w->fa;}));
t(fn()=>tr(function(){$w=new W;$w->sf=5;return $w->sf;}));
t(fn()=>tr(function(){$w=new W;$w->fb=5;return $w->fb;}));
t(fn()=>tr(function(){$w=new W;$w->if=5;return $w->if;}));
t(fn()=>tr(function(){$w=new W;$w->f=5;return $w->f;}));
t(fn()=>tr(function(){$w=new W;$w->fs+=5;return $w->fs;}));
t(fn()=>tr(function(){$w=new W;$w->f++;return $w->f;}));
t(fn()=>tr(function(){$w=new W;$w->fs=5;$w->fs++;return $w->fs;}));
t(fn()=>tr(function(){$w=new W;$n='fs';$w->$n=PHP_INT_MAX;return $w->fs;}));
t(fn()=>tr(function(){$w=new W;$w->fs=9007199254740993;return $w->fs;}));
t(fn()=>tr(function(){W::$sfs=5;return W::$sfs;}));
t(fn()=>tr(function(){$w=new W;$r=&$w->fs;$r=5;return $w->fs;}));
t(fn()=>tr(function(){$w=new W;[$w->fs,$w->nf]=[1,2];return [$w->fs,$w->nf];}));
t(fn()=>tr(function(){$w=new W;foreach([3] as $w->fs){}return $w->fs;}));
t(fn()=>tr(function(){$w=new W;$w->fs=true;return $w->fs;}));
t(fn()=>tr(function(){$w=new W;$w->nf='5';return $w->nf;}));
t(fn()=>tr(function(){$w=new W;$w->ro=5;return $w->ro;}));
t(fn()=>tr(fn()=>(new W)->set(1,2,'x',3.5)));
t(fn()=>tr(fn()=>(new W)->set(...['a'=>1,'b'=>2])));
t(fn()=>tr(function(){$v=5;(new W)->r($v);return $v;}));
t(fn()=>tr(fn()=>(new W)->ret()));
t(fn()=>tr(fn()=>(new W)->ret2(5)));
t(fn()=>tr(fn()=>gf()));
t(fn()=>tr(fn()=>gf(8)));
t(fn()=>tr(fn()=>gf(a:8)));
t(fn()=>tr(fn()=>call_user_func_array('gf',['a'=>8])));
t(fn()=>tr(fn()=>call_user_func('gf',8)));
t(fn()=>tr(fn()=>array_map('gf',[8,'x'])));
t(fn()=>tr(fn()=>iterator_to_array(gy(8))));
t(fn()=>tr(function(){$w=new W;$c=clone $w;$c->fs=6;return [$w->fs,$c->fs];}));
t(fn()=>tr(fn()=>unserialize(serialize(new W(4)))->p));
t(fn()=>tr(function(){$w=new W(4);return var_export($w->p,true).json_encode($w->p);}));
t(fn()=>tr(function(){$f=fn(float|string $a):float|string=>$a;return $f(3);}));
t(fn()=>tr(function(){$f=function(?float $a=null,float|string ...$r){return [$a,$r];};return $f(3,4);}));
