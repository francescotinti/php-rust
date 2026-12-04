<?php
declare(strict_types=1);
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x)var_dump($x);return preg_replace(['/\s+/','/\)#\d+ /'],[' ',') '],trim(ob_get_clean()));}
function fail(callable $g){try{$g();return "noerr";}catch(\Throwable $e){return get_class($e).":".$e->getMessage();}}
class A { public float|string $fs="5"; public self|float|null $af=null; public string $s="s"; public int $i=1; public ?A $o=null; public array $arr=[]; public $any=null; }
function mk(){ $a=new A; $a->o=new A; $a->o->o=new A; return $a; }
class H implements ArrayAccess { public $d=[]; function offsetExists($k):bool{return isset($this->d[$k]);} function offsetGet($k):mixed{return $this->d[$k];} function offsetSet($k,$v):void{ if($k===null)$this->d[]=$v; else $this->d[$k]=$v;} function offsetUnset($k):void{unset($this->d[$k]);} }

class M { public A $x; public static ?A $so=null; public static array $sa=[];
 function __construct(){ $this->x=new A; $this->x->o=new A; }
 function w($v){ $this->x->fs=$v; return $this->x->fs; }
 function wc($v){ $f=function() use($v){ $this->x->af=$v; $this->x->o->fs=$v; }; $f(); return d($this->x->af,$this->x->o->fs); }
 function ws($v){ $f=static function($m) use($v){ $m->x->fs=$v; $m->x->o->af=$v; }; $f($this); return d($this->x->fs,$this->x->o->af); }
 static function st($v){ static::$so=new A; self::$sa=[new A]; static::$so->fs=$v; self::$sa[0]->af=$v; static::$so->o=new A; static::$so->o->fs=$v; return d(static::$so->fs,self::$sa[0]->af,static::$so->o->fs); }
 static function stsh($v){ self::$so=new A; self::$so->s=&self::$so->fs; $e=fail(function() use($v){ self::$so->fs=$v; }); return d($e,self::$so->s); }
}
function ret(A $a){ return $a; }
t(function(){ $a=mk(); $a->o->o->fs=5; $a->o->af=6; return d($a->o->o->fs,$a->o->af); });
t(function(){ $a=mk(); $a->arr[0]=new A; $a->arr[0]->fs=5; $a->arr[0]->af=6; return d($a->arr[0]->fs,$a->arr[0]->af); });
t(function(){ $x=[[0,new A]]; $x[0][1]->fs=5; $x[0][1]->af=6; return d($x[0][1]->fs,$x[0][1]->af); });
t(function(){ $a=mk(); $a->o->s=&$a->o->fs; $e=fail(function() use($a){ $a->o->fs=5; }); return d($e,$a->o->s,$a->o->fs); });
t(function(){ $a=mk(); $a->arr[0]=new A; $a->arr[0]->s=&$a->arr[0]->fs; $e=fail(function() use($a){ $a->arr[0]->fs=5; }); return d($e,$a->arr[0]->s); });
t(function(){ $m=new M; return d($m->w(5),$m->wc(6),$m->ws(7)); });
t(function(){ return M::st(5); });
t(function(){ return M::stsh(5); });
t(function(){ $a=mk(); ret($a)->fs=5; ret($a)->o->af=6; ret($a->o)->o->fs=7; return d($a->fs,$a->o->af,$a->o->o->fs); });
t(function(){ $a=mk(); $r=1; $c=clone $a; $c->fs=5; $c->o->af=7; return d($r,$a->fs,$c->fs,$a->o->af); });
t(function(){ $a=mk(); $n=null; $x=$n?->fs; $a->o->fs=5; $y=$a?->o?->fs; $z=$a->o->o->o?->fs; return d($x,$y,$z); });
t(function(){ $a=new A; $e=fail(function() use($a){ $a->o->fs=5; }); return d($e,$a->o); });
t(function(){ $a=mk(); $e=[]; foreach([[1],1.5,"5",true,null,new A] as $v){ $e[]=fail(function() use($a,$v){ $a->o->fs=$v; }); } return d($e,$a->o->fs); });
t(function(){ $a=mk(); $e=[]; foreach([[1],1.5,"5",true,null,new A,5] as $v){ $e[]=fail(function() use($a,$v){ $a->o->af=$v; }); } return d($e,$a->o->af); });
t(function(){ $a=mk(); $e=[]; foreach([5,5.0,"5",true] as $v){ $e[]=fail(function() use($a,$v){ $a->o->s=$v; }); $e[]=fail(function() use($a,$v){ $a->o->i=$v; }); } return d($e,$a->o->s,$a->o->i); });
t(function(){ $a=mk(); $n='fs'; $m='o'; $a->o->$n=5; $a->{$m}->{'af'}=6; $a->$m->$m->$n=7; return d($a->o->fs,$a->o->af,$a->o->o->fs); });
t(function(){ $a=mk(); $v=5; $r=&$v; $a->o->fs=$r; $a->o->af=$r; $v=9; return d($a->o->fs,$a->o->af,$v); });
t(function(){ $a=mk(); $a->o->fs.="x"; $e=fail(function() use($a){ $a->o->o->fs++; }); $e2=fail(function() use($a){ $a->o->o->fs+=1; }); return d($a->o->fs,$e,$e2,$a->o->o->fs); });
t(function(){ $a=mk(); $b=$a->o; $c=&$a->o; $b->fs=5; $c->af=6; $c->o->fs=7; return d($a->o->fs,$a->o->af,$a->o->o->fs); });
t(function(){ $a=mk(); $x=$a->o->fs=5; $y=$a->o->af=$a->o->o->fs=6; return d($x,$y,$a->o->fs,$a->o->af,$a->o->o->fs); });
t(function(){ $a=mk(); $a->any=['k'=>['j'=>new A]]; $a->any['k']['j']->fs=5; $a->any['k']['j']->o=new A; $a->any['k']['j']->o->af=6; return d($a->any['k']['j']->fs,$a->any['k']['j']->o->af); });
t(function(){ $a=mk(); $a->any=new stdClass; $a->any->q=new A; $a->any->q->fs=5; $a->any->dyn=5; return d($a->any->q->fs,$a->any->dyn); });
