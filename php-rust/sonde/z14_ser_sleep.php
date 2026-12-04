<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x)var_dump($x);return preg_replace(['/\s+/','/\)#\d+ /'],[' ',') '],trim(ob_get_clean()));}
function fail(callable $g){try{$g();return "noerr";}catch(\Throwable $e){return get_class($e).":".$e->getMessage();}}

class SL { public $a; public $b; public $c; private $p=1; protected $q=2; function __sleep(){ return ['a','b','c','p','q']; } function setp(&$r){ $this->p=&$r; } }
class SE { public $a; public $b; public $c; function __serialize(): array { return ['a'=>&$this->a,'b'=>&$this->b,'c'=>$this->c]; } function __unserialize(array $d): void { $this->a=&$d['a']; $this->b=&$d['b']; $this->c=$d['c']; } }
class PL { public $a; public $b; public $c; }
class TMP { public $v; function __construct($v){ $this->v=$v; } function __serialize(): array { $x=$this->v; $y=[$this->v]; return ['x'=>&$x,'y'=>&$y]; } function __unserialize(array $d): void { $this->v=$d; } }
function rt($x){ $s=serialize($x); $u=unserialize($s); return d($s,$u); }

t(function(){ $o=new SL; $o->a=1; $o->b=&$o->a; return rt($o); });
t(function(){ $o=new SL; $o->a=1; $o->b=&$o->a; $o->c=&$o->a; $u=unserialize(serialize($o)); $u->a=9; return d($u); });
t(function(){ $o=new SL; $x=1; $o->a=[&$x,&$x]; return rt($o); });
t(function(){ $o=new SL; $x=1; $o->a=&$x; unset($x); return rt($o); });
t(function(){ $o=new SL; $x=1; $o->a=&$x; return rt($o); });
t(function(){ $o=new SL; $x=1; $o->a=&$x; $o->b=[&$x]; $o->c=["k"=>["j"=>&$x]]; return rt($o); });
t(function(){ $o1=new SL; $o2=new SL; $sh=new stdClass; $sh->v=1; $o1->a=&$sh; $o2->a=&$sh; return rt([$o1,$o2]); });
t(function(){ $o1=new SL; $o2=new SL; $x="s"; $o1->a=&$x; $o2->a=&$x; $o2->b=$o1; return rt([$o1,$o2,&$x]); });
t(function(){ $o=new SL; $x=5; $o->setp($x); $o->a=&$x; return rt($o); });
t(function(){ $o=new SL; $o->a=$o; $o->b=&$o->a; return rt($o); });
t(function(){ $o=new SL; $r=&$o; $o->a=&$r; $s=serialize($o); return d($s); });
t(function(){ $o=new SL; $o->a=new SL; $o->a->a=1; $o->a->b=&$o->a->a; $o->b=&$o->a; return rt($o); });
t(function(){ $o=new SL; $p=new PL; $p->a=1; $p->b=&$p->a; $o->a=$p; $o->b=$p; return rt($o); });
t(function(){ $o=new SL; $arr=[1,2]; $o->a=&$arr; $o->b=&$arr[0]; $o->c=&$arr; return rt($o); });
t(function(){ $o=new SL; $o->a=1.5; $o->b=&$o->a; $o->c=null; $x=&$o->c; return rt([$o,&$x]); });
t(function(){ $a=[]; for($i=0;$i<5;$i++){ $o=new SL; $o->a=$i; $o->b=&$o->a; $a[]=$o; } return rt($a); });
t(function(){ $o=new SL; $x=1; $o->a=&$x; $c=clone $o; $x=2; $v=var_export($o,true); $j=json_encode([$o,$c]); $ar=(array)$o; return d($v,$j,count($ar),$c->a); });
t(function(){ $o=new SL; $x=1; $o->a=&$x; $o->b=&$x; $s1=serialize($o); $s2=serialize($o); $x=3; return d($s1===$s2, serialize($o), $o->a, $o->b); });
t(function(){ $o=new SL; $o->a="str"; $o->b=&$o->a; $u=unserialize(serialize([$o,$o])); $u[0]->b="chg"; return d($u[1]->a, $u[0]===$u[1]); });
t(function(){ $p=new PL; $p->a=1; $p->b=&$p->a; return rt($p); });
