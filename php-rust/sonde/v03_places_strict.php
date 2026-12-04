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

t(function(){  return s(fn()=>fs(A::$si), fn()=>A::$si); });
t(function(){  return s(fn()=>fs(A::$sfs), fn()=>A::$sfs); });
t(function(){  return s(fn()=>fs(A::$sif), fn()=>A::$sif); });
t(function(){  return s(fn()=>fs(A::$su), fn()=>A::$su); });
t(function(){  return s(fn()=>fs(A::$sni), fn()=>A::$sni); });
t(function(){  return s(fn()=>fl(A::$si), fn()=>A::$si); });
t(function(){  return s(fn()=>af(A::$sif), fn()=>A::$sif); });
t(function(){  return s(fn()=>fl(A::$sni), fn()=>A::$sni); });
t(function(){ $o=new A; $q=new A; return s(fn()=>fs($o->arr[0]), fn()=>$o->arr); });
t(function(){ $o=new A; $q=new A; return s(fn()=>fs($o->arr[5]), fn()=>$o->arr); });
t(function(){ $o=new A; $q=new A; return s(fn()=>fs($o->arr[]), fn()=>$o->arr); });
t(function(){ $o=new A; $q=new A;$o->m=[1,[2]]; return s(fn()=>fs($o->m[1][0]), fn()=>$o->m); });
t(function(){ $o=new A; $q=new A;$o->m=new A; return s(fn()=>fs($o->m->i), fn()=>$o->m->i); });
t(function(){ $o=new A; $q=new A;$o->m=new A; return s(fn()=>fs($o->m->if), fn()=>$o->m->if); });
t(function(){ $o=new A; $q=new A;$o->arr=[new A]; return s(fn()=>fs($o->arr[0]->i), fn()=>$o->arr[0]->i); });
t(function(){ $a=[1,'k'=>2,'x'=>['y'=>3]]; $r=[]; $r[]=fs($a[0]); $r[]=fs($a['x']['y']); return [$r,$a]; });
t(function(){ $a=[PHP_INT_MAX]; fs($a[0]); return $a; });
t(function(){ $GLOBALS['gx']=1; $f=function(){ global $gx; fs($gx); return $gx; }; return [$f(),$GLOBALS['gx']]; });
t(function(){ $f=function(){ static $sv=1; $r=fs($sv); $sv=2; return $r; }; return [$f(),$f()]; });
t(function(){ $o=new A; $GLOBALS['gy']=&$o->i; $f=function(){ global $gy; return fs($gy); }; return s($f, fn()=>$o->i); });
t(function(){ $o=new A; $f=function() use($o){ static $sv; $sv=&$o->i; return fs($sv); }; return s($f, fn()=>$o->i); });
t(function(){ $a=[1]; $b=&$a[0]; $c=$a; fs($c[0]); return [$a,$c]; });
t(function(){ $o=new A; $a=[&$o->i, &$o->if]; return s(function() use(&$a){ return [fs($a[1]), fs($a[0])]; }, fn()=>[$o->i,$o->if]); });
