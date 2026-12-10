<?php
$f = new Fiber(function () { $a = Fiber::suspend(1); $b = Fiber::suspend($a + 1); return $b * 2; }); var_dump($f->start(), $f->resume(10), $f->resume(20), $f->getReturn(), $f->isTerminated());
echo "Done\n";
