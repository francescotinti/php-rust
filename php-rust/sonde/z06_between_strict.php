<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x)var_dump($x);return preg_replace(['/\s+/','/\)#\d+ /'],[' ',') '],trim(ob_get_clean()));}
function fail(callable $g){try{$g();return "noerr";}catch(\Throwable $e){return get_class($e).":".$e->getMessage();}}
class A{ public float|string $fs="5"; public string $s="s"; public int $i=1; public self|float|null $af=null; public ?float $nf=null; public int|float $if=1; public mixed $m=1; public float|bool $fb=false; public array $arr=[]; public static float|string $sfs="st"; }

class M { public float|string $fs="5"; public string $s="s"; private array $bag=[]; public int $i=0;
  function __set($n,$v){ if($n==="boom") throw new \DomainException("set-boom"); try{ $this->fs++; }catch(\TypeError $e){} $this->bag[$n]=$v; }
  function __get($n){ return $this->bag[$n]??null; } }
class Dt { public static $o; function __destruct(){ try{ self::$o->fs++; }catch(\TypeError $e){} } }
class Hk { public float|string $fs="5"; public string $s="s";
  public string $h="h" { set(string $v){ try{ $this->fs++; }catch(\TypeError $e){} $this->h=$v; } }
  public float|string $hf="1" { set(float|string $v){ $this->hf=$v; } }
  public int $g=1 { get { try{ $this->fs+=1; }catch(\TypeError $e){} return $this->g; } } }
t(function(){ $m=new M; $m->zz=5; $e=fail(function() use($m){ $m->s=[]; }); return d($e,$m); });
t(function(){ $m=new M; $e1=fail(function() use($m){ $m->boom=5; }); $e=fail(function() use($m){ $m->i="x"; }); return d($e1,$e,$m); });
t(function(){ $m=new M; unset($m->s); $m->s=5; return d($m); });
t(function(){ $m=new M; unset($m->fs); $m->fs=5; return d($m); });
t(function(){ $o=new A; Dt::$o=$o; $x=new Dt; $x=null; $e=fail(function() use($o){ $o->s=[]; }); return d($e,$o->s,$o->fs); });
t(function(){ $o=new A; Dt::$o=$o; $e=fail(function() use($o){ $o->s=new Dt; }); return d($e,$o->s,$o->fs); });
t(function(){ $o=new A; Dt::$o=$o; $o->m=new Dt; $e=fail(function() use($o){ $o->m=null; $o->i="x"; }); return d($e,$o->i,$o->fs); });
t(function(){ $h=new Hk; $h->h="z"; $e=fail(function() use($h){ $h->s=1.5; }); return d($e,$h->s,$h->fs,$h->h); });
t(function(){ $h=new Hk; $e=fail(function() use($h){ $h->s=$h->g; }); return d($e,$h->s,$h->fs); });
t(function(){ $h=new Hk; $h->hf=5; return d($h->hf); });
t(function(){ $h=new Hk; $e=fail(function() use($h){ $h->h=5; }); return d($e,$h->h,$h->fs); });
t(function(){ $o=new A; $e=fail(function() use($o){ $o->s=$o->fs=5; }); return d($e,$o->s,$o->fs); });
t(function(){ $o=new A; $e=fail(function() use($o){ $o->fs=$o->s=5; }); return d($e,$o->s,$o->fs); });
t(function(){ $o=new A; $q=new A; $e=fail(function() use($o,$q){ $o->fs=$q->fs=$o->af=5; }); return d($e,$o->fs,$q->fs,$o->af); });
t(function(){ $o=new A; $o->s=&$o->fs; $q=new A; $e=fail(function() use($o,$q){ $q->s=$o->fs=5; }); return d($e,$o->s,$o->fs,$q->s); });
t(function(){ $o=new A; set_error_handler(function() use($o){ try{$o->fs++;}catch(\TypeError $e){} return true; }); $e=fail(function() use($o){ $o->s=$undef; }); restore_error_handler(); return d($e,$o->s,$o->fs); });
t(function(){ $o=new A; set_error_handler(function() use($o){ try{$o->fs++;}catch(\TypeError $e){} return true; }); $e=fail(function() use($o){ $a=[]; $o->i=$a["k"]; }); restore_error_handler(); return d($e,$o->i,$o->fs); });
t(function(){ $o=new A; $g=(function() use($o){ try{ $o->fs++; }catch(\TypeError $e){} yield 1; $o->s=[]; yield 2; })(); $r=[]; $e=fail(function() use($g,&$r){ foreach($g as $v){$r[]=$v;} }); return d($e,$r,$o->s,$o->fs); });
t(function(){ $o=new A; $g=(function() use($o){ $x=yield 1; $o->fs=$x; yield 2; $o->i=yield 3; })(); $g->current(); $g->send(5); $e=fail(function() use($g){ $g->next(); $g->send("x"); }); return d($e,$o->fs,$o->i); });
t(function(){ $o=new A; $f=function() use($o){ $o->fs++; }; $e1=fail(function() use($f){ try{ $f(); } finally { } }); $e=fail(function() use($o){ $o->arr="x"; }); return d($e,$o->arr,$o->fs); });
t(function(){ $o=new A; try{ try{ $o->fs+=1; } finally { $o->i=7; } }catch(\TypeError $e){} $e=fail(function() use($o){ $o->s=null; }); return d($e,$o->s,$o->i,$o->fs); });
t(function(){ $o=new A; $o->fs=5; $o->fs=6; $o->af=7; $o->fb=8; $o->nf=9; $o->if=10; $o->m=11; return d($o); });
