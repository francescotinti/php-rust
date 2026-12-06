<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}

class W{ public float|string $a=1.5; public ?float $n=null; public float|bool $fb=false; static float|string $s=1.5; function __construct(public float|string|null $p=null){} }
function fw(float|string $a){return d($a);} function fr(float|string &$a){return d($a);}
t(function(){$o=new W;$o->a=5;return d($o->a);});
t(function(){$o=new W;$o->n=5;return d($o->n);});
t(function(){$o=new W;$o->fb=5;return d($o->fb);});
t(function(){$o=new W(5);return d($o->p);});
t(function(){$o=new W(p: 5);return d($o->p);});
t(function(){$o=new W(...['p'=>5]);return d($o->p);});
t(function(){W::$s=5;return d(W::$s);});
t(function(){$o=new W;$o->a+=5;return d($o->a);});
t(function(){$o=new W;$o->a++;return d($o->a);});
t(function(){$o=new W;$n='a';$o->$n=7;return d($o->a);});
t(function(){$o=new W;$r=&$o->a;$r=7;return d($o->a);});
t(function(){$o=new W;[$o->a,$o->n]=[1,2];return d((array)$o);});
t(function(){$o=new W;foreach([3] as $o->a){}return d($o->a);});
t(fn()=>fw(5));
t(fn()=>fw(a: 5));
t(fn()=>fw(...['a'=>5]));
t(fn()=>call_user_func_array('fw',['a'=>5]));
t(fn()=>call_user_func('fw',5));
t(fn()=>array_map('fw',[5]));
t(function(){$v=5;return fr($v).d($v);});
t(function(){$o=new W;$o->a=PHP_INT_MAX;return d($o->a);});
t(function(){$o=new W;$o->a=true;return d($o->a);});
t(function(){$o=new W;$o->n="5";return d($o->n);});
t(function(){$o=new W;$o->a=null;return d($o->a);});
t(function(){$o=new W;$c=clone $o;$c->a=9;return d($o->a,$c->a);});
t(function(){$o=new W;return d((array)unserialize(serialize($o)));});
t(function(){$o=new W;unset($o->a);$o->a=4;return d($o->a);});

