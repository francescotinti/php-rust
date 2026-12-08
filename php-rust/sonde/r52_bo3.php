<?php
function t($l,$f){ echo "#$l "; try { echo json_encode($f()); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(); } echo "\n"; }
set_error_handler(function($n,$s,$f,$l){ echo "[$s]"; return true; });
t(1, function(){ $i=1; if ($i < $i++) return 'lt'; return 'ge'; });
t(2, function(){ $i=1; $n=0; while ($i <= ($i += 2) && $n++ < 3) {} return [$i,$n]; });
t(3, function(){ $i=1; return $i == $i++ ? 'eq' : 'ne'; });
t(4, function(){ $i=3; for ($k=0; $k < ($i -= 1); $k++) {} return [$k,$i]; });
t(5, function(){ $a=[]; if ($u < (int)$a['k']) return 1; return 0; });
t(6, function(){ $a=[]; return $u === $a['k']; });
t(7, function(){ $i=1; $i += $i++; return $i; });
t(8, function(){ $i=1; $i = $i + $i++ + $i--; return $i; });
t(9, function(){ $i=2; return $i ** $i-- ** $i; });
t(10, function(){ $i=1; $a=[10,20,30]; return [$a[$i] + $a[$i++], $i]; });
t(11, function(){ $i=1; return [$i, $i++, $i + $i]; });
t(13, function(){ $s='a'; return $s . ($s .= 'b') . $s; });
t(14, function(){ $s='a'; return $s == ($s = 'b'); });
t(15, function(){ $x=null; return $x ?? ($x = 1) + $x; });
t(16, function(){ $o=new ArrayObject([1]); $i=0; return $i + $o[$i++ + 0] + $i; });
t(17, function(){ $i=1; $f = fn() => $i + $i++; return $f(); });
t(18, function(){ $i=1; return match(true) { $i > $i++ => 'gt', default => 'no' }; });
t(19, function(){ $i=1; switch ($i + $i++) { case 3: return 'three'; case 2: return 'two'; } return 'other'; });
t(20, function(){ $i=1; return "v" . ($i + $i++) . "/" . ($i - --$i); });
t(21, function(){ $i=1; return $i + (function() use (&$i) { $i = 10; return 1; })(); });
t(22, function(){ $i=1; $r = [$i + $i++ => $i]; return $r; });
t(23, function(){ $i = 5; return $i instanceof stdClass || $i > $i--; });
t(24, function(){ $i=1; do { $i++; } while ($i < ($i > 5 ? 0 : $i + 1) && $i < 4); return $i; });
t(25, function(){ return $und + ($und = 5); });
t(26, function(){ $i = '5'; return $i + ($i = 'x'); });
