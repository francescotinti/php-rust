<?php
$f = new Fiber(function () { try { Fiber::suspend(1); } catch (Exception $e) { echo "c1\n"; } $v = Fiber::suspend(2); echo "v=$v\n"; return 9; }); echo $f->start(), "\n"; echo $f->throw(new Exception("a")), "\n"; $f->resume("ok"); echo $f->getReturn(), "\n";
