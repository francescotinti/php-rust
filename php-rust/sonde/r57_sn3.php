<?php
set_error_handler(function($n,$s,$f,$l){ echo "[$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(); } echo "\n"; }
function f($a = 1, $b = 2) { return [$a, $b]; }
function h(array $a, &$b) { $a[] = 1; $b = 'set'; return count($a); }
t(1, function(){ $f = 'f'; return $f(a: $undef); });
t(2, function(){ $f = 'f'; $x = [1]; $r = $f(b: $x); $x[] = 2; return [$r, $x]; });
t(3, function(){ $h = 'h'; $arr = [0]; $r = $h(a: $arr, b: $out); return [$r, $arr, $out]; });
t(4, function(){ $f = 'f'; $o = new stdClass; $o->p = 1; return $f(a: $o->p, b: $o); });
t(5, function(){ $f = fn(int $a) => $a; $s = '5'; $r = $f(a: $s); return [$r, $s]; });
t(6, function(){ $f = function($a) { $a = 9; return $a; }; $v = 1; return [$f(a: $v), $v]; });
t(7, function(){ $f = 'f'; return $f(a: 1, a: 2); });
