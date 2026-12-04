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

t(function(){ $o=new A; $q=new A; return s(fn()=>settype($o->i,'float'), fn()=>$o->i); });
t(function(){ $o=new A; $q=new A; return s(fn()=>settype($o->if,'float'), fn()=>$o->if); });
t(function(){ $o=new A; $q=new A; return s(fn()=>settype($o->f,'int'), fn()=>$o->f); });
t(function(){ $o=new A; $q=new A; return s(fn()=>settype($o->fs,'int'), fn()=>$o->fs); });
t(function(){ $o=new A; $q=new A; return s(fn()=>settype($o->af,'int'), fn()=>$o->af); });
t(function(){ $o=new A; $q=new A; return s(fn()=>sort($o->arr), fn()=>$o->arr); });
t(function(){ $o=new A; $q=new A; return s(fn()=>preg_match('/a/','a',$o->arr), fn()=>$o->arr); });
t(function(){ $o=new A; $q=new A; return s(fn()=>preg_match('/a/','a',$o->i), fn()=>$o->i); });
t(function(){ $o=new A; $q=new A; return s(fn()=>array_push($o->arr,1), fn()=>$o->arr); });
t(function(){ $o=new A; $q=new A; return s(fn()=>str_replace('a','b','aaa',$o->f), fn()=>$o->f); });
t(function(){ $o=new A; $q=new A; return s(fn()=>str_replace('a','b','aaa',$o->fs), fn()=>$o->fs); });
t(function(){ $o=new A; $q=new A; return s(fn()=>str_replace('a','b','aaa',$o->af), fn()=>$o->af); });
t(function(){ $o=new A; $q=new A; return s(fn()=>str_replace('a','b','aaa',$o->s), fn()=>$o->s); });
t(function(){ $o=new A; $q=new A; return s(fn()=>str_replace('a','b','aaa',$o->if), fn()=>$o->if); });
t(function(){ $o=new A; $q=new A; return s(fn()=>similar_text('World','Word',$o->i), fn()=>$o->i); });
t(function(){ $o=new A; $q=new A; return s(fn()=>similar_text('World','Word',$o->fs), fn()=>$o->fs); });
t(function(){ $o=new A; $q=new A; return s(fn()=>preg_match_all('/a/','aa',$m,0,0)+preg_replace('/a/','b','aa',-1,$o->fs), fn()=>$o->fs); });
t(function(){ $o=new A; $q=new A; return s(fn()=>is_callable('strlen',false,$o->fs), fn()=>$o->fs); });
t(function(){ $o=new A; $q=new A; return s(fn()=>parse_str('a=1',$o->arr), fn()=>$o->arr); });
t(function(){ $o=new A; return s(function() use($o){ $r=&$o->f; $r=5; return $r; }, fn()=>$o->f); });
t(function(){ $o=new A; return s(function() use($o){ $r=&$o->fs; $r=5; return $r; }, fn()=>$o->fs); });
t(function(){ $o=new A; return s(function() use($o){ $r=&$o->af; $r=5; return $r; }, fn()=>$o->af); });
t(function(){ $o=new A; return s(function() use($o){ $r=&$o->fs; $r=PHP_INT_MAX; return $r; }, fn()=>$o->fs); });
t(function(){ $o=new A; return s(function() use($o){ $r=&$o->af; $r=2**53+1; return $r; }, fn()=>$o->af); });
t(function(){ $o=new A; return s(function() use($o){ $r=&$o->if; $r=5; return $r; }, fn()=>$o->if); });
t(function(){ $o=new A; return s(function() use($o){ $r=&$o->fs; $r=true; return $r; }, fn()=>$o->fs); });
t(function(){ $o=new A; return s(function() use($o){ $r=&$o->f; $r="5"; return $r; }, fn()=>$o->f); });
t(function(){ $o=new A; return s(function() use($o){ $r=&$o->af; $r="5"; return $r; }, fn()=>$o->af); });
t(function(){ $o=new A; $q=new A; return s(function() use($o,$q){ $r=&$o->fs; $q->if=&$r; $r=5; return $r; }, fn()=>[$o->fs,$q->if]); });
t(function(){ $o=new A; $q=new A; return s(function() use($o,$q){ $r=&$o->if; $q->fs=&$r; $r=5; return $r; }, fn()=>[$o->if,$q->fs]); });
t(function(){ $o=new A; return s(function() use($o){ $r=&$o->fs; $r=1; $r++; $r+=1; return $r; }, fn()=>$o->fs); });
t(function(){ $o=new A; return s(function() use($o){ $o->fs=1; $o->fs++; return $o->fs; }, fn()=>$o->fs); });
t(function(){ return s(function(){ A::$sfs=7; $r=&A::$sfs; $r=8; return $r; }, fn()=>A::$sfs); });
