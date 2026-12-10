<?php
$f = new Fiber(function () { Fiber::suspend(1); return 2; }); $f->start(); try { $f->getReturn(); } catch (FiberError $e) { echo $e->getMessage(), "\n"; } $f->resume(); var_dump($f->getReturn());
echo "Done\n";
