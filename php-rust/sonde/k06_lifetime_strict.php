<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x)var_dump($x);return preg_replace(['/\s+/','/\)#\d+ /'],[' ',') '],trim(ob_get_clean()));}
function fail(callable $g){try{$g();return "noerr";}catch(\Throwable $e){return get_class($e).":".$e->getMessage();}}
class A { public float|string $fs="5"; public self|float|null $af=null; public string $s="s"; public int $i=1; public ?A $o=null; public array $arr=[]; public $any=null; }
function mk(){ $a=new A; $a->o=new A; $a->o->o=new A; return $a; }
class H implements ArrayAccess { public $d=[]; function offsetExists($k):bool{return isset($this->d[$k]);} function offsetGet($k):mixed{return $this->d[$k];} function offsetSet($k,$v):void{ if($k===null)$this->d[]=$v; else $this->d[$k]=$v;} function offsetUnset($k):void{unset($this->d[$k]);} }

class DD { public static $g; public $tag; function __construct($t="d"){ $this->tag=$t; } function __destruct(){ $x=self::$g; if($x){ try{ $x->fs++; }catch(\TypeError $e){ } try{ $x->af=77; }catch(\TypeError $e){ $x->any="TE"; } } } }
class HD { public DD|float|null $df=null; public float|string $fs="5"; public string $s="s"; }
function stale(){ $x=new A; try{ $x->fs++; }catch(\TypeError $e){ return "left"; } return "none"; }
t(function(){ DD::$g=new A; $b=new HD; $b->df=new DD; $b->df=5; $r=d($b->df,DD::$g->af,DD::$g->any); DD::$g=null; return $r; });
t(function(){ DD::$g=new A; $b=new HD; $b->df=new DD; $e=fail(function() use($b){ $b->df="x"; }); $r=d($e,get_class($b->df),DD::$g->af); DD::$g=null; return $r; });
t(function(){ DD::$g=new A; $b=new A; $b->any=new DD; $b->any=null; $e=fail(function() use($b){ $b->s=5; }); $b->fs=5; $r=d($e,$b->s,$b->fs,DD::$g->af); DD::$g=null; return $r; });
t(function(){ $b=new A; $g=(function() use($b){ $x=new A; try{ $x->fs++; }catch(\TypeError $e){} yield 1; $b->s=5; yield 2; })(); $g->current(); unset($g); $e=fail(function() use($b){ $b->s=5; }); $b->fs=6; return d($e,$b->s,$b->fs); });
t(function(){ $b=new A; $g=(function() use($b){ try{ yield 1; $b->fs=5; yield 2; } finally { try{ $b->i="x"; }catch(\TypeError $e){} $b->af=4; } })(); $g->current(); $g->next(); unset($g); return d($b->fs,$b->af,$b->i); });
t(function(){ $b=new A; set_error_handler(function($n,$m) use($b){ stale(); $b->af=3; return true; }); $arr=[]; $b->fs=5+(int)@$arr['k']; $x=$arr['nokey'] ?? 1; $b->fs=5+(int)$arr['zz']; restore_error_handler(); return d($b->fs,$b->af); });
t(function(){ $b=new A; $l=[3,1,2]; usort($l,function($x,$y) use($b){ $b->fs=$x; $b->af=$y; stale(); return $x<=>$y; }); $e=fail(function() use($b){ $b->s=1; }); return d($l,is_float($b->fs),is_float($b->af),$e); });
t(function(){ $b=new A; $r=array_map(function($v) use($b){ $b->fs=$v; $c=new A; $c->af=$v; return d($b->fs,$c->af); },[1,2]); $e=fail(function() use($b){ array_map(function($v) use($b){ $b->s=$v; },[1]); }); return d($r,$e,$b->s); });
t(function(){ $b=new A; $f=new Fiber(function() use($b){ stale(); Fiber::suspend(1); $b->af=8; stale(); Fiber::suspend(2); return 3; }); $f->start(); $e=fail(function() use($b){ $b->s=5; }); $b->fs=5; $f->resume(); $e2=fail(function() use($b){ $b->i="1"; }); $f->resume(); return d($e,$e2,$b->fs,$b->af,$b->s,$b->i); });
t(function(){ $b=new A; try{ try{ $b->s=5; } finally { $b->fs=5; stale(); } }catch(\TypeError $e){ $b->af=6; } return d($b->fs,$b->af,$b->s); });
t(function(){ $b=new A; try{ $b->fs=5; throw new Exception("x"); }catch(Exception $e){ stale(); } finally { $e2=fail(function() use($b){ $b->s=5; }); } return d($b->fs,$e2,$b->s); });
t(function(){ $b=new A; $e=fail(function() use($b){ $b->fs=(function() use($b){ stale(); $b->s=5; return 5; })(); }); return d($e,$b->fs,$b->s); });
t(function(){ $b=new A; $b->fs=(function() use($b){ stale(); try{ $b->s=5; }catch(\TypeError $e){} return 5; })(); $b->af=(function(){ stale(); return 6; })(); return d($b->fs,$b->af,$b->s); });
t(function(){ $b=new A; $c=new A; $it=new ArrayIterator([1,2]); foreach($it as $v){ stale(); $b->fs=$v; try{ $c->s=$v; }catch(\TypeError $e){ $c->af=$v; } } return d($b->fs,$c->s,$c->af); });
t(function(){ $o=new class { public $l=[]; function __toString():string{ $x=new A; try{ $x->fs++; }catch(\TypeError $e){ $this->l[]="te"; } return "str"; } }; $b=new A; $e=fail(function() use($b,$o){ $b->s=$o; }); $b->fs=(string)$o; $e2=fail(function() use($b,$o){ $b->fs=$o; }); return d($e,$e2,$b->s,$b->fs,$o->l); });
t(function(){ $b=new A; $s=serialize($b); $u=unserialize($s); $u->fs=5; $u->af=6; $e=fail(function() use($u){ $u->s=5; }); return d($u->fs,$u->af,$e); });
