<?php
$o = new Random\Engine\Xoshiro256StarStar(1); try { foreach ([1] as $o->zz) {} } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";
