<?php
$f = new Fiber(function () { return 1; }); foreach ([1, "nope", "strlen"] as $v) { try { $f->__construct($v); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
