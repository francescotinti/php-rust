<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x)var_dump($x);return preg_replace(['/\s+/','/\)#\d+ /'],[' ',') '],trim(ob_get_clean()));}
function fail(callable $g){try{$g();return "noerr";}catch(\Throwable $e){return get_class($e).":".$e->getMessage();}}
class W { public string $s="w"; public float|string $fs="w"; public int $i=0; public ?string $ns=null; public string|int $si=0; public float|string|null $fsn=null; public ?S $o=null;
 public string $hk="h" { set(string $v){ $this->hk=$v; } } }
require __DIR__."/inc/zs.php";
t(function(){ $w=new W; $x=new S; $x->thr=true; $e=fail(function() use($w,$x){ $w->s=$x; }); return d($e,$w->s,$x->fs,$x->n); });
t(function(){ $w=new W; $x=new S2; $w->s=$x; return d($w); });
t(function(){ $w=new W; $x=new S; $w->s=$x; return d($w->s,$x->fs); });
t(function(){ $w=new W; $x=new S; $x->thr=true; $e=fail(function() use($w,$x){ $w->fs=$x; }); return d($e,$w->fs,$x->fs,$x->n); });
t(function(){ $w=new W; $x=new S2; $w->fs=$x; return d($w); });
t(function(){ $w=new W; $x=new S; $w->fs=$x; return d($w->fs,$x->fs); });
t(function(){ $w=new W; $x=new S; $x->thr=true; $e=fail(function() use($w,$x){ $w->ns=$x; }); return d($e,$w->ns,$x->fs,$x->n); });
t(function(){ $w=new W; $x=new S2; $w->ns=$x; return d($w); });
t(function(){ $w=new W; $x=new S; $w->ns=$x; return d($w->ns,$x->fs); });
t(function(){ $w=new W; $x=new S; $x->thr=true; $e=fail(function() use($w,$x){ $w->si=$x; }); return d($e,$w->si,$x->fs,$x->n); });
t(function(){ $w=new W; $x=new S2; $w->si=$x; return d($w); });
t(function(){ $w=new W; $x=new S; $w->si=$x; return d($w->si,$x->fs); });
t(function(){ $w=new W; $x=new S; $x->thr=true; $e=fail(function() use($w,$x){ $w->fsn=$x; }); return d($e,$w->fsn,$x->fs,$x->n); });
t(function(){ $w=new W; $x=new S2; $w->fsn=$x; return d($w); });
t(function(){ $w=new W; $x=new S; $w->fsn=$x; return d($w->fsn,$x->fs); });
t(function(){ $w=new W; $x=new S; $x->thr=true; $w->i=$x; return d($w); });
t(function(){ $w=new W; $x=new S; $x->thr=true; $n="s"; $e=fail(function() use($w,$x,$n){ $w->$n=$x; }); return d($e,$w->s); });
t(function(){ $w=new W; $x=new S; sbump($x); $w->s=[]; return d($w); });
t(function(){ $w=new W; $x=new S; sdyn($x); $e=fail(function() use($w){ $w->i="abc"; }); return d($e,$w->i); });
t(function(){ $w=new W; $x=new S; $x->thr=true; $e=fail(function() use($w,$x){ $w->hk=$x; }); return d($e,$w->hk); });
t(function(){ $w=new W; $x=new S; $x->thr=true; $e=fail(function() use($w,$x){ sweakset($w,$x); }); return d($e,$w->s); });
t(function(){ $x=new S; $y=new S; $y->thr=true; $e=fail(function() use($x,$y){ $x->s=$y; }); return d($e,$x->s,$y->fs); });
t(function(){ $w=new W; $x=new S; $x->thr=true; $e=fail(function() use($w,$x){ $w->s=$w->ns=$x; }); return d($e,$w); });
t(function(){ $w=new W; return d(sset($w,5), $w->fs); });
t(function(){ $w=new W; $w->fs=5; return d($w->fs); });
t(function(){ $x=new S; $x->fs=5; $e=fail(function() use($x){ splain($x,"fs",7); }); return d($e,$x->fs); });
