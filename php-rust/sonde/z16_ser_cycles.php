<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x)var_dump($x);return preg_replace(['/\s+/','/\)#\d+ /'],[' ',') '],trim(ob_get_clean()));}
function fail(callable $g){try{$g();return "noerr";}catch(\Throwable $e){return get_class($e).":".$e->getMessage();}}
class SL { public $a; public $b; public $c; private $p=1; protected $q=2; function __sleep(){ return ['a','b','c','p','q']; } function setp(&$r){ $this->p=&$r; } }
class SE { public $a; public $b; public $c; function __serialize(): array { return ['a'=>&$this->a,'b'=>&$this->b,'c'=>$this->c]; } function __unserialize(array $d): void { $this->a=&$d['a']; $this->b=&$d['b']; $this->c=$d['c']; } }
class PL { public $a; public $b; public $c; }
class TMP { public $v; function __construct($v){ $this->v=$v; } function __serialize(): array { $x=$this->v; $y=[$this->v]; return ['x'=>&$x,'y'=>&$y]; } function __unserialize(array $d): void { $this->v=$d; } }
function rt($x){ $s=serialize($x); $u=unserialize($s); return d($s,$u); }
enum E1 { case A; }
t(function(){ $u=unserialize('O:2:"SL":2:{s:1:"a";r:1;s:1:"b";R:2;}'); $u->b=1; return d($u->a); });
t(function(){ $u=unserialize('a:2:{i:0;O:2:"PL":1:{s:1:"a";i:1;}i:1;R:2;}'); $u[1]=5; return d($u); });
t(function(){ $u=unserialize('O:2:"PL":3:{s:1:"a";a:1:{i:0;i:1;}s:1:"b";R:2;s:1:"c";R:3;}'); $u->b[0]=9; return d($u,serialize($u)); });
t(function(){ $o=new SL; $o->a=$o; $o->b=&$o->a; $o->c=[&$o->a,$o]; return rt($o); });
t(function(){ $o=new SE; $o->c=$o; $o->a=&$o->c; $s=serialize($o); return d($s); });
t(function(){ $o=new SL; $o->a=[]; $o->a["x"]=&$o->a; $u=unserialize(serialize($o)); return d(is_array($u->a), count($u->a)); });
t(function(){ $o=new SE; $o->a=$o; $o->b=&$o->a; $u=unserialize(serialize($o)); return d($u->a===$u, $u->b===$u); });
t(function(){ $o=new SL; $o->a=$o; $o->b=&$o->a; $u=unserialize(serialize($o)); $u->b=1; return d($u->a); });
t(function(){ $a=new SL; $b=new SL; $a->a=&$b; $b->a=&$a; $s=serialize([$a,$b]); return d($s); });
t(function(){ $o=new SL; $o->a=&$o->a; $o->b=&$o->b; return d(serialize($o)); });
t(function(){ $a=[1]; $a[1]=&$a; $o=new SL; $o->a=&$a; $s=serialize($o); return d(strlen($s)<400?$s:strlen($s)); });
t(function(){ $o=new SL; $x=[]; $x["self"]=&$x; $o->a=$x; $s=serialize($o); return d(strlen($s)<400?$s:strlen($s)); });
t(function(){ $o=new SL; $o->a=&$o->b; $o->b=[&$o->a]; $s=serialize($o); return d(strlen($s)<400?$s:strlen($s)); });
t(function(){ $a=new SL; $x=[&$a]; $a->a=&$x; $a->b=&$x[0]; $s=serialize($a); return d(strlen($s)<500?$s:strlen($s)); });
t(function(){ $a=new PL; $x=[1]; $x[]=&$x; $a->a=$x; $s=serialize($a); return d(strlen($s)<500?$s:strlen($s)); });
