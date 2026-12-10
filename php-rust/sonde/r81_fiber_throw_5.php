<?php
$f = new Fiber(function () { foreach ((function () { try { yield Fiber::suspend(1); } catch (Exception $e) { echo "gen caught\n"; yield 7; } })() as $v) { echo "v=$v\n"; } }); $f->start(); $f->throw(new Exception("g")); var_dump($f->isTerminated());
