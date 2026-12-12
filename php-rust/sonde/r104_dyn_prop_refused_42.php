<?php
$o = new readonly class { public int $a; }; try { foreach ([1] as $o->zz) {} } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";
