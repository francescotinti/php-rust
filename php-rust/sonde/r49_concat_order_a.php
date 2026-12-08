<?php
class D { function __construct(public $t){} function __destruct(){ echo '!',$this->t; } }
class S extends D { function __toString(){ echo 's',$this->t; return 'S'; } }
function f($x){ echo 'f'; return $x; }
function thr(){ echo 't'; throw new Exception('m'); }
function t($n,$f){ echo "#$n "; try { $r=$f(); echo '=',is_object($r)?'obj':var_export($r,true); } catch(Throwable $e){ echo '|',get_class($e),':',$e->getMessage(); } unset($e,$r); echo "|\n"; }
t(1,function(){ return new D('a') . f('x'); });
t(2,function(){ return new S('a') . f('x'); });
t(3,function(){ return new S('a') . new S('b'); });
t(4,function(){ return new S('a') . thr(); });
t(5,function(){ return f('x') . new D('a'); });
t(6,function(){ $s = new S('a'); return "$s-" . f('x'); });
t(7,function(){ $s = new S('a'); $u = new S('b'); return "{$s}{$u}" . f('x'); });
t(8,function(){ return new S('a') . f('x') . new S('b'); });
t(9,function(){ $a = 'p'; $a .= new S('a') . thr(); return $a; });
