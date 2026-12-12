<?php
$o = new readonly class { public int $a; }; try { [$o->zz] = [1]; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";
