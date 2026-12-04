<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x)var_dump($x);return preg_replace(['/\s+/','/\)#\d+ /'],[' ',') '],trim(ob_get_clean()));}
function fail(callable $g){try{$g();return "noerr";}catch(\Throwable $e){return get_class($e).":".$e->getMessage();}}
class A{ public float|string $fs="5"; public string $s="s"; public int $i=1; public self|float|null $af=null; public ?float $nf=null; public int|float $if=1; public mixed $m=1; public float|bool $fb=false; public array $arr=[]; public static float|string $sfs="st"; }

class R { public int $i=1; public float|string $fs="5"; public string $s="s";
  function &refi(): float|string { return $this->i; }
  function &refs(): float|string { return $this->fs; }
  function vali(): float|string { return $this->i; }
  static function st(): static|float { return 5; }
  function sf(): self|float { return 5; }
  function nf(): ?float { return 5; }
  function gen(): \Generator { $x = yield 1; $this->fs = $x; return 5; } }
function &gref(array &$a): float|string { return $a[0]; }
function byv(float|string $x){ return $x; }
function byr(float|string &$x){ return $x; }
function dflt(float|string $x = 5, R|float|null ...$rest){ return [$x,$rest]; }
function nn(float|string ...$xs){ return $xs; }
t(function(){ $o=new R; $e=fail(function() use($o){ $r=&$o->refi(); return $r; }); return d($e,$o->i); });
t(function(){ $o=new R; $e=fail(function() use($o){ $r=$o->refi(); return $r; }); return d($e,$o->i); });
t(function(){ $o=new R; $r=&$o->refs(); $e=fail(function() use(&$r){ $r=5; }); return d($e,$o->fs); });
t(function(){ $o=new R; return d($o->vali(),$o->i); });
t(function(){ return d(R::st(),(new R)->sf(),(new R)->nf()); });
t(function(){ $a=[5]; $e=fail(function() use(&$a){ $r=&gref($a); return $r; }); return d($e,$a); });
t(function(){ $a=[5]; $b=&$a[0]; $e=fail(function() use(&$a){ $r=&gref($a); }); return d($e,$a); });
t(function(){ $o=new R; $g=$o->gen(); $g->current(); $g->send(5); return d($o->fs,$g->getReturn()); });
t(function(){ $o=new R; return d(byv($o->i),$o->i,byv(5)); });
t(function(){ $o=new R; $e=fail(function() use($o){ byr($o->i); }); return d($e,$o->i); });
t(function(){ $v=5; $e=fail(function() use(&$v){ byr($v); }); return d($e,$v); });
t(function(){ return d(dflt(),dflt(1,2,3),nn(1,2.5,"s",4)); });
t(function(){ $f=fn(float|string $x): float|string => $x; $g=static fn(int $x): float|string => $x; return d($f(5),$g(5),array_map($f,[1,2])); });
t(function(){ $o=new R; $f=function() : float|string { return $this->i; }; return d($f->call($o),$o->i); });
t(function(){ $o=new R; $c=[$o,"vali"]; return d($c(),call_user_func($c),call_user_func_array("byv",[5]),(new ReflectionMethod($o,"vali"))->invoke($o)); });
t(function(){ $o=new R; $e=fail(function() use($o){ byv([]); }); $e2=fail(function() use($o){ $o->s=byv(5); }); return d($e,$e2,$o->s); });
t(function(){ $o=new R; $o->fs=byv(5); $o->fs=$o->vali(); return d($o->fs); });
t(function(){ $o=new A; $o->af=byv(5); $e=fail(function() use($o){ $o->i=byv(5); }); return d($e,$o->af,$o->i); });
t(function(){ $o=new R; $x=match(true){ default=>$o->sf() }; [$a,$b]=[byv(1),byv(2)]; return d($x,$a,$b); });
t(function(){ try{ $o=new R; $o->fs++; }catch(\TypeError $e){} return d(byv(5), (new R)->vali()); });
