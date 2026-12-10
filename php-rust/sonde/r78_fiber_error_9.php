<?php
$g = (function () { $x = Fiber::suspend("in gen"); yield $x; })(); $f = new Fiber(function () use ($g) { try { $g->current(); } catch (Throwable $e) { echo get_class($e), "\n"; } }); $f->start(); echo "end\n";
echo "Done\n";
