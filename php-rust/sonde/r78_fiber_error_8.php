<?php
$f = new Fiber(function () { try { array_map(function ($x) { return Fiber::suspend($x); }, [1, 2]); } catch (Throwable $e) { echo get_class($e), "\n"; } echo "after\n"; }); $f->start(); echo "end\n";
echo "Done\n";
