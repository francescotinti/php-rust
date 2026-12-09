<?php
set_error_handler(function($n,$s,$f,$l){ echo "[$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(); } echo "\n"; }
t(1, function(){ $a=[]; $a[null] = 1; return $a; });
t(2, function(){ $a=[''=>3]; return $a[null]; });
t(3, function(){ $a=[''=>3]; $n=null; return isset($a[$n]); });
t(4, function(){ $a=[''=>3]; $n=null; $a[$n] += 2; return $a; });
t(5, function(){ $a=[''=>3]; $n=null; unset($a[$n]); return $a; });
t(6, function(){ $a=[''=>3]; $n=null; $a[$n]++; return $a; });
t(7, function(){ $n=null; return [$n => 1]; });
t(8, function(){ $a=[''=>3]; $n=null; return $a[$n] ?? 'd'; });
t(9, function(){ $a=[''=>[1]]; $n=null; $a[$n][] = 2; return $a; });
t(10, function(){ $a=[''=>3]; $n=null; return empty($a[$n]); });
t(11, function(){ $a=[''=>3]; $n=null; $r = &$a[$n]; $r = 9; return $a; });
t(12, function(){ $a=[''=>3]; $n=null; return array_key_exists($n, $a); });
t(13, function(){ $a=[]; $n=null; $a[$n] ??= 4; return $a; });
t(14, function(){ $a=[]; $n=null; [$a[$n]] = [5]; return $a; });
t(15, function(){ $o=new ArrayObject(['' => 1]); $n=null; return $o[$n]; });
t(16, function(){ $s='abc'; $n=null; return $s[$n]; });
t(17, function(){ $a=[''=>3]; $n=null; foreach ([7] as $a[$n]); return $a; });
t(18, function(){ $a=[''=>['x'=>1]]; $n=null; return $a[$n]['x']; });
t(19, function(){ $a=[''=>['x'=>1]]; $n=null; $a[$n]['x'] = 2; return $a; });
