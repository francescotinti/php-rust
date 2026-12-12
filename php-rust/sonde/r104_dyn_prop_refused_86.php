<?php
$o = new Random\Randomizer; try { $o->zz->y = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";
