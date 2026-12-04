<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();var_dump(...$v);return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
class A{ public int $i=1; public float|string $fs="5"; public string $s="s"; public mixed $m=1; public int|float $if=1; public ?A $a=null; public A|float|null $af=null; public float|bool $fb=false; public $u=1;
 static float|string $sfs="5"; static string $ss="s"; static int $si=1; static A|float|null $saf=null; static mixed $sm=1; }
function fs(float|string $x){return $x;} function af(A|float|null $x){return $x;} function rfs(float|string &$x){} function fb(float|bool $x){return $x;}
class K{ public string $plain="p"; public float|string $raw="r";
 public float|string $h { set(float|string $x){ $this->h=$x; } }
 public float|string $b="5" { get => $this->b; set => $value; }
 public string $v { set(float|string $x){ $this->raw=$x; $this->v=gettype($x); } }
 public float|string $w { set { $this->w = $value; } }
 public int $i2=1 { set { $this->i2=$value; } }
 public float|string $g { get => $this->i2; }
}
class M implements ArrayAccess{ public float|string $fs="5"; public string $s="s"; function __set($n,$v){ $this->fs=$v; } function __get($n):float|string{ return 5; }
 function offsetSet($k,$v):void{ $this->fs=$v; } function offsetGet($k):float|string{ return 5; } function offsetExists($k):bool{return true;} function offsetUnset($k):void{} function __toString():string{ return "m"; } }
t(function(){ $o=new K; $o->h=5; return d($o->h); });
t(function(){ $o=new K; $o->b=5; return d($o->b); });
t(function(){ $o=new K; $o->v=5; return d($o->v, $o->raw); });
t(function(){ $o=new K; $o->b++; return d($o->b); });
t(function(){ $o=new K; $o->w=5; return d($o->w); });
t(function(){ $o=new K; $o->i2=5; return d($o->g); });
t(function(){ $o=new K; $r=&$o->plain; try{$o->b=5;}catch(\Throwable $e){return get_class($e)." ".d($o->b);} return d($o->b); });
t(function(){ $o=new K; $r=&$o->plain; try{$o->h=5;}catch(\Throwable $e){return get_class($e)." ".d($o->h);} return d($o->h); });
t(function(){ $o=new K; $r=&$o->plain; try{$o->w=5;}catch(\Throwable $e){return get_class($e)." ".d($o->w);} return d($o->w); });
t(function(){ $o=new M; $o->zz=5; return d($o->fs); });
t(function(){ $o=new M; $o["k"]=5; return d($o->fs); });
t(function(){ $o=new M; $r=&$o->s; try{$o->zz=5;}catch(\Throwable $e){return get_class($e)." ".d($o->fs);} return d($o->fs); });
t(function(){ $o=new M; return d($o->yy, $o["q"]); });
t(function(){ $o=new M; return d(isset($o->fs), (string)$o); });
t(function(){ $o=new K; $p=new ReflectionProperty(K::class,"b"); $p->setRawValue($o,5); return d($o->b); });
t(function(){ $o=new K; $p=new ReflectionProperty(K::class,"b"); $p->setValue($o,5); return d($o->b); });
