<?php
set_error_handler(function($n,$s,$f,$l){ echo "[$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(); } echo "\n"; }
class H { public $a = ['' => ['' => 5]]; public static $s = ['' => 1]; }
t(1, function(){ $n=null; $u=null; return isset($u[$n]); });
t(2, function(){ $n=null; $s='abc'; return [isset($s[$n]), $s[$n] ?? 'd']; });
t(3, function(){ $n=null; $h=new H; return [isset($h->a[$n]), isset($h->a[$n][$n]), empty($h->a[$n][$n]), $h->a[$n][$n] ?? 0]; });
t(4, function(){ $n=null; return [isset(H::$s[$n]), H::$s[$n] ?? 0, H::$s[$n]]; });
t(5, function(){ $n=null; $a=[''=>[''=>1]]; return [isset($a[$n][$n]), $a[$n][$n] ?? 0, isset($a['x'][$n]), isset($a[$n]['x'][$n])]; });
t(6, function(){ $n=null; $h=new H; $h->a[$n] = 1; $h->a[$n] .= 'x'; unset($h->a[$n]); return $h->a; });
t(7, function(){ $n=null; $a=[]; $a[$n][$n] = 1; $a[$n][$n]++; return $a; });
t(8, function(){ $a=[]; $a[] = 1; $a[null] ??= 2; return $a; });
t(9, function(){ $n=null; $a=['' => 1]; $f = function(&$r){ $r = 2; }; $f($a[$n]); return $a; });
t(10, function(){ $n=null; $a=['' => 1]; foreach ($a as $k => &$v) {} return array_key_exists($n, $a); });
t(11, function(){ $n=null; $a=['' => [3,4]]; [$x, $y] = $a[$n]; ['' => $z] = $a; [$n => $w] = $a; return [$x,$y,$z,$w]; });
t(12, function(){ $n=null; $a=['' => 1]; return [compact('n'), array_flip([1]), key_exists($n, $a)]; });
t(13, function(){ $n=null; $a = [$n => 1, null => 2]; return $a; });
t(14, function(){ $n=null; $a=[''=>1]; return match(true) { isset($a[$n]) => 'set', default => 'no' }; });
t(15, function(){ $n=null; $a=[''=>1]; static $st = ['' => 2]; return [$st[$n], isset($st[$n])]; });
t(16, function(){ $n=null; $a=[''=>1]; $g = (function() use ($a, $n) { yield $a[$n]; yield isset($a[$n]); })(); return iterator_to_array($g); });
t(17, function(){ $n=null; $GLOBALS['zz'] = ['' => 1]; return [isset($GLOBALS['zz'][$n]), $GLOBALS['zz'][$n]]; });
t(18, function(){ $n=null; $a=[''=>1]; return [array_key_exists(null, $a), isset($a[null]), $a[null] ?? 0, empty($a[null])]; });
t(19, function(){ $u = null; return [$u[null] ?? 'd', isset($u[null]), $u[null]]; });
t(20, function(){ $n=null; $o = new ArrayObject(['' => 1]); return [isset($o[$n]), $o[$n] ?? 0]; });
