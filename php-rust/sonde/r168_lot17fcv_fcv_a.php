<?php
foreach ([1, 1.5, true, null, [1], [1, 2], [1, 2, 3], [], new stdClass] as $i => $v) { try { $c = $v(...); echo "$i ok\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
