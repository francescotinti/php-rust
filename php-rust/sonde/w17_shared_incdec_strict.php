<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
class A{ public int $i=1; public int|float $if=1.5; public mixed $m=1.5; public float|string $fs="s"; public A|float|null $af=null; public string $s="s"; public ?float $nf=null; public float $f=1.5; public static float|string $sfs="s"; public static int $si=1; public array $arr=[1,2]; public float|bool $fb=false; public float|array $fa=[]; }
function d(...$v){ob_start();var_dump(...$v);return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
t(function(){ $o=new A; $q=new A; $o->fs="5"; $q->m=&$o->fs; $o->fs++; return d($o->fs,$q->m); });
t(function(){ $o=new A; $q=new A; $o->fs="5"; $q->m=&$o->fs; $o->fs+=1; return d($o->fs,$q->m); });
t(function(){ $o=new A; $q=new A; $o->fs="5"; $q->m=&$o->fs; $o->fs--; return d($o->fs,$q->m); });
t(function(){ $o=new A; $q=new A; $o->fs="5"; $q->m=&$o->fs; ++$o->fs; return d($o->fs,$q->m); });
t(function(){ $o=new A; $q=new A; $o->fs="5"; $q->s=&$o->fs; $o->fs++; return d($o->fs,$q->s); });
t(function(){ $o=new A; $q=new A; $o->fs="5"; $q->s=&$o->fs; $o->fs+=1; return d($o->fs,$q->s); });
t(function(){ $o=new A; $q=new A; $o->fs="5"; $q->s=&$o->fs; $o->fs*=2; return d($o->fs,$q->s); });
t(function(){ $o=new A; $q=new A; $o->fs="5"; $o->fs=&$q->s; $q->s="5"; $o->fs++; return d($o->fs,$q->s); });
t(function(){ $o=new A; $q=new A; $o->fs="5"; $q->s=&$o->fs; try{ $o->fs++; }catch(TypeError $e){ echo "E "; } return d($o->fs,$q->s); });
t(function(){ $o=new A; $q=new A; $q->m=&$o->af; $o->af++; return d($o->af,$q->m); });
t(function(){ $o=new A; $q=new A; $q->m=&$o->af; $o->af+=1; return d($o->af,$q->m); });
t(function(){ $o=new A; $q=new A; $q->m=&$o->af; $o->af=5; return d($o->af,$q->m); });
t(function(){ $o=new A; $q=new A; $o->fs="5"; $q->fs=&$o->fs; $o->fs++; return d($o->fs,$q->fs); });
t(function(){ $o=new A; $q=new A; $o->fs="5"; $q->m=&$o->fs; $x=$o->fs++; return d($x,$o->fs,$q->m); });
t(function(){ $o=new A; $q=new A; $o->fs="5"; $q->m=&$o->fs; $n='fs'; $o->$n++; return d($o->fs,$q->m); });
t(function(){ $o=new A; $q=new A; $o->fs="5"; $q->m=&$o->fs; $o->fs%=3; return d($o->fs,$q->m); });
t(function(){ $o=new A; $q=new A; $o->fs="5"; $q->m=&$o->fs; $o->fs??=1; $o->fs=-$o->fs; return d($o->fs,$q->m); });
t(function(){ $o=new A; $q=new A; $o->fs="5"; $q->s=&$o->fs; $o->fs=(int)$o->fs; return d($o->fs,$q->s); });
t(function(){ $o=new A; $q=new A; $o->fs="5"; $q->s=&$o->fs; [$o->fs]=[5]; return d($o->fs,$q->s); });
t(function(){ $o=new A; $q=new A; $o->fs="5"; $q->s=&$o->fs; foreach([5] as $o->fs){} return d($o->fs,$q->s); });
t(function(){ $o=new A; $q=new A; $o->fs="5"; $q->s=&$o->fs; $n='fs'; $o->$n=5; return d($o->fs,$q->s); });
t(function(){ $o=new A; $q=new A; $o->fs="5"; $q->s=&$o->fs; $p=clone($o,['fs'=>5]); return d($p->fs,$q->s); });
t(function(){ $o=new A; $q=new A; $o->fs="5"; $q->s=&$o->fs; $c=function(){ $this->fs=5; }; $c->call($o); return d($o->fs,$q->s); });
t(function(){ $o=new A; $q=new A; $o->fs="5"; $q->s=&$o->fs; (new ReflectionProperty('A','fs'))->setValue($o,5); return d($o->fs,$q->s); });
t(function(){ $c=new class{ public float|string $p="5"; public string $s="x"; function m(){ $this->s=&$this->p; $this->p++; return d($this->p,$this->s); } }; return $c->m(); });
t(function(){ $o=new A; $q=new A; $o->fs="5"; $q->m=&$o->fs; $q->m++; $q->m+=1; return d($o->fs,$q->m); });
