<?php
readonly class P {} final readonly class R extends P {} $o = new R; try { $o->zz["k"]["j"] = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";
