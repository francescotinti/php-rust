<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();var_dump(...$v);return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
class A{ public int $i=1; public float|string $fs="5"; public string $s="s"; public mixed $m=1; public int|float $if=1; public ?A $a=null; public A|float|null $af=null; public float|bool $fb=false; public $u=1;
 static float|string $sfs="5"; static string $ss="s"; static int $si=1; static A|float|null $saf=null; static mixed $sm=1; }
function fs(float|string $x){return $x;} function af(A|float|null $x){return $x;} function rfs(float|string &$x){} function fb(float|bool $x){return $x;}
class H{ public $o; static $so; } class W{ public float|string $fs="5"; public string $s="s"; public $me; function run(){ $this->s=&$this->fs; $this->fs=5; } }
class Dz{ static $log; public float|string $fs="5"; public string $s="s"; function __destruct(){ try{ $this->fs=5; }catch(\Throwable $e){ self::$log=get_class($e); return; } self::$log=d($this->s); } }
t(function(){ $a=[new A]; $a[0]->s=&$a[0]->fs; try{$a[0]->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($a[0]->s);} return d($a[0]->s); });
t(function(){ $a=[new A]; $a[0]->s=&$a[0]->fs; try{$a[0]->fs++;}catch(\Throwable $e){return get_class($e)." ".d($a[0]->s);} return d($a[0]->s); });
t(function(){ $h=new H; $h->o=new A; $h->o->s=&$h->o->fs; try{$h->o->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($h->o->s);} return d($h->o->s); });
t(function(){ H::$so=new A; H::$so->s=&H::$so->fs; try{H::$so->fs=5;}catch(\Throwable $e){return get_class($e)." ".d(H::$so->s);} return d(H::$so->s); });
t(function(){ $o=new W; try{$o->run();}catch(\Throwable $e){return get_class($e)." ".d($o->s);} return d($o->s); });
t(function(){ $f=function(){ $o=new W; $o->s=&$o->fs; return $o; }; try{$f()->fs=5;}catch(\Throwable $e){return get_class($e);} return "noerr"; });
t(function(){ $f=function(){ $o=new W; $o->s=&$o->fs; return $o; }; $q=$f(); try{$q->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($q->s);} return d($q->s); });
t(function(){ $f=function(){ $o=new W; $o->s=&$o->fs; return [$o]; }; [$q]=$f(); try{$q->fs++;}catch(\Throwable $e){return get_class($e)." ".d($q->s);} return d($q->s); });
t(function(){ $o=new W; $o->s=&$o->fs; $q=$o; unset($o); try{$q->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($q->s);} return d($q->s); });
t(function(){ $o=new W; $o->s=&$o->fs; $c=function(){ $this->fs=5; }; try{$c->call($o);}catch(\Throwable $e){return get_class($e)." ".d($o->s);} return d($o->s); });
t(function(){ $o=new W; $o->s=&$o->fs; $o2=new W; $o2->fs=&$o->s; unset($o); try{$o2->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($o2->fs);} return d($o2->fs); });
t(function(){ $o=new W; $o2=new W; $o2->fs=&$o->s; unset($o); try{$o2->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($o2->fs);} return d($o2->fs); });
t(function(){ $o=new W; $o2=new W; $o2->s=&$o->fs; unset($o2); try{$o->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($o->fs);} return d($o->fs); });
t(function(){ $o=new W; $o->s=&$o->fs; unset($o->s); try{$o->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($o->fs);} return d($o->fs); });
t(function(){ $o=new W; $o->s=&$o->fs; $o->s="n"; $x="k"; $o->s=&$x; try{$o->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($o->fs,$o->s);} return d($o->fs,$o->s); });
t(function(){ $m=new SplObjectStorage; $m->offsetSet(new W); foreach($m as $o){ $o->s=&$o->fs; } unset($o); foreach($m as $o){ try{$o->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($o->s);} return d($o->s); } });
t(function(){ $o=new W; $o->s=&$o->fs; $o->me=$o; $q=$o; unset($o); try{$q->fs*=2;}catch(\Throwable $e){return get_class($e)." ".d($q->s);} return d($q->s); });
t(function(){ $d=new Dz; $d->s=&$d->fs; unset($d); return d(Dz::$log); });
