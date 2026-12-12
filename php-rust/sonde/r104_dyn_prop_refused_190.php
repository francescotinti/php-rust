<?php
#[AllowDynamicProperties] class N {} $o = new N; try { $o->zz ??= 5; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";
