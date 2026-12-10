<?php
$f = new Fiber(function () { Fiber::suspend(1); echo "not here\n"; }); $f->start(); try { $f->throw(new RuntimeException("out")); } catch (RuntimeException $e) { echo "main: ", $e->getMessage(), "\n"; } var_dump($f->isTerminated());
