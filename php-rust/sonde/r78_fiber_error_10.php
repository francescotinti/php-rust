<?php
$f = new Fiber(function () { try { foreach ((function () { yield 1; Fiber::suspend("fe"); yield 2; })() as $v) { echo $v, "\n"; } } catch (Throwable $e) { echo get_class($e), "\n"; } }); $f->start(); echo "end\n";
echo "Done\n";
