<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x)var_dump($x);return preg_replace(['/\s+/','/\)#\d+ /'],[' ',') '],trim(ob_get_clean()));}
function fail(callable $g){try{$g();return "noerr";}catch(\Throwable $e){return get_class($e).":".$e->getMessage();}}

class SL { public $a; public $b; public $c; private $p=1; protected $q=2; function __sleep(){ return ['a','b','c','p','q']; } function setp(&$r){ $this->p=&$r; } }
class SE { public $a; public $b; public $c; function __serialize(): array { return ['a'=>&$this->a,'b'=>&$this->b,'c'=>$this->c]; } function __unserialize(array $d): void { $this->a=&$d['a']; $this->b=&$d['b']; $this->c=$d['c']; } }
class PL { public $a; public $b; public $c; }
class TMP { public $v; function __construct($v){ $this->v=$v; } function __serialize(): array { $x=$this->v; $y=[$this->v]; return ['x'=>&$x,'y'=>&$y]; } function __unserialize(array $d): void { $this->v=$d; } }
function rt($x){ $s=serialize($x); $u=unserialize($s); return d($s,$u); }

class SZ implements Serializable { public $a; public $b; function serialize(){ return serialize([&$this->a,&$this->a,$this->b]); } function unserialize($d){ [$this->a,,$this->b]=unserialize($d); } }
class RE { public $a; public $inner; function __sleep(){ $this->inner=serialize($this->a); return ['a','inner']; } }
class EX { public $a; public static $thr=true; function __serialize(): array { if(self::$thr) throw new \RuntimeException("ser-boom"); return ['a'=>$this->a]; } }
t(function(){ $o=new SE; $o->a=1; $o->b=2; return rt($o); });
t(function(){ $o=new SE; $o->a=1; $o->b=&$o->a; return rt($o); });
t(function(){ $o=new SE; $o->a=1; $o->b=&$o->a; $u=unserialize(serialize($o)); $u->a=7; return d($u->b); });
t(function(){ $a=[new TMP(1),new TMP(2),new TMP(3)]; return rt($a); });
t(function(){ $a=[]; for($i=0;$i<12;$i++) $a[]=new TMP("v$i"); return d(serialize($a)); });
t(function(){ $a=[new TMP([1]),new TMP([2,3]),new TMP(new TMP(4)),new TMP(5)]; return rt($a); });
t(function(){ $o=new SL; $o->a=new TMP(1); $o->b=new TMP(2); $o->c=[new TMP(3),new TMP(4)]; return rt($o); });
t(function(){ $o=new SE; $o->a=new TMP("x"); $o->b=new TMP("y"); $o->c=new TMP("z"); return rt($o); });
t(function(){ $x=1; $o=new SE; $o->a=&$x; $o2=new SE; $o2->a=&$x; return rt([$o,$o2]); });
t(function(){ $o=new SE; $o->a=[1]; $o->b=&$o->a; $o->c=$o; return rt($o); });
t(function(){ $o=new SZ; $o->a=1; $o->b="b"; return rt($o); });
t(function(){ $o=new SZ; $o->a=1; $w=new SL; $w->a=$o; $w->b=&$w->a; return rt($w); });
t(function(){ $o=new RE; $x=1; $o->a=[&$x,&$x]; return rt($o); });
t(function(){ $o=new RE; $o->a=new SL; $o->a->a=1; $o->a->b=&$o->a->a; return rt($o); });
t(function(){ EX::$thr=true; $e=new EX; $e->a=1; $w=new SL; $x=1; $w->a=&$x; $w->b=&$x; $w->c=$e; $r=fail(function() use($w){ serialize($w); }); EX::$thr=false; return d($r,serialize($w)); });
t(function(){ EX::$thr=true; $e=new EX; $r=fail(function() use($e){ serialize([1,$e]); }); $o=new SL; $o->a=2; $o->b=&$o->a; return d($r,serialize($o)); });
t(function(){ $o=new SE; $o->a=1; $o->b=&$o->a; $c=clone $o; $o->a=5; return d($c,$o->b,json_encode($o),var_export($c,true),(array)$o); });
t(function(){ $g=function(){ $l=[]; for($i=0;$i<6;$i++){ $t=new TMP($i); $l[]=serialize($t); } return $l; }; return d($g()); });
t(function(){ $o=new TMP(1); $s=new SplObjectStorage; $s[$o]=new TMP(2); $q=new TMP(3); $s[$q]=new TMP(4); return d(serialize($s)); });
t(function(){ $a=[new TMP(1.5),new TMP(null),new TMP(true),new TMP("s")]; $u=unserialize(serialize($a)); return d($u); });
