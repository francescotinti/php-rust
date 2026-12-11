<?php
try { $d = Closure::fromCallable(""); echo "made"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }
