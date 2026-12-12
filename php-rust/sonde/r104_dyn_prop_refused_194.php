<?php
enum E { case A; } $o = E::A; try { $o->zz->y = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";
