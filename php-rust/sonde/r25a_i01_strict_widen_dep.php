<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}

class P{public float|string $fs=1.5; public ?float $nf=null; public self|float $sf=0.0; public int|float $if=0; static float|string $st='';
 function __construct(public float|string $pp=3,public A|float|null $u=null){} #[\Deprecated("no")] function dm(float|string $a=5){return $a;} #[\Deprecated] static function ds(...$r){return $r;}}
class A{}
#[\Deprecated("old",since:"1")] function df($a,$b=2){return [$a,$b];}
#[\Deprecated] function dg($a){yield $a;}
set_error_handler(function($n,$s,$f,$l){echo "[$n:$s@".($l-__LINE__)."]";return true;});

t(fn()=>(function(){$p=new P;$p->fs=5;return d($p->fs);})());
t(fn()=>(function(){$p=new P;$p->nf=5;return d($p->nf);})());
t(fn()=>(function(){$p=new P;$p->sf=5;return d($p->sf);})());
t(fn()=>(function(){$p=new P;$p->if=5;return d($p->if);})());
t(fn()=>(function(){$p=new P;$p->fs+=5;return d($p->fs);})());
t(fn()=>(function(){$p=new P;$p->fs++;return d($p->fs);})());
t(fn()=>(function(){$p=new P;$r=&$p->fs;$r=5;return d($p->fs);})());
t(fn()=>(function(){$p=new P;$n='fs';$p->$n=PHP_INT_MAX;return d($p->fs);})());
t(fn()=>d((new P)->pp));
t(fn()=>d((new P(7))->pp));
t(fn()=>d((new P(u:7))->u));
t(fn()=>d((new P(...['u'=>7]))->u));
t(fn()=>d((new P(...[1,2]))->u));
t(fn()=>(function(){P::$st=4;return d(P::$st);})());
t(fn()=>d((new P)->dm()));
t(fn()=>d((new P)->dm(7)));
t(fn()=>d((new P)->dm(a:7)));
t(fn()=>d((new P)->dm(...['a'=>7])));
t(fn()=>d(call_user_func_array([new P,'dm'],['a'=>7])));
t(fn()=>d(call_user_func([new P,'dm'],7)));
t(fn()=>d(P::ds(...['a'=>1],...[2])));
t(fn()=>d(P::ds(1,x:2)));
t(fn()=>d(call_user_func_array('P::ds',['a'=>1,2])));
t(fn()=>d(array_map('P::ds',[1],[2])));
t(fn()=>df(1));
t(fn()=>df(b:1));
t(fn()=>df(...['b'=>1]));
t(fn()=>df(...['a'=>1],...[5]));
t(fn()=>df(...['a'=>1],...[5,6]));
t(fn()=>df(...['a'=>1],...[5],...['zz'=>1]));
t(fn()=>call_user_func_array('df',['b'=>1]));
t(fn()=>call_user_func_array('df',['a'=>1,5]));
t(fn()=>array_map('df',[1,2]));
t(fn()=>(function(){$f=df(...);return $f(...['a'=>1],...[2]);})());
t(fn()=>iterator_to_array(dg(1)));
t(fn()=>iterator_to_array(dg(...['a'=>1])));
t(fn()=>iterator_to_array(dg(...['a'=>1],...[2])));
t(fn()=>(function(){try{return dg();}catch(Error $e){return get_class($e).$e->getMessage();}})());
t(fn()=>iterator_to_array(call_user_func_array('dg',['a'=>3])));
t(fn()=>unserialize(serialize(new P(4,5)))->pp);
