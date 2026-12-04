<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();var_dump(...$v);return preg_replace('/\s+/',' ',trim(ob_get_clean()));}
class A{ public int $i=1; public float|string $fs="5"; public string $s="s"; public mixed $m=1; public int|float $if=1; public ?A $a=null; public A|float|null $af=null; public float|bool $fb=false; public $u=1;
 static float|string $sfs="5"; static string $ss="s"; static int $si=1; static A|float|null $saf=null; static mixed $sm=1; }
function fs(float|string $x){return $x;} function af(A|float|null $x){return $x;} function rfs(float|string &$x){} function fb(float|bool $x){return $x;}
class H{ public $o; public $arr; static $sarr; }
t(function(){ $a=[new A]; $a[0]->s=&$a[0]->fs; try{$a[0]->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($a[0]->s);} return d($a[0]->s); });
t(function(){ $a=[new A]; $a[0]->s=&$a[0]->fs; try{$a[0]->fs+=1;}catch(\Throwable $e){return get_class($e)." ".d($a[0]->s);} return d($a[0]->s); });
t(function(){ $a=[new A]; $r=&$a[0]->s; $a[0]->fs=&$r; unset($r); try{$a[0]->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($a[0]->s);} return d($a[0]->s); });
t(function(){ $a=["k"=>["j"=>new A]]; $a["k"]["j"]->s=&$a["k"]["j"]->fs; try{$a["k"]["j"]->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($a["k"]["j"]->s);} return d($a["k"]["j"]->s); });
t(function(){ $a=["k"=>["j"=>new A]]; $a["k"]["j"]->s=&$a["k"]["j"]->fs; try{$a["k"]["j"]->fs+=1;}catch(\Throwable $e){return get_class($e)." ".d($a["k"]["j"]->s);} return d($a["k"]["j"]->s); });
t(function(){ $a=["k"=>["j"=>new A]]; $r=&$a["k"]["j"]->s; $a["k"]["j"]->fs=&$r; unset($r); try{$a["k"]["j"]->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($a["k"]["j"]->s);} return d($a["k"]["j"]->s); });
t(function(){ $h=new H; $h->o=new A; $h->o->s=&$h->o->fs; try{$h->o->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($h->o->s);} return d($h->o->s); });
t(function(){ $h=new H; $h->o=new A; $h->o->s=&$h->o->fs; try{$h->o->fs+=1;}catch(\Throwable $e){return get_class($e)." ".d($h->o->s);} return d($h->o->s); });
t(function(){ $h=new H; $h->o=new A; $r=&$h->o->s; $h->o->fs=&$r; unset($r); try{$h->o->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($h->o->s);} return d($h->o->s); });
t(function(){ $h=new H; $h->arr=[new A]; $h->arr[0]->s=&$h->arr[0]->fs; try{$h->arr[0]->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($h->arr[0]->s);} return d($h->arr[0]->s); });
t(function(){ $h=new H; $h->arr=[new A]; $h->arr[0]->s=&$h->arr[0]->fs; try{$h->arr[0]->fs+=1;}catch(\Throwable $e){return get_class($e)." ".d($h->arr[0]->s);} return d($h->arr[0]->s); });
t(function(){ $h=new H; $h->arr=[new A]; $r=&$h->arr[0]->s; $h->arr[0]->fs=&$r; unset($r); try{$h->arr[0]->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($h->arr[0]->s);} return d($h->arr[0]->s); });
t(function(){ $h=new H; $h->o=new H; $h->o->o=new A; $h->o->o->s=&$h->o->o->fs; try{$h->o->o->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($h->o->o->s);} return d($h->o->o->s); });
t(function(){ $h=new H; $h->o=new H; $h->o->o=new A; $h->o->o->s=&$h->o->o->fs; try{$h->o->o->fs+=1;}catch(\Throwable $e){return get_class($e)." ".d($h->o->o->s);} return d($h->o->o->s); });
t(function(){ $h=new H; $h->o=new H; $h->o->o=new A; $r=&$h->o->o->s; $h->o->o->fs=&$r; unset($r); try{$h->o->o->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($h->o->o->s);} return d($h->o->o->s); });
t(function(){ $g=function(){ static $z; return $z??=new A; }; $g()->fs="5"; $g()->s=&$g()->fs; try{$g()->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($g()->s);} return d($g()->s); });
t(function(){ $g=function(){ static $z; return $z??=new A; }; $g()->fs="5"; $g()->s=&$g()->fs; try{$g()->fs+=1;}catch(\Throwable $e){return get_class($e)." ".d($g()->s);} return d($g()->s); });
t(function(){ $g=function(){ static $z; return $z??=new A; }; $g()->fs="5"; $r=&$g()->s; $g()->fs=&$r; unset($r); try{$g()->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($g()->s);} return d($g()->s); });
t(function(){ $h=new ArrayObject([new A]); $h[0]->s=&$h[0]->fs; try{$h[0]->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($h[0]->s);} return d($h[0]->s); });
t(function(){ $h=new ArrayObject([new A]); $h[0]->s=&$h[0]->fs; try{$h[0]->fs+=1;}catch(\Throwable $e){return get_class($e)." ".d($h[0]->s);} return d($h[0]->s); });
t(function(){ $h=new ArrayObject([new A]); $r=&$h[0]->s; $h[0]->fs=&$r; unset($r); try{$h[0]->fs=5;}catch(\Throwable $e){return get_class($e)." ".d($h[0]->s);} return d($h[0]->s); });
t(function(){ H::$sarr=[new A]; H::$sarr[0]->s=&H::$sarr[0]->fs; try{H::$sarr[0]->fs=5;}catch(\Throwable $e){return get_class($e)." ".d(H::$sarr[0]->s);} return d(H::$sarr[0]->s); });
t(function(){ H::$sarr=[new A]; H::$sarr[0]->s=&H::$sarr[0]->fs; try{H::$sarr[0]->fs+=1;}catch(\Throwable $e){return get_class($e)." ".d(H::$sarr[0]->s);} return d(H::$sarr[0]->s); });
t(function(){ H::$sarr=[new A]; $r=&H::$sarr[0]->s; H::$sarr[0]->fs=&$r; unset($r); try{H::$sarr[0]->fs=5;}catch(\Throwable $e){return get_class($e)." ".d(H::$sarr[0]->s);} return d(H::$sarr[0]->s); });
