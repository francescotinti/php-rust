<?php
$f = new Fiber(function () { array_map(function ($x) { Fiber::suspend($x); echo count(debug_backtrace()) > 0 ? "bt\n" : "no\n"; }, [1]); }); function shallow($f) { $f->resume(); } $f->start(); shallow($f); echo "end\n";
