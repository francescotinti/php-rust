<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
class A{ public int $i=1; public int|float $if=1.5; public mixed $m=1.5; public float|string $fs="s"; public A|float|null $af=null; public string $s="s"; public ?float $nf=null; public float $f=1.5; public static float|string $sfs="s"; public static int $si=1; public array $arr=[1,2]; public float|bool $fb=false; public float|array $fa=[]; }
function d(...$v){ob_start();var_dump(...$v);return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
t(function(){ $c=new class{ public float|string $p="a"; function &__get($n){ return $this->p; } function &m(){ return $this->p; } }; $r=&$c->m(); $r=5; return d($c->p); });
t(function(){ $c=new class{ private float|string $p="a"; function &__get($n){ return $this->p; } function g(){ return $this->p; } }; $r=&$c->p; $r=5; return d($c->g()); });
t(function(){ $c=new class{ private float|string $p="a"; function &__get($n){ return $this->p; } function g(){ return $this->p; } }; $c->p=5; return d($c->g()); });
t(function(){ $c=new class{ private float|string $p="a"; function __set($n,$v){ $this->p=$v; } function g(){ return $this->p; } }; $c->p=5; return d($c->g()); });
t(function(){ $o=new A; preg_match('/a/','a',$o->fa); return d($o->fa); });
t(function(){ $o=new A; preg_match('/a/','a',$o->fs); return d($o->fs); });
t(function(){ $o=new A; str_replace('a','b','aa',$o->fs); return d($o->fs); });
t(function(){ $o=new A; str_replace('a','b','aa',$o->af); return d($o->af); });
t(function(){ $o=new A; settype($o->fs,'integer'); return d($o->fs); });
t(function(){ $o=new A; $o->fs=1.5; settype($o->fs,'int'); return d($o->fs); });
t(function(){ $o=new A; sscanf("12","%d",$o->fs); return d($o->fs); });
t(function(){ $o=new A; $o->fa=[3,1,2]; sort($o->fa); return d($o->fa); });
t(function(){ $o=new A; $o->fa=[3,1,2]; array_push($o->fa,5); return d($o->fa); });
t(function(){ $o=new A; similar_text("ab","ab",$o->fs); return d($o->fs); });
t(function(){ $o=new A; similar_text("ab","ab",$o->i); return d($o->i); });
t(function(){ $o=new A; $r=&$o->fs; str_replace('a','b','aa',$r); return d($o->fs); });
t(function(){ $o=new A; exec('true',$o->fa,$o->fs); return d($o->fs); });
t(function(){ $o=new A; getimagesizefromstring("x",$o->fa); return d($o->fa); });
t(function(){ $o=new A; $o->arr=[3,1]; array_walk($o->arr,function(float|string &$v){ }); return d($o->arr); });
t(function(){ $o=new A; $o->fa=[3,1]; array_walk($o->fa,function(&$v){ $v=5; }); return d($o->fa); });
t(function(){ $o=new A; openssl_random_pseudo_bytes(1,$o->fb); return d($o->fb); });
t(function(){ $o=new A; preg_replace('/a/','b','aa',-1,$o->fs); return d($o->fs); });
t(function(){ $o=new A; mb_parse_str("a=1",$o->fa); return d($o->fa); });
t(function(){ $o=new A; $r=&$o->fb; $r=is_callable('strlen',false,$o->fs); return d($o->fs,$o->fb); });
