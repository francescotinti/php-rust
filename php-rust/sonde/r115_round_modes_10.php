<?php
foreach ([0, 9, -1, "x", [], true, new stdClass] as $m) { try { var_dump(round(2.5, 0, $m)); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } }
