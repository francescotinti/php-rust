<?php
$k = new stdClass; $o = WeakReference::create($k); try { $o->zz ??= 5; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";
