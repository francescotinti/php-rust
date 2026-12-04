<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}

class In { public $v=1; public $w; function __construct(){ $this->w=&$this->v; } }
class Re { public $in; public $sh; function __construct(){ $this->in=new In; $this->sh=&$this->in; } function __serialize():array{ return ['s'=>serialize($this->in),'in'=>$this->in,'sh'=>&$this->sh,'s2'=>serialize([$this->in,&$this->sh])]; } function __unserialize(array $d):void{ $this->in=$d; } }
class Sl { public $in; public $log; function __construct(){ $this->in=new In; } function __sleep(){ $this->log=serialize($this->in); return ['in','log']; } }
class Deep { public $c; public $r; function __construct($n){ if($n>0){ $this->c=new Deep($n-1); $this->r=&$this->c; } } function __serialize():array{ return ['c'=>$this->c,'r'=>&$this->r]; } function __unserialize(array $d):void{ $this->c=$d['c']; $this->r=$d['r']; } }
class Leg implements Serializable { public $v=1; public $w; function serialize(){ $this->w=&$this->v; return serialize([&$this->v,&$this->w]); } function unserialize($s){ [$this->v,$this->w]=unserialize($s); } }
class Leg2 implements Serializable { public $v=[1]; function serialize(){ return serialize($this->v); } function unserialize($s){ $this->v=unserialize($s); } function __serialize():array{ return ['v'=>&$this->v,'w'=>&$this->v]; } function __unserialize(array $d):void{ $this->v=$d; } }
class Thr { public $n; function __construct($n){ $this->n=$n; } function __sleep(){ if($this->n==='t') throw new LogicException("sleep-t"); return ['n']; } }
t(function(){ return serialize(new Re); });
t(function(){ $r=new Re; return d(serialize([$r,$r]),serialize([$r,new Re])); });
t(function(){ $s=new Sl; return d(serialize($s),serialize([$s,$s->in])); });
t(function(){ $s=serialize(new Deep(3)); $u=unserialize($s); return d($s,serialize($u)===$s); });
t(function(){ $s=serialize(new Deep(50)); return d(strlen($s),substr_count($s,'R:'),substr_count($s,'r:'),md5($s)); });
t(function(){ $a=[]; $p=&$a; for($i=0;$i<60;$i++){ $p['n']=[]; $p['v']=$i; $p['r']=&$p['v']; $p=&$p['n']; } unset($p); $s=serialize($a); return d(strlen($s),substr_count($s,'R:'),md5($s)); });
t(function(){ $o=new stdClass; $c=$o; for($i=0;$i<60;$i++){ $c->n=new stdClass; $c->v=$i; $c->r=&$c->v; $c->back=$o; $c=$c->n; } $s=serialize($o); $u=unserialize($s); return d(strlen($s),substr_count($s,'R:'),substr_count($s,'r:'),md5($s),serialize($u)===$s); });
t(function(){ $e=fail(function(){ return @serialize(new Leg); }); $s=@serialize(new Leg); $s2=@serialize([new Leg2,new Leg2]); return d($e,$s,$s2); });
t(function(){ $g=[new Thr('a'),new Thr('t'),new Thr('b')]; $v=1; $g[]=&$v; $g[]=&$v; $e=fail(function() use($g){ serialize($g); }); $g[1]->n='ok'; return d($e,serialize($g)); });
t(function(){ $r=new Re; $x=[&$r,&$r,$r]; $s=serialize($x); return d(strlen($s),substr_count($s,'R:'),substr_count($s,'r:'),md5($s)); });
t(function(){ $o=new class { public $a=[1,2]; public $b; function __serialize():array{ $t=[&$this->a]; $u=$t; return ['t'=>$t,'u'=>$u,'a'=>$this->a]; } }; $s=serialize($o); return d(substr($s,strpos($s,':{')),substr_count($s,'R:')); });
t(function(){ $o=new class { public $k; function __serialize():array{ $x=new stdClass; $y=[&$x,&$x]; $z=1; return ['y'=>$y,'z'=>&$z,'zz'=>$z]; } }; $s=serialize($o); return d(substr($s,strpos($s,':{')),substr_count($s,'R:')); });
t(function(){ $v=[1,2,3]; $o=new ArrayObject([&$v,&$v]); $q=new SplQueue; $q[]=1; $f=new SplFixedArray(2); $f[0]=&$v; $s=[serialize($o),serialize($q),serialize($f)]; return d(array_map('md5',$s),array_map(fn($x)=>substr_count($x,'R:'),$s)); });
t(function(){ $a=['k'=>[1]]; $r=&$a['k']; $s1=serialize($a); $b=$a; $s2=serialize([$a,$b]); $r[]=2; return d($s1,$s2,serialize($b)); });
