<?php
set_error_handler(function($n,$s,$f,$l){ echo "[$s@$l]"; return true; });
function t($l,$f){ echo "#$l "; try { $r=$f(); echo json_encode($r); } catch(Throwable $e){ echo get_class($e),':',$e->getMessage(); } echo "\n"; }
function &gr(){ $x = 1; yield $x; echo "x=$x "; $a = ['k'=>1]; yield 'kk' => $a['k']; echo "a=", json_encode($a), " "; yield $und; echo "und=", json_encode($und), " "; yield 5; }
function gv(){ $x = 1; yield $x; echo "x=$x "; }
function arr(){ return [1,2,3]; }
class P { public $a = 1; public $b = 2; }
class It implements IteratorAggregate { function getIterator(): Iterator { return new ArrayIterator([1,2]); } }
t(1, function(){ foreach (gr() as $k => &$v) { $v = 7; } return [$k, $v]; });
t(2, function(){ $g = gr(); foreach ($g as $k => &$v) { $v = 8; } return $k; });
t(3, function(){ foreach (gv() as &$v) { $v = 7; } return 1; });
t(4, function(){ $g = gv(); foreach ($g as &$v) { $v = 7; } return 1; });
t(5, function(){ foreach (arr() as $k => &$v) { $v *= 2; } return [$k, $v]; });
t(6, function(){ foreach ([1,2,3] as &$v) { $v *= 2; } return $v; });
t(7, function(){ $o = new P; foreach ((fn() => $o)() as $k => &$v) { $v *= 10; } return [$o->a, $o->b]; });
t(8, function(){ $n = null; foreach ($n as &$v) {} return 1; });
t(9, function(){ foreach (null as &$v) {} return 1; });
t(10, function(){ $s = 'str'; foreach ($s as &$v) {} return $s; });
t(11, function(){ $i = new ArrayIterator([1,2]); foreach ($i as &$v) {} return 1; });
t(12, function(){ foreach (new ArrayIterator([1,2]) as &$v) {} return 1; });
t(13, function(){ $i = new It; foreach ($i as &$v) {} return 1; });
t(14, function(){ $g = gr(); $a = $g->current(); $a = 9; $g->next(); return [$g->key(), $g->current()]; });
t(15, function(){ $g = gr(); $r = &$g->current(); return 1; });
t(16, function(){ $g = (function &(){ $x = 1; $y = yield $x; echo "x=$x y=$y "; })(); foreach ($g as &$v) { $v = 4; } return 1; });
t(17, function(){ $g = gr(); foreach ($g as $v) { $v = 3; } return 1; });
t(18, function(){ function &g18(){ yield 1; yield strtoupper('a'); } foreach (g18() as &$v) { echo $v; } return 1; });
t(19, function(){ function &g19(){ static $s = [1,2]; foreach ($s as &$e) yield $e; return $s; } $g = g19(); foreach ($g as &$v) { $v *= 3; } return $g->getReturn(); });
class Q { public $p = [1,2]; function &it(){ foreach ($this->p as $k => &$v) yield $k => $v; } }
t(21, function(){ $q = new Q; foreach ($q->it() as &$v) { $v += 10; } return $q->p; });
t(22, function(){ $a = [1,2]; $f = function &() use (&$a) { foreach ($a as &$v) yield $v; }; foreach ($f() as &$w) { $w = 0; } return $a; });
