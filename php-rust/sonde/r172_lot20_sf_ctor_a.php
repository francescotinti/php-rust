<?php
$f = new Fiber(function () { return 1; }); try { $f->__construct(function () {}); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n", $e->getTraceAsString(), "\n"; }
