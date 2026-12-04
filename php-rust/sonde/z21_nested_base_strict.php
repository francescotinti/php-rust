<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x)var_dump($x);return preg_replace(['/\s+/','/\)#\d+ /'],[' ',') '],trim(ob_get_clean()));}
function fail(callable $g){try{$g();return "noerr";}catch(\Throwable $e){return get_class($e).":".$e->getMessage();}}

class N { public self|float|null $af=null; public float|string $fs="5"; public ?N $o=null; public array $arr=[]; public string $s="s";
  function deep($v){ $this->o->af=$v; return $this->o->af; } function deepfs($v){ $this->o->fs=$v; return $this->o->fs; } }
t(function(){ $o=new N; $o->o=new N; $o->o->af=6; return d($o->o->af); });
t(function(){ $o=new N; $o->o=new N; $o->o->fs=6; return d($o->o->fs); });
t(function(){ $a=[new N]; $a[0]->af=6; $a[0]->fs=7; return d($a[0]->af,$a[0]->fs); });
t(function(){ $o=new N; $o->o=new N; return d($o->deep(6),$o->deepfs(7)); });
t(function(){ $o=new N; $o->arr=[new N]; $o->arr[0]->af=6; $o->arr[0]->fs=7; return d($o->arr[0]->af,$o->arr[0]->fs); });
t(function(){ $o=new N; $o->o=new N; $o->o->o=new N; $o->o->o->af=6; return d($o->o->o->af); });
t(function(){ $f=fn()=>new N; $x=$f(); $x->af=6; $g=function(){ static $n; return $n??=new N; }; $g()->af=6; $g()->fs=7; return d($x->af,$g()->af,$g()->fs); });
t(function(){ $o=new N; $o->af=new N; $o->af->af=6; return d($o->af->af); });
t(function(){ $o=new N; $o->af=new N; $o->af->fs=6; return d($o->af->fs); });
t(function(){ $o=new N; $o->o=new N; $e=fail(function() use($o){ $o->o->s=5; }); $e2=fail(function() use($o){ $o->o->af="x"; }); return d($e,$e2,$o->o->s,$o->o->af); });
t(function(){ $o=new N; $o->o=new N; $o->o->s=&$o->o->fs; $e=fail(function() use($o){ $o->o->fs=5; }); return d($e,$o->o->s,$o->o->fs); });
t(function(){ $o=new N; $c=clone $o; $c->af=6; return d($c->af); });
t(function(){ $o=new N; $o->af=new N; $q=$o->af; $q->af=6; return d($o->af->af); });
t(function(){ $a=["k"=>["j"=>new N]]; $a["k"]["j"]->af=6; return d($a["k"]["j"]->af); });
