<?php
foreach ([1, [1], new stdClass] as $i => $v) { try { Closure::fromCallable($v); echo "$i ok\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
