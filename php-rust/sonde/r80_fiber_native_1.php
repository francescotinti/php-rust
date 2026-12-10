<?php
$f = new Fiber(function () { return array_map(function ($x) { return $x . Fiber::suspend($x); }, ["a", "b", "c"]); }); $v = $f->start(); while (!$f->isTerminated()) { echo "s:$v\n"; $v = $f->resume(strtoupper($v)); } echo implode(",", $f->getReturn()), "\n";
