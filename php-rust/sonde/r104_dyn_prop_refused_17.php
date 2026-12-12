<?php
readonly class R { function __set($n, $v) { echo "set $n\n"; } function __get($n) { echo "get $n\n"; return 1; } } $o = new R; try { $o->{"a b"} = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";
