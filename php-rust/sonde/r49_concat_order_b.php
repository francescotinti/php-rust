<?php
class S { function __construct(public $t){} function __toString(){ echo 's',$this->t; return 'S'.$this->t; } }
function f($x){ echo 'f'; return $x; }
function g(){ global $u; $u = 'changed'; return 'g'; }
function h(&$r){ $r = 'byref'; return 'h'; }
function t($n,$f){ echo "#$n "; try { $r=$f(); echo '=',is_object($r)?'obj':var_export($r,true); } catch(Throwable $e){ echo '|',get_class($e),':',$e->getMessage(); } echo "|\n"; }
$u = 'orig';
t(1,function(){ global $u; return $u . g(); });
t(2,function(){ $v = 'a'; return $v . h($v); });
t(3,function(){ $v = new S('v'); return $v . f('x') . $v; });
t(4,function(){ $v = 'a'; return $v . ($v = 'b') . $v; });
t(5,function(){ $v = 'a'; return $v . f('x') . h($v) . $v; });
t(6,function(){ $a = ['k' => 'e']; return $a['k'] . f('x'); });
t(7,function(){ $o = new S('o'); return $o->t . f('x') . $o; });
t(8,function(){ $v = 1; return $v . $v++ . $v; });
t(9,function(){ $v = 'a'; $v .= $v . h($v); return $v; });
t(10,function(){ $v = 'a'; return "$v" . h($v); });
t(11,function(){ $v = 'a'; return "{$v}-" . h($v) . "{$v}"; });
t(12,function(){ $v = 'a'; echo $v . h($v), ','; return $v; });
t(13,function(){ $i = 1; return $i . ++$i; });
t(14,function(){ $i = 1; return $i . $i++ . ++$i . $i; });
