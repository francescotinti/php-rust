<?php
function t(callable $f){static $n=0;echo "#",++$n," ";try{$r=$f();echo "ok ",is_object($r)?get_class($r):var_export($r,true),"\n";}catch(\Throwable $e){echo get_class($e),": ",$e->getMessage(),"\n";}}
function fail(callable $g){try{$g();return "noerr";}catch(\Throwable $e){return get_class($e).":".$e->getMessage();}}

class T1{function __construct(public $v){} function __serialize():array{$x=$this->v; return ['x'=>&$x];}}
class T2{function __construct(public $v){} function __serialize():array{$x=$this->v; return ['x'=>&$x,'y'=>&$x];}}
class T3{public $w; function __construct(public $v){ $this->w=&$this->v; } function __sleep(){ return ['v','w']; }}
class T4{function __construct(public $v){} function __serialize():array{ return ['a'=>[$this->v],'b'=>[[$this->v]]];}}
class T5{public $v; function __construct($v){ $this->v=[&$v]; }}
class T6{function __construct(public $v){} function __serialize():array{$x=new stdClass; $x->p=$this->v; $y=[$x]; return ['x'=>&$y[0],'y'=>$y];}}
function mkn($c,$n){ $a=[]; for($i=0;$i<$n;$i++) $a[]=new $c("v$i"); return $a; }
function st($s){ return d(strlen($s),substr_count($s,'R:'),substr_count($s,'r:'),md5($s)); }
foreach(['T1','T2','T3','T4','T5','T6'] as $c){ t(function() use($c){ return st(serialize(mkn($c,2000))); }); }
foreach(['T1','T2','T3','T6'] as $c){ t(function() use($c){ $R=0; $h=''; for($i=0;$i<2000;$i++){ $s=serialize(new $c("v$i")); $R+=substr_count($s,'R:'); $h=md5($h.$s); } return d($R,$h); }); }
t(function(){ $a=[]; for($i=0;$i<2000;$i++){ $v="v$i"; $a[]=[&$v]; unset($v); } return st(serialize($a)); });
t(function(){ $a=[]; for($i=0;$i<2000;$i++){ $v=$i; $a[]=&$v; $a[]=&$v; unset($v); } return st(serialize($a)); });
t(function(){ $a=[]; for($i=0;$i<500;$i++){ $o=new T1($i); $a[]=&$o; $a[]=$o; $a[]=&$o; unset($o); } return st(serialize($a)); });
t(function(){ $R=0; $h=''; $keep=[]; for($i=0;$i<2000;$i++){ $x=[new T1($i),new T2($i)]; $v=$i; $x[]=&$v; if($i%3==0) $x[]=&$v; unset($v); $s=serialize($x); if($i%7==0) $keep[]=$x; $R+=substr_count($s,'R:'); $h=md5($h.$s); } return d($R,$h); });
t(function(){ $a=mkn('T2',300); $s=serialize($a); $u=unserialize(str_replace('O:2:"T2"','O:8:"stdClass"',$s)); $n=0; foreach($u as $o){ $o->x.="!"; if($o->y===$o->x) $n++; } return d($n,count($u)); });
t(function(){ $a=mkn('T3',300); $u=unserialize(serialize($a)); $n=0; foreach($u as $o){ $o->v.="!"; if($o->w===$o->v) $n++; } return d($n,st(serialize($u))); });
