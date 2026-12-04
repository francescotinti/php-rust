<?php declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
class A{ public int $i=1; public int|float $if=1.5; public mixed $m=1.5; public float|string $fs="s"; public A|float|null $af=null; public string $s="s"; public ?float $nf=null; public float $f=1.5; public static float|string $sfs="s"; public static int $si=1; public array $arr=[1,2]; public float|bool $fb=false; public float|array $fa=[]; }
function d(...$v){ob_start();var_dump(...$v);return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
t(function(){ $o=new A; $a=[5]; foreach($a as &$o->fs){} return d($o->fs,$a); });
t(function(){ $o=new A; $r=&$o->fs; foreach([5,6] as $r){} return d($o->fs); });
t(function(){ $o=new A; $o->fa=[1,2]; foreach($o->fa as &$v){ $v=5; } unset($v); return d($o->fa); });
t(function(){ $o=new A; $o->arr=[1]; $r=&$o->arr[0]; $r=5; return d($o->arr); });
t(function(){ $o=new A; $a=[5]; [&$o->fs]=$a; return d($o->fs,$a); });
t(function(){ $o=new A; $r=&$o->fs; [$r]=[5]; return d($o->fs); });
t(function(){ $o=new A; $a=[5]; $r=&$o->fs; ['k'=>$r]=['k'=>5]; return d($o->fs); });
t(function(){ $o=new A; $f=function() use($o){ static $s; $s=&$o->fs; $s=5; return d($o->fs); }; return $f(); });
t(function(){ global $G; $o=new A; $G=&$o->fs; $h=function(){ global $G; $G=5; }; $h(); return d($o->fs); });
t(function(){ $o=new A; $r=&$o->fs; $f=function() use(&$r){ $r=5; }; $f(); return d($o->fs); });
t(function(){ $o=new A; $f=function() use(&$o){ $o->fs=5; }; $f(); return d($o->fs); });
t(function(){ $o=new A; $x=5; $o->fs=&$x; return d($o->fs,$x); });
t(function(){ $o=new A; $x="a"; $o->fs=&$x; $x=5; return d($o->fs,$x); });
t(function(){ $o=new A; $x=5; $o->af=&$x; return d($o->af,$x); });
t(function(){ $o=new A; $x=1.5; $o->fs=&$x; $x=5; return d($o->fs,$x); });
t(function(){ $o=new A; $r=&$o->fs; $r+=0; $r="5"; $r++; return d($o->fs); });
t(function(){ $o=new A; $r=&$o->fs; $r=1.5; $r=(int)$r; return d($o->fs); });
t(function(){ $o=new A; $a=['x'=>&$o->fs]; $a['x']=5; return d($o->fs); });
t(function(){ $o=new A; $a=[&$o->fs]; $b=$a; $b[0]=5; return d($o->fs); });
t(function(){ $o=new A; $r=&$o->i; $o->fs=$r; return d($o->fs,$o->i); });
t(function(){ $o=new A; $o->fs=&$o->i; return d($o->fs,$o->i); });
t(function(){ $o=new A; $q=new A; $q->fs=1.5; $o->fs=&$q->fs; $q->fs=5; return d($o->fs,$q->fs); });
t(function(){ $x=5; A::$sfs=&$x; return d(A::$sfs,$x); });
t(function(){ $r=&A::$sfs; $r=5; return d(A::$sfs); });
t(function(){ $o=new A; $r=&$o->fs; unset($o); $r=5; return d($r); });
