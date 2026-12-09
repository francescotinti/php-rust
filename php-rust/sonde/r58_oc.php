<?php
set_error_handler(function($n,$s,$f,$l){ echo "[$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()), "\n"; } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(),"\n"; } }
class P { public $a = 1; }
t(1, function(){ $c=new stdClass; return $c == 1; });
t(2, function(){ $c=new stdClass; return (int)$c; });
t(3, function(){ $c=new P; return [(float)$c, intval($c), $c == 1.0, 1 == $c, $c != 2]; });
t(4, function(){ $c=new stdClass; return $c[0]; });
t(5, function(){ $c=new P; return $c['a']; });
t(6, function(){ $c=new P; return isset($c['a']); });
t(7, function(){ $c=new P; return $c['a'] ?? 'd'; });
t(8, function(){ $c=new P; $c['a'] = 1; });
t(9, function(){ $c=new P; $c[] = 1; });
t(10, function(){ $c=new P; unset($c['a']); });
t(11, function(){ $c=new P; return empty($c['a']); });
t(12, function(){ $c=new P; return $c['a']['b']; });
t(13, function(){ $c=new P; $c['a']['b'] = 1; });
t(14, function(){ $c=new P; $c['a']++; });
t(15, function(){ $c=new P; $r = &$c['a']; });
t(16, function(){ $c=new P; return $c < 5; });
t(17, function(){ $c=new P; return $c <=> 1; });
t(18, function(){ $c=new P; return [$c == true, $c == null, $c == 'x', $c == [1]]; });
t(19, function(){ $c=new P; return (bool)$c; });
t(20, function(){ $c=new P; return [$c == 0, 0 == $c, $c > 0, $c === 1]; });
t(21, function(){ $c=function(){}; return [$c == 1, (int)$c]; });
t(22, function(){ $c=function(){}; return $c[0]; });
t(23, function(){ $c=new P; return max($c, 5); });
t(24, function(){ $c=new P; return in_array(1, [$c]); });
t(25, function(){ $c=new P; switch ($c) { case 1: return 'one'; default: return 'def'; } });
t(26, function(){ $c=new P; return match(true) { $c == 1 => 'm', default => 'd' }; });
t(27, function(){ $c=new P; return [(array)$c, (string)(int)$c]; });
