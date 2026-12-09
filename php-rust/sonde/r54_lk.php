<?php
set_error_handler(function($n,$s,$f,$l){ echo "[$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { echo json_encode($f()); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(); } echo "\n"; }
function say($x){ echo "<$x>"; return $x; }
class D { public $n; function __construct($n){ $this->n=$n; } function __destruct(){ echo "~{$this->n}"; } }
class S { public static $s = []; public $a = []; function m(){ $i=0; $this->a[$i] = ++$i; $this->a[$i]['k'] = $i++; return $this->a; } }
t(1, function(){ $a=[]; $i=0; $a[$i][say(7)] = $i++; return $a; });
t(2, function(){ $a=[]; $i=0; $a[say(7)][$i] = ++$i; return $a; });
t(3, function(){ $a=[]; $i=0; $a[say(1)][$i][say(2)] = say(3) + $i++; return $a; });
t(4, function(){ $i=0; S::$s[$i] = ++$i; return S::$s; });
t(5, function(){ return (new S)->m(); });
t(6, function(){ $a=[]; $i=0; $a[$i] = new D(1); $a[$i] = new D(2); echo "|"; $a[$i] = null; echo "|"; return count($a); });
t(7, function(){ $a=[]; $i=0; try { $a[$i] = (function() use (&$i){ $i=5; throw new Exception('x'); })(); } catch (Exception $e) { echo "caught"; } return [$a,$i]; });
t(8, function(){ $g = (function(){ $a=[]; $i=0; $a[$i] = yield ++$i; $a[$i] .= yield 'b'; return $a; })(); $g->current(); $g->send('x'); $g->send('y'); return $g->getReturn(); });
t(9, function(){ $a=[]; $i=0; $x = ($a[$i] = $i++) + ($a[$i] = $i++); return [$a,$x]; });
t(10, function(){ $a=[]; $a[$u][$w] = say(1); return $a; });
t(11, function(){ $a=[]; $k='a'; $a[$k] = $a[$k = 'b'] ?? 'z'; return $a; });
t(12, function(){ $a=[1,2,3]; $i=0; $a[$i] -= $i = 2; return $a; });
t(13, function(){ $a=[[1,2],[3,4]]; $i=0; $j=0; $a[$i][$j] *= ($i = 1) + ($j = 1); return $a; });
t(14, function(){ $o = new stdClass; $o->list = []; $k = 'list'; $i = 0; $o->$k[$i] = ++$i; return $o; });
t(15, function(){ $o = new ArrayObject([]); $i = 'a'; $o[$i] = ($i = 'b'); return $o->getArrayCopy(); });
t(16, function(){ $a=[]; $i=0; $f = fn() => $a[$i] = $i++; return [$f(), $a]; });
t(17, function(){ global $ga, $gi; $ga=[]; $gi=0; $ga[$gi] = ++$gi; return $ga; });
t(18, function(){ $a=[]; $i=0; $r=&$i; $a[$i] = ++$r; return $a; });
t(19, function(){ $a=[]; $i=0; $a[$i] = [$i => $i++, $i => say($i)]; return $a; });
t(20, function(){ $a=[]; $i=0; while ($i < 3) $a[$i] = $i++ * 2; return $a; });
t(21, function(){ $a=[]; $i=0; $b = [$i => $x = ++$i]; $c = [$i => &$b]; return [$b, array_keys($c)]; });
t(22, function(){ $a=[5]; $i=0; $a[$i] = $a; $a[$i][$i] = ++$i; return $a; });
t(23, function(){ $a=[]; $i=0; return [$a[$i] = ++$i, $a]; });
t(24, function(){ $a=[]; $i=0; $a[$i] = match(true) { default => $i += 4 }; return $a; });
t(25, function(){ $a=[]; $i="k"; $a["$i"] = ($i = 'z'); $a[$i . ''] = ($i = 'q'); return $a; });
