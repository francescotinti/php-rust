<?php
readonly class R { function __construct(public int $a = 1) {} } $o = new R; try { foreach ([1] as $o->zz) {} } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";
