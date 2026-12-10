<?php
$f = new Fiber(function () { $a = [3, 1, 2]; try { usort($a, function ($x, $y) { Fiber::suspend("cmp"); return $x <=> $y; }); } catch (Throwable $e) { echo get_class($e), "\n"; } }); $f->start(); echo "end\n";
echo "Done\n";
