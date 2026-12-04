<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();var_dump(...$v);return preg_replace('/\s+/',' ',trim(ob_get_clean()));}

class L{ public float|string $fs="5"; public string $s="s"; }
#[AllowDynamicProperties] class LD extends L{}
t(function(){ $r=new ReflectionClass(L::class); $o=$r->newLazyGhost(function($o){ $o->fs=5; }); return d($o->fs); });
t(function(){ $r=new ReflectionClass(L::class); $o=$r->newLazyProxy(function($o){ $x=new L; $x->fs=5; return $x; }); return d($o->fs); });
t(function(){ $r=new ReflectionClass(L::class); $o=$r->newLazyGhost(function($o){ }); $o->fs=5; return d($o->fs); });
t(function(){ $r=new ReflectionClass(L::class); $o=$r->newLazyGhost(function($o){ }); $r->getProperty("fs")->setRawValueWithoutLazyInitialization($o,5); return d($o->fs); });
t(function(){ $o=new LD; $o->dyn=5; $o->{"fs"}=5; return d($o->fs,$o->dyn); });
t(function(){ $o=new L; $n="fs"; $o->$n=5; $o->{$n}++; return d($o->fs); });
t(function(){ $o=new L; $q=new L; $q->s=&$o->s; $n="fs"; try{$o->$n=5;}catch(\Throwable $e){return get_class($e)." ".d($o->fs);} return d($o->fs); });
t(function(){ $o=new L; settype($o->fs,"integer"); return d($o->fs); });
t(function(){ $o=new L; $o->fs=5; try{ $s=&$o->fs; settype($s,"integer"); }catch(\Throwable $e){return get_class($e)." ".d($o->fs);} return d($o->fs); });
t(function(){ $o=new L; try{ sscanf("12","%d",$o->fs); }catch(\Throwable $e){return get_class($e)." ".d($o->fs);} return d($o->fs); });
t(function(){ $o=new L; try{ preg_match("/a/","a",$o->fs); }catch(\Throwable $e){return get_class($e)." ".d($o->fs);} return d($o->fs); });
t(function(){ $o=new L; try{ $x=[3]; $o->fs=array_pop($x); }catch(\Throwable $e){return get_class($e)." ".d($o->fs);} return d($o->fs); });
t(function(){ $o=new L; $o->fs=5; $c=clone $o; $c->fs=6; return d($o->fs,$c->fs, $o==$c); });
t(function(){ $o=new L; $a=["fs"=>5]; foreach($a as $k=>$v){ $o->$k=$v; } return d($o->fs); });
t(function(){ $o=new L; foreach([5] as $o->fs){} return d($o->fs); });
t(function(){ $o=new L; $q=new L; $q->s=&$o->s; try{ foreach([5] as $o->fs){} }catch(\Throwable $e){return get_class($e)." ".d($o->fs);} return d($o->fs); });
t(function(){ $o=new L; $o->fs=5; $o->fs=$o->fs+1; return d($o->fs); });
t(function(){ $o=new L; static $sv=5; $o->fs=$sv; return d($o->fs,$sv); });
