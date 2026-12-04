<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
class A{ public int $i=1; public int|float $if=1.5; public mixed $m=1.5; public float|string $fs="s"; public A|float|null $af=null; public string $s="s"; public ?float $nf=null; public float $f=1.5; public static float|string $sfs="s"; public static int $si=1; public array $arr=[1,2]; public float|bool $fb=false; public float|array $fa=[]; }
function d(...$v){ob_start();var_dump(...$v);return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
t(function(){ $c=new class{ public float|string $p { set(float|string $v){ $this->p=$v; } } }; $c->p=5; return d($c->p); });
t(function(){ $c=new class{ public float|string $p { set { $this->p=$value; } } }; $c->p=5; return d($c->p); });
t(function(){ $c=new class{ public float|string $p { set => $value; } }; $c->p=5; return d($c->p); });
t(function(){ $c=new class{ public float|string $p { set => 5; } }; $c->p="x"; return d($c->p); });
t(function(){ $c=new class{ public float|string $p { get => 5; } }; return d($c->p); });
t(function(){ $c=new class{ private $b=5; public float|string $p { get => $this->b; set { $this->b=$value; } } }; $c->p=6; return d($c->p); });
t(function(){ $c=new class{ public int $q=1; public float|string $p { set(int|float|string $v){ $this->p=$v; } } }; $c->p=5; return d($c->p); });
t(function(){ $c=new class{ public float|string $p="a" { set => $value; } }; $c->p=5; $c->p.="x"; return d($c->p); });
t(function(){ $c=new class{ public float|string $p=1.5 { set => $value; } }; $c->p+=1; return d($c->p); });
t(function(){ $c=new class{ public float|string $p="5" { set => $value; } }; $c->p++; return d($c->p); });
t(function(){ $c=new class{ public A|float|null $p=null { set => $value; get => $this->p; } }; $c->p=5; return d($c->p); });
