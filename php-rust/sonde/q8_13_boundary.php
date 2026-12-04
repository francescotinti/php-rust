<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x){var_dump($x);}return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
function st($o){return d(get_mangled_object_vars($o));}

require __DIR__.'/q8_inc/weak.inc';
class SB{public float|string $fs="a"; public string $s="s";}
function sf(float|string $x){return d($x);} function sr($v):float|string{return $v;}
t(fn()=>weak_set(new SB,5)); t(fn()=>weak_set(new SB,"5")); t(fn()=>weak_set(new SB,true));
t(fn()=>weak_call_strict_fn(5)); t(fn()=>weak_call_strict_fn(true)); t(fn()=>weak_fn(5)); t(function(){try{return weak_fn(true);}catch(TypeError $e){return "TE";}});
t(fn()=>d(weak_ret(5))); t(fn()=>d(weak_ret(true))); t(fn()=>d(sr(5))); t(function(){try{return d(sr(true));}catch(TypeError $e){return "TE";}});
t(fn()=>weak_cb(fn(float|string $x)=>d($x),5)); t(fn()=>weak_cb('sf',true));
t(function(){$o=new WeakCls;$o->fs=5;return d($o->fs);}); t(function(){$o=new WeakCls;try{$o->fs=true;}catch(TypeError $e){return "TE";}return d($o->fs);});
t(fn()=>(new WeakCls)->selfset(5)); t(fn()=>(new WeakCls)->selfset(true));
t(fn()=>weak_set_shared(new SB,5)); t(function(){$o=new SB;$o->fs=&$o->s;try{$o->fs=5;}catch(TypeError $e){return "TE|".d($o->fs,$o->s);}return d($o->fs,$o->s);});
t(fn()=>eval('$o=new SB;$o->fs=5;return d($o->fs);')); t(fn()=>eval('declare(strict_types=1);$o=new SB;$o->fs=5;return d($o->fs);'));
t(fn()=>eval('return sf(true);')); t(function(){try{return eval('declare(strict_types=1);return sf(true);');}catch(TypeError $e){return "TE";}});
t(fn()=>eval('declare(strict_types=1);return sf(5);'));
t(fn()=>d(array_map(fn(float|string $x)=>$x,[5,true])));
t(function(){$o=new SB;array_walk($o,function(&$v,$k){$v=5;});return d($o->fs,$o->s);});
t(function(){$o=new SB;try{foreach($o as $k=>&$v){$v=5;}}catch(TypeError $e){return "TE|".d($o->fs,$o->s);}return d($o->fs,$o->s);});
t(function(){$o=new SB;try{settype($o->fs,"integer");}catch(TypeError $e){return "TE|".d($o->fs);}return d($o->fs);});
t(function(){$o=new SB;try{sscanf("5","%d",$o->fs);}catch(TypeError $e){return "TE|".d($o->fs);}return d($o->fs);});
t(function(){$o=new SB;try{preg_match('/a/','a',$o->fs);}catch(TypeError $e){return "TE|".d($o->fs);}return d($o->fs);});
t(function(){$o=new SB;try{$n=0;str_replace('a','b','aa',$o->fs);}catch(TypeError $e){return "TE|".d($o->fs);}return d($o->fs);});
