<?php
readonly class P {} final readonly class R extends P {} $o = new R; try { foreach ([1] as $o->zz) {} } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";
