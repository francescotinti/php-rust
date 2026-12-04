<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x)var_dump($x);return preg_replace(['/\s+/','/\)#\d+ /'],[' ',') '],trim(ob_get_clean()));}
function fail(callable $g){try{$g();return "noerr";}catch(\Throwable $e){return get_class($e).":".$e->getMessage();}}
class A { public float|string $fs="5"; public self|float|null $af=null; public string $s="s"; public int $i=1; public ?A $o=null; public array $arr=[]; public $any=null; }
function mk(){ $a=new A; $a->o=new A; $a->o->o=new A; return $a; }
class H implements ArrayAccess { public $d=[]; function offsetExists($k):bool{return isset($this->d[$k]);} function offsetGet($k):mixed{return $this->d[$k];} function offsetSet($k,$v):void{ if($k===null)$this->d[]=$v; else $this->d[$k]=$v;} function offsetUnset($k):void{unset($this->d[$k]);} }

class PS { private float|string $fs="5"; private string $s="s"; protected float|string $pf="5"; protected string $ps="s"; public ?PS $o=null; public $any;
 function link(){ $this->s=&$this->fs; $this->ps=&$this->pf; return $this; }
 function w($v){ $this->fs=$v; } function wn($v){ $this->o->fs=$v; } function wd($v){ $n='fs'; $this->o->$n=$v; } function wnn($v){ $this->o->o->fs=$v; }
 function wp($v){ $this->o->pf=$v; } function wa($v){ $this->any[0]->fs=$v; } function wc($v){ (function() use($v){ $this->o->fs=$v; })(); } function wsc($v){ (static function($t) use($v){ $t->o->fs=$v; })($this); }
 function st(){ return d($this->fs,$this->s,$this->pf,$this->ps); } }
class PSK extends PS { function kp($v){ $this->o->pf=$v; } }
t(function(){ $p=new PS; $p->o=(new PS)->link(); $e=fail(function() use($p){ $p->wn(5); }); return d($e,$p->o->st()); });
t(function(){ $p=new PS; $p->o=(new PS)->link(); $e=fail(function() use($p){ $p->wd(5); }); return d($e,$p->o->st()); });
t(function(){ $p=new PS; $p->o=new PS; $p->o->o=(new PS)->link(); $e=fail(function() use($p){ $p->wnn(5); }); return d($e,$p->o->o->st()); });
t(function(){ $p=new PS; $p->o=(new PS)->link(); $e=fail(function() use($p){ $p->wp(5); }); return d($e,$p->o->st()); });
t(function(){ $p=new PS; $p->any=[(new PS)->link()]; $e=fail(function() use($p){ $p->wa(5); }); return d($e,$p->any[0]->st()); });
t(function(){ $p=new PS; $p->o=(new PS)->link(); $e=fail(function() use($p){ $p->wc(5); }); $e2=fail(function() use($p){ $p->wsc(5); }); return d($e,$e2,$p->o->st()); });
t(function(){ $p=new PS; $p->o=(new PSK)->link(); $e=fail(function() use($p){ $p->wn(5); }); $e2=fail(function() use($p){ $p->wp(5); }); return d($e,$e2,$p->o->st()); });
t(function(){ $p=new PSK; $p->o=(new PSK)->link(); $e=fail(function() use($p){ $p->kp(5); }); $e2=fail(function() use($p){ $p->wn(5); }); return d($e,$e2,$p->o->st()); });
t(function(){ $p=new PS; $p->o=new PS; $p->wn(5); $p->wp(6); return $p->o->st(); });
t(function(){ $p=new PS; $p->o=new PSK; $p->wn(5); $p->wd(7); $p->wp(6); $p->wc(8); return $p->o->st(); });
t(function(){ $p=new PSK; $p->o=new PSK; $p->kp(6); $p->wsc(5); return $p->o->st(); });
t(function(){ $p=(new PS)->link(); $e=fail(function() use($p){ $p->w(5); }); return d($e,$p->st()); });
t(function(){ $p=new PS; $p->o=(new PS)->link(); $c=clone $p->o; $p->o=$c; $e=fail(function() use($p){ $p->wn(5); }); return d($e,$c->st()); });
t(function(){ $p=new PS; $q=(new PS)->link(); $p->o=unserialize(serialize($q)); unset($q); $e=fail(function() use($p){ $p->wn(5); }); return d($e,$p->o->st()); });
t(function(){ $p=new PS; $p->o=new PS; $e=fail(function() use($p){ $p->o->fs=5; }); $e2=fail(function() use($p){ $p->o->pf=5; }); return d($e,$e2,$p->o->st()); });
