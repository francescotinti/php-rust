<?php
$f = new Fiber(function () { Fiber::suspend(1); }); $f->start(); try { $f->start(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }
echo "Done\n";
