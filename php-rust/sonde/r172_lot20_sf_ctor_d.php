<?php
foreach ([1, "nope", [1,2], "A::b", null, 1.5, new stdClass] as $v) { try { new Fiber($v); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n", $e->getTraceAsString(), "\n"; } } echo "ok\n";
