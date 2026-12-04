<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
class A{ public int $i=1; public int|float $if=1.5; public mixed $m=1.5; public float|string $fs="s"; public A|float|null $af=null; public string $s="s"; public ?float $nf=null; public float $f=1.5; public static float|string $sfs="s"; public static int $si=1; public array $arr=[1,2]; public float|bool $fb=false; public float|array $fa=[]; }
function d(...$v){ob_start();var_dump(...$v);return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
class U1{ public float|string $p; function __unserialize($d){ $this->p=$d['p']; } function __serialize(){ return ['p'=>5]; } }
class U2{ public float|string $p="a"; function __wakeup(){ $this->p=5; } }
t(function(){ $o=unserialize('O:1:"A":1:{s:2:"fs";i:5;}'); return d($o->fs); });
t(function(){ $o=unserialize('O:1:"A":1:{s:2:"af";i:5;}'); return d($o->af); });
t(function(){ $o=unserialize(serialize(new A)); $o->fs=5; return d($o->fs); });
t(function(){ $c=clone new A; $c->fs=5; return d($c->fs); });
t(function(){ $o=new A; $o->fs=5; $c=clone $o; return d($c->fs, serialize($c->fs)); });
t(function(){ $o=new A; $o->fs=5; return var_export($o->fs,true).json_encode($o->fs); });
t(function(){ $o=new A; unset($o->fs); try{ $x=$o->fs; }catch(Error $e){ $o->fs=5; } return d($o->fs); });
t(function(){ $o=new A; $o->fs=5; return d((array)$o)===d(get_object_vars($o)) ? d($o->fs===5.0) : 'x'; });
t(function(){ $o=new A; foreach($o as $k=>&$v){ if($k==='fs') $v=5; } unset($v); return d($o->fs); });
t(function(){ $o=new A; foreach($o as $k=>$v){ if($k==='fs') $o->$k=5; } return d($o->fs); });
t(function(){ $o=new A; $a=(array)$o; $a['fs']=5; $p=new A; foreach($a as $k=>$v){ if($k!=='i') { try{ $p->$k=$v; }catch(Error $e){} } } return d($p->fs); });
t(function(){ $o=(new ReflectionClass('A'))->newInstanceWithoutConstructor(); $o->fs=5; return d($o->fs); });
t(function(){ $o=(new ReflectionClass('A'))->newLazyGhost(function($g){ $g->fs=5; }); return d($o->fs); });
t(function(){ $c=new U1; return d(unserialize(serialize($c))->p); });
t(function(){ $c=new class{ public float|string $p="a"; function __clone(){ $this->p=5; } }; return d((clone $c)->p); });
t(function(){ $c=new U2; return d(unserialize(serialize($c))->p); });
t(function(){ $o=new A; $o->fs=5; return d($o == unserialize(serialize($o)), var_export($o->fs,true)); });
t(function(){ $o=new A; array_walk($o,function(&$v,$k){ if($k==='fs') $v=5; }); return d($o->fs); });
