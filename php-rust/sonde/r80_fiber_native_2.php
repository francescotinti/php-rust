<?php
$f = new Fiber(function () { $a = [3, 1, 2]; usort($a, function ($x, $y) { Fiber::suspend("cmp"); return $x <=> $y; }); return $a; }); $n = 0; $f->start(); while (!$f->isTerminated()) { $n++; $f->resume(); } echo $n > 0 ? "suspended" : "none", " ", implode(",", $f->getReturn()), "\n";
