<?php
function t($l,$f){ echo "#$l "; try { echo json_encode($f()); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(); } echo "\n"; }
t(1, function(){ $a=[1,2,3]; foreach ($a as $k => &$v) { if ($k == 0) { $a[] = 4; } $v++; } return $a; });
t(2, function(){ $a=[1,2,3]; foreach ($a as $k => &$v) { if ($k == 0) { unset($a[1]); } $v++; } return $a; });
t(3, function(){ $a=[1,2,3]; $n=0; foreach ($a as $k => &$v) { if ($n++ < 5) { $a[] = $n; } } return $a; });
t(5, function(){ $a=[1,2,3]; foreach ($a as $k => &$v) { if ($k == 1) { unset($a[2]); $a[5] = 9; } $v++; } return $a; });
t(6, function(){ $a=['x'=>1,'y'=>2]; foreach ($a as $k => &$v) { if ($k == 'x') { $a['z'] = 3; unset($a['y']); } $v *= 10; } return $a; });
t(7, function(){ $a=[1,2,3]; foreach ($a as $k => &$v) { if ($k == 2) { unset($a[2]); } } return $a; });
t(8, function(){ $a=[1,2]; foreach ($a as $k => &$v) { if ($k == 1) { array_push($a, 5, 6); } $v++; } return $a; });
t(9, function(){ $a=[3,1,2]; foreach ($a as &$v) { if ($v == 3) { sort($a); } $v += 10; } return $a; });
t(10, function(){ $a=[1,2,3]; foreach ($a as $k => &$v) { if ($k == 0) { array_shift($a); } $v += 10; } return $a; });
t(11, function(){ $a=[1,2,3]; foreach ($a as $k => &$v) { if ($k == 0) { $a = 5; } } return $a; });
t(12, function(){ $o = new stdClass; $o->l = [1,2]; foreach ($o->l as $k => &$v) { if ($k == 0) { $o->l[] = 3; } $v++; } return $o; });
t(13, function(){ $a=[1,2,3]; foreach ($a as $k => &$v) { if ($k == 0) { $a[1] = 20; } $v++; } return $a; });
t(14, function(){ $a=[]; foreach ($a as &$v) {} $a[] = 1; return $a; });
t(15, function(){ $a=[1,2,3]; foreach ($a as $k => &$v) { foreach ($a as $k2 => &$w) { if ($k == 0 && $k2 == 0) { $a[] = 9; } $w++; } } return $a; });
