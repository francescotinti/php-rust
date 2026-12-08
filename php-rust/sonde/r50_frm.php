<?php
set_error_handler(function($n,$s,$f,$l){ echo "[$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { $r=$f(); echo json_encode($r); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(); } echo "\n"; }
function arr(){ return ['a'=>1,'b'=>[1,2],'c'=>3]; }
function &rarr(){ static $s = [1,2,3]; return $s; }
class D { public $n; function __construct($n){ $this->n=$n; echo "[c$n]"; } function __destruct(){ echo "[d{$this->n}]"; } }
class P { public $a = 1; protected $b = 2; private $c = 3; public $d = [1]; function all(){ foreach ($this as $k => &$v) { if (is_int($v)) $v++; } return get_object_vars($this); } }
t(1, function(){ $o=[]; foreach (arr() as $k => &$v) { $o[$k] = $v; if ($k === 'a') $v = 9; } return [$o, $v]; });
t(2, function(){ foreach (arr()['b'] as &$v) { $v *= 2; } return $v; });
t(3, function(){ $o=''; foreach ([1,2,3] as &$v) { if ($v == 2) continue; $o .= $v; if ($v == 3) break; } return $o; });
t(4, function(){ $o=''; foreach ([[1,2],[3,4]] as &$row) { foreach ($row as &$c) { $c *= 2; } $o .= json_encode($row); } return $o; });
t(6, function(){ $x = [1,2]; foreach ($x + [5=>6] as $k => &$v) { $v = 0; } return $x; });
t(7, function(){ foreach ([new D(1), new D(2)] as &$d) { echo "<{$d->n}>"; } echo "|"; unset($d); echo "end"; return 1; });
t(8, function(){ $f = fn() => [new D(3)]; foreach ($f() as &$d) { echo "<in>"; } echo "|after"; return 1; });
t(9, function(){ try { foreach ([1,2,3] as &$v) { if ($v == 2) throw new Exception('x'); } } catch (Exception $e) { echo "c"; } foreach ([7,8] as &$w) {} return [$v, $w]; });
t(10, function(){ $o = new P; foreach ((function() use ($o) { return $o; })() as $k => &$v) { if (is_int($v)) $v += 100; } return [get_object_vars($o), (new P)->all()]; });
t(11, function(){ foreach ((object)['x'=>1,'y'=>2] as $k => &$v) { $v = $k; } return $v; });
t(12, function(){ $a = ['p'=>[1,2]]; foreach ($a['p'] as &$v) { $v = 0; } return $a; });
t(13, function(){ $o = new stdClass; $o->l = [1,2]; foreach ($o->l as &$v) { $v = 5; } return $o->l; });
t(14, function(){ foreach (true ? [1,2] : [] as &$v) { $v++; } return $v; });
t(15, function(){ $g = (function(){ yield 1; })(); try { foreach ($g as &$v) {} } catch (Exception $e) { return $e->getMessage(); } });
t(16, function(){ foreach ('abc' as &$v) {} foreach (12 as $k => &$v) {} return 1; });
t(17, function(){ $r = []; foreach ([3,1,2] as $i => &$v) { $r[] = &$v; } unset($v); $r[0] = 'z'; return $r; });
t(18, function(){ function gg(){ foreach ([1,2] as &$v) { yield $v; } } return iterator_to_array(gg()); });
t(19, function(){ $n = 0; foreach ([1,2,3] as &$v) { foreach ([10,20] as &$w) { $n += $v * $w; if ($w == 10) continue 2; } } return $n; });
t(20, function(){ foreach ([1,2] as &$v): $v = 3; endforeach; return isset($v) ? $v : 'unset'; });
echo "done\n";
