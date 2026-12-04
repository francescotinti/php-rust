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

t(function(){ $x=1; $c=function() use(&$x){ return fs($x); }; return [$c(),$x]; });
t(function(){ $o=new A; $x=&$o->i; $c=function() use(&$x){ return fs($x); }; return s($c, fn()=>$o->i); });
t(function(){ $o=new A; $x=&$o->if; $c=function() use(&$x){ return fs($x); }; return s($c, fn()=>$o->if); });
t(function(){ $o=new A; $q=new A; return s(fn()=>$o->mfs($q->i), fn()=>$q->i); });
t(function(){ $o=new A; $q=new A; return s(fn()=>$o->mfs($q->if), fn()=>$q->if); });
t(function(){ $o=new A; $q=new A; return s(fn()=>A::sfs($q->i), fn()=>$q->i); });
t(function(){ $o=new A; $q=new A; return s(fn()=>A::sfs($q->if), fn()=>$q->if); });
t(function(){ $o=new A; $q=new A;$f="fs"; return s(fn()=>$f($q->i), fn()=>$q->i); });
t(function(){ $o=new A; $q=new A;$f="fs"; return s(fn()=>$f($q->if), fn()=>$q->if); });
t(function(){ $o=new A; $q=new A;$f=fs(...); return s(fn()=>$f($q->i), fn()=>$q->i); });
t(function(){ $o=new A; $q=new A;$f=fs(...); return s(fn()=>$f($q->if), fn()=>$q->if); });
t(function(){ $o=new A; $q=new A; return s(fn()=>call_user_func_array('fs',[&$q->i]), fn()=>$q->i); });
t(function(){ $o=new A; $q=new A; return s(fn()=>call_user_func_array('fs',[&$q->if]), fn()=>$q->if); });
t(function(){ $o=new A; $q=new A; return s(fn()=>fs(x: $q->i), fn()=>$q->i); });
t(function(){ $o=new A; $q=new A; return s(fn()=>fs(x: $q->if), fn()=>$q->if); });
t(function(){ $o=new A; $q=new A;$f=function(float|string &$x){return $x;}; return s(fn()=>$f($q->i), fn()=>$q->i); });
t(function(){ $o=new A; $q=new A;$f=function(float|string &$x){return $x;}; return s(fn()=>$f($q->if), fn()=>$q->if); });
t(function(){ $o=new A; $q=new A;$f=[$o,"mfs"]; return s(fn()=>$f($q->i), fn()=>$q->i); });
t(function(){ $o=new A; $q=new A;$f=[$o,"mfs"]; return s(fn()=>$f($q->m), fn()=>$q->m); });
t(function(){ $o=new A; $q=new A; return s(fn()=>(new ReflectionFunction('fs'))->invokeArgs([&$q->i]), fn()=>$q->i); });
t(function(){ $o=new A; $q=new A; return s(fn()=>(new ReflectionFunction('fs'))->invokeArgs([&$q->if]), fn()=>$q->if); });
t(function(){ $o=new A; $q=new A; return s(fn()=>array_map('fs',[1,2]), fn()=>1); });
t(function(){ $a=[1,2]; array_walk($a,function(float|string &$v){}); return $a; });
t(function(){ $o=new A; return s(fn()=>array_walk($o->arr,function(float|string &$v){}), fn()=>$o->arr); });
t(function(){ $o=new A; $a=[&$o->i]; return s(function() use(&$a){ return array_walk($a,function(float|string &$v){}); }, fn()=>$o->i); });
