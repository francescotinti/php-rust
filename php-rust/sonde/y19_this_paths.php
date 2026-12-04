<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();var_dump(...$v);return preg_replace('/\s+/',' ',trim(ob_get_clean()));}

class T1{ public float|string $fs="5"; public string $s="s"; function bind(){ $this->s=&$this->fs; return $this; } function w($v){ $this->fs=$v; } function inc(){ $this->fs++; } static function make(){ $o=new static; $o->s=&$o->fs; return $o; } }
class T2 extends T1{ function __construct(){ $this->s=&$this->fs; } }
class T3{ function __construct(public readonly T1 $t){} function go(){ $this->t->fs=5; } }
t(function(){ $o=new T1; try{$o->bind(); $o->w(5);}catch(\Throwable $e){return get_class($e)." ".d($o->s);} return d($o->s); });
t(function(){ $o=new T1; try{$o->bind(); $o->inc();}catch(\Throwable $e){return get_class($e)." ".d($o->s);} return d($o->s); });
t(function(){ $f=fn()=>(new T1)->bind(); try{$f()->w(5);}catch(\Throwable $e){return get_class($e)." ".d(1);} return d(1); });
t(function(){ $a=[new T1]; $a[0]->bind(); try{$a[0]->w(5);}catch(\Throwable $e){return get_class($e)." ".d($a[0]->s);} return d($a[0]->s); });
t(function(){ $a=[new T1]; $a[0]->bind(); try{$a[0]->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($a[0]->s);} return d($a[0]->s); });
t(function(){ $a=[new T1]; $a[0]->bind(); try{$a[0]->inc();}catch(\Throwable $e){return get_class($e)." ".d($a[0]->s);} return d($a[0]->s); });
t(function(){ $a=[new T1]; $a[0]->bind(); $q=$a[0]; try{$q->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($q->s);} return d($q->s); });
t(function(){ $a=[new T1]; $a[0]->s=&$a[0]->fs; $q=$a[0]; try{$q->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($q->s);} return d($q->s); });
t(function(){ $a=[new T1]; $a[0]->s=&$a[0]->fs; foreach($a as $q){ try{$q->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($q->s);} return d($q->s); } });
t(function(){ $a=[new T1]; foreach($a as $q){ $q->s=&$q->fs; } unset($q); try{$a[0]->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($a[0]->s);} return d($a[0]->s); });
t(function(){ $a=[new T1]; foreach($a as $q){ $q->s=&$q->fs; } try{$q->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($q->s);} return d($q->s); });
t(function(){ $a=[new T1]; array_map(function($q){ $q->s=&$q->fs; },$a); try{$a[0]->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($a[0]->s);} return d($a[0]->s); });
t(function(){ $o=T1::make(); try{$o->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($o->s);} return d($o->s); });
t(function(){ $o=new T2; try{$o->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($o->s);} return d($o->s); });
t(function(){ $o=new T2; $q=new T2; try{$q->fs++;}catch(\Throwable $e){return get_class($e)." ".d($q->s);} return d($q->s); });
t(function(){ $o=new T3(new T1); $o->t->s=&$o->t->fs; try{$o->t->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($o->t->s);} return d($o->t->s); });
t(function(){ $o=new T3(new T1); $o->t->s=&$o->t->fs; try{$o->go();}catch(\Throwable $e){return get_class($e)." ".d($o->t->s);} return d($o->t->s); });
t(function(){ $o=new T1; $o->fs=5; $o->w(6); $o->inc(); return d($o->fs); });
