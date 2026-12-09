<?php
set_error_handler(function($n,$s,$f,$l){ echo "[$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(); } echo "\n"; }
t(1, function(){ $x = function() use ($u) { return $u; }; return $x(); });
t(2, function(){ $x = function() use (
  $u,
  $v) { return [$u, $v]; }; return $x(); });
t(3, function(){ $x = function() use (&$u) { return $u; }; return [$x(), isset($u), array_key_exists('u', get_defined_vars())]; });
t(4, function(){ $x = fn() => $u; return $x(); });
t(5, function(){ $x = static function() use ($u) { return isset($u); }; return $x(); });
t(6, function(){ $a = 1; $x = function() use ($a, $u, $a2) { return func_num_args(); }; return $x(); });
t(7, function(){ $x = fn() => fn() => $zz; return $x()(); });
t(8, function(){ $x = function() use ($u) { return get_defined_vars(); }; return $x(); });
t(9, function(){ return (function() use ($q) { return $q ?? 'd'; })(); });
t(10, function(){ $f = fn() => isset($nn) ? 1 : 0; return $f(); });
t(11, function(){ $f = fn() => $nn ?? 'dflt'; return $f(); });
t(12, function(){ $f = fn($p) => $p + $free; return $f(1); });
