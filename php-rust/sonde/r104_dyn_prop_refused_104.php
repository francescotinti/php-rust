<?php
$o = new Random\Engine\Mt19937(1); try { $o->zz ??= 5; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";
