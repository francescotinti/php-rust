<?php
$o = new Random\Randomizer; try { $o->zz++; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";
