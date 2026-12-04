<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x)var_dump($x);return preg_replace(['/\s+/','/\)#\d+ /'],[' ',') '],trim(ob_get_clean()));}
function fail(callable $g){try{$g();return "noerr";}catch(\Throwable $e){return get_class($e).":".$e->getMessage();}}
class A { public float|string $fs="5"; public self|float|null $af=null; public string $s="s"; public int $i=1; public ?A $o=null; public array $arr=[]; public $any=null; }
function mk(){ $a=new A; $a->o=new A; $a->o->o=new A; return $a; }
class H implements ArrayAccess { public $d=[]; function offsetExists($k):bool{return isset($this->d[$k]);} function offsetGet($k):mixed{return $this->d[$k];} function offsetSet($k,$v):void{ if($k===null)$this->d[]=$v; else $this->d[$k]=$v;} function offsetUnset($k):void{unset($this->d[$k]);} }

class DD2 { function __destruct(){ global $G; $x=new A; try{ $x->fs++; }catch(\TypeError $e){} $G->af=9; echo "destruct ",d($G->af),"\n"; } }
function stale(){ $x=new A; try{ $x->fs++; }catch(\TypeError $e){ return "left"; } return "none"; }
$G=new A;
t(function(){ ob_start(function($buf){ $b=new A; stale(); try{ $b->s=5; $r="noerr"; }catch(\TypeError $e){ $r="TE"; } $b->fs=5; $b->af=6; return $buf."[cb ".$r." ".gettype($b->fs)." ".gettype($b->af)."]"; }); echo "inside"; ob_end_flush(); echo "\n"; return 1; });
t(function(){ $b=new A; $l=[5,6]; array_walk($l,function($v,$k) use($b){ if($k) $b->af=$v; else $b->fs=$v; }); return d($b->fs,$b->af); });
t(function(){ $b=new A; $c=call_user_func(function($v) use($b){ $b->fs=$v; return $b->fs; },5); $c2=call_user_func_array(function($v) use($b){ $b->af=$v; return $b->af; },[6]); return d($c,$c2); });
t(function(){ $b=new A; $r=iterator_to_array((function() use($b){ foreach([5,6] as $v){ $b->fs=$v; yield $b->fs; } })()); return d($r); });
t(function(){ $b=new A; $l=[2,1]; uasort($l,function($x,$y) use($b){ try{ $b->s=$x; }catch(\TypeError $e){ $b->af=$y; } return $x<=>$y; }); return d($b->s,is_float($b->af)); });
t(function(){ $b=new A; $r=preg_replace_callback('/\d/',function($m) use($b){ $b->fs=(int)$m[0]; return d($b->fs); },"a5"); return $r; });
t(function(){ $b=new A; spl_autoload_register(function($c) use($b){ stale(); $b->af=4; eval("class $c { public float|string \$q='q'; }"); }); $o=new AutoQ; $o->q=5; return d($o->q,$b->af); });
register_shutdown_function(function(){ global $G; $b=new A; stale(); try{ $b->s=5; $r="noerr"; }catch(\TypeError $e){ $r="TE"; } $b->fs=5; $b->o=new A; $b->o->af=6; echo "shutdown ",$r," ",d($b->fs,$b->o->af,$G->af),"\n"; });
set_exception_handler(function($e){ $b=new A; stale(); try{ $b->i="x"; $r="noerr"; }catch(\TypeError $e2){ $r="TE"; } $b->fs=5; $b->af=6; echo "handler ",get_class($e)," ",$r," ",d($b->fs,$b->af),"\n"; });
$keep=new DD2;
t(function(){ $b=new A; $b->any=new DD2; $b->any=5; return d($b->any); });
echo "end\n";
$b=new A; $b->s=5;
echo "unreachable\n";
