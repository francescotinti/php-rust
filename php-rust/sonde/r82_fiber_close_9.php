<?php
$f = new Fiber(function () { Fiber::suspend(); echo "never\n"; }); $f->start(); unset($f); echo "plain\n"; $g = new Fiber(function () { return 1; }); $g->start(); unset($g); $h = new Fiber(function () {}); unset($h); echo "ok\n";
