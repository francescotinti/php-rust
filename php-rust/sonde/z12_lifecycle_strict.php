<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x)var_dump($x);return preg_replace(['/\s+/','/\)#\d+ /'],[' ',') '],trim(ob_get_clean()));}
function fail(callable $g){try{$g();return "noerr";}catch(\Throwable $e){return get_class($e).":".$e->getMessage();}}

class L { public float|string $fs="5"; public string $s="s"; public self|float|null $af=null; public static $log=[];
  function __construct($v=null,$share=false){ if($share){ $this->s=&$this->fs; } if($v!==null){ try{ $this->fs=$v; }catch(\TypeError $e){ self::$log[]="ctor:".$e->getMessage(); } } }
  function __destruct(){ try{ $this->fs=9; self::$log[]="dtor:".gettype($this->fs).":".gettype($this->s); }catch(\TypeError $e){ self::$log[]="dtor:".$e->getMessage(); } }
  function __clone(){ try{ $this->fs=7; self::$log[]="clone:".gettype($this->fs); }catch(\TypeError $e){ self::$log[]="clone:".$e->getMessage(); } }
  function __wakeup(){ try{ $this->fs=3; self::$log[]="wakeup:".gettype($this->fs); }catch(\TypeError $e){ self::$log[]="wakeup:".$e->getMessage(); } } }
class U { public float|string $fs="5"; public string $s="s"; public static $log=[];
  function __serialize(): array { return ["fs"=>$this->fs,"s"=>$this->s]; }
  function __unserialize(array $d): void { $this->s=&$this->fs; try{ $this->fs=5; }catch(\TypeError $e){ self::$log[]=$e->getMessage(); } $this->s="k"; } }
class U2 { public float|string $fs="5"; public ?float $nf=null;
  function __unserialize(array $d): void { $this->fs=$d["fs"]; $this->nf=$d["nf"]; } function __serialize(): array { return ["fs"=>1,"nf"=>2]; } }
class SS { public float|string $fs="5"; static function mk(){ $o=new static; $o->fs=5; return $o; } }
function lg($c){ $l=$c::$log; $c::$log=[]; return $l; }
t(function(){ $o=new L(5); return d($o->fs,lg(L::class)); });
t(function(){ $o=new L(5,true); return d($o->fs,$o->s,lg(L::class)); });
t(function(){ $o=new L(5); $o=null; return d(lg(L::class)); });
t(function(){ $o=new L(null,true); $o=null; return d(lg(L::class)); });
t(function(){ $o=new L; $c=clone $o; return d($c->fs,$o->fs,lg(L::class)); });
t(function(){ $o=new L(null,true); $c=clone $o; return d($c->fs,$c->s,$o->fs,lg(L::class)); });
t(function(){ $o=new L; $u=unserialize(serialize($o)); return d($u->fs,lg(L::class)); });
t(function(){ $o=new L(null,true); $u=unserialize(serialize($o)); return d($u->fs,$u->s,lg(L::class)); });
t(function(){ $u=unserialize('O:1:"L":2:{s:2:"fs";s:1:"5";s:1:"s";R:2;}'); return d($u->fs,$u->s,lg(L::class)); });
t(function(){ $o=new U; $u=unserialize(serialize($o)); return d($u,lg(U::class)); });
t(function(){ $o=new U2; $u=unserialize(serialize($o)); return d($u); });
t(function(){ $o=SS::mk(); return d($o->fs); });
t(function(){ $o=new L; $o->af=new L(5); $o->af->af=6; $c=clone $o; return d($c->af->fs,$c->af->af,count(lg(L::class))); });
t(function(){ $f=function(){ $this->fs=5; $this->af=6; return $this; }; $o=$f->call(new L); return d($o->fs,$o->af); });
t(function(){ $f=Closure::bind(function($o){ $o->fs=5; return $o->fs; },null,L::class); return d($f(new L)); });
t(function(){ $o=new L; array_walk($o,function(&$v,$k){ }); $e=fail(function() use($o){ $o->fs=5; }); return d($e,$o->fs); });
t(function(){ $o=new L; foreach($o as $k=>&$v){ } unset($v); $e=fail(function() use($o){ $o->fs=5; }); return d($e,$o->fs); });
t(function(){ $o=new L; foreach($o as $k=>$v){ if($k==="fs") $o->fs=5; } return d($o->fs); });
t(function(){ L::$log=[]; return d(1); });
