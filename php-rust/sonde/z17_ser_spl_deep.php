<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x)var_dump($x);return preg_replace(['/\s+/','/\)#\d+ /'],[' ',') '],trim(ob_get_clean()));}
function fail(callable $g){try{$g();return "noerr";}catch(\Throwable $e){return get_class($e).":".$e->getMessage();}}

class SL { public $a; public $b; public $c; private $p=1; protected $q=2; function __sleep(){ return ['a','b','c','p','q']; } function setp(&$r){ $this->p=&$r; } }
class SE { public $a; public $b; public $c; function __serialize(): array { return ['a'=>&$this->a,'b'=>&$this->b,'c'=>$this->c]; } function __unserialize(array $d): void { $this->a=&$d['a']; $this->b=&$d['b']; $this->c=$d['c']; } }
class PL { public $a; public $b; public $c; }
class TMP { public $v; function __construct($v){ $this->v=$v; } function __serialize(): array { $x=$this->v; $y=[$this->v]; return ['x'=>&$x,'y'=>&$y]; } function __unserialize(array $d): void { $this->v=$d; } }
function rt($x){ $s=serialize($x); $u=unserialize($s); return d($s,$u); }

t(function(){ $o=new SL; $x=1; $o->a=new ArrayObject([&$x,&$x]); $o->b=&$x; return rt($o); });
t(function(){ $o=new SL; $x=1; $o->a=new ArrayIterator(["k"=>&$x]); $o->b=&$x; return d(serialize($o)); });
t(function(){ $o=new SL; $l=new SplDoublyLinkedList; $x=1; $l->push($x); $l->push($o); $o->a=$l; $o->b=&$o->a; return d(serialize($o)); });
t(function(){ $o=new SL; $st=new SplObjectStorage; $k=new SL; $k->a=1; $k->b=&$k->a; $st[$k]=$k; $o->a=$st; $o->b=$k; return d(serialize($o)); });
t(function(){ $o=new SL; $q=new SplQueue; $q[]=1; $f=new SplFixedArray(2); $f[0]=$o; $o->a=$q; $o->b=$f; $o->c=&$o->b; return d(serialize($o)); });
t(function(){ $ao=new ArrayObject(new SL); $ao->a=1; $x=5; $w=new SL; $w->a=$ao; $w->b=&$x; $w->c=&$x; return d(serialize($w)); });
t(function(){ $o=new SL; $n=$o; for($i=0;$i<500;$i++){ $m=new SL; $n->a=$m; $n->b=&$n->a; $n=$m; } $s=serialize($o); $u=unserialize($s); $k=0; while($u->a){ $u=$u->a; $k++; } return d(strlen($s),md5($s),$k); });
t(function(){ $keep=[]; $a=[1]; for($i=0;$i<12;$i++){ $keep[$i]=$a; $b=[&$keep[$i],&$keep[$i]]; $a=$b; } $o=new SL; $o->a=$a; $s=serialize($o); return d(strlen($s),md5($s)); });
t(function(){ $a=1; for($i=0;$i<500;$i++){ $a=[$a]; } $o=new SL; $o->a=&$a; $o->b=&$a; $s=serialize($o); return d(strlen($s),md5($s)); });
t(function(){ $o=new SE; $n=$o; for($i=0;$i<300;$i++){ $m=new SE; $n->a=$m; $n->b=&$n->a; $n=$m; } $s=serialize($o); return d(strlen($s),md5($s)); });
t(function(){ $o=new SL; $x=1; $o->a=&$x; $o->b=&$x; $_s=["k"=>$o,"r"=>&$x]; $s=serialize($_s); $u=unserialize($s); $u["r"]=8; return d($s,$u["k"]->a,$u["k"]->b); });
t(function(){ $o=new SL; $e=E1::A; $o->a=&$e; $o->b=&$e; $o->c=E1::A; return rt($o); });
t(function(){ $o=new SL; $c=function(){}; $o->a=1; $o->b=&$o->a; $o->c=$c; $r=fail(function() use($o){ serialize($o); }); $o->c=null; return d($r,serialize($o)); });
enum E1 { case A; }
