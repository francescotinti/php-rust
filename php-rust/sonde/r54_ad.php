<?php
set_error_handler(function($n,$s,$f,$l){ echo "[$s]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(); } echo "\n"; }
t(1, function(){ $a=[]; $i=0; $a[$i] = $i++; return $a; });
t(2, function(){ $a=[]; $i=0; $a[$i][$i] = ++$i; return $a; });
t(3, function(){ $a=[]; $i=0; $j=5; $a[$i][$j] = ($i = 2) + ($j = 3); return $a; });
t(4, function(){ $a=[1,2,3]; $i=0; $a[$i] += $i++; return [$a,$i]; });
t(5, function(){ $a=[1,2,3]; $i=0; $a[$i] .= ++$i; return $a; });
t(6, function(){ $o=new stdClass; $p='x'; $o->$p = ($p = 'y'); return $o; });
t(7, function(){ $o=new stdClass; $o->a=[]; $i=0; $o->a[$i] = ++$i; return $o; });
t(8, function(){ $a=[]; $i=0; $a[$i + 0] = $i++; return $a; });
t(9, function(){ $a=[]; $k='x'; $a[$k] = ($k = 'y'); return $a; });
t(10, function(){ $a=[]; $i=0; $a[$i] = $a[$i] ?? $i++; return $a; });
t(11, function(){ $a=[]; $i=0; [$a[$i], $a[$i]] = [$i++, $i++]; return $a; });
t(12, function(){ $a=[[]]; $i=0; $a[$i][] = $i++; return $a; });
t(13, function(){ $a=[]; $a[$u] = (function(){ echo "[rhs]"; return 1; })(); return $a; });
t(14, function(){ $a=[]; $i=0; $b = &$a[$i]; $a[$i] = ($i = 3); return $a; });
t(15, function(){ $a=['x'=>1]; $k='x'; unset($a[$k], $k); return $a; });
t(16, function(){ $a=[]; $i=1; $a[$i] ??= $i++; return [$a,$i]; });
t(17, function(){ $a=[0,0,0]; $i=0; $a[$i]++; $a[$i] = $a[$i++] + 5; return $a; });
t(18, function(){ $s='abc'; $i=0; $s[$i] = chr(65 + ++$i); return $s; });
t(19, function(){ $a = new ArrayObject(); $i=0; $a[$i] = ++$i; return $a->getArrayCopy(); });
t(20, function(){ $a=[]; $i=0; $a[$i]['k'] = $i++; $a[$i]['k'] = $i; return $a; });
t(21, function(){ $i=0; $a = [$i => $i++, $i => $i++]; return $a; });
t(22, function(){ static $s = []; $i = 0; $s[$i] = ++$i; return $s; });
t(23, function(){ $a=[]; $i=0; $a[$i] = [$i++ => $i]; return $a; });
t(24, function(){ $o = new stdClass; $o->p = 1; $v = $o; $v->p = ($v = new stdClass) ? 5 : 6; return [$o, $v]; });
t(25, function(){ $a=[1]; $b=$a; $i=0; $a[$i] = ($a = [9,9]) ? 7 : 0; return [$a,$b]; });
