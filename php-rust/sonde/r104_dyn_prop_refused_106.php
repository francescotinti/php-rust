<?php
$o = new Random\Engine\Xoshiro256StarStar(1); try { $q = &$o->zz; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";
