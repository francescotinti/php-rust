<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}

class TA { public float|string $fs="5"; public string $s="s"; public ?TA $o=null; function __sleep(){ return ['fs','s','o']; } }
class TB { public int $i=1; public $m; function __serialize():array{ return ['i'=>&$this->i,'m'=>&$this->i]; } function __unserialize(array $d):void{ $this->i=$d['i']; $this->m=&$this->i; } }
enum E:string { case X='x'; }
class TE { public $e; public $f; function __construct(){ $this->e=E::X; $this->f=&$this->e; } function __serialize():array{ return ['e'=>&$this->e,'f'=>&$this->f]; } function __unserialize(array $d):void{ $this->e=$d['e']; } }
t(function(){ $a=new TA; $a->s=&$a->fs; $s=serialize($a); $u=unserialize($s); $u->fs="z"; return d($s,$u); });
t(function(){ $a=new TA; $a->o=new TA; $a->o->s=&$a->o->fs; $s=serialize([$a,$a->o]); $u=unserialize($s); $u[1]->fs="q"; return d($s,$u[0]->o->s); });
t(function(){ $b=new TB; $s=serialize($b); $u=unserialize($s); $e=fail(function() use($u){ $u->m="x"; }); return d($s,$e,$u); });
t(function(){ $s=serialize(new TE); $u=unserialize($s); return d($s,$u); });
t(function(){ $v=1; $c=function() use(&$v){}; return d(fail(function() use($c){ serialize([$c]); }),serialize([&$v,&$v])); });
t(function(){ $v=1; $g=[&$v,&$v]; $x=var_export($g,true); $j=json_encode($g); $p=print_r($g,true); $cl=$g; $cl[0]=2; return d($x,$j,$p,$g,$cl,$g==[2,2],serialize($g)); });
t(function(){ $o=new stdClass; $o->l=[1,2]; $o->r=&$o->l; $o->l2=$o->l; $s=serialize($o); $u=unserialize($s); $u->r[]=3; return d($s,$u,$u==$o,(array)$u==(array)$o); });
t(function(){ $a=[]; $a['x']=&$a['y']; $a['z']=&$a['x']; $s=serialize($a); $u=unserialize($s); $u['z']=1; return d($s,$u); });
t(function(){ $s='a:3:{i:0;i:1;i:1;R:2;i:2;R:2;}'; $u=unserialize($s); $u[1]=5; return d($u,serialize($u)); });
t(function(){ $s='O:8:"stdClass":2:{s:1:"a";a:1:{i:0;i:1;}s:1:"b";R:2;}'; $u=unserialize($s); $u->b[]=2; return d($u,serialize($u),serialize(clone $u)); });
t(function(){ $x=new stdClass; $a=[&$x,&$x]; $s=serialize($a); $u=unserialize($s); $u[0]=5; return d($s,$u); });
t(function(){ static $st=[1]; $r=&$st; $o=new stdClass; $o->a=&$st; $o->b=&$r; $GLOBALS['kg']=1; $a=[&$GLOBALS['kg'],&$GLOBALS['kg']]; return d(serialize($o),serialize($a)); });
t(function(){ $v=1; $gen=(function() use(&$v){ $a=[&$v,&$v]; yield serialize($a); $b=[&$v]; yield serialize($b); })(); $r=[]; foreach($gen as $s) $r[]=$s; return d($r); });
t(function(){ $o=new SplObjectStorage; $k=new stdClass; $o[$k]=1; $v=[$k]; $x=[$o,&$v,&$v,$k]; $s=serialize($x); return d(substr_count($s,'R:'),substr_count($s,'r:'),md5($s)); });
t(function(){ $d=new DateTime('2020-01-02 03:04:05 UTC'); $x=[&$d,&$d,$d]; $s=serialize($x); $u=unserialize($s); return d(substr_count($s,'R:'),substr_count($s,'r:'),$u[0]===$u[2],md5($s)); });
