<?php
set_error_handler(function($n,$s,$f,$l){ echo "[$n:$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(); } echo "\n"; }
t(1, function(){ [$a, $b] = 'xy'; return [$a,$b]; });
t(2, function(){ [$a] = 5; return $a; });
t(3, function(){ [$a] = 1.5; return $a; });
t(4, function(){ [$a] = true; return $a; });
t(5, function(){ [$a] = false; return $a; });
t(6, function(){ [$a] = null; return $a; });
t(7, function(){ ['k' => $a] = 'str'; return $a; });
t(8, function(){ [[$a, $b]] = ['xy']; return [$a,$b]; });
t(9, function(){ [$a, [$b]] = [1, 7]; return [$a,$b]; });
t(10, function(){ list($a, , $c) = 'xyz'; return [$a,$c]; });
t(11, function(){ foreach (['ab', 5, null] as [$x, $y]) { $r[] = [$x,$y]; } return $r; });
t(12, function(){ [$a] = new stdClass; return $a; });
t(13, function(){ [$a] = fopen('php://memory','r'); return $a; });
t(14, function(){ $s = 'xy'; [$a, $b] = $s; [, $c] = [$s][0]; return [$a,$b,$c]; });
t(15, function(){ [$a, $b] = [1]; return [$a,$b]; });
t(16, function(){ $u = 3; [$a] = $u; [$b] = (string)$u; return [$a, $b]; });
t(17, function(){ [0 => $a, 1 => $b] = "q"; return [$a,$b]; });
t(18, function(){ $x = ''; [$a] = $x; return $a; });
