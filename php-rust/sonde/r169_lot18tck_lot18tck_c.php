<?php
foreach (["nofn", 5] as $bad) { foreach (["register_tick_function", "unregister_tick_function"] as $fn) { try { $fn($bad); echo "none\n"; } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; } } } try { register_tick_function(); } catch (Throwable $e) { echo get_class($e), ": ", $e->getMessage(), "\n"; }
