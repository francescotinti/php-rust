<?php
$f = new Fiber(function () { array_map(function ($x) { Fiber::suspend($x); throw new LogicException("out"); }, [1]); }); $f->start(); try { $f->resume(); } catch (LogicException $e) { echo "main caught ", $e->getMessage(), "\n"; } var_dump($f->isTerminated());
