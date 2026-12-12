<?php
readonly class P {} final readonly class R extends P {} $o = new R; try { $q = &$o->zz; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";
