<?php
function deep($n) { return $n ? deep($n - 1) : Fiber::suspend("deep"); } $f = new Fiber(function () { return deep(5); }); var_dump($f->start()); $f->resume("up"); var_dump($f->getReturn());
echo "Done\n";
