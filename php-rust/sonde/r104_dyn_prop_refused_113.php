<?php
$o = new Random\Engine\Xoshiro256StarStar(1); try { $o->{"a b"} = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";
