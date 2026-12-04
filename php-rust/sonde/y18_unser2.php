<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();var_dump(...$v);return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
class A{ public int $i=1; public float|string $fs="5"; public string $s="s"; public mixed $m=1; public int|float $if=1; public ?A $a=null; public A|float|null $af=null; public float|bool $fb=false; public $u=1;
 static float|string $sfs="5"; static string $ss="s"; static int $si=1; static A|float|null $saf=null; static mixed $sm=1; }
function fs(float|string $x){return $x;} function af(A|float|null $x){return $x;} function rfs(float|string &$x){} function fb(float|bool $x){return $x;}
class Wk{ public float|string $fs="5"; public string $s="s"; function __wakeup(){} }
class Sl{ public float|string $fs="5"; public string $s="s"; function __sleep(){ return ["fs","s"]; } }
class Cl{ public float|string $fs="5"; public string $s="s"; function __clone(){ $this->s=&$this->fs; } }
t(function(){ $o=new A; $o->s=&$o->fs; $q=unserialize(serialize($o)); try{$q->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($q->s,$q->fs);} return d($q->s,$q->fs); });
t(function(){ $o=new A; $o->s=&$o->fs; $q=unserialize(serialize($o)); try{$q->fs.="x"; $q->fs+=0;}catch(\Throwable $e){return get_class($e)." ".d($q->s,$q->fs);} return d($q->s,$q->fs); });
t(function(){ $o=new A; $o->s=&$o->fs; $q=unserialize(serialize([$o]))[0]; try{$q->fs--;}catch(\Throwable $e){return get_class($e)." ".d($q->s,$q->fs);} return d($q->s,$q->fs); });
t(function(){ $o=new A; $o->m=&$o->fs; $q=unserialize(serialize($o)); try{$q->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($q->m,$q->fs);} return d($q->m,$q->fs); });
t(function(){ $o=new A; $o->i=&$o->if; $q=unserialize(serialize($o)); try{$q->if=2.5;}catch(\Throwable $e){return get_class($e)." ".d($q->i,$q->if);} return d($q->i,$q->if); });
t(function(){ $o=new A; $o->s=&$o->fs; $q=unserialize(serialize($o)); try{rfs($q->fs);}catch(\Throwable $e){return get_class($e)." ".d($q->s,$q->fs);} return d($q->s,$q->fs); });
t(function(){ $o=new A; $o->s=&$o->fs; $q=unserialize(serialize($o)); try{$r=&$q->fs; $r=5;}catch(\Throwable $e){return get_class($e)." ".d($q->s,$q->fs);} return d($q->s,$q->fs); });
t(function(){ $o=new A; $o->s=&$o->fs; $q=unserialize(serialize($o)); try{$q->s="k"; $q->fs="j";}catch(\Throwable $e){return get_class($e)." ".d($q->s,$q->fs);} return d($q->s,$q->fs); });
t(function(){ $o=new A; $o->s=&$o->fs; $q=unserialize(serialize($o)); return d(fs($q->i), $q->i); });
t(function(){ $o=new A; $x="k"; $o->s=&$x; $q=unserialize(serialize($o)); try{$q->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($q->s,$q->fs);} return d($q->s,$q->fs); });
t(function(){ $o=new A; $q=unserialize(serialize($o)); try{$q->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($q->s,$q->fs);} return d($q->s,$q->fs); });
t(function(){ $o=new A; $o->s=&$o->fs; $q=unserialize(serialize($o)); unset($q); $z=new A; try{$z->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($z->fs);} return d($z->fs); });
t(function(){ $w=new Wk; $w->s=&$w->fs; $q=unserialize(serialize($w)); try{$q->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($q->s,$q->fs);} return d($q->s,$q->fs); });
t(function(){ $w=new Sl; $w->s=&$w->fs; $q=unserialize(serialize($w)); try{$q->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($q->s,$q->fs);} return d($q->s,$q->fs); });
t(function(){ $o=new A; $o->s=&$o->fs; $q=clone $o; $z=unserialize(serialize($q)); try{$z->fs*=2;}catch(\Throwable $e){return get_class($e)." ".d($z->s,$z->fs);} return d($z->s,$z->fs); });
t(function(){ $o=new A; $o->s=&$o->fs; $q=unserialize(serialize($o)); $c=clone $q; unset($q,$o); try{$c->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($c->s,$c->fs);} return d($c->s,$c->fs); });
t(function(){ $o=new Cl; $o->s=&$o->fs; $q=clone $o; try{$q->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($q->s,$q->fs);} return d($q->s,$q->fs); });
t(function(){ $o=new Cl; $q=clone $o; try{$q->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($q->s,$q->fs);} return d($q->s,$q->fs); });
t(function(){ $o=(object)["a"=>1]; $q=new A; $q->fs=5; return d($q->fs); });
t(function(){ $o=new A; $o->s=&$o->fs; $q=unserialize(serialize($o)); try{$q->fs=PHP_INT_MAX;}catch(\Throwable $e){return get_class($e)." ".d($q->s,$q->fs);} return d($q->s,$q->fs); });
