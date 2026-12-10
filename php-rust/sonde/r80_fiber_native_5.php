<?php
class D { function __destruct() { echo "dtor in\n"; Fiber::suspend("from-dtor"); echo "dtor out\n"; } } $f = new Fiber(function () { $d = new D; $d = null; echo "after\n"; return 1; }); echo $f->start(), "\n"; $f->resume(); echo $f->getReturn(), "\n";
