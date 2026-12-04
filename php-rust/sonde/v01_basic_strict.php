<?php
declare(strict_types=1);

function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function s(callable $f, callable $g){ try{$r=$f();$m='ok '.(is_object($r)?get_class($r):var_export($r,true));}catch(\Throwable $e){$m=get_class($e).': '.$e->getMessage();} try{$st=var_export($g(),true);}catch(\Throwable $e){$st='ST-'.get_class($e).$e->getMessage();} return str_replace(["\n","  "],'',$m.' | '.$st);}
class A{ public int $i=1; public ?int $ni=1; public int|string $is=1; public float $f=1.5; public float|string $fs="s"; public A|float|null $af=null; public int|float $if=1; public mixed $m=1; public $u=1; public string $s="5"; public bool $b=true; public array $arr=[1,2];
 public static int $si=1; public static float|string $sfs="s"; public static int|float $sif=1; public static $su=1; public static ?int $sni=1;
 public function mfs(float|string &$x){return $x;} public static function sfs(float|string &$x){return $x;} }
function fs(float|string &$x){return $x;}
function af(A|float|null &$x){return $x;}
function fl(float &$x){return $x;}
function fb(float|bool &$x){return $x;}
function nf(?float &$x){return $x;}

t(function(){ $o=new A; $q=new A; return s(fn()=>fs($o->i), fn()=>$o->i); });
t(function(){ $o=new A; $q=new A; return s(fn()=>fs($o->ni), fn()=>$o->ni); });
t(function(){ $o=new A; $q=new A; return s(fn()=>fs($o->is), fn()=>$o->is); });
t(function(){ $o=new A; $q=new A; return s(fn()=>fs($o->if), fn()=>$o->if); });
t(function(){ $o=new A; $q=new A; return s(fn()=>fs($o->m), fn()=>$o->m); });
t(function(){ $o=new A; $q=new A; return s(fn()=>fs($o->u), fn()=>$o->u); });
t(function(){ $o=new A; $q=new A; return s(fn()=>fs($o->s), fn()=>$o->s); });
t(function(){ $o=new A; $q=new A; return s(fn()=>fs($o->b), fn()=>$o->b); });
t(function(){ $o=new A; $q=new A; return s(fn()=>fs($o->af), fn()=>$o->af); });
t(function(){ $o=new A; $q=new A; return s(fn()=>fs($o->f), fn()=>$o->f); });
t(function(){ $o=new A; $q=new A; return s(fn()=>fs($o->fs), fn()=>$o->fs); });
t(function(){ $o=new A; $q=new A; return s(fn()=>fl($o->i), fn()=>$o->i); });
t(function(){ $o=new A; $q=new A; return s(fn()=>fl($o->if), fn()=>$o->if); });
t(function(){ $o=new A; $q=new A; return s(fn()=>fl($o->m), fn()=>$o->m); });
t(function(){ $o=new A; $q=new A; return s(fn()=>fl($o->u), fn()=>$o->u); });
t(function(){ $o=new A; $q=new A; return s(fn()=>fl($o->is), fn()=>$o->is); });
t(function(){ $o=new A; $q=new A; return s(fn()=>fl($o->ni), fn()=>$o->ni); });
t(function(){ $o=new A; $q=new A; return s(fn()=>af($o->i), fn()=>$o->i); });
t(function(){ $o=new A; $q=new A; return s(fn()=>af($o->if), fn()=>$o->if); });
t(function(){ $o=new A; $q=new A; return s(fn()=>af($o->m), fn()=>$o->m); });
t(function(){ $o=new A; $q=new A; return s(fn()=>af($o->ni), fn()=>$o->ni); });
t(function(){ $o=new A; $q=new A; return s(fn()=>fb($o->i), fn()=>$o->i); });
t(function(){ $o=new A; $q=new A; return s(fn()=>fb($o->b), fn()=>$o->b); });
t(function(){ $o=new A; $q=new A; return s(fn()=>fb($o->if), fn()=>$o->if); });
t(function(){ $o=new A; $q=new A; return s(fn()=>nf($o->i), fn()=>$o->i); });
t(function(){ $o=new A; $q=new A; return s(fn()=>nf($o->ni), fn()=>$o->ni); });
t(function(){ $o=new A; $q=new A; return s(fn()=>nf($o->m), fn()=>$o->m); });
