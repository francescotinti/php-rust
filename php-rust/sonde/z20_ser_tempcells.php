<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function d(...$v){ob_start();foreach($v as $x)var_dump($x);return preg_replace(['/\s+/','/\)#\d+ /'],[' ',') '],trim(ob_get_clean()));}
function fail(callable $g){try{$g();return "noerr";}catch(\Throwable $e){return get_class($e).":".$e->getMessage();}}

class T1 { function __construct(public $v){} function __serialize(): array { $x=$this->v; return ['x'=>&$x]; } function __unserialize(array $d): void { $this->v=$d['x']; } }
class T2 { function __construct(public $v){} function __serialize(): array { $x=$this->v; $y=[$x]; return ['x'=>&$x,'y'=>&$y]; } }
class T3 { function __construct(public $v){} function __serialize(): array { $a=[$this->v,$this->v]; $r=[]; foreach($a as $k=>&$e){ $r[$k]=&$e; } return $r; } }
class T4 { public $k; function __construct(public $v){} function __sleep(){ $t=$this->v; $this->k=&$t; return ['k']; } }
function mk($c,$n){ $a=[]; for($i=0;$i<$n;$i++) $a[]=new $c("v$i"); return $a; }
function chk($c,$n){ $s=serialize(mk($c,$n)); $bad=0; for($i=0;$i<$n;$i++){ if(strpos($s,'"v'.$i.'"')===false) $bad++; } return d(substr_count($s,"R:"),$bad,strlen($s)); }
t(function(){ return chk("T1",2); });
t(function(){ return chk("T1",12); });
t(function(){ return chk("T1",200); });
t(function(){ return chk("T2",3); });
t(function(){ return chk("T2",12); });
t(function(){ return chk("T2",200); });
t(function(){ return chk("T3",12); });
t(function(){ return chk("T3",200); });
t(function(){ return chk("T4",12); });
t(function(){ return chk("T4",200); });
t(function(){ $u=unserialize(serialize(mk("T1",50))); $bad=0; foreach($u as $i=>$o){ if($o->v!=="v$i") $bad++; } return d($bad); });
t(function(){ $l=[]; foreach(mk("T2",50) as $o){ $l[]=serialize($o); } return d(count(array_unique($l)), substr_count(implode("",$l),"R:")); });
t(function(){ $o=new stdClass; $o->list=mk("T1",40); $o->more=mk("T2",40); $s=serialize($o); return d(substr_count($s,"R:"),strlen($s)); });
t(function(){ $f=function($n){ $a=[]; for($i=0;$i<$n;$i++){ $x="w$i"; $a[]=new T1($x); } return $a; }; $s=serialize([$f(30),$f(30)]); return d(substr_count($s,"R:"),strlen($s)); });
