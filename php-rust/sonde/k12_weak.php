<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x)var_dump($x);return preg_replace(['/\s+/','/\)#\d+ /'],[' ',') '],trim(ob_get_clean()));}
function fail(callable $g){try{$g();return "noerr";}catch(\Throwable $e){return get_class($e).":".$e->getMessage();}}
class A { public float|string $fs="5"; public self|float|null $af=null; public string $s="s"; public int $i=1; public ?A $o=null; public array $arr=[]; public $any=null; }
function mk(){ $a=new A; $a->o=new A; $a->o->o=new A; return $a; }
class H implements ArrayAccess { public $d=[]; function offsetExists($k):bool{return isset($this->d[$k]);} function offsetGet($k):mixed{return $this->d[$k];} function offsetSet($k,$v):void{ if($k===null)$this->d[]=$v; else $this->d[$k]=$v;} function offsetUnset($k):void{unset($this->d[$k]);} }

require __DIR__.'/inc/k_strict_lib.php';
t(function(){ $a=mk(); $a->fs=5; $a->o->fs=5; $a->o->o->af=6; $a->s=5; $a->o->i="7"; return d($a->fs,$a->o->fs,$a->o->o->af,$a->s,$a->o->i); });
t(function(){ $a=mk(); $e=fail(function() use($a){ $a->o->i="x"; }); $e2=fail(function() use($a){ $a->o->af="x"; }); $a->o->af="5"; $a->o->fs=true; return d($e,$e2,$a->o->af,$a->o->fs); });
t(function(){ $a=mk(); $a->o->s=&$a->o->fs; $a->o->fs=5; $e=fail(function() use($a){ $a->o->fs=[]; }); return d($e,$a->o->s,$a->o->fs); });
t(function(){ $a=mk(); return d(strict_write($a,5),$a->fs,$a->o->af); });
t(function(){ $a=mk(); $a->s=&$a->fs; $a->o->s=&$a->o->fs; $e=fail(function() use($a){ strict_write($a,5); }); return d($e,$a->s,$a->o->s); });
t(function(){ $l=new SLib; $l->fs=5; $l->af=6; $l->s=7; $w=new stdClass; $w->l=new SLib; $w->l->fs=5; $w->l->s=8; return d($l,$w->l); });
t(function(){ $l=new SLib; $e=fail(function() use($l){ $l->sw(5); }); $e2=fail(function() use($l){ $l->sws(5); }); return d($e,$e2,$l); });
t(function(){ $l=new SLib; $l->o=new SLib; $e=fail(function() use($l){ $l->swn(5); }); $e2=fail(function() use($l){ $l->swns(5); }); return d($e,$e2,$l->o); });
t(function(){ $l=new SLib; $e=fail(function() use($l){ strict_stale(); $l->s=5; }); $e2=fail(function() use($l){ strict_stale(); $l->s=new WStr; }); return d($e,$e2,$l->s); });
t(function(){ $l=new SLib; $e=fail(function() use($l){ $l->s=new WStr2; }); $e2=fail(function() use($l){ $l->fs=new WStr2; }); return d($e,$e2,$l->s,$l->fs); });
t(function(){ $h=new H; $h[0]=new A; $h[0]->fs=5; $h[0]->af=6; $h[0]->s=5; return d($h[0]->fs,$h[0]->af,$h[0]->s); });
t(function(){ $a=mk(); [$a->o->fs,$a->o->af,$a->o->s]=[5,6,7]; foreach([8] as $a->fs){} return d($a->o->fs,$a->o->af,$a->o->s,$a->fs); });
t(function(){ $c=strict_closure(); $a=mk(); $e=fail(function() use($c,$a){ $c($a,5); }); $e2=fail(function() use($c,$a){ $c($a,"x"); }); return d($e,$e2,$a->fs,$a->o->af,$a->s); });
t(function(){ $a=mk(); $r=array_map(strict_closure2(),[$a],[5]); return d($r,$a->fs,$a->o->fs); });
class WStr { function __toString():string{ return "ws"; } }
class WStr2 { function __toString():string{ strict_stale(); throw new RuntimeException("boom"); } }
