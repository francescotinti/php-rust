<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x)var_dump($x);return preg_replace(['/\s+/','/\)#\d+ /'],[' ',') '],trim(ob_get_clean()));}
function fail(callable $g){try{$g();return "noerr";}catch(\Throwable $e){return get_class($e).":".$e->getMessage();}}
class T { public ?float $nf; public int|float $if; public float|false $ff; public float|null $fn; public float|array $fa; public iterable|float $itf; public float|string|null $fsn; public float|bool $fb; public float|\Stringable $fst; public int|float|string $ifs; public object|float $of; public float|true $ft; public float $f; public self|float $sf; public string $s; public bool|float|null $bf;
 function w($p,$v){ $this->$p=$v; } public float|string $pr="p"; public self|float|null $pa=null; }
class TP { function __construct(public float|string $pr = 3, public self|float|null $pa = null){} function w($p,$v){ $this->$p=$v; } }
function mat($p,$dyn){ $out=[]; foreach([5,0,-1,PHP_INT_MAX,5.5,"5",true,false,null,[],new T] as $k=>$v){ $o=new T; try{ if($dyn){ $o->$p=$v; } else { switch($p){ case "nf": $o->nf=$v; break; case "if": $o->if=$v; break; case "ff": $o->ff=$v; break; case "fn": $o->fn=$v; break; case "fa": $o->fa=$v; break; case "itf": $o->itf=$v; break; case "fsn": $o->fsn=$v; break; case "fb": $o->fb=$v; break; case "fst": $o->fst=$v; break; case "ifs": $o->ifs=$v; break; case "of": $o->of=$v; break; case "ft": $o->ft=$v; break; case "f": $o->f=$v; break; case "sf": $o->sf=$v; break; case "s": $o->s=$v; break; case "bf": $o->bf=$v; break; } } $x=$o->$p; $out[]=$k.":".(is_object($x)?"obj":(is_array($x)?"arr":var_export($x,true))); }catch(\Throwable $e){ $out[]=$k.":".(new ReflectionClass($e))->getShortName(); } } return implode(" | ",$out); }
t(function(){ return mat("nf",false); });
t(function(){ return mat("if",false); });
t(function(){ return mat("ff",false); });
t(function(){ return mat("fn",false); });
t(function(){ return mat("fa",false); });
t(function(){ return mat("itf",false); });
t(function(){ return mat("pr",true); });
t(function(){ return mat("fsn",false); });
t(function(){ return mat("fb",false); });
t(function(){ return mat("fst",false); });
t(function(){ return mat("ifs",false); });
t(function(){ return mat("sf",true); });
t(function(){ return mat("of",false); });
t(function(){ return mat("ft",false); });
t(function(){ return mat("f",false); });
t(function(){ return mat("sf",false); });
t(function(){ return mat("s",false); });
t(function(){ return mat("bf",false); });
t(function(){ $o=new TP; return d($o->pr,$o->pa); });
t(function(){ $o=new TP(5,6); return d($o->pr,$o->pa); });
t(function(){ $o=new TP; $o->pr=5; $o->pa=7; return d($o->pr,$o->pa); });
t(function(){ $o=new TP("a"); $e=fail(function() use($o){ $o->pa="x"; }); $e2=fail(function() use($o){ $o->w("pr",5); }); return d($e,$e2,$o->pr,$o->pa); });
