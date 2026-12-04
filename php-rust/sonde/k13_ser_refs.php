<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}

class S1 { public $a=1; public $b=2; function __serialize():array{ return ['a'=>&$this->a,'b'=>&$this->a,'c'=>$this->b]; } function __unserialize(array $d):void{ $this->a=$d; } }
class S2 { public $a=1; public $b; public $c=3; function __construct(){ $this->b=&$this->a; } function __sleep(){ return ['a','b']; } }
class S3 { public $v; function __construct($v){ $this->v=$v; } function __serialize():array{ return ['v'=>$this->v]; } function __unserialize(array $d):void{ $this->v=$d['v']; } }
class Hd { public $r; }
class S4 { public $v=1; function __serialize():array{ $x=$this->v; return ['x'=>&$x]; } function __unserialize(array $d):void{ $this->v=$d['x']; } }
class S5 { function __serialize():array{ $x=1; return ['a'=>&$x,'b'=>&$x,'c'=>[&$x]]; } function __unserialize(array $d):void{} }
class S6 { public static $boom=false; public $n; function __construct($n){ $this->n=$n; } function __serialize():array{ if(self::$boom && $this->n===2) throw new RuntimeException("mid"); return ['n'=>$this->n]; } function __unserialize(array $d):void{ $this->n=$d['n']; } }
t(function(){ $a=[1,2]; $r=&$a[0]; unset($r); return serialize($a); });
t(function(){ $v=1; $a=[&$v]; return serialize($a); });
t(function(){ $v=1; $a=[&$v,&$v,[&$v]]; return serialize($a); });
t(function(){ $o=new stdClass; $o->a=1; $o->b=&$o->a; $o->c=[&$o->a]; return serialize($o); });
t(function(){ $v="s"; $s1=serialize([&$v]); $s2=serialize([&$v,&$v]); $s3=serialize([$v,$v]); $s4=serialize([&$v]); return d($s1,$s2,$s3,$s4); });
t(function(){ return d(serialize(new S1),serialize([new S1,new S1])); });
t(function(){ $o=new S2; return d(serialize($o),serialize([$o,$o]),serialize([clone $o])); });
t(function(){ $x=new S3("v"); $h1=new Hd; $h2=new Hd; $h1->r=&$x; $h2->r=&$x; return d(serialize([$h1,$h2]),serialize([$h1,$h1]),serialize([$x,$h1])); });
t(function(){ $a=[1]; $r=&$a[0]; $b=[$a,$a]; return serialize($b); });
t(function(){ return d(serialize(new S4),serialize([new S4,new S4]),serialize(new S5)); });
t(function(){ $g=[new S6(1),new S6(2),new S6(3)]; $v=5; $g[]=&$v; $g[]=&$v; S6::$boom=true; $e=fail(function() use($g){ serialize($g); }); S6::$boom=false; return d($e,serialize($g)); });
t(function(){ $o=new S3(new S3("in")); $v=[1]; $o2=new S3([&$v,&$v]); $u=unserialize(serialize([$o,$o,$o2])); return d($u,$u[0]===$u[1]); });
t(function(){ $v=1; $a=['x'=>&$v,'y'=>&$v,'z'=>1]; $u=unserialize(serialize($a)); $u['x']=9; return d($u,json_encode($u),var_export($u,true)); });
t(function(){ $o=new stdClass; $o->a=1; $o->b=&$o->a; $u=unserialize(serialize($o)); $u->a=7; $c=clone $u; $c->b=8; return d($u,(array)$u,print_r($u,true),$u==$o); });
t(function(){ $o=new stdClass; $o->self=$o; $o->r=&$o->self; $a=[$o,&$o]; return d(serialize($o),serialize($a)); });
t(function(){ $v=null; $a=[&$v,&$v]; $b=[true,false]; $r=&$b[1]; $f=1.5; $c=[&$f,[&$f,[&$f]]]; return d(serialize($a),serialize($b),serialize($c)); });
t(function(){ $x=new S3(1); $a=[&$x,$x,&$x]; $b=[$x,&$x]; return d(serialize($a),serialize($b)); });
t(function(){ $arr=[1,2]; $o=new S3(null); $o->v=&$arr; $h=new Hd; $h->r=&$arr; return d(serialize([$o,$h]),serialize([$h,$o,$arr])); });
t(function(){ $e=new ArrayObject([1]); $v=3; $e[1]=&$v; $s=new SplObjectStorage; $k=new stdClass; $s[$k]=&$v; return d(serialize([new S3($k),$k]),strlen(serialize($e))>0); });
