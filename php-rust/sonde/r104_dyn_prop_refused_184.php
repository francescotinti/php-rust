<?php
#[AllowDynamicProperties] class N {} $o = new N; try { $o->zz->y = 1; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } echo "end\n";
