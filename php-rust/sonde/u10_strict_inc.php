<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function w(float|string $x){return $x;} function w2(float|bool $x){return $x;} class W{public float|string $p=0.0; function m(float|\S|null $x){return $x;}}
require __DIR__.'/inc/strict_lib.inc';
t(fn()=>w(5)); t(fn()=>sf(5)); t(fn()=>sf(true)); t(fn()=>call_weak_from_strict(5)); t(fn()=>call_weak_from_strict_bad()); t(fn()=>sf2("5")); t(fn()=>S::m(5));
t(fn()=>strict_sets_weak_prop(new W)); t(fn()=>strict_sets_weak_prop_bad(new W)); t(fn()=>sret()); t(fn()=>sret_bad()); t(fn()=>array_map('sf',[1,"2"]));
t(fn()=>strict_map()); t(fn()=>w2("1")); t(fn()=>strict_w2()); t(fn()=>strict_w2_bad()); t(fn()=>(new W)->m(5)); t(fn()=>strict_m(new W));
