<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x)var_dump($x);return preg_replace(['/\s+/','/\)#\d+ /'],[' ',') '],trim(ob_get_clean()));}
function fail(callable $g){try{$g();return "noerr";}catch(\Throwable $e){return get_class($e).":".$e->getMessage();}}
class A { public float|string $fs="5"; public self|float|null $af=null; public string $s="s"; public int $i=1; public ?A $o=null; public array $arr=[]; public $any=null; }
function mk(){ $a=new A; $a->o=new A; $a->o->o=new A; return $a; }
class H implements ArrayAccess { public $d=[]; function offsetExists($k):bool{return isset($this->d[$k]);} function offsetGet($k):mixed{return $this->d[$k];} function offsetSet($k,$v):void{ if($k===null)$this->d[]=$v; else $this->d[$k]=$v;} function offsetUnset($k):void{unset($this->d[$k]);} }

t(function(){ $o=mk(); [$o->o->fs,$o->o->af]=[5,6]; return d($o->o->fs,$o->o->af); });
t(function(){ $o=mk(); [$o->fs,$o->af]=[5,6]; return d($o->fs,$o->af); });
t(function(){ $o=mk(); ['a'=>$o->fs,'b'=>$o->o->af]=['a'=>5,'b'=>6]; list('a'=>$o->o->o->fs)=['a'=>7]; return d($o->fs,$o->o->af,$o->o->o->fs); });
t(function(){ $o=mk(); [$x,[$o->fs,[$o->o->af]]]=[1,[5,[6]]]; return d($o->fs,$o->o->af); });
t(function(){ $o=mk(); $e=fail(function() use($o){ [$o->fs,$o->s,$o->af]=[5,6,7]; }); return d($e,$o->fs,$o->s,$o->af); });
t(function(){ $o=mk(); $e=fail(function() use($o){ [$o->o->fs,$o->o->s,$o->o->af]=[5,6,7]; }); return d($e,$o->o->fs,$o->o->s,$o->o->af); });
t(function(){ $o=mk(); foreach([5,6] as $o->o->fs){} foreach([7] as $o->af){} return d($o->o->fs,$o->af); });
t(function(){ $o=mk(); foreach([5,6] as $o->fs){} foreach([[7,8]] as [$o->af,$o->o->fs]){} return d($o->fs,$o->af,$o->o->fs); });
t(function(){ $o=mk(); foreach([1=>5] as $o->i=>$o->o->fs){} foreach([5=>"v"] as $o->o->af=>$v){} return d($o->i,$o->o->fs,$o->o->af); });
t(function(){ $o=mk(); $e=fail(function() use($o){ foreach([5=>"v"] as $o->fs=>$v){} }); $e2=fail(function() use($o){ foreach([5] as $o->o->s){} }); return d($e,$e2,$o->fs,$o->o->s); });
t(function(){ $o=mk(); $arr=[5,6]; $e=fail(function() use($o,&$arr){ foreach($arr as &$o->o->fs){} }); return d($e,$o->o->fs,$arr); });
t(function(){ $o=mk(); $arr=[5,6]; $e=fail(function() use($o,&$arr){ foreach($arr as &$o->af){} }); return d($e,$o->af,$arr); });
t(function(){ $o=mk(); $arr=[5.5,"s"]; $e=fail(function() use($o,&$arr){ foreach($arr as &$o->o->fs){} }); $e2=fail(function() use($o){ $o->o->fs=5; }); return d($e,$e2,$o->o->fs,$arr); });
t(function(){ $o=mk(); $arr=[5,6]; $e=fail(function() use($o,&$arr){ [&$o->fs,&$o->o->af]=$arr; }); return d($e,$o->fs,$o->o->af,$arr); });
t(function(){ $o=mk(); $o->fs="a"; $o->af=1.5; $e=fail(function() use($o){ [$o->fs,$o->af]=[$o->af,$o->fs]; }); return d($e,$o->fs,$o->af); });
t(function(){ $o=mk(); $o->arr=[new A,new A]; [$o->arr[0]->fs,$o->arr[1]->af]=[5,6]; foreach([7] as $o->arr[1]->fs){} return d($o->arr[0]->fs,$o->arr[1]->af,$o->arr[1]->fs); });
t(function(){ $o=mk(); $h=new H; $h[0]=new A; $e=fail(function() use($h){ [$h[0]->fs]=[5]; }); [$o->o->af]=[6]; $e2=fail(function() use($h){ foreach([5] as $h[0]->af){} }); foreach([5] as $o->o->fs){} return d($e,$e2,$o->o->af,$o->o->fs); });
t(function(){ $o=mk(); $n='fs'; [$o->$n,$o->o->$n]=[5,6]; foreach([7] as $o->o->o->$n){} return d($o->fs,$o->o->fs,$o->o->o->fs); });
t(function(){ $o=mk(); $o->o->s=&$o->o->fs; $e=fail(function() use($o){ [$o->o->fs]=[5]; }); $e2=fail(function() use($o){ foreach([5] as $o->o->fs){} }); return d($e,$e2,$o->o->s); });
t(function(){ $o=mk(); $o->fs=$o->o->fs=$o->o->o->fs=5; $o->af??=6; $o->o->af??=7; return d($o->fs,$o->o->fs,$o->o->o->fs,$o->af,$o->o->af); });
